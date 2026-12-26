<?php

namespace App\Livewire;

use App\Models\BasketItem;
use App\Models\BeneficiaryPool;
use App\Models\Category;
use App\Models\City;
use App\Models\ContactMessage;
use App\Models\Governorate;
use App\Models\Item;
use App\Models\ItemGovernorateStock;
use App\Models\Order;
use App\Models\OrganizationBatch;
use App\Models\Setting;
use App\Models\SmsTemplate;
use App\Models\User;
use App\Services\BlindOtpService;
use App\Services\CurrencyService;
use App\Services\DatabaseBackupService;
use App\Services\OrdersCounterService;
use App\Services\SmsService;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.dashboard')]
class AdminDashboard extends Component
{
    use WithFileUploads;
    public string $activeTab = 'overview'; // overview | baskets | catalog | pricing | beneficiaries | orders | sms-settings | contacts | backups
    public bool $showCounterGlobally = true;
    public ?string $notice = null;
    public string $backupNote = '';

    // Basket Management Filters & Popup Modal
    public bool $showBasketModal = false;
    public string $basketSearch = '';
    public ?int $basketFilterCategoryId = null;
    public string $basketFilterPrice = 'all'; // all | under_150 | 150_250 | over_250 (NIS)

    // Basket Builder (Create / Edit Basket & Select Components from Pre-entered Items)
    public ?int $editingBasketId = null;
    public string $basketNameAr = '';
    public string $basketNameEn = '';
    public string $basketShortDescAr = '';
    public ?int $basketCategoryId = null;
    public string $basketPriceNis = '200.00';
    /** @var array<int, array{component_item_id: ?int, label_ar: string, label_en: string, qty: int, unit_price_nis: float}> */
    public array $basketComponentRows = [];
    public ?int $selectedPresetItemId = null;

    // Individual Items Management (Add / Edit / Delete + Availability Toggle, No Stock)
    public bool $showItemModal = false;
    public ?int $editingItemId = null;
    public string $itemSearch = '';
    public ?int $itemFilterCategoryId = null;
    public string $itemFilterStatus = 'all'; // all | available | hidden
    public string $itemNameAr = '';
    public string $itemNameEn = '';
    public string $itemUnitSizeAr = '';
    public string $itemUnitSizeEn = '';
    public ?int $itemCategoryId = null;
    public string $itemPriceNis = '25.00';
    public bool $itemIsActive = true;
    public $itemImageUpload = null;
    public ?string $itemExistingImage = null;

    // Inline Governorate Fee Edits: [gov_id => fee]
    public array $govFeeEdits = [];

    // New Beneficiary Pool Form
    public string $benName = '';
    public string $benPhone = '';
    public ?int $benGovernorateId = null;
    public int $benFamilySize = 5;
    public int $benCooldownDays = 14;

    // Order Assignment, Details Modal & Exception Reason
    public array $orderDistributor = [];
    public array $exceptionReasons = [];
    public ?int $viewingOrderId = null;

    // SMS Template Edit
    public array $smsBodiesAr = [];
    public int $otpMaxAttempts = 5;
    public int $defaultCooldownDays = 14;

    protected function nisRate(): float
    {
        return max(0.01, (float) app(CurrencyService::class)->getRate('ILS')->rate_from_usd);
    }

    public function mount(string $section = 'overview'): void
    {
        $allowed = ['overview', 'baskets', 'catalog', 'pricing', 'beneficiaries', 'orders', 'sms-settings', 'contacts', 'backups'];
        $this->activeTab = in_array($section, $allowed, true) ? $section : 'overview';

        $this->showCounterGlobally = (bool) Setting::getValue('show_orders_counter_globally', true);
        $this->otpMaxAttempts = (int) Setting::getValue('otp_max_attempts', 5);
        $this->defaultCooldownDays = (int) Setting::getValue('blind_pool_default_cooldown_days', 14);
        $this->itemCategoryId = Category::query()->orderBy('sort_order')->value('id');
        $this->basketCategoryId = $this->itemCategoryId;
        $this->benGovernorateId = Governorate::query()->orderBy('sort_order')->value('id');

        $rate = $this->nisRate();
        foreach (Governorate::all() as $g) {
            $this->govFeeEdits[$g->id] = number_format(round((float) $g->base_delivery_fee_usd * $rate, 2), 2, '.', '');
        }
        foreach (SmsTemplate::all() as $tpl) {
            $this->smsBodiesAr[$tpl->id] = $tpl->body_ar;
        }
    }

    public function addPresetComponentToBasket(): void
    {
        if (!$this->selectedPresetItemId) {
            return;
        }
        $preset = Item::query()->find($this->selectedPresetItemId);
        if (!$preset) {
            return;
        }

        foreach ($this->basketComponentRows as $idx => $row) {
            if (($row['component_item_id'] ?? null) === $preset->id) {
                $this->basketComponentRows[$idx]['qty'] = min(50, ((int) $row['qty']) + 1);
                $this->selectedPresetItemId = null;
                $this->recalculateBasketPriceNis();
                return;
            }
        }

        $unitPriceNis = round((float) $preset->price_usd * $this->nisRate(), 2);

        $this->basketComponentRows[] = [
            'component_item_id' => $preset->id,
            'label_ar' => $preset->name_ar,
            'label_en' => $preset->name_en,
            'qty' => 1,
            'unit_price_nis' => $unitPriceNis,
        ];

        $this->selectedPresetItemId = null;
        $this->recalculateBasketPriceNis();
    }

    public function incrementBasketComponent(int $index): void
    {
        if (isset($this->basketComponentRows[$index])) {
            $this->basketComponentRows[$index]['qty'] = min(50, ((int) $this->basketComponentRows[$index]['qty']) + 1);
            $this->recalculateBasketPriceNis();
        }
    }

    public function decrementBasketComponent(int $index): void
    {
        if (isset($this->basketComponentRows[$index])) {
            $this->basketComponentRows[$index]['qty'] = max(1, ((int) $this->basketComponentRows[$index]['qty']) - 1);
            $this->recalculateBasketPriceNis();
        }
    }

    public function removeBasketComponentRow(int $index): void
    {
        if (isset($this->basketComponentRows[$index])) {
            unset($this->basketComponentRows[$index]);
            $this->basketComponentRows = array_values($this->basketComponentRows);
            $this->recalculateBasketPriceNis();
        }
    }

    protected function recalculateBasketPriceNis(): void
    {
        $total = 0.0;
        foreach ($this->basketComponentRows as $row) {
            $total += ((float) ($row['unit_price_nis'] ?? 0)) * max(1, (int) ($row['qty'] ?? 1));
        }
        if ($total > 0) {
            $this->basketPriceNis = number_format(round($total, 2), 2, '.', '');
        }
    }

    public function openCreateBasketModal(): void
    {
        $this->resetBasketForm();
        $this->showBasketModal = true;
        $this->notice = null;
    }

    public function closeBasketModal(): void
    {
        $this->showBasketModal = false;
    }

    public function resetBasketFilters(): void
    {
        $this->basketSearch = '';
        $this->basketFilterCategoryId = null;
        $this->basketFilterPrice = 'all';
    }

    public function editBasket(int $basketId): void
    {
        $basket = Item::query()->with('basketItems')->findOrFail($basketId);
        $rate = $this->nisRate();
        $basketTotalNis = round((float) $basket->price_usd * $rate, 2);

        $this->editingBasketId = $basket->id;
        $this->basketNameAr = $basket->name_ar;
        $this->basketNameEn = $basket->name_en;
        $this->basketShortDescAr = (string) ($basket->short_desc_ar ?? '');
        $this->basketCategoryId = $basket->category_id;
        $this->basketPriceNis = number_format($basketTotalNis, 2, '.', '');

        $componentIds = $basket->basketItems->pluck('component_item_id')->filter()->unique()->all();
        $componentPrices = Item::query()->whereIn('id', $componentIds)->pluck('price_usd', 'id');
        $count = max(1, $basket->basketItems->count());
        $fallbackUnitNis = round($basketTotalNis / $count, 2);

        $this->basketComponentRows = $basket->basketItems->map(function (BasketItem $bi) use ($componentPrices, $rate, $fallbackUnitNis) {
            $qty = 1;
            if (preg_match('/^(\d+)/', trim((string) ($bi->quantity_label_en ?: $bi->quantity_label_ar)), $m)) {
                $qty = max(1, min(50, (int) $m[1]));
            }
            $unitNis = ($bi->component_item_id && isset($componentPrices[$bi->component_item_id]))
                ? round((float) $componentPrices[$bi->component_item_id] * $rate, 2)
                : $fallbackUnitNis;

            return [
                'component_item_id' => $bi->component_item_id,
                'label_ar' => $bi->label_ar,
                'label_en' => $bi->label_en,
                'qty' => $qty,
                'unit_price_nis' => $unitNis,
            ];
        })->all();
        $this->showBasketModal = true;
        $this->notice = null;
    }

    public function resetBasketForm(): void
    {
        $this->editingBasketId = null;
        $this->basketNameAr = '';
        $this->basketNameEn = '';
        $this->basketShortDescAr = '';
        $this->basketPriceNis = '200.00';
        $this->basketComponentRows = [];
    }

    public function saveBasket(): void
    {
        $this->validate([
            'basketNameAr' => 'required|string|max:160',
            'basketNameEn' => 'required|string|max:160',
            'basketCategoryId' => 'required|exists:categories,id',
            'basketPriceNis' => 'required|numeric|min:1',
            'basketComponentRows' => 'required|array|min:1',
        ], [
            'basketComponentRows.required' => app()->getLocale() === 'ar'
                ? 'يرجى إضافة صنف واحد على الأقل داخل السلة.'
                : 'Please add at least one item inside the basket.',
        ]);

        $priceUsd = round(((float) $this->basketPriceNis) / $this->nisRate(), 2);

        if ($this->editingBasketId) {
            $basket = Item::query()->findOrFail($this->editingBasketId);
            $basket->update([
                'category_id' => $this->basketCategoryId,
                'name_ar' => $this->basketNameAr,
                'name_en' => $this->basketNameEn,
                'short_desc_ar' => $this->basketShortDescAr ?: $basket->short_desc_ar,
                'price_usd' => $priceUsd,
            ]);
        } else {
            $slug = Str::slug($this->basketNameEn) . '-' . substr(bin2hex(random_bytes(2)), 0, 4);
            $basket = Item::create([
                'category_id' => $this->basketCategoryId,
                'slug' => $slug,
                'type' => 'basket',
                'name_ar' => $this->basketNameAr,
                'name_en' => $this->basketNameEn,
                'short_desc_ar' => $this->basketShortDescAr ?: 'سلة إهداء مخصصة ومكوّنة بعناية',
                'short_desc_en' => 'Carefully curated gift basket',
                'price_usd' => $priceUsd,
                'image_path' => 'images/basket-karama.jpg',
                'orders_count' => 0,
                'show_orders_count' => true,
                'is_featured' => false,
                'is_active' => true,
            ]);

            foreach (Governorate::all() as $gov) {
                ItemGovernorateStock::create([
                    'item_id' => $basket->id,
                    'governorate_id' => $gov->id,
                    'stock_quantity' => 25,
                    'low_stock_threshold' => 10,
                    'availability_status' => 'available',
                ]);
            }
        }

        $basket->basketItems()->delete();
        foreach ($this->basketComponentRows as $idx => $row) {
            $qty = max(1, (int) ($row['qty'] ?? 1));
            BasketItem::create([
                'basket_id' => $basket->id,
                'component_item_id' => $row['component_item_id'] ?? null,
                'label_ar' => $row['label_ar'],
                'label_en' => $row['label_en'],
                'quantity_label_ar' => "{$qty} ×",
                'quantity_label_en' => "{$qty}x",
                'sort_order' => $idx + 1,
            ]);
        }

        $wasEdit = $this->editingBasketId !== null;
        $this->resetBasketForm();
        $this->showBasketModal = false;
        $this->notice = $wasEdit
            ? (app()->getLocale() === 'ar' ? "تم تحديث السلة ({$basket->name_ar}) ومحتوياتها بنجاح." : "Updated basket ({$basket->name_en}).")
            : (app()->getLocale() === 'ar' ? "تم إنشاء السلة الجديدة ({$basket->name_ar}) بنجاح." : "Created new basket ({$basket->name_en}).");
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->notice = null;
    }

    public function toggleGlobalCounter(): void
    {
        $this->showCounterGlobally = !$this->showCounterGlobally;
        Setting::setValue('show_orders_counter_globally', $this->showCounterGlobally, 'boolean', 'storefront');
        $this->notice = app()->getLocale() === 'ar'
            ? 'تم تحديث إعداد عرض عدّاد مرات الطلب على مستوى المنصة.'
            : 'Updated global orders counter visibility setting.';
    }

    public function toggleItemCounter(int $itemId): void
    {
        $item = Item::query()->findOrFail($itemId);
        $item->update(['show_orders_count' => !$item->show_orders_count]);
        $this->notice = app()->getLocale() === 'ar'
            ? "تم تحديث عرض العداد للصنف: {$item->name_ar}"
            : "Toggled orders counter for: {$item->name_en}";
    }

    public function openCreateItemModal(): void
    {
        $this->resetSingleItemForm();
        $this->showItemModal = true;
        $this->notice = null;
    }

    public function closeItemModal(): void
    {
        $this->showItemModal = false;
        $this->itemImageUpload = null;
    }

    public function resetItemFilters(): void
    {
        $this->itemSearch = '';
        $this->itemFilterCategoryId = null;
        $this->itemFilterStatus = 'all';
    }

    public function resetSingleItemForm(): void
    {
        $this->editingItemId = null;
        $this->itemNameAr = '';
        $this->itemNameEn = '';
        $this->itemUnitSizeAr = '';
        $this->itemUnitSizeEn = '';
        $this->itemCategoryId = Category::query()->orderBy('sort_order')->value('id');
        $this->itemPriceNis = '25.00';
        $this->itemIsActive = true;
        $this->itemImageUpload = null;
        $this->itemExistingImage = null;
    }

    public function editSingleItem(int $itemId): void
    {
        $item = Item::query()->findOrFail($itemId);
        $this->editingItemId = $item->id;
        $this->itemNameAr = $item->name_ar;
        $this->itemNameEn = $item->name_en;
        $this->itemUnitSizeAr = (string) ($item->unit_size_ar ?? '');
        $this->itemUnitSizeEn = (string) ($item->unit_size_en ?? '');
        $this->itemCategoryId = $item->category_id;
        $this->itemPriceNis = number_format(round((float) $item->price_usd * $this->nisRate(), 2), 2, '.', '');
        $this->itemIsActive = (bool) $item->is_active;
        $this->itemExistingImage = $item->image_path;
        $this->itemImageUpload = null;
        $this->showItemModal = true;
        $this->notice = null;
    }

    public function saveSingleItem(): void
    {
        $this->validate([
            'itemNameAr' => 'required|string|max:160',
            'itemNameEn' => 'required|string|max:160',
            'itemUnitSizeAr' => 'required|string|max:80',
            'itemUnitSizeEn' => 'nullable|string|max:80',
            'itemCategoryId' => 'required|exists:categories,id',
            'itemPriceNis' => 'required|numeric|min:0.5',
            'itemImageUpload' => 'nullable|image|max:4096',
        ]);

        $imagePath = $this->itemExistingImage ?: 'images/item-flour.jpg';
        if ($this->itemImageUpload) {
            File::ensureDirectoryExists(public_path('images/items'));
            $ext = strtolower($this->itemImageUpload->getClientOriginalExtension() ?: 'jpg');
            $filename = Str::slug($this->itemNameEn ?: 'item') . '-' . substr(bin2hex(random_bytes(3)), 0, 6) . '.' . $ext;
            file_put_contents(public_path('images/items/' . $filename), file_get_contents($this->itemImageUpload->getRealPath()));
            $imagePath = 'images/items/' . $filename;
        }

        $priceUsd = round(((float) $this->itemPriceNis) / $this->nisRate(), 2);
        $unitEn = trim($this->itemUnitSizeEn) ?: trim($this->itemUnitSizeAr);

        if ($this->editingItemId) {
            $item = Item::query()->findOrFail($this->editingItemId);
            $item->update([
                'category_id' => $this->itemCategoryId,
                'name_ar' => $this->itemNameAr,
                'name_en' => $this->itemNameEn,
                'unit_size_ar' => trim($this->itemUnitSizeAr),
                'unit_size_en' => $unitEn,
                'price_usd' => $priceUsd,
                'image_path' => $imagePath,
                'is_active' => $this->itemIsActive,
            ]);
            $msg = app()->getLocale() === 'ar'
                ? "تم تحديث الصنف ({$item->name_ar}) بنجاح."
                : "Updated item ({$item->name_en}).";
        } else {
            $slug = Str::slug($this->itemNameEn) . '-' . substr(bin2hex(random_bytes(2)), 0, 4);
            $item = Item::create([
                'category_id' => $this->itemCategoryId,
                'slug' => $slug,
                'type' => 'single_item',
                'name_ar' => $this->itemNameAr,
                'name_en' => $this->itemNameEn,
                'unit_size_ar' => trim($this->itemUnitSizeAr),
                'unit_size_en' => $unitEn,
                'short_desc_ar' => trim($this->itemUnitSizeAr),
                'short_desc_en' => $unitEn,
                'price_usd' => $priceUsd,
                'image_path' => $imagePath,
                'orders_count' => 0,
                'show_orders_count' => false,
                'is_active' => $this->itemIsActive,
            ]);

            foreach (Governorate::all() as $gov) {
                ItemGovernorateStock::create([
                    'item_id' => $item->id,
                    'governorate_id' => $gov->id,
                    'stock_quantity' => 999,
                    'low_stock_threshold' => 10,
                    'availability_status' => 'available',
                ]);
            }

            $msg = app()->getLocale() === 'ar'
                ? "تمت إضافة الصنف الجديد ({$item->name_ar}) بنجاح."
                : "Created new item ({$item->name_en}).";
        }

        $this->resetSingleItemForm();
        $this->showItemModal = false;
        $this->notice = $msg;
    }

    public function toggleItemAvailability(int $itemId): void
    {
        $item = Item::query()->findOrFail($itemId);
        $item->update(['is_active' => !$item->is_active]);
        $this->notice = $item->is_active
            ? (app()->getLocale() === 'ar' ? "تم إظهار الصنف ({$item->name_ar}) كمتاح على المنصة." : "Item ({$item->name_en}) is now available.")
            : (app()->getLocale() === 'ar' ? "تم إخفاء الصنف ({$item->name_ar}) من المنصة." : "Item ({$item->name_en}) is now hidden.");
    }

    public function deleteSingleItem(int $itemId): void
    {
        $item = Item::query()->where('type', 'single_item')->findOrFail($itemId);
        $name = $item->name_ar;
        $item->delete();
        $this->notice = app()->getLocale() === 'ar'
            ? "تم حذف الصنف ({$name}) بنجاح."
            : "Deleted item ({$name}).";
    }

    public function updateGovernorateFee(int $govId): void
    {
        $feeNis = max(0, (float) ($this->govFeeEdits[$govId] ?? 0));
        $gov = Governorate::query()->findOrFail($govId);
        $gov->update(['base_delivery_fee_usd' => round($feeNis / $this->nisRate(), 2)]);
        $this->notice = app()->getLocale() === 'ar'
            ? "تم تحديث رسوم التوصيل الأساسية لمحافظة {$gov->name_ar} ({$feeNis} ₪)."
            : "Updated base delivery fee for {$gov->name_en} (₪{$feeNis} NIS).";
    }

    public function addBeneficiary(): void
    {
        $this->validate([
            'benName' => 'required|string|max:120',
            'benPhone' => 'required|string|max:32',
            'benGovernorateId' => 'required|exists:governorates,id',
            'benFamilySize' => 'required|integer|min:1|max:20',
            'benCooldownDays' => 'required|integer|min:1|max:90',
        ]);

        $normalized = SmsService::normalizePalestinianPhone($this->benPhone);
        if (!$normalized) {
            $this->addError('benPhone', app()->getLocale() === 'ar' ? 'رقم جوال فلسطيني غير صالح.' : 'Invalid Palestinian phone.');
            return;
        }

        $gov = Governorate::query()->findOrFail($this->benGovernorateId);
        $code = 'BEN-' . strtoupper(substr($gov->code, 0, 3)) . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));

        BeneficiaryPool::create([
            'code' => $code,
            'governorate_id' => $gov->id,
            'city_id' => $gov->cities()->value('id'),
            'full_name_encrypted' => $this->benName,
            'phone_encrypted' => $normalized,
            'phone_hash' => BeneficiaryPool::hashPhone($normalized),
            'family_size' => $this->benFamilySize,
            'priority_score' => 80,
            'cooldown_days' => $this->benCooldownDays,
            'is_verified' => true,
            'is_active' => true,
        ]);

        $this->reset(['benName', 'benPhone']);
        $this->notice = app()->getLocale() === 'ar'
            ? "تمت إضافة الأسرة الموثقة برمز ({$code}) مع تشفير كامل لبياناتها."
            : "Added verified family ({$code}) with full PII encryption.";
    }

    public function toggleBeneficiaryActive(int $id): void
    {
        $ben = BeneficiaryPool::query()->findOrFail($id);
        $ben->update(['is_active' => !$ben->is_active]);
    }

    public function viewOrderDetails(int $orderId): void
    {
        $this->viewingOrderId = $orderId;
    }

    public function closeOrderDetails(): void
    {
        $this->viewingOrderId = null;
    }

    public function assignDistributor(int $orderId): void
    {
        $distId = $this->orderDistributor[$orderId] ?? null;
        if (!$distId) {
            return;
        }
        $order = Order::query()->findOrFail($orderId);
        $order->update([
            'distributor_id' => $distId,
            'delivery_status' => $order->delivery_status === 'pending' ? 'assigned' : $order->delivery_status,
        ]);
        $this->notice = app()->getLocale() === 'ar'
            ? "تم إسناد الطلب {$order->order_number} للموزع الميداني."
            : "Assigned order {$order->order_number} to distributor.";
    }

    public function refundOrder(int $orderId, OrdersCounterService $ordersCounterService): void
    {
        $order = Order::query()->findOrFail($orderId);
        $ordersCounterService->markOrderRefundedAndDecrementCounters($order);
        $this->notice = app()->getLocale() === 'ar'
            ? "تم استرجاع الطلب {$order->order_number} وتحديث عداد الطلبات والمخزون بأمان."
            : "Refunded order {$order->order_number} and safely decremented orders_count.";
    }

    public function approveExceptionDelivery(int $orderId, BlindOtpService $blindOtpService): void
    {
        $order = Order::query()->findOrFail($orderId);
        $reason = trim((string) ($this->exceptionReasons[$orderId] ?? ''))
            ?: 'Approved by field supervisor due to recipient mobile network outage';

        $blindOtpService->recordSupervisorException($order, auth()->user(), $reason);
        $this->notice = app()->getLocale() === 'ar'
            ? "تم توثيق التسليم الاستثنائي للطلب {$order->order_number} وسيظهر بوضوح في التقارير."
            : "Recorded supervisor exceptional delivery for {$order->order_number}.";
    }

    public function saveSmsAndSettings(): void
    {
        Setting::setValue('otp_max_attempts', max(3, $this->otpMaxAttempts), 'integer', 'verification');
        Setting::setValue('blind_pool_default_cooldown_days', max(1, $this->defaultCooldownDays), 'integer', 'privacy');

        foreach ($this->smsBodiesAr as $id => $body) {
            SmsTemplate::query()->whereKey($id)->update(['body_ar' => $body]);
        }

        $this->notice = app()->getLocale() === 'ar'
            ? 'تم حفظ قوالب SMS وإعدادات الحوكمة بنجاح.'
            : 'Saved SMS templates and governance settings.';
    }

    public function markTicketResolved(int $ticketId): void
    {
        ContactMessage::query()->whereKey($ticketId)->update(['status' => 'resolved']);
        $this->notice = app()->getLocale() === 'ar' ? 'تم إغلاق التذكرة بنجاح.' : 'Ticket marked as resolved.';
    }

    public function createDatabaseBackup(DatabaseBackupService $backupService): void
    {
        $meta = $backupService->createBackup($this->backupNote ?: null, auth()->user()?->name);
        $this->backupNote = '';
        $this->notice = app()->getLocale() === 'ar'
            ? "تم إنشاء وحفظ النسخة الاحتياطية ({$meta['filename']} — {$meta['size_human']}) بنجاح داخل سجل الموقع."
            : "Database backup ({$meta['filename']} — {$meta['size_human']}) created and saved.";
    }

    public function createAndDownloadBackup(DatabaseBackupService $backupService)
    {
        $meta = $backupService->createBackup($this->backupNote ?: null, auth()->user()?->name);
        $this->backupNote = '';
        $this->notice = app()->getLocale() === 'ar'
            ? "تم إنشاء النسخة الاحتياطية ({$meta['filename']}) وجارٍ تحميلها على جهازك."
            : "Backup ({$meta['filename']}) created and downloading.";

        return redirect()->route('admin.backups.download', ['filename' => $meta['filename']]);
    }

    public function deleteDatabaseBackup(string $filename, DatabaseBackupService $backupService): void
    {
        if ($backupService->deleteBackup($filename)) {
            $this->notice = app()->getLocale() === 'ar'
                ? "تم حذف النسخة الاحتياطية ({$filename}) من سجل الموقع."
                : "Deleted backup ({$filename}).";
        }
    }

    public function render()
    {
        $nisRate = $this->nisRate();
        $revenueUsd = (float) Order::query()->where('payment_status', 'paid')->sum('total_usd');

        $basketsQuery = Item::query()
            ->with(['category', 'basketItems'])
            ->whereIn('type', ['basket', 'custom_basket'])
            ->orderBy('sort_order');

        if ($this->basketFilterCategoryId) {
            $basketsQuery->where('category_id', $this->basketFilterCategoryId);
        }
        if (trim($this->basketSearch) !== '') {
            $term = '%' . trim($this->basketSearch) . '%';
            $basketsQuery->where(function ($q) use ($term) {
                $q->where('name_ar', 'like', $term)->orWhere('name_en', 'like', $term);
            });
        }

        $basketsList = $basketsQuery->get()->filter(function (Item $b) use ($nisRate) {
            $priceNis = (float) $b->price_usd * $nisRate;
            return match ($this->basketFilterPrice) {
                'under_150' => $priceNis < 150,
                '150_250' => $priceNis >= 150 && $priceNis <= 250,
                'over_250' => $priceNis > 250,
                default => true,
            };
        })->values();

        $singleItemsQuery = Item::query()
            ->with('category')
            ->where('type', 'single_item')
            ->orderByDesc('id');

        if ($this->itemFilterCategoryId) {
            $singleItemsQuery->where('category_id', $this->itemFilterCategoryId);
        }
        if ($this->itemFilterStatus === 'available') {
            $singleItemsQuery->where('is_active', true);
        } elseif ($this->itemFilterStatus === 'hidden') {
            $singleItemsQuery->where('is_active', false);
        }
        if (trim($this->itemSearch) !== '') {
            $term = '%' . trim($this->itemSearch) . '%';
            $singleItemsQuery->where(function ($q) use ($term) {
                $q->where('name_ar', 'like', $term)
                  ->orWhere('name_en', 'like', $term)
                  ->orWhere('unit_size_ar', 'like', $term);
            });
        }

        $viewingOrder = $this->viewingOrderId
            ? Order::query()
                ->with(['governorate', 'city', 'pickupPoint', 'distributor', 'donor', 'beneficiary.governorate', 'batch', 'items', 'packaging', 'verification'])
                ->find($this->viewingOrderId)
            : null;

        return view('livewire.admin-dashboard', [
            'nisRate' => $nisRate,
            'categories' => Category::query()->orderBy('sort_order')->get(),
            'singleItemsList' => $singleItemsQuery->get(),
            'basketsList' => $basketsList,
            'presetItems' => Item::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'governorates' => Governorate::query()->with('cities')->orderBy('sort_order')->get(),
            'beneficiaries' => BeneficiaryPool::query()->with('governorate')->latest()->take(25)->get(),
            'recentOrders' => Order::query()->with(['governorate', 'distributor', 'verification', 'items'])->latest()->take(30)->get(),
            'viewingOrder' => $viewingOrder,
            'distributors' => User::query()->where('role', User::ROLE_DISTRIBUTOR)->get(),
            'smsTemplates' => SmsTemplate::all(),
            'contactMessages' => ContactMessage::query()->latest()->take(20)->get(),
            'backupsList' => $this->activeTab === 'backups' ? app(DatabaseBackupService::class)->listBackups() : [],
            'kpis' => [
                'paid_orders' => Order::query()->where('payment_status', 'paid')->count(),
                'revenue_nis' => round($revenueUsd * $nisRate, 2),
                'delivered_otp' => Order::query()->where('delivery_status', 'delivered_otp')->count(),
                'delivered_exception' => Order::query()->where('delivery_status', 'delivered_exception')->count(),
                'beneficiaries' => BeneficiaryPool::query()->where('is_verified', true)->where('is_active', true)->count(),
                'org_batches' => OrganizationBatch::query()->count(),
                'new_tickets' => ContactMessage::query()->where('status', 'new')->count(),
            ],
        ]);
    }
}
