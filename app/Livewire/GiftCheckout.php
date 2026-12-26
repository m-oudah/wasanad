<?php

namespace App\Livewire;

use App\Models\City;
use App\Models\Governorate;
use App\Models\Item;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderPackaging;
use App\Models\PackagingType;
use App\Models\PickupPoint;
use App\Services\BlindOtpService;
use App\Services\BlindPoolService;
use App\Services\CurrencyService;
use App\Services\DeliveryPricingService;
use App\Services\OrdersCounterService;
use App\Services\SmsService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class GiftCheckout extends Component
{
    // 1: Customize Basket Items, 2: Recipient, 3: Delivery Address, 4: Packaging, 5: Payment & Confirm
    public int $currentStep = 1;

    public ?int $itemId = null;
    public int $quantity = 1; // Number of baskets
    public ?int $governorateId = null;
    public ?int $cityId = null;
    public ?int $pickupPointId = null;

    // Step 1: Customizable Basket Elements
    /** @var array<int, array{id: string, label_ar: string, label_en: string, unit_label_ar: string, unit_label_en: string, qty: int, unit_price_usd: float}> */
    public array $customComponents = [];
    public ?int $extraAddonItemId = null;

    // Step 2: Recipient
    public string $fulfillmentMode = 'specific_recipient'; // specific_recipient | blind_pool
    public string $recipientName = '';
    public string $recipientPhone = '';

    // Step 3: Delivery Address
    public string $recipientAddress = '';

    // Step 4: Packaging & Gift Card
    public ?int $packagingTypeId = null;
    public string $giftMessage = '';
    public bool $hideSender = false;

    // Step 5: Donor Info & Payment (stripe | jawwal_pay)
    public string $donorName = '';
    public string $donorEmail = '';
    public string $currency = 'ILS';
    public string $paymentGateway = 'stripe';

    // Stripe Card Fields (Simulated / Gateway Ready)
    public string $cardHolderName = '';
    public string $cardNumber = '';
    public string $cardExpiry = '';
    public string $cardCvc = '';

    // Jawwal Pay Wallet & OTP Simulation (Inside Palestine)
    public string $jawwalPayPhone = '';
    public bool $jawwalPayOtpSent = false;
    public string $jawwalPayOtp = '';
    public ?string $jawwalPayDemoCode = null;

    public ?Order $completedOrder = null;
    public ?string $errorMessage = null;

    public function mount(): void
    {
        $this->currency = session('currency', 'ILS');

        if (request('mode') === 'blind_pool') {
            $this->fulfillmentMode = 'blind_pool';
        }

        if ($slug = request('item')) {
            $item = Item::query()->where('slug', $slug)->where('is_active', true)->first();
            $this->itemId = $item?->id;
        }
        if (!$this->itemId) {
            $this->itemId = Item::query()->where('is_active', true)->orderBy('sort_order')->value('id');
        }

        $this->governorateId = request('governorate')
            ? (int) request('governorate')
            : Governorate::query()->where('is_active', true)->orderBy('sort_order')->value('id');

        $this->cityId = $this->governorateId
            ? City::query()->where('governorate_id', $this->governorateId)->where('is_active', true)->value('id')
            : null;

        $this->packagingTypeId = PackagingType::query()
            ->where('is_active', true)
            ->orderByDesc('is_default')
            ->value('id');

        if (auth()->check()) {
            $this->donorName = auth()->user()->name;
            $this->donorEmail = auth()->user()->email;
        }

        $this->loadDefaultComponentsForItem();
    }

    public function loadDefaultComponentsForItem(): void
    {
        $item = Item::query()->with('basketItems')->find($this->itemId);
        if (!$item) {
            $this->customComponents = [];
            return;
        }

        $baseUsd = $item->effectivePriceUsd($this->governorateId);
        $components = $item->basketItems;

        if ($components->isEmpty()) {
            $this->customComponents = [
                [
                    'id' => 'base-' . $item->id,
                    'label_ar' => $item->name_ar,
                    'label_en' => $item->name_en,
                    'unit_label_ar' => 'وحدة',
                    'unit_label_en' => 'Unit',
                    'qty' => 1,
                    'unit_price_usd' => round($baseUsd, 2),
                ],
            ];
            return;
        }

        $count = $components->count();
        $perItemUsd = round($baseUsd / $count, 2);
        $runningSum = 0.0;
        $list = [];

        foreach ($components as $idx => $comp) {
            // Adjust last item slightly so initial total matches exact basket price
            $unitUsd = ($idx === $count - 1)
                ? round($baseUsd - $runningSum, 2)
                : $perItemUsd;
            $runningSum += $unitUsd;

            $list[] = [
                'id' => 'comp-' . $comp->id,
                'label_ar' => $comp->label_ar,
                'label_en' => $comp->label_en,
                'unit_label_ar' => $comp->quantity_label_ar ?? '1 وحدة',
                'unit_label_en' => $comp->quantity_label_en ?? '1 unit',
                'qty' => 1,
                'unit_price_usd' => max(0.5, $unitUsd),
            ];
        }

        $this->customComponents = $list;
    }

    public function incrementComponent(int $index): void
    {
        if (isset($this->customComponents[$index]) && $this->customComponents[$index]['qty'] < 20) {
            $this->customComponents[$index]['qty']++;
        }
    }

    public function decrementComponent(int $index): void
    {
        if (isset($this->customComponents[$index])) {
            if ($this->customComponents[$index]['qty'] > 1) {
                $this->customComponents[$index]['qty']--;
            } else {
                $this->removeComponent($index);
            }
        }
    }

    public function removeComponent(int $index): void
    {
        if (isset($this->customComponents[$index])) {
            unset($this->customComponents[$index]);
            $this->customComponents = array_values($this->customComponents);
        }
    }

    public function addExtraComponent(): void
    {
        if (!$this->extraAddonItemId) {
            return;
        }

        $addon = Item::query()->find($this->extraAddonItemId);
        if (!$addon) {
            return;
        }

        $key = 'addon-' . $addon->id;
        foreach ($this->customComponents as $idx => $comp) {
            if ($comp['id'] === $key) {
                $this->customComponents[$idx]['qty']++;
                $this->extraAddonItemId = null;
                return;
            }
        }

        $this->customComponents[] = [
            'id' => $key,
            'label_ar' => $addon->name_ar,
            'label_en' => $addon->name_en,
            'unit_label_ar' => 'إضافة مخصصة',
            'unit_label_en' => 'Custom Add-on',
            'qty' => 1,
            'unit_price_usd' => (float) $addon->price_usd,
        ];

        $this->extraAddonItemId = null;
    }

    public function resetComponents(): void
    {
        $this->loadDefaultComponentsForItem();
        $this->errorMessage = null;
    }

    public function customBasketUnitUsd(): float
    {
        $sum = 0.0;
        foreach ($this->customComponents as $comp) {
            $sum += ((float) $comp['unit_price_usd']) * max(1, (int) $comp['qty']);
        }

        return round($sum, 2);
    }

    public function updatedGovernorateId(): void
    {
        $this->cityId = $this->governorateId
            ? City::query()->where('governorate_id', $this->governorateId)->where('is_active', true)->value('id')
            : null;
        $this->pickupPointId = null;
        $this->errorMessage = null;
    }

    public function updatedCityId(): void
    {
        $this->pickupPointId = null;
    }

    public function incrementQty(): void
    {
        if ($this->quantity < 50) {
            $this->quantity++;
        }
    }

    public function decrementQty(): void
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function nextStep(): void
    {
        $this->errorMessage = null;

        if ($this->currentStep === 1) {
            if (empty($this->customComponents)) {
                $this->errorMessage = app()->getLocale() === 'ar'
                    ? 'يجب أن تحتوي السلة على صنف واحد على الأقل. يمكنك استعادة المكونات أو إضافة صنف.'
                    : 'Your basket must contain at least one item. Restore defaults or add an item.';
                return;
            }
            $this->currentStep = 2;
            return;
        }

        if ($this->currentStep === 2) {
            $this->validateStepTwo();
            if ($this->getErrorBag()->isNotEmpty()) {
                return;
            }

            // When "I don't know a specific family" (blind_pool) is selected,
            // skip Step 3 (Delivery Address) — platform administration handles family & address assignment.
            if ($this->fulfillmentMode === 'blind_pool') {
                $this->ensureBlindPoolGovernorate();
                $this->currentStep = 4;
                return;
            }

            $this->currentStep = 3;
            return;
        }

        if ($this->currentStep === 3) {
            if (!$this->validateStepThree()) {
                return;
            }
            $this->currentStep = 4;
            return;
        }

        if ($this->currentStep === 4) {
            $this->validate([
                'packagingTypeId' => 'required|exists:packaging_types,id',
                'giftMessage' => 'nullable|string|max:400',
            ]);
            $this->currentStep = 5;
        }
    }

    public function previousStep(): void
    {
        $this->errorMessage = null;
        if ($this->currentStep === 4 && $this->fulfillmentMode === 'blind_pool') {
            $this->currentStep = 2;
            return;
        }
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function goToStep(int $step): void
    {
        if ($step === 3 && $this->fulfillmentMode === 'blind_pool') {
            return;
        }
        if ($step >= 1 && $step < $this->currentStep) {
            $this->errorMessage = null;
            $this->currentStep = $step;
        }
    }

    protected function ensureBlindPoolGovernorate(): void
    {
        $item = Item::query()->with('governorateStocks')->find($this->itemId);
        if ($item) {
            $currentStock = $this->governorateId ? $item->stockForGovernorate($this->governorateId) : null;
            if (!$currentStock || $currentStock->stock_quantity < $this->quantity) {
                $availableStock = $item->governorateStocks->first(fn ($s) => $s->stock_quantity >= $this->quantity);
                if ($availableStock) {
                    $this->governorateId = $availableStock->governorate_id;
                }
            }
        }
        $this->cityId = null;
        $this->pickupPointId = null;
        $this->recipientAddress = '';
    }

    protected function validateStepTwo(): void
    {
        $rules = [
            'itemId' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1|max:50',
            'fulfillmentMode' => 'required|in:specific_recipient,blind_pool',
        ];

        if ($this->fulfillmentMode === 'specific_recipient') {
            $this->recipientPhone = substr(preg_replace('/\D+/', '', $this->recipientPhone), 0, 10);
            $rules['recipientName'] = 'required|string|max:120';
            $rules['recipientPhone'] = 'required|digits:10';
        }

        $this->validate($rules, [
            'recipientPhone.required' => app()->getLocale() === 'ar'
                ? 'يرجى إدخال رقم جوال المستفيد.'
                : 'Please enter the recipient mobile number.',
            'recipientPhone.digits' => app()->getLocale() === 'ar'
                ? 'رقم الجوال يجب أن يتكون من أرقام فقط وبحد أقصى 10 أرقام (مثل 0599123456).'
                : 'Mobile number must contain digits only and be exactly 10 digits (e.g. 0599123456).',
        ]);

        if ($this->fulfillmentMode === 'specific_recipient') {
            if (!SmsService::normalizePalestinianPhone($this->recipientPhone)) {
                $this->addError('recipientPhone', app()->getLocale() === 'ar'
                    ? 'يرجى إدخال رقم جوال فلسطيني صحيح مكون من 10 أرقام (مثل 0599123456 أو 0569123456).'
                    : 'Please enter a valid 10-digit Palestinian mobile number (e.g. 0599123456).');
            }
        }
    }

    protected function validateStepThree(): bool
    {
        if ($this->fulfillmentMode === 'blind_pool') {
            $this->ensureBlindPoolGovernorate();
            return true;
        }

        $rules = [
            'governorateId' => 'required|exists:governorates,id',
            'cityId' => 'nullable|exists:cities,id',
            'pickupPointId' => 'nullable|exists:pickup_points,id',
        ];

        if ($this->fulfillmentMode === 'specific_recipient' && !$this->pickupPointId) {
            $rules['recipientAddress'] = 'required|string|max:250';
        }

        $this->validate($rules);

        $item = Item::query()->with('governorateStocks')->findOrFail($this->itemId);
        $stock = $item->stockForGovernorate($this->governorateId);
        if (!$stock || $stock->stock_quantity < $this->quantity) {
            $this->errorMessage = app()->getLocale() === 'ar'
                ? 'الكمية المطلوبة غير متوفرة حالياً في هذه المحافظة. يمكنك اختيار محافظة أخرى أو تقليل الكمية.'
                : 'Requested quantity is currently unavailable in this governorate.';
            return false;
        }

        return true;
    }

    public function fillTestStripeCard(): void
    {
        $this->cardHolderName = $this->donorName ?: 'Hadeyati Donor';
        $this->cardNumber = '4242 4242 4242 4242';
        $this->cardExpiry = '12/29';
        $this->cardCvc = '424';
        $this->resetErrorBag(['cardHolderName', 'cardNumber', 'cardExpiry', 'cardCvc']);
    }

    public function sendJawwalPayOtp(): void
    {
        $this->resetErrorBag(['jawwalPayPhone', 'jawwalPayOtp']);
        if (!SmsService::normalizePalestinianPhone($this->jawwalPayPhone)) {
            $this->addError('jawwalPayPhone', app()->getLocale() === 'ar'
                ? 'يرجى إدخال رقم محفظة جوال بي فلسطيني صحيح (مثل 0599123456).'
                : 'Please enter a valid Palestinian Jawwal Pay mobile number (e.g. 0599123456).');
            return;
        }

        $this->jawwalPayDemoCode = (string) random_int(100000, 999999);
        $this->jawwalPayOtpSent = true;
        $this->jawwalPayOtp = '';
    }

    public function submitOrder(
        CurrencyService $currencyService,
        DeliveryPricingService $deliveryPricingService,
        BlindPoolService $blindPoolService,
        OrdersCounterService $ordersCounterService,
        BlindOtpService $blindOtpService
    ): void {
        $this->errorMessage = null;

        if (empty($this->customComponents)) {
            $this->currentStep = 1;
            $this->errorMessage = app()->getLocale() === 'ar'
                ? 'يجب أن تحتوي السلة على صنف واحد على الأقل.'
                : 'Your basket must contain at least one item.';
            return;
        }

        $this->validateStepTwo();
        if ($this->getErrorBag()->isNotEmpty()) {
            $this->currentStep = 2;
            return;
        }
        if (!$this->validateStepThree()) {
            $this->currentStep = 3;
            return;
        }

        $rules = [
            'packagingTypeId' => 'required|exists:packaging_types,id',
            'donorName' => 'required|string|max:120',
            'donorEmail' => 'required|email|max:150',
            'currency' => 'required|in:USD,EUR,JOD,ILS',
            'paymentGateway' => 'required|in:stripe,jawwal_pay',
        ];

        if ($this->paymentGateway === 'stripe') {
            $rules['cardNumber'] = 'required|string|min:12|max:23';
            $rules['cardExpiry'] = ['required', 'regex:/^(0[1-9]|1[0-2])\s*\/\s*\d{2,4}$/'];
            $rules['cardCvc'] = 'required|digits_between:3,4';
        } elseif ($this->paymentGateway === 'jawwal_pay') {
            $rules['jawwalPayPhone'] = 'required|string|max:32';
        }

        $this->validate($rules, [
            'cardNumber.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال رقم البطاقة البنكية.' : 'Please enter your card number.',
            'cardExpiry.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال تاريخ انتهاء البطاقة (MM/YY).' : 'Please enter card expiry (MM/YY).',
            'cardExpiry.regex' => app()->getLocale() === 'ar' ? 'صيغة تاريخ الانتهاء يجب أن تكون MM/YY.' : 'Expiry must be in MM/YY format.',
            'cardCvc.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال رمز الأمان CVC.' : 'Please enter the CVC code.',
        ]);

        if ($this->paymentGateway === 'stripe') {
            $digits = preg_replace('/\D+/', '', $this->cardNumber);
            if (strlen($digits) < 13 || strlen($digits) > 19) {
                $this->addError('cardNumber', app()->getLocale() === 'ar'
                    ? 'رقم البطاقة البنكية غير صحيح (يجب أن يتكون من 16 رقماً).'
                    : 'Invalid card number (must be 16 digits).');
                return;
            }
        }

        if ($this->paymentGateway === 'jawwal_pay') {
            if (!SmsService::normalizePalestinianPhone($this->jawwalPayPhone)) {
                $this->addError('jawwalPayPhone', app()->getLocale() === 'ar'
                    ? 'يرجى إدخال رقم محفظة جوال بي صحيح (059xxxxxxx أو +97059xxxxxxx).'
                    : 'Please enter a valid Jawwal Pay mobile number.');
                return;
            }
            if ($this->jawwalPayOtpSent && trim($this->jawwalPayOtp) !== (string) $this->jawwalPayDemoCode) {
                $this->addError('jawwalPayOtp', app()->getLocale() === 'ar'
                    ? 'رمز التحقق غير مطابق للرمز المرسل إلى محفظة جوال بي.'
                    : 'OTP code does not match the code sent to your Jawwal Pay wallet.');
                return;
            }
        }

        $normalizedPhone = $this->fulfillmentMode === 'specific_recipient'
            ? SmsService::normalizePalestinianPhone($this->recipientPhone)
            : null;

        $item = Item::query()->with('governorateStocks')->findOrFail($this->itemId);
        $packaging = PackagingType::query()->findOrFail($this->packagingTypeId);
        $unitPriceUsd = $this->customBasketUnitUsd();
        $subtotalUsd = round($unitPriceUsd * $this->quantity, 2);
        $packagingFeeUsd = (float) $packaging->price_usd;
        $deliveryFeeUsd = $deliveryPricingService->resolveDeliveryFeeUsd(
            $this->governorateId,
            $this->cityId,
            $this->pickupPointId
        );
        $totalUsd = round($subtotalUsd + $packagingFeeUsd + $deliveryFeeUsd, 2);

        $rate = $currencyService->getRate($this->currency);
        $totalCharged = round($totalUsd * (float) $rate->rate_from_usd, 2);

        try {
            $order = DB::transaction(function () use (
                $item,
                $packaging,
                $unitPriceUsd,
                $subtotalUsd,
                $packagingFeeUsd,
                $deliveryFeeUsd,
                $totalUsd,
                $rate,
                $totalCharged,
                $normalizedPhone,
                $blindPoolService
            ) {
                $beneficiaryId = null;
                if ($this->fulfillmentMode === 'blind_pool') {
                    $beneficiary = $blindPoolService->assignFamily($this->governorateId, $this->cityId);
                    if (!$beneficiary) {
                        throw new \RuntimeException(app()->getLocale() === 'ar'
                            ? 'لا توجد أسرة مؤهلة خارج فترة التبريد في هذه المحافظة حالياً.'
                            : 'No eligible verified family outside cooldown in this governorate right now.');
                    }
                    $beneficiaryId = $beneficiary->id;
                }

                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'donor_id' => auth()->id(),
                    'order_type' => 'individual',
                    'fulfillment_mode' => $this->fulfillmentMode,
                    'beneficiary_pool_id' => $beneficiaryId,
                    'governorate_id' => $this->governorateId,
                    'city_id' => $this->cityId,
                    'pickup_point_id' => $this->pickupPointId,
                    'recipient_name_encrypted' => $this->fulfillmentMode === 'specific_recipient' ? $this->recipientName : null,
                    'recipient_phone_encrypted' => $this->fulfillmentMode === 'specific_recipient' ? $normalizedPhone : null,
                    'recipient_address_encrypted' => $this->fulfillmentMode === 'specific_recipient' ? $this->recipientAddress : null,
                    'donor_name' => $this->donorName,
                    'donor_email' => $this->donorEmail,
                    'hide_sender' => $this->hideSender,
                    'gift_message' => $this->giftMessage ?: null,
                    'currency' => $rate->code,
                    'fx_rate_snapshot' => $rate->rate_from_usd,
                    'subtotal_usd' => $subtotalUsd,
                    'packaging_fee_usd' => $packagingFeeUsd,
                    'delivery_fee_usd' => $deliveryFeeUsd,
                    'total_usd' => $totalUsd,
                    'total_charged' => $totalCharged,
                    'payment_gateway' => $this->paymentGateway,
                    'payment_status' => 'pending',
                    'delivery_status' => 'pending',
                ]);

                OrderItem::create([
                    'order_id' => $order->id,
                    'item_id' => $item->id,
                    'item_name_ar_snapshot' => $item->name_ar,
                    'item_name_en_snapshot' => $item->name_en,
                    'unit_price_usd_snapshot' => $unitPriceUsd,
                    'quantity' => $this->quantity,
                    'line_total_usd_snapshot' => $subtotalUsd,
                    'custom_components_json' => $this->customComponents,
                ]);

                OrderPackaging::create([
                    'order_id' => $order->id,
                    'packaging_type_id' => $packaging->id,
                    'packaging_name_ar_snapshot' => $packaging->name_ar,
                    'packaging_name_en_snapshot' => $packaging->name_en,
                    'price_usd_snapshot' => $packagingFeeUsd,
                    'gift_card_message' => $this->giftMessage ?: null,
                    'hide_sender' => $this->hideSender,
                ]);

                return $order;
            });
        } catch (\RuntimeException $e) {
            $this->errorMessage = $e->getMessage();
            return;
        }

        $prefix = $this->paymentGateway === 'jawwal_pay' ? 'JPAY' : 'STRIPE';
        $paymentRef = $prefix . '-' . strtoupper(substr(bin2hex(random_bytes(5)), 0, 10));
        $paidOrder = $ordersCounterService->markOrderPaidAndIncrementCounters($order, $this->paymentGateway, $paymentRef);
        $blindOtpService->issueOtp($paidOrder);

        $this->completedOrder = $paidOrder->fresh(['items', 'packaging', 'governorate', 'city', 'pickupPoint', 'beneficiary']);
    }

    public function render(CurrencyService $currencyService, DeliveryPricingService $deliveryPricingService)
    {
        $items = Item::query()->with('governorateStocks')->where('is_active', true)->orderBy('sort_order')->get();
        $selectedItem = $items->firstWhere('id', $this->itemId) ?? $items->first();
        $addonItems = $items->where('type', 'single_item')->values();
        $governorates = Governorate::query()->where('is_active', true)->orderBy('sort_order')->get();
        $cities = $this->governorateId
            ? City::query()->where('governorate_id', $this->governorateId)->where('is_active', true)->get()
            : collect();
        $pickupPoints = $this->cityId
            ? PickupPoint::query()->where('city_id', $this->cityId)->where('is_active', true)->get()
            : collect();
        $packagingTypes = PackagingType::query()->where('is_active', true)->orderBy('sort_order')->get();

        $selectedPackaging = $packagingTypes->firstWhere('id', $this->packagingTypeId);

        $customUnitUsd = $this->customBasketUnitUsd();
        $subtotalUsd = round($customUnitUsd * max(1, $this->quantity), 2);
        $packagingFeeUsd = $selectedPackaging ? (float) $selectedPackaging->price_usd : 0.0;
        $deliveryFeeUsd = $this->governorateId
            ? $deliveryPricingService->resolveDeliveryFeeUsd($this->governorateId, $this->cityId, $this->pickupPointId)
            : 0.0;
        $totalUsd = round($subtotalUsd + $packagingFeeUsd + $deliveryFeeUsd, 2);

        return view('livewire.gift-checkout', [
            'items' => $items,
            'selectedItem' => $selectedItem,
            'addonItems' => $addonItems,
            'governorates' => $governorates,
            'cities' => $cities,
            'pickupPoints' => $pickupPoints,
            'packagingTypes' => $packagingTypes,
            'customUnitUsd' => $customUnitUsd,
            'subtotalUsd' => $subtotalUsd,
            'packagingFeeUsd' => $packagingFeeUsd,
            'deliveryFeeUsd' => $deliveryFeeUsd,
            'totalUsd' => $totalUsd,
            'currencyService' => $currencyService,
        ]);
    }
}
