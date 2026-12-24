@php
    $isAr = app()->getLocale() === 'ar';
    $sectionTitles = [
        'overview' => $isAr ? 'نظرة عامة' : 'Overview',
        'baskets' => $isAr ? 'إنشاء وتعديل السلال' : 'Baskets Builder',
        'catalog' => $isAr ? 'الأصناف والمخزون والعداد' : 'Catalog & Stock',
        'pricing' => $isAr ? 'تسعيرة المحافظات' : 'Delivery Pricing',
        'beneficiaries' => $isAr ? 'سجل الأسر (Blind Pool)' : 'Beneficiary Pool',
        'orders' => $isAr ? 'الطلبات والاستثناءات' : 'Orders & Exceptions',
        'sms-settings' => $isAr ? 'قوالب SMS والإعدادات' : 'SMS & Settings',
        'contacts' => $isAr ? 'رسائل التواصل' : 'Contact Messages',
    ];
    $currentTitle = $sectionTitles[$activeTab] ?? $sectionTitles['overview'];
@endphp
<div class="space-y-6">
    <!-- Top Breadcrumb Navigation -->
    <nav aria-label="Breadcrumb" class="bg-white rounded-2xl border border-sanad-border px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 shadow-sm">
        <ol class="flex items-center gap-2 text-xs sm:text-sm font-bold">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="text-slate-500 hover:text-sanad-primary transition">
                    {{ $isAr ? 'لوحة مدير النظام' : 'Admin Dashboard' }}
                </a>
            </li>
            @if($activeTab !== 'overview')
                <li class="text-slate-300">/</li>
                <li class="text-sanad-primary font-black">{{ $currentTitle }}</li>
            @else
                <li class="text-slate-300">/</li>
                <li class="text-sanad-primary font-black">{{ $sectionTitles['overview'] }}</li>
            @endif
        </ol>

        @if($activeTab !== 'baskets')
            <a href="{{ route('admin.section', ['section' => 'baskets']) }}"
               class="px-3.5 py-1.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition">
                + {{ $isAr ? 'إنشاء / تعديل سلة' : 'Build / Edit Basket' }}
            </a>
        @endif
    </nav>

    @if($notice)
        <div class="rounded-2xl bg-sanad-emeraldLight border border-sanad-emerald/35 text-sanad-emeraldDark px-4 py-3 text-sm font-bold">
            ✓ {{ $notice }}
        </div>
    @endif

    {{-- ==================== OVERVIEW TAB ==================== --}}
    @if($activeTab === 'overview')
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-sanad-border p-5">
                <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'الطلبات المدفوعة' : 'Paid Orders' }}</div>
                <div class="text-3xl font-black text-sanad-primary mt-1 ltr-num">{{ $kpis['paid_orders'] }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-sanad-border p-5">
                <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'إجمالي الإهداءات (USD)' : 'Total Gifting (USD)' }}</div>
                <div class="text-3xl font-black text-sanad-emerald mt-1 ltr-num">${{ number_format($kpis['revenue_usd'], 2) }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-sanad-border p-5">
                <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'تسليم Blind OTP / استثنائي' : 'Blind OTP / Exceptions' }}</div>
                <div class="text-2xl font-black mt-1 ltr-num">
                    <span class="text-sanad-emerald">{{ $kpis['delivered_otp'] }}</span>
                    <span class="text-slate-300">/</span>
                    <span class="text-sanad-gold">{{ $kpis['delivered_exception'] }}</span>
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-sanad-border p-5">
                <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'الأسر الموثقة (Blind Pool)' : 'Verified Blind Pool' }}</div>
                <div class="text-3xl font-black text-sanad-primary mt-1 ltr-num">{{ $kpis['beneficiaries'] }}</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-sanad-border p-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-sanad-primary text-base">{{ $isAr ? 'التحكم السريع بعدّاد مرات الطلب' : 'Global Orders Counter Control' }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">{{ $isAr ? 'إظهار أو إخفاء شارة مرات الطلب على الصفحة الرئيسية للمتجر.' : 'Show or hide the orders_count badge across the public storefront.' }}</p>
            </div>
            <button wire:click="toggleGlobalCounter"
                    class="px-5 py-2.5 rounded-xl text-xs font-extrabold transition {{ $showCounterGlobally ? 'bg-sanad-emerald text-white' : 'bg-slate-200 text-slate-700' }}">
                {{ $showCounterGlobally ? ($isAr ? 'العداد مفعّل (ON)' : 'Counter ON') : ($isAr ? 'العداد مخفي (OFF)' : 'Counter OFF') }}
            </button>
        </div>

    {{-- ==================== BASKETS BUILDER (CREATE & EDIT COMPONENTS) ==================== --}}
    @elseif($activeTab === 'baskets')
        <div class="bg-white rounded-2xl border border-sanad-gold/50 p-6 space-y-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-sanad-border pb-3">
                <div>
                    <h2 class="text-base font-black text-sanad-primary">
                        🎁 {{ $editingBasketId ? ($isAr ? 'تعديل السلة ومكوناتها' : 'Edit Basket & Contents') : ($isAr ? 'إنشاء سلة جديدة من الأصناف المدخلة مسبقاً' : 'Create New Basket from Existing Items') }}
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $isAr ? 'اختر التصنيف الرئيسي للسلة وأضف مكوناتها من الأصناف المدخلة مسبقاً.' : 'Select the main category and compose the basket from pre-entered items.' }}
                    </p>
                </div>
                @if($editingBasketId)
                    <button type="button" wire:click="resetBasketForm" class="px-3 py-1.5 rounded-xl border border-sanad-border text-xs font-bold text-slate-600">
                        + {{ $isAr ? 'سلة جديدة' : 'New Basket' }}
                    </button>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'اسم السلة (عربي)' : 'Basket Name (AR)' }}</label>
                    <input type="text" wire:model="basketNameAr" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-xs font-semibold">
                    @error('basketNameAr') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'اسم السلة (إنجليزي)' : 'Basket Name (EN)' }}</label>
                    <input type="text" wire:model="basketNameEn" dir="ltr" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-xs font-semibold">
                    @error('basketNameEn') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'التصنيف الرئيسي' : 'Main Category' }}</label>
                    <select wire:model="basketCategoryId" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2.5 text-xs font-bold">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->localized('name') }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'السعر الأساسي (USD)' : 'Base Price (USD)' }}</label>
                    <input type="number" step="0.5" wire:model="basketPriceUsd" dir="ltr" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-xs font-bold">
                </div>
                <div class="md:col-span-4">
                    <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'وصف مختصر للسلة' : 'Short Description' }}</label>
                    <input type="text" wire:model="basketShortDescAr" placeholder="{{ $isAr ? 'مثال: سلة متكاملة تكفي أسرة لمدة أسبوعين...' : 'Short description...' }}"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-xs font-medium">
                </div>
            </div>

            <!-- Add Components from Pre-entered Items -->
            <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4 space-y-3">
                <div class="text-xs font-extrabold text-sanad-primary">
                    📦 {{ $isAr ? 'إضافة أصناف داخل السلة (من الأصناف المدخلة مسبقاً)' : 'Add Components from Existing Items' }}
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-end">
                    <div class="sm:col-span-5">
                        <select wire:model="selectedPresetItemId" class="w-full rounded-xl border border-sanad-border bg-white px-3 py-2 text-xs font-bold">
                            <option value="">{{ $isAr ? '— اختر صنفاً من الأصناف المسجلة —' : '— Select pre-entered item —' }}</option>
                            @foreach($presetItems as $pi)
                                <option value="{{ $pi->id }}">{{ $pi->localized('name') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-3">
                        <input type="text" wire:model="presetQuantityLabelAr" placeholder="{{ $isAr ? 'الكمية (مثال: 5 كجم)' : 'Qty label (AR)' }}" class="w-full rounded-xl border border-sanad-border bg-white px-3 py-2 text-xs font-semibold">
                    </div>
                    <div class="sm:col-span-2">
                        <input type="text" wire:model="presetQuantityLabelEn" dir="ltr" placeholder="5 kg" class="w-full rounded-xl border border-sanad-border bg-white px-3 py-2 text-xs font-semibold">
                    </div>
                    <div class="sm:col-span-2">
                        <button type="button" wire:click="addPresetComponentToBasket" class="w-full py-2 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition">
                            + {{ $isAr ? 'إضافة' : 'Add' }}
                        </button>
                    </div>
                </div>

                @error('basketComponentRows') <div class="text-xs text-red-600 font-bold">{{ $message }}</div> @enderror

                @if(!empty($basketComponentRows))
                    <ul class="divide-y divide-sanad-border bg-white rounded-xl border border-sanad-border overflow-hidden">
                        @foreach($basketComponentRows as $idx => $row)
                            <li class="px-4 py-2.5 flex items-center justify-between gap-3 text-xs">
                                <span class="font-bold text-sanad-primary">{{ $isAr ? $row['label_ar'] : $row['label_en'] }}</span>
                                <div class="flex items-center gap-3">
                                    <span class="px-2.5 py-0.5 rounded-lg bg-sanad-goldLight text-sanad-goldDark font-bold">{{ $isAr ? $row['quantity_label_ar'] : $row['quantity_label_en'] }}</span>
                                    <button type="button" wire:click="removeBasketComponentRow({{ $idx }})" class="text-red-600 font-black hover:underline">✕</button>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="flex justify-end">
                <button type="button" wire:click="saveBasket" class="px-6 py-2.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                    ✓ {{ $editingBasketId ? ($isAr ? 'حفظ تعديلات السلة' : 'Save Basket Changes') : ($isAr ? 'إنشاء السلة وحفظها' : 'Create & Save Basket') }}
                </button>
            </div>
        </div>

        <!-- Existing Baskets List (Click to Edit Components) -->
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-5 py-3.5 border-b border-sanad-border font-extrabold text-sanad-primary text-sm">
                {{ $isAr ? 'السلال الحالية (اضغط تعديل لتغيير أصناف السلة أو تصنيفها)' : 'Existing Baskets (Click Edit to Modify Items)' }}
            </div>
            <div class="divide-y divide-sanad-border">
                @foreach($basketsList as $b)
                    <div class="p-4 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <div class="font-extrabold text-sanad-primary text-sm">{{ $b->localized('name') }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">
                                {{ $b->category?->localized('name') }} • <span class="ltr-num font-bold">${{ number_format((float) $b->price_usd, 2) }}</span> • {{ $b->basketItems->count() }} {{ $isAr ? 'أصناف داخل السلة' : 'items' }}
                            </div>
                        </div>
                        <button type="button" wire:click="editBasket({{ $b->id }})" class="px-4 py-2 rounded-xl bg-sanad-primaryLight text-sanad-primary text-xs font-extrabold hover:bg-sanad-primary hover:text-white transition">
                            ✎ {{ $isAr ? 'تعديل السلة وأصنافها' : 'Edit Basket Items' }}
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

    {{-- ==================== CATALOG & STOCK TAB ==================== --}}
    @elseif($activeTab === 'catalog')
        <!-- Create New Item -->
        <div class="bg-white rounded-2xl border border-sanad-border p-6 space-y-4">
            <h2 class="text-sm font-black text-sanad-primary">{{ $isAr ? 'إضافة سلة أو صنف جديد' : 'Add New Basket or Item' }}</h2>
            <form wire:submit="createItem" class="grid grid-cols-1 md:grid-cols-6 gap-3 items-end">
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'الاسم بالعربية' : 'Arabic Name' }}</label>
                    <input type="text" wire:model="newItemNameAr" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-semibold">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'الاسم بالإنجليزية' : 'English Name' }}</label>
                    <input type="text" wire:model="newItemNameEn" dir="ltr" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-semibold">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'التصنيف' : 'Category' }}</label>
                    <select wire:model="newItemCategoryId" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->localized('name') }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'النوع' : 'Type' }}</label>
                    <select wire:model="newItemType" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                        <option value="basket">Basket</option>
                        <option value="single_item">Single Item</option>
                        <option value="custom_basket">Custom Basket</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">USD</label>
                    <input type="number" step="0.5" wire:model="newItemPriceUsd" dir="ltr" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                </div>
                <button type="submit" class="py-2 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition">
                    + {{ $isAr ? 'إضافة الصنف' : 'Create' }}
                </button>
            </form>
        </div>

        <!-- Items Counter Toggle -->
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden">
            <div class="px-5 py-3.5 border-b border-sanad-border font-extrabold text-sanad-primary text-sm">{{ $isAr ? 'الأصناف وعدّاد الطلبات' : 'Items & Counter Visibility' }}</div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'الصنف' : 'Item' }}</th>
                            <th class="px-4 py-3 text-center">USD</th>
                            <th class="px-4 py-3 text-center">orders_count</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'إظهار العداد' : 'Counter' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @foreach($items as $item)
                            <tr>
                                <td class="px-4 py-3 font-bold">{{ $item->localized('name') }}</td>
                                <td class="px-4 py-3 text-center ltr-num">${{ number_format((float) $item->price_usd, 2) }}</td>
                                <td class="px-4 py-3 text-center font-black text-sanad-emerald ltr-num">{{ $item->orders_count }}</td>
                                <td class="px-4 py-3 text-end">
                                    <button wire:click="toggleItemCounter({{ $item->id }})" class="px-3 py-1 rounded-lg text-xs font-bold {{ $item->show_orders_count ? 'bg-sanad-emeraldLight text-sanad-emerald' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $item->show_orders_count ? ($isAr ? 'ظاهر' : 'Visible') : ($isAr ? 'مخفي' : 'Hidden') }}
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Per-Governorate Stock Manager -->
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden">
            <div class="px-5 py-3.5 border-b border-sanad-border font-extrabold text-sanad-primary text-sm">{{ $isAr ? 'إدارة المخزون حسب المحافظة' : 'Per-Governorate Stock Control' }}</div>
            <div class="overflow-x-auto max-h-96">
                <table class="w-full text-xs">
                    <thead class="bg-sanad-surface text-slate-500 sticky top-0">
                        <tr>
                            <th class="px-4 py-2.5 text-start">{{ $isAr ? 'الصنف' : 'Item' }}</th>
                            <th class="px-4 py-2.5 text-start">{{ $isAr ? 'المحافظة' : 'Governorate' }}</th>
                            <th class="px-4 py-2.5 text-center">{{ $isAr ? 'الحالة' : 'Status' }}</th>
                            <th class="px-4 py-2.5 text-end">{{ $isAr ? 'الكمية المتاحة' : 'Quantity' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @foreach($stocks as $st)
                            <tr>
                                <td class="px-4 py-2 font-bold">{{ $st->item?->localized('name') }}</td>
                                <td class="px-4 py-2">{{ $st->governorate?->localized('name') }}</td>
                                <td class="px-4 py-2 text-center font-bold">{{ $st->availability_status }}</td>
                                <td class="px-4 py-2 text-end">
                                    <div class="inline-flex items-center gap-1.5">
                                        <input type="number" min="0" wire:model="stockEdits.{{ $st->id }}" dir="ltr" class="w-20 rounded-lg border border-sanad-border px-2 py-1 text-center font-bold">
                                        <button wire:click="updateStock({{ $st->id }})" class="px-2.5 py-1 rounded-lg bg-sanad-primary text-white font-bold">{{ $isAr ? 'حفظ' : 'Save' }}</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    {{-- ==================== DELIVERY PRICING TAB ==================== --}}
    @elseif($activeTab === 'pricing')
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden">
            <div class="px-5 py-4 border-b border-sanad-border font-extrabold text-sanad-primary text-sm">
                {{ $isAr ? 'تسعيرة التوصيل الهرمية للمحافظات الخمس (USD)' : 'Hierarchical Governorate Delivery Fees (USD)' }}
            </div>
            <div class="divide-y divide-sanad-border">
                @foreach($governorates as $gov)
                    <div class="p-4 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <div class="font-extrabold text-sanad-primary">{{ $gov->localized('name') }}</div>
                            <div class="text-xs text-slate-500">{{ $gov->cities->pluck($isAr ? 'name_ar' : 'name_en')->implode(' • ') }}</div>
                        </div>
                        <div class="flex items-center gap-2">
                            <input type="number" step="0.5" wire:model="govFeeEdits.{{ $gov->id }}" dir="ltr" class="w-24 rounded-xl border border-sanad-border bg-sanad-surface px-3 py-1.5 text-sm font-bold text-center">
                            <button wire:click="updateGovernorateFee({{ $gov->id }})" class="px-4 py-1.5 rounded-xl bg-sanad-emerald text-white text-xs font-extrabold">{{ $isAr ? 'تحديث' : 'Update' }}</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    {{-- ==================== BENEFICIARY POOL TAB ==================== --}}
    @elseif($activeTab === 'beneficiaries')
        <div class="bg-white rounded-2xl border border-sanad-border p-6 space-y-4">
            <h2 class="text-sm font-black text-sanad-primary">{{ $isAr ? 'إضافة أسرة موثقة لسجل «لا أعرف عائلة معينة» (مشفر)' : 'Add Verified Family to Encrypted Blind Pool' }}</h2>
            <form wire:submit="addBeneficiary" class="grid grid-cols-1 md:grid-cols-6 gap-3 items-end">
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'اسم الأسرة (يُشفّر)' : 'Family Name (Encrypted)' }}</label>
                    <input type="text" wire:model="benName" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-semibold">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'جوال فلسطيني' : 'Palestinian Phone' }}</label>
                    <input type="text" wire:model="benPhone" dir="ltr" placeholder="0599..." class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                    @error('benPhone') <span class="text-[11px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'المحافظة' : 'Governorate' }}</label>
                    <select wire:model="benGovernorateId" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                        @foreach($governorates as $g)
                            <option value="{{ $g->id }}">{{ $g->localized('name') }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'عدد الأفراد' : 'Family Size' }}</label>
                    <input type="number" wire:model="benFamilySize" dir="ltr" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'فترة التبريد (يوم)' : 'Cooldown (Days)' }}</label>
                    <input type="number" wire:model="benCooldownDays" dir="ltr" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                </div>
                <button type="submit" class="py-2 rounded-xl bg-sanad-gold text-white text-xs font-extrabold">+ {{ $isAr ? 'إضافة للسجل' : 'Add Family' }}</button>
            </form>
        </div>

        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden">
            <table class="w-full text-xs sm:text-sm">
                <thead class="bg-sanad-surface text-xs text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'الرمز المجهول' : 'Code' }}</th>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'المحافظة' : 'Governorate' }}</th>
                        <th class="px-4 py-3 text-center">{{ $isAr ? 'الأفراد' : 'Size' }}</th>
                        <th class="px-4 py-3 text-center">{{ $isAr ? 'التبريد' : 'Cooldown' }}</th>
                        <th class="px-4 py-3 text-end">{{ $isAr ? 'الحالة' : 'Status' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sanad-border">
                    @foreach($beneficiaries as $ben)
                        <tr>
                            <td class="px-4 py-3 font-extrabold text-sanad-primary ltr-num">{{ $ben->code }}</td>
                            <td class="px-4 py-3">{{ $ben->governorate?->localized('name') }}</td>
                            <td class="px-4 py-3 text-center ltr-num">{{ $ben->family_size }}</td>
                            <td class="px-4 py-3 text-center">
                                @if($ben->isInCooldown())
                                    <span class="px-2 py-0.5 rounded-full bg-sanad-goldLight text-sanad-goldDark text-xs font-bold">{{ $isAr ? 'في فترة تبريد' : 'In Cooldown' }}</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-sanad-emeraldLight text-sanad-emerald text-xs font-bold">{{ $isAr ? 'مؤهلة' : 'Eligible' }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-end">
                                <button wire:click="toggleBeneficiaryActive({{ $ben->id }})" class="px-3 py-1 rounded-lg text-xs font-bold {{ $ben->is_active ? 'bg-sanad-emeraldLight text-sanad-emerald' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $ben->is_active ? ($isAr ? 'نشطة' : 'Active') : ($isAr ? 'موقوفة' : 'Paused') }}
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    {{-- ==================== ORDERS & EXCEPTIONS TAB ==================== --}}
    @elseif($activeTab === 'orders')
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'الطلب' : 'Order' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المحافظة' : 'Gov' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الدفع / التسليم' : 'Status' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'إسناد لموزع' : 'Assign Distributor' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'حوكمة' : 'Governance' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($recentOrders as $order)
                            <tr>
                                <td class="px-4 py-3 font-extrabold text-sanad-primary ltr-num">{{ $order->order_number }}</td>
                                <td class="px-4 py-3">{{ $order->governorate?->localized('name') }}</td>
                                <td class="px-4 py-3 text-center text-xs font-bold">{{ $order->payment_status }} / {{ $order->delivery_status }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-1.5">
                                        <select wire:model="orderDistributor.{{ $order->id }}" class="rounded-lg border border-sanad-border px-2 py-1 text-xs">
                                            <option value="">{{ $order->distributor?->name ?? '—' }}</option>
                                            @foreach($distributors as $dist)
                                                <option value="{{ $dist->id }}">{{ $dist->name }}</option>
                                            @endforeach
                                        </select>
                                        <button wire:click="assignDistributor({{ $order->id }})" class="px-2.5 py-1 rounded-lg bg-sanad-primary text-white text-xs font-bold">{{ $isAr ? 'إسناد' : 'Assign' }}</button>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-end space-x-1 rtl:space-x-reverse">
                                    @if($order->payment_status === 'paid' && !in_array($order->delivery_status, ['delivered_otp', 'delivered_exception'], true))
                                        <button wire:click="approveExceptionDelivery({{ $order->id }})" class="px-2.5 py-1 rounded-lg bg-sanad-goldLight border border-sanad-gold text-sanad-primary text-xs font-bold">{{ $isAr ? 'تسليم استثنائي' : 'Exception' }}</button>
                                        <button wire:click="refundOrder({{ $order->id }})" class="px-2.5 py-1 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs font-bold">{{ $isAr ? 'استرجاع' : 'Refund' }}</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">{{ $isAr ? 'لا توجد طلبات بعد.' : 'No orders yet.' }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    {{-- ==================== SMS & SETTINGS TAB ==================== --}}
    @elseif($activeTab === 'sms-settings')
        <form wire:submit="saveSmsAndSettings" class="bg-white rounded-2xl border border-sanad-border p-6 space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'الحد الأقصى لمحاولات Blind OTP' : 'Max Blind OTP Attempts' }}</label>
                    <input type="number" wire:model="otpMaxAttempts" dir="ltr" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'فترة التبريد الافتراضية (أيام)' : 'Default Blind Pool Cooldown (Days)' }}</label>
                    <input type="number" wire:model="defaultCooldownDays" dir="ltr" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-bold">
                </div>
            </div>
            @foreach($smsTemplates as $tpl)
                <div>
                    <label class="block text-xs font-extrabold text-sanad-primary mb-1">{{ $tpl->localized('name') }}</label>
                    <textarea wire:model="smsBodiesAr.{{ $tpl->id }}" rows="2" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-sm"></textarea>
                </div>
            @endforeach
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-sanad-primary text-white text-xs font-extrabold">{{ $isAr ? 'حفظ الإعدادات والقوالب' : 'Save Settings & Templates' }}</button>
        </form>

    {{-- ==================== CONTACT TICKETS TAB ==================== --}}
    @elseif($activeTab === 'contacts')
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden">
            <table class="w-full text-xs sm:text-sm">
                <thead class="bg-sanad-surface text-xs text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'التذكرة' : 'Ticket' }}</th>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'المرسل' : 'Sender' }}</th>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'الموضوع والرسالة' : 'Subject & Message' }}</th>
                        <th class="px-4 py-3 text-end">{{ $isAr ? 'الحالة' : 'Status' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sanad-border">
                    @forelse($contactMessages as $msg)
                        <tr>
                            <td class="px-4 py-3 font-extrabold text-sanad-primary ltr-num">{{ $msg->ticket_number }}</td>
                            <td class="px-4 py-3">
                                <div class="font-bold">{{ $msg->name }}</div>
                                <div class="text-xs text-slate-500 ltr-num">{{ $msg->email }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-bold">{{ $msg->subject }}</div>
                                <div class="text-xs text-slate-600">{{ $msg->message }}</div>
                            </td>
                            <td class="px-4 py-3 text-end">
                                @if($msg->status !== 'resolved')
                                    <button wire:click="markTicketResolved({{ $msg->id }})" class="px-3 py-1 rounded-lg bg-sanad-emerald text-white text-xs font-bold">{{ $isAr ? 'تم الحل' : 'Resolve' }}</button>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-sanad-emeraldLight text-sanad-emerald text-xs font-bold">✓ {{ $isAr ? 'مغلقة' : 'Resolved' }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-8 text-center text-slate-400">{{ $isAr ? 'لا توجد رسائل تواصل بعد.' : 'No contact tickets yet.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>
