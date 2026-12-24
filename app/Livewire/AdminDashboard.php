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
use App\Services\OrdersCounterService;
use App\Services\SmsService;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.dashboard')]
class AdminDashboard extends Component
{
    public string $activeTab = 'overview'; // overview | baskets | catalog | pricing | beneficiaries | orders | sms-settings | contacts
    public bool $showCounterGlobally = true;
    public ?string $notice = null;

    // Basket Builder (Create / Edit Basket & Select Components from Pre-entered Items)
    public ?int $editingBasketId = null;
    public string $basketNameAr = '';
    public string $basketNameEn = '';
    public string $basketShortDescAr = '';
    public ?int $basketCategoryId = null;
    public string $basketPriceUsd = '55.00';
    /** @var array<int, array{component_item_id: ?int, label_ar: string, label_en: string, quantity_label_ar: string, quantity_label_en: string}> */
    public array $basketComponentRows = [];
    public ?int $selectedPresetItemId = null;
    public string $presetQuantityLabelAr = '1 عبوة';
    public string $presetQuantityLabelEn = '1 pack';

    // New Item Form
    public string $newItemNameAr = '';
    public string $newItemNameEn = '';
    public ?int $newItemCategoryId = null;
    public string $newItemType = 'basket';
    public string $newItemPriceUsd = '45.00';

    // Inline Stock Edits: [stock_id => quantity]
    public array $stockEdits = [];

    // Inline Governorate Fee Edits: [gov_id => fee]
    public array $govFeeEdits = [];

    // New Beneficiary Pool Form
    public string $benName = '';
    public string $benPhone = '';
    public ?int $benGovernorateId = null;
    public int $benFamilySize = 5;
    public int $benCooldownDays = 14;

    // Order Assignment & Exception Reason
    public array $orderDistributor = [];
    public array $exceptionReasons = [];

    // SMS Template Edit
    public array $smsBodiesAr = [];
    public int $otpMaxAttempts = 5;
    public int $defaultCooldownDays = 14;

    public function mount(string $section = 'overview'): void
    {
        $allowed = ['overview', 'baskets', 'catalog', 'pricing', 'beneficiaries', 'orders', 'sms-settings', 'contacts'];
        $this->activeTab = in_array($section, $allowed, true) ? $section : 'overview';

        $this->showCounterGlobally = (bool) Setting::getValue('show_orders_counter_globally', true);
        $this->otpMaxAttempts = (int) Setting::getValue('otp_max_attempts', 5);
        $this->defaultCooldownDays = (int) Setting::getValue('blind_pool_default_cooldown_days', 14);
        $this->newItemCategoryId = Category::query()->orderBy('sort_order')->value('id');
        $this->basketCategoryId = $this->newItemCategoryId;
        $this->benGovernorateId = Governorate::query()->orderBy('sort_order')->value('id');

        foreach (Governorate::all() as $g) {
            $this->govFeeEdits[$g->id] = (string) $g->base_delivery_fee_usd;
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

        $this->basketComponentRows[] = [
            'component_item_id' => $preset->id,
            'label_ar' => $preset->name_ar,
            'label_en' => $preset->name_en,
            'quantity_label_ar' => trim($this->presetQuantityLabelAr) ?: '1 وحدة',
            'quantity_label_en' => trim($this->presetQuantityLabelEn) ?: '1 unit',
        ];

        $this->selectedPresetItemId = null;
        $this->presetQuantityLabelAr = '1 عبوة';
        $this->presetQuantityLabelEn = '1 pack';
    }

    public function removeBasketComponentRow(int $index): void
    {
        if (isset($this->basketComponentRows[$index])) {
            unset($this->basketComponentRows[$index]);
            $this->basketComponentRows = array_values($this->basketComponentRows);
        }
    }

    public function editBasket(int $basketId): void
    {
        $basket = Item::query()->with('basketItems')->findOrFail($basketId);
        $this->editingBasketId = $basket->id;
        $this->basketNameAr = $basket->name_ar;
        $this->basketNameEn = $basket->name_en;
        $this->basketShortDescAr = (string) ($basket->short_desc_ar ?? '');
        $this->basketCategoryId = $basket->category_id;
        $this->basketPriceUsd = (string) $basket->price_usd;
        $this->basketComponentRows = $basket->basketItems->map(fn (BasketItem $bi) => [
            'component_item_id' => $bi->component_item_id,
            'label_ar' => $bi->label_ar,
            'label_en' => $bi->label_en,
            'quantity_label_ar' => (string) ($bi->quantity_label_ar ?? '1 وحدة'),
            'quantity_label_en' => (string) ($bi->quantity_label_en ?? '1 unit'),
        ])->all();
        $this->notice = null;
    }

    public function resetBasketForm(): void
    {
        $this->editingBasketId = null;
        $this->basketNameAr = '';
        $this->basketNameEn = '';
        $this->basketShortDescAr = '';
        $this->basketPriceUsd = '55.00';
        $this->basketComponentRows = [];
    }

    public function saveBasket(): void
    {
        $this->validate([
            'basketNameAr' => 'required|string|max:160',
            'basketNameEn' => 'required|string|max:160',
            'basketCategoryId' => 'required|exists:categories,id',
            'basketPriceUsd' => 'required|numeric|min:1',
            'basketComponentRows' => 'required|array|min:1',
        ], [
            'basketComponentRows.required' => app()->getLocale() === 'ar'
                ? 'يرجى إضافة صنف واحد على الأقل داخل السلة.'
                : 'Please add at least one item inside the basket.',
        ]);

        if ($this->editingBasketId) {
            $basket = Item::query()->findOrFail($this->editingBasketId);
            $basket->update([
                'category_id' => $this->basketCategoryId,
                'name_ar' => $this->basketNameAr,
                'name_en' => $this->basketNameEn,
                'short_desc_ar' => $this->basketShortDescAr ?: $basket->short_desc_ar,
                'price_usd' => (float) $this->basketPriceUsd,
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
                'price_usd' => (float) $this->basketPriceUsd,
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
            BasketItem::create([
                'basket_id' => $basket->id,
                'component_item_id' => $row['component_item_id'] ?? null,
                'label_ar' => $row['label_ar'],
                'label_en' => $row['label_en'],
                'quantity_label_ar' => $row['quantity_label_ar'],
                'quantity_label_en' => $row['quantity_label_en'],
                'sort_order' => $idx + 1,
            ]);
        }

        $wasEdit = $this->editingBasketId !== null;
        $this->resetBasketForm();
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

    public function createItem(): void
    {
        $this->validate([
            'newItemNameAr' => 'required|string|max:160',
            'newItemNameEn' => 'required|string|max:160',
            'newItemCategoryId' => 'required|exists:categories,id',
            'newItemType' => 'required|in:basket,single_item,custom_basket',
            'newItemPriceUsd' => 'required|numeric|min:1',
        ]);

        $slug = Str::slug($this->newItemNameEn) . '-' . substr(bin2hex(random_bytes(2)), 0, 4);
        $item = Item::create([
            'category_id' => $this->newItemCategoryId,
            'slug' => $slug,
            'type' => $this->newItemType,
            'name_ar' => $this->newItemNameAr,
            'name_en' => $this->newItemNameEn,
            'price_usd' => (float) $this->newItemPriceUsd,
            'image_path' => 'images/fallback-basket.svg',
            'orders_count' => 0,
            'show_orders_count' => false, // New items start hidden until admin enables
            'is_active' => true,
        ]);

        foreach (Governorate::all() as $gov) {
            ItemGovernorateStock::create([
                'item_id' => $item->id,
                'governorate_id' => $gov->id,
                'stock_quantity' => 20,
                'low_stock_threshold' => 10,
                'availability_status' => 'available',
            ]);
        }

        $this->reset(['newItemNameAr', 'newItemNameEn']);
        $this->notice = app()->getLocale() === 'ar'
            ? "تمت إضافة الصنف الجديد ({$item->name_ar}) وتجهيز مخزون المحافظات الخمس."
            : "Created new item ({$item->name_en}) with stock across all 5 governorates.";
    }

    public function updateStock(int $stockId): void
    {
        $qty = max(0, (int) ($this->stockEdits[$stockId] ?? 0));
        $stock = ItemGovernorateStock::query()->findOrFail($stockId);
        $stock->stock_quantity = $qty;
        $stock->syncAvailabilityStatus();
        $stock->save();

        $this->notice = app()->getLocale() === 'ar'
            ? "تم تحديث المخزون وحالة التوفر ({$stock->availability_status})."
            : "Stock updated ({$stock->availability_status}).";
    }

    public function updateGovernorateFee(int $govId): void
    {
        $fee = max(0, (float) ($this->govFeeEdits[$govId] ?? 0));
        $gov = Governorate::query()->findOrFail($govId);
        $gov->update(['base_delivery_fee_usd' => $fee]);
        $this->notice = app()->getLocale() === 'ar'
            ? "تم تحديث رسوم التوصيل الأساسية لمحافظة {$gov->name_ar}."
            : "Updated base delivery fee for {$gov->name_en}.";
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

    public function render()
    {
        $stocks = ItemGovernorateStock::query()->with(['item', 'governorate'])->orderBy('item_id')->get();
        foreach ($stocks as $st) {
            if (!array_key_exists($st->id, $this->stockEdits)) {
                $this->stockEdits[$st->id] = $st->stock_quantity;
            }
        }

        return view('livewire.admin-dashboard', [
            'categories' => Category::query()->orderBy('sort_order')->get(),
            'items' => Item::query()->with(['category', 'basketItems'])->orderBy('sort_order')->get(),
            'basketsList' => Item::query()->with(['category', 'basketItems'])->whereIn('type', ['basket', 'custom_basket'])->orderBy('sort_order')->get(),
            'presetItems' => Item::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'stocks' => $stocks,
            'governorates' => Governorate::query()->with('cities')->orderBy('sort_order')->get(),
            'beneficiaries' => BeneficiaryPool::query()->with('governorate')->latest()->take(25)->get(),
            'recentOrders' => Order::query()->with(['governorate', 'distributor', 'verification'])->latest()->take(20)->get(),
            'distributors' => User::query()->where('role', User::ROLE_DISTRIBUTOR)->get(),
            'smsTemplates' => SmsTemplate::all(),
            'contactMessages' => ContactMessage::query()->latest()->take(20)->get(),
            'kpis' => [
                'paid_orders' => Order::query()->where('payment_status', 'paid')->count(),
                'revenue_usd' => (float) Order::query()->where('payment_status', 'paid')->sum('total_usd'),
                'delivered_otp' => Order::query()->where('delivery_status', 'delivered_otp')->count(),
                'delivered_exception' => Order::query()->where('delivery_status', 'delivered_exception')->count(),
                'beneficiaries' => BeneficiaryPool::query()->where('is_verified', true)->where('is_active', true)->count(),
                'org_batches' => OrganizationBatch::query()->count(),
                'new_tickets' => ContactMessage::query()->where('status', 'new')->count(),
            ],
        ]);
    }
}
