<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    @if($completedOrder)
        @php
            $isAr = app()->getLocale() === 'ar';
            $fx = (float) ($completedOrder->fx_rate_snapshot ?: 1);
            $fmtOrder = fn ($usd) => number_format(round((float) $usd * $fx, 2), 2) . ' ' . $completedOrder->currency;
            $invoiceViewUrl = \Illuminate\Support\Facades\URL::signedRoute('orders.invoice', ['orderNumber' => $completedOrder->order_number]);
            $invoiceDownloadUrl = \Illuminate\Support\Facades\URL::signedRoute('orders.invoice.download', ['orderNumber' => $completedOrder->order_number]);
        @endphp
        <!-- Comprehensive Dignified Order Confirmation & Downloadable Invoice -->
        <div class="max-w-4xl mx-auto bg-white rounded-3xl border-2 border-sanad-primary/30 p-6 sm:p-8 shadow-xl shadow-sanad-primary/10 space-y-6 relative overflow-hidden">
            <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-sanad-primary via-sanad-emerald to-sanad-gold"></div>

            <!-- Success Banner -->
            <div class="text-center space-y-2 pt-2">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-sanad-primary to-sanad-gold text-white flex items-center justify-center text-3xl font-black shadow-lg">✓</div>
                <h1 class="text-2xl sm:text-3xl font-black text-sanad-primary">
                    {{ $isAr ? 'تقبّل الله عطاءكم — تم تأكيد الدفع والإهداء' : 'Thank You — Payment & Dignified Gift Confirmed' }}
                </h1>
                <p class="text-sm text-slate-600 font-medium">
                    {{ $isAr
                        ? 'تم تثبيت السعر وإصدار رمز التحقق الأعمى (Blind OTP) وإرساله بسرية للمستفيد. فيما يلي كامل تفاصيل الشراء والفاتورة:'
                        : 'Price snapshot locked and private Blind OTP dispatched securely to the recipient. Full purchase details & invoice below:' }}
                </p>
            </div>

            <!-- Two-Column Details: Purchase Info + Gifted Person Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Purchase & Payment Details -->
                <div class="bg-sanad-surface rounded-2xl p-5 border border-sanad-border space-y-2.5 text-sm">
                    <h2 class="font-black text-sanad-primary text-sm border-b border-sanad-border pb-2 mb-3">
                        {{ $isAr ? 'تفاصيل عملية الشراء والدفع' : 'Purchase & Payment Details' }}
                    </h2>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">{{ $isAr ? 'رقم الطلب' : 'Order Number' }}</span>
                        <span class="font-extrabold text-sanad-primary ltr-num">{{ $completedOrder->order_number }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">{{ $isAr ? 'المرجع المالي' : 'Payment Ref' }}</span>
                        <span class="font-bold text-slate-700 ltr-num">{{ $completedOrder->payment_reference }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">{{ $isAr ? 'طريقة الدفع' : 'Payment Method' }}</span>
                        <span class="font-bold text-sanad-slate">
                            {{ $completedOrder->payment_gateway === 'jawwal_pay'
                                ? ($isAr ? 'جوال بي (Jawwal Pay)' : 'Jawwal Pay')
                                : ($isAr ? 'البطاقة البنكية (Stripe)' : 'Bank Card (Stripe)') }}
                        </span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">{{ $isAr ? 'التاريخ والوقت' : 'Date & Time' }}</span>
                        <span class="font-semibold text-slate-700 ltr-num">{{ ($completedOrder->paid_at ?? $completedOrder->created_at)?->format('Y-m-d H:i') }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">{{ $isAr ? 'المانح' : 'Donor' }}</span>
                        <span class="font-bold">{{ $completedOrder->donor_name }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">{{ $isAr ? 'البريد الإلكتروني' : 'Email' }}</span>
                        <span class="font-semibold text-slate-600 ltr-num">{{ $completedOrder->donor_email }}</span>
                    </div>
                </div>

                <!-- Recipient (Gifted Person) Details -->
                <div class="bg-sanad-surface rounded-2xl p-5 border border-sanad-border space-y-2.5 text-sm">
                    <h2 class="font-black text-sanad-primary text-sm border-b border-sanad-border pb-2 mb-3">
                        {{ $isAr ? 'بيانات الشخص المُهدى إليه' : 'Gifted Person (Recipient) Details' }}
                    </h2>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">{{ $isAr ? 'نمط الإهداء' : 'Mode' }}</span>
                        <span class="font-bold text-sanad-goldDark">
                            {{ $completedOrder->isBlindPool() ? ($isAr ? 'لا أعرف عائلة معينة (Blind Pool)' : 'Blind Pool') : ($isAr ? 'مستفيد محدد' : 'Specific Recipient') }}
                        </span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">{{ $isAr ? 'المستفيد' : 'Recipient' }}</span>
                        <span class="font-bold text-sanad-primary">{{ $completedOrder->donorSafeRecipientLabel() }}</span>
                    </div>
                    @if(!$completedOrder->isBlindPool())
                        <div class="flex justify-between gap-2">
                            <span class="text-slate-500">{{ $isAr ? 'رقم الجوال' : 'Phone' }}</span>
                            <span class="font-bold text-slate-700 ltr-num">{{ $completedOrder->recipient_phone_encrypted }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">{{ $isAr ? 'المحافظة' : 'Governorate' }}</span>
                        <span class="font-bold">{{ $completedOrder->governorate?->localized('name') }}</span>
                    </div>
                    @if($completedOrder->city)
                        <div class="flex justify-between gap-2">
                            <span class="text-slate-500">{{ $isAr ? 'المدينة / الحي' : 'City' }}</span>
                            <span class="font-semibold">{{ $completedOrder->city->localized('name') }}</span>
                        </div>
                    @endif
                    @if($completedOrder->pickupPoint)
                        <div class="flex justify-between gap-2">
                            <span class="text-slate-500">{{ $isAr ? 'نقطة الاستلام' : 'Pickup Hub' }}</span>
                            <span class="font-bold text-sanad-primary">{{ $completedOrder->pickupPoint->localized('name') }}</span>
                        </div>
                    @elseif(!$completedOrder->isBlindPool() && $completedOrder->recipient_address_encrypted)
                        <div class="flex justify-between gap-2">
                            <span class="text-slate-500">{{ $isAr ? 'العنوان' : 'Address' }}</span>
                            <span class="font-semibold text-end">{{ $completedOrder->recipient_address_encrypted }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">{{ $isAr ? 'إخفاء اسم المرسل' : 'Hide Sender' }}</span>
                        <span class="font-bold">{{ $completedOrder->hide_sender ? ($isAr ? 'نعم (إهداء خفي)' : 'Yes (Discreet)') : $completedOrder->donor_name }}</span>
                    </div>
                </div>
            </div>

            <!-- Purchased Items & Cost Breakdown Table -->
            <div class="rounded-2xl border border-sanad-border overflow-hidden">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-primaryLight text-sanad-primaryDark text-xs">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'تفاصيل الأصناف والخدمات' : 'Purchased Items & Services' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الكمية' : 'Qty' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'سعر الوحدة' : 'Unit' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'الإجمالي' : 'Subtotal' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border bg-white">
                        @foreach($completedOrder->items as $ordItem)
                            <tr>
                                <td class="px-4 py-3 font-bold text-sanad-primary">{{ $ordItem->localizedSnapshotName() }}</td>
                                <td class="px-4 py-3 text-center font-bold ltr-num">{{ $ordItem->quantity }}</td>
                                <td class="px-4 py-3 text-end ltr-num">{{ $fmtOrder($ordItem->unit_price_usd_snapshot) }}</td>
                                <td class="px-4 py-3 text-end font-extrabold ltr-num">{{ $fmtOrder($ordItem->line_total_usd_snapshot) }}</td>
                            </tr>
                        @endforeach
                        @if($completedOrder->packaging)
                            <tr>
                                <td class="px-4 py-3 font-semibold text-slate-700">
                                    {{ $isAr ? 'التغليف وبطاقة الإهداء: ' : 'Packaging & Card: ' }}
                                    {{ $isAr ? $completedOrder->packaging->packaging_name_ar_snapshot : $completedOrder->packaging->packaging_name_en_snapshot }}
                                </td>
                                <td class="px-4 py-3 text-center ltr-num">1</td>
                                <td class="px-4 py-3 text-end ltr-num">{{ $fmtOrder($completedOrder->packaging->price_usd_snapshot) }}</td>
                                <td class="px-4 py-3 text-end font-bold ltr-num">{{ $fmtOrder($completedOrder->packaging->price_usd_snapshot) }}</td>
                            </tr>
                        @endif
                        <tr>
                            <td class="px-4 py-3 font-semibold text-slate-700">{{ $isAr ? 'رسوم التوصيل' : 'Delivery Fee' }}</td>
                            <td class="px-4 py-3 text-center">—</td>
                            <td class="px-4 py-3 text-end">—</td>
                            <td class="px-4 py-3 text-end font-bold ltr-num">{{ $fmtOrder($completedOrder->delivery_fee_usd) }}</td>
                        </tr>
                    </tbody>
                    <tfoot class="bg-sanad-goldLight/80 border-t border-sanad-gold/40">
                        <tr>
                            <td colspan="3" class="px-4 py-3.5 font-black text-sanad-primary text-base">
                                {{ $isAr ? 'الإجمالي المدفوع (مثبّت)' : 'Total Paid (Locked Snapshot)' }}
                            </td>
                            <td class="px-4 py-3.5 text-end font-black text-sanad-primary text-lg ltr-num">
                                {{ number_format((float) $completedOrder->total_charged, 2) }} {{ $completedOrder->currency }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @if($completedOrder->gift_message)
                <div class="rounded-2xl bg-sanad-goldLight/60 border border-sanad-gold/40 p-4 text-xs sm:text-sm">
                    <span class="font-extrabold text-sanad-goldDark">{{ $isAr ? 'رسالة بطاقة الإهداء:' : 'Gift Card Message:' }}</span>
                    <span class="text-slate-700 ms-1">{{ $completedOrder->gift_message }}</span>
                </div>
            @endif

            <!-- Invoice Download, Print & Navigation Actions -->
            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                <a href="{{ $invoiceDownloadUrl }}"
                   class="btn-shimmer px-6 py-3 rounded-2xl bg-sanad-gold text-white text-sm font-extrabold hover:bg-sanad-goldDark transition shadow-md">
                    ⬇ {{ $isAr ? 'تحميل وصل الفاتورة وتفاصيل الشراء' : 'Download Invoice Receipt' }}
                </a>
                <a href="{{ $invoiceViewUrl }}" target="_blank"
                   class="px-6 py-3 rounded-2xl bg-sanad-primary text-white text-sm font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                    🖨 {{ $isAr ? 'عرض / طباعة الفاتورة (PDF)' : 'View / Print Invoice (PDF)' }}
                </a>
                <a href="{{ route('home') }}"
                   class="px-6 py-3 rounded-2xl border border-sanad-border bg-sanad-surface text-sanad-slate text-sm font-extrabold hover:border-sanad-primary transition">
                    {{ $isAr ? 'العودة للرئيسية' : 'Back to Home' }}
                </a>
            </div>
        </div>
    @else
        <!-- Stepper Header Banner -->
        <div class="mb-8 p-6 rounded-3xl bg-gradient-to-r from-sanad-primary via-sanad-primaryDark to-sanad-emerald text-white shadow-lg shadow-sanad-primary/15">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-black">
                        {{ app()->getLocale() === 'ar' ? 'إتمام الإهداء الكريم' : 'Complete Your Dignified Gift' }}
                    </h1>
                    <p class="text-sm text-white/85 mt-1 font-medium">
                        {{ app()->getLocale() === 'ar'
                            ? '5 خطوات مرنة: خصّص أصناف السلة وأكمل الإهداء بأمان وخصوصية.'
                            : '5 flexible steps: customize basket items and complete your gift safely.' }}
                    </p>
                </div>
                <a href="{{ route('gifts.index') }}" class="text-xs font-bold px-4 py-2 rounded-xl bg-white/15 hover:bg-white/25 border border-white/25 transition">
                    {{ app()->getLocale() === 'ar' ? 'تغيير الصنف' : 'Change Item' }}
                </a>
            </div>

            <!-- Dynamic Step Progress Indicator (4 steps for Blind Pool, 5 steps for Specific Recipient) -->
            @php
                $isBlindPool = $fulfillmentMode === 'blind_pool';
                $totalDisplaySteps = $isBlindPool ? 4 : 5;
                $steps = $isBlindPool
                    ? [
                        ['internal' => 1, 'display' => 1, 'label' => app()->getLocale() === 'ar' ? 'تخصيص السلة' : 'Customize Basket'],
                        ['internal' => 2, 'display' => 2, 'label' => app()->getLocale() === 'ar' ? 'بيانات المستفيد' : 'Recipient'],
                        ['internal' => 4, 'display' => 3, 'label' => app()->getLocale() === 'ar' ? 'طريقة التغليف' : 'Packaging'],
                        ['internal' => 5, 'display' => 4, 'label' => app()->getLocale() === 'ar' ? 'الدفع والتأكيد' : 'Payment'],
                    ]
                    : [
                        ['internal' => 1, 'display' => 1, 'label' => app()->getLocale() === 'ar' ? 'تخصيص السلة' : 'Customize Basket'],
                        ['internal' => 2, 'display' => 2, 'label' => app()->getLocale() === 'ar' ? 'بيانات المستفيد' : 'Recipient'],
                        ['internal' => 3, 'display' => 3, 'label' => app()->getLocale() === 'ar' ? 'عنوان التسليم' : 'Delivery Address'],
                        ['internal' => 4, 'display' => 4, 'label' => app()->getLocale() === 'ar' ? 'طريقة التغليف' : 'Packaging'],
                        ['internal' => 5, 'display' => 5, 'label' => app()->getLocale() === 'ar' ? 'الدفع والتأكيد' : 'Payment'],
                    ];
            @endphp
            <div class="mt-6 grid grid-cols-2 {{ $isBlindPool ? 'sm:grid-cols-4' : 'sm:grid-cols-5' }} gap-2.5">
                @foreach($steps as $s)
                    @php
                        $num = $s['internal'];
                        $displayNum = $s['display'];
                    @endphp
                    <button type="button"
                            wire:click="goToStep({{ $num }})"
                            @disabled($num >= $currentStep)
                            class="flex items-center gap-2.5 p-3 rounded-2xl border text-start transition duration-300
                            {{ $currentStep === $num
                                ? 'bg-white text-sanad-primary border-white shadow-md scale-[1.02]'
                                : ($num < $currentStep
                                    ? 'bg-sanad-emerald/40 text-white border-white/30 hover:bg-sanad-emerald/60 cursor-pointer'
                                    : 'bg-white/10 text-white/65 border-white/15 cursor-default') }}">
                        <span class="w-7 h-7 rounded-xl flex items-center justify-center text-xs font-black ltr-num shrink-0
                            {{ $currentStep === $num
                                ? 'bg-sanad-gold text-white'
                                : ($num < $currentStep ? 'bg-sanad-emerald text-white' : 'bg-white/15 text-white') }}">
                            {{ $num < $currentStep ? '✓' : $displayNum }}
                        </span>
                        <span class="text-xs font-extrabold leading-tight">{{ $s['label'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        @guest
            <!-- Optional Buyer Account Prompt (Guest Checkout Always Allowed) -->
            <div class="mb-6 rounded-2xl bg-sanad-goldLight/80 border border-sanad-gold/45 px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 text-xs sm:text-sm">
                <div class="font-bold text-sanad-primary flex items-center gap-2">
                    <span>✦</span>
                    <span>
                        {{ app()->getLocale() === 'ar'
                            ? 'هل تنوي الشراء أكثر من مرة؟ يمكنك تسجيل الدخول اختيارياً لحفظ مشترياتك وتتبعها وسجل المستفيدين (أو أكمل كضيف مباشرة).'
                            : 'Planning to gift more than once? Optionally sign in or create an account to save & track your purchases (or continue as guest).' }}
                    </span>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-xl bg-white border border-sanad-primary/30 text-sanad-primary text-xs font-extrabold hover:bg-sanad-primary hover:text-white transition">
                        {{ app()->getLocale() === 'ar' ? 'تسجيل دخول' : 'Sign In' }}
                    </a>
                    <a href="{{ route('register') }}" class="px-3.5 py-1.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition">
                        {{ app()->getLocale() === 'ar' ? 'إنشاء حساب زبون' : 'Create Account' }}
                    </a>
                </div>
            </div>
        @endguest

        @if($errorMessage)
            <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 text-red-700 px-5 py-3.5 text-sm font-bold shadow-sm">
                {{ $errorMessage }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Active Step Card -->
            <div class="lg:col-span-8">
                <div class="bg-white rounded-3xl border border-sanad-border p-6 sm:p-8 shadow-md shadow-sanad-primary/5 space-y-6">

                    {{-- ==================== STEP 1: CUSTOMIZE BASKET ITEMS ==================== --}}
                    @if($currentStep === 1)
                        @php $isAr = app()->getLocale() === 'ar'; @endphp
                        <div class="space-y-5">
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-sanad-border pb-4">
                                <div>
                                    <span class="text-xs font-extrabold text-sanad-gold">{{ $isAr ? "الخطوة 1 من {$totalDisplaySteps}" : "Step 1 of {$totalDisplaySteps}" }}</span>
                                    <h2 class="text-xl font-black text-sanad-primary mt-0.5">
                                        {{ $isAr ? 'أصناف السلة وتخصيص المحتويات' : 'Customize Basket Contents & Quantities' }}
                                    </h2>
                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ $isAr ? 'يمكنك زيادة أو تقليل عدد أي صنف، حذف عناصر معينة، أو إضافة أصناف جديدة ويتحدّث السعر تلقائياً.' : 'Adjust quantities, remove items, or add extras — price updates automatically.' }}
                                    </p>
                                </div>
                                <button type="button" wire:click="resetComponents"
                                        class="px-3.5 py-1.5 rounded-xl border border-sanad-border text-xs font-bold text-slate-600 hover:border-sanad-primary hover:text-sanad-primary transition">
                                    ↺ {{ $isAr ? 'استعادة الافتراضي' : 'Reset Default' }}
                                </button>
                            </div>

                            <!-- Customizable Components List -->
                            <div class="space-y-3">
                                @forelse($customComponents as $idx => $comp)
                                    @php $rowTotalUsd = ((float) $comp['unit_price_usd']) * max(1, (int) $comp['qty']); @endphp
                                    <div class="rounded-2xl border border-sanad-border bg-sanad-surface/80 p-4 flex flex-wrap items-center justify-between gap-4 hover:border-sanad-primary/40 transition">
                                        <div class="min-w-0 flex-1 flex flex-wrap items-center gap-2">
                                            <span class="font-extrabold text-sm text-sanad-primary">
                                                {{ $isAr ? $comp['label_ar'] : $comp['label_en'] }}
                                            </span>
                                            @if(!empty($isAr ? $comp['unit_label_ar'] : $comp['unit_label_en']))
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-slate-200/80 border border-slate-300/70 text-[11px] font-bold text-slate-600">
                                                    {{ $isAr ? $comp['unit_label_ar'] : $comp['unit_label_en'] }}
                                                </span>
                                            @endif
                                        </div>

                                        <!-- Quantity Stepper -->
                                        <div class="flex items-center gap-2">
                                            <button type="button" wire:click="decrementComponent({{ $idx }})"
                                                    class="w-8 h-8 rounded-xl bg-white border border-sanad-border font-black text-sm hover:border-sanad-primary transition">-</button>
                                            <span class="w-8 text-center font-black text-sm text-sanad-primary ltr-num">{{ $comp['qty'] }}</span>
                                            <button type="button" wire:click="incrementComponent({{ $idx }})"
                                                    class="w-8 h-8 rounded-xl bg-white border border-sanad-border font-black text-sm hover:border-sanad-primary transition">+</button>
                                        </div>

                                        <!-- Row Subtotal + Delete -->
                                        <div class="flex items-center gap-3">
                                            <span class="font-black text-sm text-sanad-primary ltr-num min-w-[72px] text-end">
                                                {{ $currencyService->format($rowTotalUsd, $currency) }}
                                            </span>
                                            <button type="button" wire:click="removeComponent({{ $idx }})" title="{{ $isAr ? 'حذف العنصر' : 'Remove item' }}"
                                                    class="w-8 h-8 rounded-xl bg-red-50 border border-red-200 text-red-600 text-xs font-black hover:bg-red-600 hover:text-white transition">
                                                ✕
                                            </button>
                                        </div>
                                    </div>
                                @empty
                                    <div class="rounded-2xl border border-dashed border-sanad-gold p-8 text-center text-sm text-slate-500 space-y-3">
                                        <div>{{ $isAr ? 'تم حذف جميع عناصر السلة.' : 'All basket items were removed.' }}</div>
                                        <button type="button" wire:click="resetComponents" class="px-4 py-2 rounded-xl bg-sanad-primary text-white text-xs font-extrabold">
                                            {{ $isAr ? 'استعادة مكونات السلة' : 'Restore Basket Items' }}
                                        </button>
                                    </div>
                                @endforelse
                            </div>

                            <!-- Add Extra Essential Item to Basket (Searchable Dropdown) -->
                            @if($addonItems->isNotEmpty())
                                @php
                                    $addonDropdownItems = $addonItems->map(fn ($addon) => [
                                        'id' => $addon->id,
                                        'name' => $addon->localized('name'),
                                        'search' => mb_strtolower($addon->name_ar . ' ' . $addon->name_en),
                                        'price' => $currencyService->format((float) $addon->price_usd, $currency),
                                    ])->values();
                                @endphp
                                <div class="rounded-2xl bg-sanad-goldLight/60 border border-sanad-gold/40 p-4 flex flex-wrap items-center gap-3"
                                     x-data="{
                                        open: false,
                                        search: '',
                                        items: @js($addonDropdownItems),
                                        selectedId: @entangle('extraAddonItemId'),
                                        get filtered() {
                                            const q = this.search.trim().toLowerCase();
                                            if (!q) return this.items;
                                            return this.items.filter(i => i.search.includes(q));
                                        },
                                        get selectedLabel() {
                                            const found = this.items.find(i => String(i.id) === String(this.selectedId));
                                            return found ? `${found.name} (+${found.price})` : '';
                                        },
                                        pick(item) {
                                            this.selectedId = item.id;
                                            this.open = false;
                                            this.search = '';
                                        }
                                     }"
                                     @click.outside="open = false">
                                    <div class="relative flex-1 min-w-[220px]">
                                        <button type="button"
                                                @click="open = !open; if (open) { $nextTick(() => $refs.addonSearchInput.focus()) }"
                                                class="w-full rounded-xl border border-sanad-border bg-white px-3.5 py-2.5 text-xs font-bold flex items-center justify-between gap-2 text-start hover:border-sanad-primary transition">
                                            <span class="truncate" :class="selectedLabel ? 'text-sanad-primary' : 'text-slate-500'"
                                                  x-text="selectedLabel || '+ {{ $isAr ? 'أضف صنفاً إضافياً للسلة (اختياري)...' : 'Add an extra essential item (optional)...' }}'"></span>
                                            <span class="text-slate-400 text-[10px] shrink-0 transition-transform" :class="open ? 'rotate-180' : ''">▾</span>
                                        </button>

                                        <div x-show="open" x-transition.opacity
                                             style="display: none;"
                                             class="absolute top-full mt-1.5 inset-x-0 z-40 rounded-2xl border border-sanad-border bg-white shadow-2xl overflow-hidden">
                                            <div class="p-2 border-b border-sanad-border bg-sanad-surface">
                                                <input type="text"
                                                       x-ref="addonSearchInput"
                                                       x-model="search"
                                                       placeholder="🔍 {{ $isAr ? 'ابحث عن صنف بالاسم...' : 'Search item by name...' }}"
                                                       class="w-full rounded-xl border border-sanad-border bg-white px-3 py-2 text-xs font-semibold focus:outline-none focus:border-sanad-primary">
                                            </div>
                                            <ul class="max-h-52 overflow-y-auto divide-y divide-sanad-border/60">
                                                <template x-for="item in filtered" :key="item.id">
                                                    <li>
                                                        <button type="button"
                                                                @click="pick(item)"
                                                                class="w-full px-3.5 py-2.5 text-xs flex items-center justify-between gap-2 hover:bg-sanad-primaryLight/70 transition text-start"
                                                                :class="String(selectedId) === String(item.id) ? 'bg-sanad-primaryLight font-extrabold text-sanad-primary' : 'font-semibold text-sanad-slate'">
                                                            <span class="truncate" x-text="item.name"></span>
                                                            <span class="ltr-num font-extrabold text-sanad-goldDark shrink-0" x-text="'+' + item.price"></span>
                                                        </button>
                                                    </li>
                                                </template>
                                                <li x-show="filtered.length === 0" class="px-3.5 py-4 text-center text-xs text-slate-400">
                                                    {{ $isAr ? 'لا توجد أصناف مطابقة للبحث' : 'No matching items found' }}
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                    <button type="button" wire:click="addExtraComponent"
                                            class="px-4 py-2.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition">
                                        + {{ $isAr ? 'إضافة للسلة' : 'Add to Basket' }}
                                    </button>
                                </div>
                            @endif

                            <!-- Dynamic New Basket Price Callout -->
                            <div class="rounded-2xl bg-sanad-primaryLight/60 border border-sanad-primary/25 px-5 py-3.5 flex items-center justify-between">
                                <span class="text-xs sm:text-sm font-extrabold text-sanad-primary">
                                    {{ $isAr ? 'السعر الجديد للسلة بعد التخصيص:' : 'Updated Custom Basket Price:' }}
                                </span>
                                <span class="text-lg font-black text-sanad-primary ltr-num">
                                    {{ $currencyService->format($customUnitUsd, $currency) }}
                                </span>
                            </div>
                        </div>

                    {{-- ==================== STEP 2: RECIPIENT DETAILS ==================== --}}
                    @elseif($currentStep === 2)
                        <div class="space-y-5">
                            <div class="flex items-center justify-between border-b border-sanad-border pb-4">
                                <div>
                                    <span class="text-xs font-extrabold text-sanad-gold">{{ app()->getLocale() === 'ar' ? "الخطوة 2 من {$totalDisplaySteps}" : "Step 2 of {$totalDisplaySteps}" }}</span>
                                    <h2 class="text-xl font-black text-sanad-primary mt-0.5">
                                        {{ app()->getLocale() === 'ar' ? 'إدخال بيانات المستفيد' : 'Enter Recipient Details' }}
                                    </h2>
                                </div>
                            </div>

                            <!-- Mode Selection -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <label class="cursor-pointer rounded-2xl p-4 border-2 transition duration-200 {{ $fulfillmentMode === 'specific_recipient' ? 'border-sanad-primary bg-sanad-primaryLight/40 shadow-sm' : 'border-sanad-border hover:border-sanad-primary/50' }}">
                                    <input type="radio" wire:model.live="fulfillmentMode" value="specific_recipient" class="sr-only">
                                    <div class="font-extrabold text-sm text-sanad-primary">
                                        {{ app()->getLocale() === 'ar' ? 'عائلة أو شخص أعرفه' : 'A Specific Family I Know' }}
                                    </div>
                                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                                        {{ app()->getLocale() === 'ar' ? 'أدخل اسم ورقم جوال المستفيد ليصله رمز Blind OTP الخاص بالاستلام.' : 'Enter recipient name and mobile to receive a private Blind OTP.' }}
                                    </p>
                                </label>

                                <label class="cursor-pointer rounded-2xl p-4 border-2 transition duration-200 {{ $fulfillmentMode === 'blind_pool' ? 'border-sanad-gold bg-sanad-goldLight shadow-sm' : 'border-sanad-border hover:border-sanad-gold/60' }}">
                                    <input type="radio" wire:model.live="fulfillmentMode" value="blind_pool" class="sr-only">
                                    <div class="font-extrabold text-sm text-sanad-primary">
                                        ✦ {{ __('wasanad.hero_cta_blind') }}
                                    </div>
                                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                                        {{ app()->getLocale() === 'ar' ? 'إسناد تلقائي لأسرة موثقة مع فصل تام للبيانات ومنع تكرار الإسناد.' : 'Auto-matched with a verified family with full privacy & cooldown.' }}
                                    </p>
                                </label>
                            </div>

                            @if($fulfillmentMode === 'specific_recipient')
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ app()->getLocale() === 'ar' ? 'اسم المستفيد الكامل' : 'Recipient Full Name' }}</label>
                                        <input type="text" wire:model="recipientName"
                                               placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: عائلة أبو خالد' : 'e.g. Abu Khaled Family' }}"
                                               class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-3 text-sm font-semibold focus:outline-none focus:border-sanad-primary focus:ring-2 focus:ring-sanad-primary/15">
                                        @error('recipientName') <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ app()->getLocale() === 'ar' ? 'رقم الجوال الفلسطيني (10 أرقام فقط)' : 'Palestinian Mobile (10 digits only)' }}</label>
                                        <input type="tel"
                                               wire:model="recipientPhone"
                                               dir="ltr"
                                               inputmode="numeric"
                                               maxlength="10"
                                               pattern="[0-9]{10}"
                                               placeholder="0599123456"
                                               oninput="this.value = this.value.replace(/\D/g, '').slice(0, 10)"
                                               class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-3 text-sm font-bold focus:outline-none focus:border-sanad-primary focus:ring-2 focus:ring-sanad-primary/15">
                                        @error('recipientPhone') <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            @else
                                <div class="rounded-2xl bg-sanad-goldLight border border-sanad-gold/50 p-5 text-xs text-sanad-slate leading-relaxed space-y-2">
                                    <div class="font-extrabold text-sanad-primary">✦ {{ __('wasanad.blind_pool_title') }}</div>
                                    <p>{{ __('wasanad.blind_pool_desc') }}</p>
                                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/80 border border-sanad-gold/40 text-[11px] font-extrabold text-sanad-primary">
                                        ✓ {{ app()->getLocale() === 'ar' ? 'سيتم تخطي خطوة عنوان التسليم تلقائياً وتوكل مهمة التوجيه لإدارة المنصة.' : 'Delivery address step is automatically skipped — platform administration assigns the family & address.' }}
                                    </div>
                                </div>
                            @endif
                        </div>

                    {{-- ==================== STEP 3: DELIVERY ADDRESS ==================== --}}
                    @elseif($currentStep === 3)
                        <div class="space-y-5">
                            <div class="border-b border-sanad-border pb-4">
                                <span class="text-xs font-extrabold text-sanad-gold">{{ app()->getLocale() === 'ar' ? 'الخطوة 3 من 5' : 'Step 3 of 5' }}</span>
                                <h2 class="text-xl font-black text-sanad-primary mt-0.5">
                                    {{ app()->getLocale() === 'ar' ? 'عنوان التسليم والمحافظة' : 'Delivery Address & Governorate' }}
                                </h2>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ app()->getLocale() === 'ar' ? 'المحافظة (محافظات قطاع غزة الخمس)' : 'Governorate' }}</label>
                                    <select wire:model.live="governorateId" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-3 text-sm font-bold focus:outline-none focus:border-sanad-primary">
                                        @foreach($governorates as $gov)
                                            <option value="{{ $gov->id }}">{{ $gov->localized('name') }}</option>
                                        @endforeach
                                    </select>
                                    @error('governorateId') <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ app()->getLocale() === 'ar' ? 'المدينة / الحي' : 'City / Area' }}</label>
                                    <select wire:model.live="cityId" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-3 text-sm font-semibold focus:outline-none focus:border-sanad-primary">
                                        <option value="">{{ app()->getLocale() === 'ar' ? '— اختياري —' : '— Optional —' }}</option>
                                        @foreach($cities as $city)
                                            <option value="{{ $city->id }}">{{ $city->localized('name') }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ app()->getLocale() === 'ar' ? 'طريقة الاستلام (نقطة استلام مجانية أو توصيل مباشر)' : 'Delivery Option' }}</label>
                                <select wire:model.live="pickupPointId" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-3 text-sm font-semibold focus:outline-none focus:border-sanad-primary">
                                    <option value="">{{ app()->getLocale() === 'ar' ? 'توصيل مباشر إلى عنوان المستفيد' : 'Direct Delivery to Recipient Address' }}</option>
                                    @foreach($pickupPoints as $pt)
                                        <option value="{{ $pt->id }}">{{ $pt->localized('name') }} ({{ app()->getLocale() === 'ar' ? 'توصيل مجاني' : 'Free' }})</option>
                                    @endforeach
                                </select>
                            </div>

                            @if($fulfillmentMode === 'specific_recipient' && !$pickupPointId)
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ app()->getLocale() === 'ar' ? 'العنوان التفصيلي للمستفيد (مشفر بالكامل)' : 'Detailed Address (Encrypted)' }}</label>
                                    <textarea wire:model="recipientAddress" rows="3"
                                              placeholder="{{ app()->getLocale() === 'ar' ? 'الشارع، أقرب معلم معروف، الطابق أو تفاصيل الوصول...' : 'Street, nearest landmark, building/delivery instructions...' }}"
                                              class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-3 text-sm font-medium focus:outline-none focus:border-sanad-primary focus:ring-2 focus:ring-sanad-primary/15"></textarea>
                                    @error('recipientAddress') <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            @elseif($fulfillmentMode === 'blind_pool')
                                <div class="rounded-2xl bg-sanad-emeraldLight border border-sanad-emerald/35 p-4 text-xs text-sanad-emeraldDark font-semibold">
                                    {{ app()->getLocale() === 'ar'
                                        ? 'سيتم التسليم تلقائياً لعنوان الأسرة الموثقة المختارة في المحافظة التي حددتها مع حفظ كامل للخصوصية.'
                                        : 'Delivery will be routed automatically to the matched verified family in your chosen governorate.' }}
                                </div>
                            @endif
                        </div>

                    {{-- ==================== STEP 4: PACKAGING & GIFT CARD ==================== --}}
                    @elseif($currentStep === 4)
                        <div class="space-y-5">
                            <div class="border-b border-sanad-border pb-4">
                                <span class="text-xs font-extrabold text-sanad-gold">{{ app()->getLocale() === 'ar' ? 'الخطوة ' . ($isBlindPool ? 3 : 4) . " من {$totalDisplaySteps}" : 'Step ' . ($isBlindPool ? 3 : 4) . " of {$totalDisplaySteps}" }}</span>
                                <h2 class="text-xl font-black text-sanad-primary mt-0.5">
                                    {{ app()->getLocale() === 'ar' ? 'طريقة التغليف وبطاقة الإهداء' : 'Packaging & Gift Card' }}
                                </h2>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                @foreach($packagingTypes as $pkg)
                                    <label class="cursor-pointer rounded-2xl p-4 border-2 transition duration-200 flex flex-col justify-between {{ $packagingTypeId === $pkg->id ? 'border-sanad-gold bg-sanad-goldLight shadow-sm scale-[1.01]' : 'border-sanad-border hover:border-sanad-gold/50' }}">
                                        <input type="radio" wire:model.live="packagingTypeId" value="{{ $pkg->id }}" class="sr-only">
                                        <div>
                                            <div class="font-extrabold text-sm text-sanad-primary">{{ $pkg->localized('name') }}</div>
                                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">{{ $pkg->localized('description') }}</p>
                                        </div>
                                        <div class="text-sm font-black text-sanad-emerald mt-3 ltr-num">
                                            {{ (float) $pkg->price_usd > 0 ? $currencyService->format((float) $pkg->price_usd, $currency) : (app()->getLocale() === 'ar' ? 'مجاني' : 'Free') }}
                                        </div>
                                    </label>
                                @endforeach
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ app()->getLocale() === 'ar' ? 'رسالة بطاقة الإهداء (اختياري)' : 'Gift Card Message (Optional)' }}</label>
                                <textarea wire:model="giftMessage" rows="3"
                                          placeholder="{{ app()->getLocale() === 'ar' ? 'كلنا هديتي لكم، نسأل الله أن يحفظكم ويبارك فيكم...' : 'With warm solidarity and prayers...' }}"
                                          class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-3 text-sm font-medium focus:outline-none focus:border-sanad-primary focus:ring-2 focus:ring-sanad-primary/15"></textarea>
                            </div>

                            <label class="flex items-center gap-3 p-4 rounded-2xl bg-sanad-surface border border-sanad-border cursor-pointer hover:border-sanad-emerald transition">
                                <input type="checkbox" wire:model="hideSender" class="w-4 h-4 rounded border-sanad-border text-sanad-emerald focus:ring-sanad-emerald">
                                <div>
                                    <div class="text-sm font-extrabold text-sanad-primary">
                                        {{ app()->getLocale() === 'ar' ? 'إخفاء اسم المرسل عن المستفيد (صدقة خفية)' : 'Hide my name from the recipient (Discreet gift)' }}
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        {{ app()->getLocale() === 'ar' ? 'ستصل البطاقة باسم «هدية من هديتي» دون إظهار اسمك.' : 'The card will simply read "A gift from Hadeyati".' }}
                                    </div>
                                </div>
                            </label>
                        </div>

                    {{-- ==================== STEP 5: PAYMENT (STRIPE OR JAWWAL PAY) & CONFIRM ==================== --}}
                    @elseif($currentStep === 5)
                        <div class="space-y-5">
                            <div class="border-b border-sanad-border pb-4">
                                <span class="text-xs font-extrabold text-sanad-gold">{{ app()->getLocale() === 'ar' ? "الخطوة {$totalDisplaySteps} من {$totalDisplaySteps}" : "Step {$totalDisplaySteps} of {$totalDisplaySteps}" }}</span>
                                <h2 class="text-xl font-black text-sanad-primary mt-0.5">
                                    {{ app()->getLocale() === 'ar' ? 'طريقة الدفع وتأكيد الدفع' : 'Payment Method & Confirmation' }}
                                </h2>
                            </div>

                            <!-- Donor Contact for Receipt -->
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ app()->getLocale() === 'ar' ? 'اسم المانح' : 'Your Name' }}</label>
                                    <input type="text" wire:model="donorName" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold">
                                    @error('donorName') <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني للإيصال' : 'Receipt Email' }}</label>
                                    <input type="email" wire:model="donorEmail" dir="ltr" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold">
                                    @error('donorEmail') <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ app()->getLocale() === 'ar' ? 'عملة الدفع' : 'Currency' }}</label>
                                    <select wire:model.live="currency" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-extrabold">
                                        <option value="ILS">ILS (₪)</option>
                                        <option value="USD">USD ($)</option>
                                        <option value="EUR">EUR (€)</option>
                                        <option value="JOD">JOD (د.أ)</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Payment Method Cards: Stripe OR Jawwal Pay -->
                            <div>
                                <label class="block text-xs font-extrabold text-sanad-primary mb-2.5">
                                    {{ app()->getLocale() === 'ar' ? 'اختر طريقة الدفع:' : 'Select Payment Method:' }}
                                </label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <!-- Bank Card (Stripe) with Visa, Mastercard, Amex & Apple Pay Icons -->
                                    <label class="cursor-pointer rounded-2xl p-5 border-2 transition duration-200 {{ $paymentGateway === 'stripe' ? 'border-sanad-primary bg-sanad-primaryLight/45 shadow-md' : 'border-sanad-border hover:border-sanad-primary/50' }}">
                                        <input type="radio" wire:model.live="paymentGateway" value="stripe" class="sr-only">
                                        <div class="flex items-start justify-between gap-2">
                                            <div>
                                                <span class="font-black text-base text-sanad-primary block">
                                                    {{ app()->getLocale() === 'ar' ? 'البطاقة البنكية (Stripe)' : 'Bank Card (Stripe)' }}
                                                </span>
                                                <span class="text-[11px] font-bold text-slate-500">
                                                    {{ app()->getLocale() === 'ar' ? 'دفع دولي آمن ومشفّر' : 'Secure International Card Payment' }}
                                                </span>
                                            </div>
                                            <span class="px-2 py-0.5 rounded-md bg-[#635BFF] text-white text-[10px] font-black tracking-wide ltr-num">stripe</span>
                                        </div>

                                        <!-- Card Brand Icons Row -->
                                        <div class="mt-3.5 flex flex-wrap items-center gap-1.5" dir="ltr">
                                            {{-- VISA --}}
                                            <span class="inline-flex items-center justify-center h-6 px-2 rounded-md bg-white border border-slate-200 shadow-xs">
                                                <svg class="h-3.5 w-auto" viewBox="0 0 48 16" fill="none" aria-label="Visa">
                                                    <text x="2" y="13" fill="#1A1F71" font-family="Arial, sans-serif" font-weight="900" font-style="italic" font-size="14">VISA</text>
                                                </svg>
                                            </span>
                                            {{-- Mastercard --}}
                                            <span class="inline-flex items-center justify-center h-6 px-2 rounded-md bg-white border border-slate-200 shadow-xs">
                                                <svg class="h-4 w-7" viewBox="0 0 28 18" fill="none" aria-label="Mastercard">
                                                    <circle cx="10" cy="9" r="7" fill="#EB001B"/>
                                                    <circle cx="18" cy="9" r="7" fill="#F79E1B" fill-opacity="0.9"/>
                                                </svg>
                                            </span>
                                            {{-- AMEX --}}
                                            <span class="inline-flex items-center justify-center h-6 px-2 rounded-md bg-[#016FD0] text-white text-[9px] font-black tracking-tight">
                                                AMEX
                                            </span>
                                            {{-- Apple Pay --}}
                                            <span class="inline-flex items-center justify-center h-6 px-2 rounded-md bg-slate-900 text-white text-[9px] font-extrabold">
                                                 Pay
                                            </span>
                                        </div>
                                    </label>

                                    <!-- Jawwal Pay (For Payments Inside Palestine) -->
                                    <label class="cursor-pointer rounded-2xl p-5 border-2 transition duration-200 {{ $paymentGateway === 'jawwal_pay' ? 'border-sanad-emerald bg-sanad-emeraldLight shadow-md' : 'border-sanad-border hover:border-sanad-emerald/50' }}">
                                        <input type="radio" wire:model.live="paymentGateway" value="jawwal_pay" class="sr-only">
                                        <div class="flex items-start justify-between gap-2">
                                            <div>
                                                <div class="flex flex-wrap items-center gap-1.5">
                                                    <span class="font-black text-base text-sanad-emerald">
                                                        {{ app()->getLocale() === 'ar' ? 'جوال بي (Jawwal Pay)' : 'Jawwal Pay' }}
                                                    </span>
                                                    <span class="px-2 py-0.5 rounded-full bg-sanad-gold/15 border border-sanad-gold/40 text-sanad-goldDark text-[10px] font-extrabold">
                                                        {{ app()->getLocale() === 'ar' ? 'للدفع من داخل فلسطين' : 'Inside Palestine' }}
                                                    </span>
                                                </div>
                                                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                                                    {{ app()->getLocale() === 'ar' ? 'الدفع الفوري عبر محفظة جوال بي برسالة تأكيد OTP.' : 'Instant payment via Palestinian Jawwal Pay e-wallet with SMS OTP.' }}
                                                </p>
                                            </div>
                                            <span class="w-9 h-9 rounded-xl bg-sanad-emerald text-white flex items-center justify-center shrink-0 shadow-sm">
                                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <rect x="6" y="2" width="12" height="20" rx="2.5"/>
                                                    <line x1="10" y1="18" x2="14" y2="18" stroke-linecap="round"/>
                                                </svg>
                                            </span>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            {{-- ==================== STRIPE BANK CARD PAYMENT INTERFACE ==================== --}}
                            @if($paymentGateway === 'stripe')
                                <div class="rounded-2xl bg-gradient-to-br from-slate-50 to-sanad-primaryLight/35 border border-sanad-primary/25 p-5 space-y-4">
                                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-sanad-border pb-3">
                                        <div class="flex items-center gap-2">
                                            <span class="w-7 h-7 rounded-lg bg-[#635BFF] text-white flex items-center justify-center text-xs font-black">S</span>
                                            <div>
                                                <div class="text-xs font-black text-sanad-primary">
                                                    {{ app()->getLocale() === 'ar' ? 'بوابة الدفع الآمن بالبطاقة البنكية — Stripe' : 'Secure Card Payment — Stripe' }}
                                                </div>
                                                <div class="text-[11px] text-slate-500">
                                                    🔒 {{ app()->getLocale() === 'ar' ? 'تشفير SSL 256-bit • يدعم Visa وMastercard وAmex' : '256-bit SSL Encrypted • Supports Visa, Mastercard & Amex' }}
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" wire:click="fillTestStripeCard"
                                                class="px-3 py-1.5 rounded-xl bg-white border border-sanad-primary/30 text-[11px] font-extrabold text-sanad-primary hover:bg-sanad-primary hover:text-white transition">
                                            ✦ {{ app()->getLocale() === 'ar' ? 'تعبئة بطاقة تجريبية (4242)' : 'Fill Test Card (4242)' }}
                                        </button>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div class="sm:col-span-2">
                                            <label class="block text-xs font-bold text-slate-600 mb-1.5">
                                                {{ app()->getLocale() === 'ar' ? 'الاسم على البطاقة' : 'Cardholder Name' }}
                                            </label>
                                            <input type="text" wire:model="cardHolderName"
                                                   placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: MOHAMMED AHMAD' : 'e.g. MOHAMMED AHMAD' }}"
                                                   class="w-full rounded-xl border border-sanad-border bg-white px-4 py-2.5 text-sm font-semibold focus:outline-none focus:border-sanad-primary focus:ring-2 focus:ring-sanad-primary/15">
                                        </div>

                                        <div class="sm:col-span-2">
                                            <label class="block text-xs font-bold text-slate-600 mb-1.5">
                                                {{ app()->getLocale() === 'ar' ? 'رقم البطاقة البنكية' : 'Card Number' }}
                                            </label>
                                            <div class="relative">
                                                <input type="text"
                                                       wire:model="cardNumber"
                                                       dir="ltr"
                                                       inputmode="numeric"
                                                       maxlength="19"
                                                       placeholder="4242 4242 4242 4242"
                                                       oninput="this.value = this.value.replace(/\D/g,'').slice(0,16).replace(/(.{4})/g,'$1 ').trim()"
                                                       class="w-full rounded-xl border border-sanad-border bg-white px-4 py-2.5 text-sm font-bold tracking-widest focus:outline-none focus:border-sanad-primary focus:ring-2 focus:ring-sanad-primary/15">
                                                <div class="hidden sm:flex items-center gap-1 absolute inset-y-0 right-3 pointer-events-none" dir="ltr">
                                                    <span class="px-1.5 py-0.5 rounded bg-slate-100 text-[#1A1F71] text-[9px] font-black italic">VISA</span>
                                                    <span class="w-4 h-4 rounded-full bg-[#EB001B]/85 inline-block"></span>
                                                    <span class="w-4 h-4 rounded-full bg-[#F79E1B]/85 -ml-2 inline-block"></span>
                                                </div>
                                            </div>
                                            @error('cardNumber') <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                                        </div>

                                        <div>
                                            <label class="block text-xs font-bold text-slate-600 mb-1.5">
                                                {{ app()->getLocale() === 'ar' ? 'تاريخ الانتهاء (MM/YY)' : 'Expiry Date (MM/YY)' }}
                                            </label>
                                            <input type="text"
                                                   wire:model="cardExpiry"
                                                   dir="ltr"
                                                   inputmode="numeric"
                                                   maxlength="5"
                                                   placeholder="12/29"
                                                   oninput="let v=this.value.replace(/\D/g,'').slice(0,4); this.value=v.length>2?v.slice(0,2)+'/'+v.slice(2):v;"
                                                   class="w-full rounded-xl border border-sanad-border bg-white px-4 py-2.5 text-sm font-bold tracking-wider focus:outline-none focus:border-sanad-primary focus:ring-2 focus:ring-sanad-primary/15">
                                            @error('cardExpiry') <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                                        </div>

                                        <div>
                                            <label class="block text-xs font-bold text-slate-600 mb-1.5">
                                                {{ app()->getLocale() === 'ar' ? 'رمز الأمان (CVC / CVV)' : 'Security Code (CVC)' }}
                                            </label>
                                            <input type="password"
                                                   wire:model="cardCvc"
                                                   dir="ltr"
                                                   inputmode="numeric"
                                                   maxlength="4"
                                                   placeholder="•••"
                                                   class="w-full rounded-xl border border-sanad-border bg-white px-4 py-2.5 text-sm font-bold tracking-widest focus:outline-none focus:border-sanad-primary focus:ring-2 focus:ring-sanad-primary/15">
                                            @error('cardCvc') <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>

                            {{-- ==================== JAWWAL PAY WALLET & OTP INTERFACE (INSIDE PALESTINE) ==================== --}}
                            @elseif($paymentGateway === 'jawwal_pay')
                                <div class="rounded-2xl bg-sanad-emeraldLight/65 border border-sanad-emerald/35 p-5 space-y-4">
                                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-sanad-emerald/20 pb-3">
                                        <div>
                                            <div class="text-xs font-black text-sanad-emeraldDark">
                                                {{ app()->getLocale() === 'ar' ? 'محفظة جوال بي — للدفع من داخل فلسطين' : 'Jawwal Pay Wallet — Payments Inside Palestine' }}
                                            </div>
                                            <div class="text-[11px] text-slate-600 mt-0.5">
                                                {{ app()->getLocale() === 'ar' ? 'أدخل رقم محفظتك واضغط إرسال رمز التحقق لإتمام الخصم الآمن.' : 'Enter your wallet mobile number and request an SMS OTP to confirm.' }}
                                            </div>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-full bg-sanad-emerald text-white text-[10px] font-extrabold">Jawwal Pay</span>
                                    </div>

                                    <div class="flex flex-wrap items-end gap-3">
                                        <div class="flex-1 min-w-[200px]">
                                            <label class="block text-xs font-bold text-sanad-emeraldDark mb-1.5">
                                                {{ app()->getLocale() === 'ar' ? 'رقم محفظة جوال بي (059 / 056)' : 'Jawwal Pay Wallet Number (059 / 056)' }}
                                            </label>
                                            <input type="text" wire:model="jawwalPayPhone" dir="ltr" placeholder="0599123456"
                                                   class="w-full rounded-xl border border-sanad-emerald/40 bg-white px-4 py-2.5 text-sm font-bold focus:outline-none focus:border-sanad-emerald">
                                            @error('jawwalPayPhone') <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                                        </div>
                                        <button type="button" wire:click="sendJawwalPayOtp"
                                                class="px-4 py-2.5 rounded-xl bg-sanad-emerald text-white text-xs font-extrabold hover:bg-sanad-emeraldDark transition shadow-sm">
                                            {{ $jawwalPayOtpSent
                                                ? (app()->getLocale() === 'ar' ? 'إعادة إرسال الرمز' : 'Resend OTP')
                                                : (app()->getLocale() === 'ar' ? 'إرسال رمز التحقق (OTP)' : 'Send Verification OTP') }}
                                        </button>
                                    </div>

                                    @if($jawwalPayOtpSent)
                                        <div class="rounded-xl bg-white border border-sanad-emerald/30 p-4 space-y-3">
                                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                                <span class="font-extrabold text-sanad-emerald">
                                                    ✓ {{ app()->getLocale() === 'ar' ? 'تم إرسال رمز التحقق إلى محفظة جوال بي الخاصة بك' : 'Verification OTP sent to your Jawwal Pay wallet' }}
                                                </span>
                                                @if($jawwalPayDemoCode)
                                                    <span class="px-2.5 py-0.5 rounded-lg bg-sanad-goldLight border border-sanad-gold/40 text-sanad-goldDark font-extrabold ltr-num">
                                                        {{ app()->getLocale() === 'ar' ? 'رمز المحاكاة:' : 'Demo OTP:' }} {{ $jawwalPayDemoCode }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-slate-600 mb-1.5">
                                                    {{ app()->getLocale() === 'ar' ? 'أدخل رمز التأكيد المكون من 6 أرقام' : 'Enter 6-digit OTP Code' }}
                                                </label>
                                                <input type="text" wire:model="jawwalPayOtp" dir="ltr" inputmode="numeric" maxlength="6" placeholder="••••••"
                                                       class="w-full sm:w-56 rounded-xl border border-sanad-emerald/40 bg-sanad-surface px-4 py-2.5 text-center text-base font-black tracking-[0.35em] focus:outline-none focus:border-sanad-emerald">
                                                @error('jawwalPayOtp') <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Wizard Navigation Footer -->
                    <div class="flex items-center justify-between gap-4 pt-6 border-t border-sanad-border">
                        @if($currentStep > 1)
                            <button type="button" wire:click="previousStep"
                                    class="px-6 py-3 rounded-2xl border border-sanad-border bg-sanad-surface text-sanad-slate text-sm font-extrabold hover:border-sanad-primary hover:text-sanad-primary transition">
                                {{ app()->getLocale() === 'ar' ? 'السابق' : 'Back' }}
                            </button>
                        @else
                            <div></div>
                        @endif

                        @if($currentStep < 5)
                            <button type="button" wire:click="nextStep" wire:loading.attr="disabled"
                                    class="btn-shimmer px-8 py-3 rounded-2xl bg-gradient-to-r from-sanad-primary to-sanad-emerald text-white text-sm font-extrabold hover:shadow-lg hover:shadow-sanad-primary/25 hover:-translate-y-0.5 transition duration-300">
                                <span wire:loading.remove>{{ app()->getLocale() === 'ar' ? 'التالي' : 'Next Step' }}</span>
                                <span wire:loading>{{ app()->getLocale() === 'ar' ? 'جاري التحقق...' : 'Checking...' }}</span>
                            </button>
                        @else
                            <button type="button" wire:click="submitOrder" wire:loading.attr="disabled"
                                    class="btn-shimmer px-8 py-3.5 rounded-2xl bg-gradient-to-r from-sanad-emerald to-sanad-primary text-white text-sm font-black hover:shadow-xl hover:shadow-sanad-emerald/30 hover:-translate-y-0.5 transition duration-300">
                                <span wire:loading.remove>
                                    {{ $paymentGateway === 'jawwal_pay'
                                        ? (app()->getLocale() === 'ar' ? 'تأكيد الدفع عبر جوال بي' : 'Confirm with Jawwal Pay')
                                        : (app()->getLocale() === 'ar' ? 'تأكيد الدفع بالبطاقة (Stripe)' : 'Confirm Card Payment (Stripe)') }}
                                </span>
                                <span wire:loading>{{ app()->getLocale() === 'ar' ? 'جاري التثبيت...' : 'Processing...' }}</span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sticky Basket Summary Card (Visible Across All 5 Steps with Itemized Breakdown) -->
            <div class="lg:col-span-4">
                @php $isArSummary = app()->getLocale() === 'ar'; @endphp
                <div class="bg-white rounded-3xl border border-sanad-border p-6 sticky top-24 space-y-5 shadow-md shadow-sanad-primary/5">
                    @if($selectedItem)
                        <div class="flex items-center gap-3.5 pb-4 border-b border-sanad-border">
                            <img src="{{ $selectedItem->imageUrl() }}" alt="{{ $selectedItem->localized('name') }}"
                                 class="w-16 h-16 rounded-2xl object-cover border border-sanad-border shrink-0">
                            <div class="min-w-0">
                                <div class="text-xs font-extrabold text-sanad-gold">{{ $selectedItem->category?->localized('name') }}</div>
                                <div class="text-sm font-extrabold text-sanad-primary truncate">{{ $selectedItem->localized('name') }}</div>
                                <div class="flex items-center gap-2 mt-1.5">
                                    <span class="text-xs text-slate-500">{{ $isArSummary ? 'عدد السلال:' : 'Baskets:' }}</span>
                                    <button type="button" wire:click="decrementQty" class="w-6 h-6 rounded-lg bg-sanad-surface border border-sanad-border text-xs font-black hover:border-sanad-primary">-</button>
                                    <span class="text-xs font-black ltr-num px-1">{{ $quantity }}</span>
                                    <button type="button" wire:click="incrementQty" class="w-6 h-6 rounded-lg bg-sanad-surface border border-sanad-border text-xs font-black hover:border-sanad-primary">+</button>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Itemized Basket Contents & Per-Item Prices -->
                    <div class="space-y-2.5 pb-4 border-b border-sanad-border">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-black text-sanad-primary">
                                📦 {{ $isArSummary ? 'تفاصيل أصناف السلة' : 'Basket Items Breakdown' }} ({{ count($customComponents) }})
                            </span>
                            @if($currentStep > 1)
                                <button type="button" wire:click="goToStep(1)" class="text-[11px] font-extrabold text-sanad-gold hover:underline">
                                    {{ $isArSummary ? 'تعديل' : 'Edit' }}
                                </button>
                            @endif
                        </div>

                        <ul class="space-y-2 max-h-56 overflow-y-auto pe-1">
                            @forelse($customComponents as $comp)
                                @php $compLineUsd = ((float) $comp['unit_price_usd']) * max(1, (int) $comp['qty']); @endphp
                                <li class="flex items-start justify-between gap-2 text-xs bg-sanad-surface/80 rounded-xl px-3 py-2 border border-sanad-border/70">
                                    <div class="min-w-0">
                                        <div class="font-bold text-sanad-slate leading-snug">
                                            {{ $isArSummary ? $comp['label_ar'] : $comp['label_en'] }}
                                        </div>
                                        <div class="text-[11px] text-slate-500 mt-0.5">
                                            <span>{{ $isArSummary ? $comp['unit_label_ar'] : $comp['unit_label_en'] }}</span>
                                            <span class="mx-1">•</span>
                                            <span class="ltr-num font-bold text-sanad-primary">×{{ $comp['qty'] }}</span>
                                        </div>
                                    </div>
                                    <span class="font-extrabold text-sanad-primary ltr-num shrink-0">
                                        {{ $currencyService->format($compLineUsd, $currency) }}
                                    </span>
                                </li>
                            @empty
                                <li class="text-xs text-slate-400 text-center py-2">
                                    {{ $isArSummary ? 'لا توجد أصناف محددة في السلة.' : 'No items selected.' }}
                                </li>
                            @endforelse
                        </ul>
                    </div>

                    <div class="space-y-2.5 text-sm">
                        <div class="flex justify-between">
                            <span class="text-slate-500">
                                {{ $isArSummary ? 'قيمة السلة' : 'Basket Subtotal' }}
                                @if($quantity > 1)
                                    <span class="ltr-num text-xs">(×{{ $quantity }})</span>
                                @endif
                            </span>
                            <span class="font-bold ltr-num">{{ $currencyService->format($subtotalUsd, $currency) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">{{ $isArSummary ? 'التغليف وبطاقة الإهداء' : 'Packaging & Card' }}</span>
                            <span class="font-bold ltr-num">{{ $currencyService->format($packagingFeeUsd, $currency) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">{{ $isArSummary ? 'التوصيل الهرمي' : 'Delivery Fee' }}</span>
                            <span class="font-bold ltr-num">{{ $currencyService->format($deliveryFeeUsd, $currency) }}</span>
                        </div>
                        <div class="flex justify-between border-t border-sanad-border pt-3 text-base">
                            <span class="font-black text-sanad-primary">{{ $isArSummary ? 'الإجمالي' : 'Total' }}</span>
                            <span class="font-black text-sanad-gold text-lg ltr-num">{{ $currencyService->format($totalUsd, $currency) }}</span>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-sanad-goldLight/70 border border-sanad-gold/40 p-3.5 text-[11px] text-slate-600 leading-relaxed">
                        ✦ {{ $isArSummary
                            ? 'تثبيت الأسعار وسعر الصرف لحظة الدفع + توثيق تسليم أعمى عبر Blind OTP.'
                            : 'Locked price & FX snapshot at checkout + privacy-first Blind OTP proof.' }}
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
