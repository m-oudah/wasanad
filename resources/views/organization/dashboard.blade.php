@extends('layouts.dashboard')

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="space-y-6">
    <!-- Organization Workspace Tabs -->
    <div class="bg-white rounded-2xl border border-sanad-border p-2 flex flex-wrap items-center justify-between gap-2 shadow-sm">
        <div class="flex flex-wrap gap-1.5">
            <a href="{{ route('organization.dashboard', ['tab' => 'batches']) }}"
               class="px-4 py-2 rounded-xl text-xs font-extrabold transition {{ $activeTab === 'batches' ? 'bg-sanad-primary text-white shadow-sm' : 'text-slate-600 hover:bg-sanad-surface' }}">
                ▤ {{ $isAr ? 'الدفعات والحملات' : 'Batches & Campaigns' }} ({{ $kpis['batches'] }})
            </a>
            <a href="{{ route('organization.dashboard', ['tab' => 'beneficiaries']) }}"
               class="px-4 py-2 rounded-xl text-xs font-extrabold transition {{ $activeTab === 'beneficiaries' ? 'bg-sanad-emerald text-white shadow-sm' : 'text-slate-600 hover:bg-sanad-surface' }}">
                ✓ {{ $isAr ? 'المستفيدين وسجل الاستفادة' : 'Beneficiaries & History' }} ({{ $kpis['beneficiaries_unique'] }})
            </a>
            <a href="{{ route('organization.dashboard', ['tab' => 'candidates']) }}"
               class="px-4 py-2 rounded-xl text-xs font-extrabold transition {{ $activeTab === 'candidates' ? 'bg-sanad-gold text-white shadow-sm' : 'text-slate-600 hover:bg-sanad-surface' }}">
                ✦ {{ $isAr ? 'مرشحين' : 'Candidates' }} ({{ $kpis['candidates_count'] }})
            </a>
        </div>
        <a href="{{ route('organization.campaigns.create') }}"
           class="px-4 py-2 rounded-xl bg-gradient-to-r from-sanad-primary to-sanad-emerald text-white text-xs font-extrabold shadow-sm hover:opacity-95 transition">
            + {{ $isAr ? 'إنشاء حملة جديدة' : 'Create Campaign' }}
        </a>
    </div>

    <!-- Organization KPIs -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-sanad-border p-5">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'إجمالي الدفعات' : 'Total Batches' }}</div>
            <div class="text-3xl font-black text-sanad-primary mt-1 ltr-num">{{ $kpis['batches'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sanad-border p-5">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'المستفيدون المسجلون' : 'Served Beneficiaries' }}</div>
            <div class="text-3xl font-black text-sanad-slate mt-1 ltr-num">{{ $kpis['beneficiaries_unique'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sanad-border p-5">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'تسليم موثق (Blind OTP)' : 'Blind OTP Verified' }}</div>
            <div class="text-3xl font-black text-sanad-emerald mt-1 ltr-num">{{ $kpis['delivered_otp'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sanad-border p-5">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'مرشحون للاستفادة الجديدة' : 'Active Candidates' }}</div>
            <div class="text-3xl font-black text-sanad-gold mt-1 ltr-num">{{ $kpis['candidates_count'] }}</div>
        </div>
    </div>

    {{-- ==================== TAB 1: BATCHES & CAMPAIGNS ==================== --}}
    @if($activeTab === 'batches')
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Direct Bulk Campaign -->
            <div class="bg-white rounded-2xl border border-sanad-border p-6 space-y-4">
                <h2 class="text-sm font-black text-sanad-primary">
                    ✦ {{ $isAr ? 'طلب كميات مباشر (عبر سجل الأسر الموثقة)' : 'Direct Bulk Campaign (Blind Pool)' }}
                </h2>
                <form method="POST" action="{{ route('organization.bulk') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'عنوان الحملة' : 'Campaign Title' }}</label>
                        <input type="text" name="title" required placeholder="{{ $isAr ? 'حملة طحين — محافظة غزة' : 'Gaza Flour Campaign' }}" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-xs font-semibold">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'السلة / الصنف' : 'Item / Basket' }}</label>
                            <select name="item_id" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-2.5 py-2 text-xs font-bold">
                                @foreach($items as $it)
                                    <option value="{{ $it->id }}">{{ $it->localized('name') }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'المحافظة' : 'Governorate' }}</label>
                            <select name="governorate_id" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-2.5 py-2 text-xs font-bold">
                                @foreach($governorates as $g)
                                    <option value="{{ $g->id }}">{{ $g->localized('name') }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'عدد الأسر' : 'Families' }}</label>
                            <input type="number" name="recipients_count" value="2" min="1" max="50" dir="ltr" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold text-center">
                        </div>
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-sanad-emerald text-white text-xs font-extrabold hover:bg-sanad-emeraldDark transition">
                        {{ $isAr ? 'إنشاء دفعة كميات فورية' : 'Create Bulk Campaign' }}
                    </button>
                </form>
            </div>

            <!-- Bilingual Excel/CSV Import -->
            <div class="bg-white rounded-2xl border border-sanad-border p-6 space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-sm font-black text-sanad-primary">
                        ▤ {{ $isAr ? 'استيراد ملف مستفيدين (Excel / CSV)' : 'Import Recipients File (Excel / CSV)' }}
                    </h2>
                    <a href="{{ route('organization.template') }}" class="text-xs font-extrabold text-sanad-goldDark hover:underline">
                        ↓ {{ $isAr ? 'قالب AR/EN' : 'AR/EN Template' }}
                    </a>
                </div>
                <form method="POST" action="{{ route('organization.import') }}" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'اسم الدفعة' : 'Batch Name' }}</label>
                        <input type="text" name="title" required placeholder="{{ $isAr ? 'قائمة مستفيدي خانيونس' : 'Khan Yunis Recipients List' }}" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-xs font-semibold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'ملف المستفيدين (CSV UTF-8)' : 'CSV File (UTF-8)' }}</label>
                        <input type="file" name="file" accept=".csv,.txt" required class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-1.5 text-xs">
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition">
                        {{ $isAr ? 'رفع ومعالجة عبر Queues' : 'Upload & Process via Queues' }}
                    </button>
                </form>
            </div>
        </div>

        <!-- Batches Table -->
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-sanad-border font-extrabold text-sanad-primary text-sm">
                {{ $isAr ? 'متابعة الدفعات لحظياً وتقارير الإغلاق' : 'Live Batch Tracking & Closure Reports' }}
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'الرمز' : 'Batch Code' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'العنوان' : 'Title' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'نسبة الإنجاز' : 'Progress' }}</th>
                            <th class="px-4 py-3 text-center">OTP / {{ $isAr ? 'استثنائي' : 'Exc.' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الدفع' : 'Payment' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($batches as $batch)
                            <tr>
                                <td class="px-4 py-3 font-extrabold text-sanad-primary ltr-num">{{ $batch->batch_code }}</td>
                                <td class="px-4 py-3 font-bold">{{ $batch->title }}</td>
                                <td class="px-4 py-3">
                                    <div class="w-28 mx-auto">
                                        <div class="h-2 rounded-full bg-sanad-surface border border-sanad-border overflow-hidden">
                                            <div class="h-full bg-sanad-emerald" style="width: {{ $batch->completionPercentage() }}%"></div>
                                        </div>
                                        <div class="text-[10px] text-center font-bold text-slate-500 mt-0.5 ltr-num">{{ $batch->completionPercentage() }}% ({{ $batch->total_recipients }})</div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center font-black ltr-num">
                                    <span class="text-sanad-emerald">{{ $batch->delivered_count }}</span> / <span class="text-sanad-gold">{{ $batch->exception_count }}</span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $batch->payment_status === 'paid' ? 'bg-sanad-emeraldLight text-sanad-emerald' : 'bg-sanad-goldLight text-sanad-goldDark' }}">
                                        {{ $batch->payment_status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-end space-x-1.5 rtl:space-x-reverse">
                                    @if($batch->payment_status !== 'paid' && $batch->total_recipients > 0)
                                        <form method="POST" action="{{ route('organization.batches.pay', $batch) }}" class="inline">
                                            @csrf
                                            <button class="px-3 py-1.5 rounded-lg bg-sanad-emerald text-white text-xs font-bold">
                                                {{ $isAr ? 'اعتماد الدفع وOTP' : 'Pay & Issue OTPs' }}
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('organization.batches.export', $batch) }}" class="inline-block px-3 py-1.5 rounded-lg border border-sanad-border text-xs font-bold text-sanad-primary hover:bg-sanad-surface">
                                        {{ $isAr ? 'تقرير إغلاق CSV' : 'Closure CSV' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400 text-xs">{{ $isAr ? 'لا توجد دفعات بعد.' : 'No batches yet.' }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    {{-- ==================== TAB 2: BENEFICIARIES & PREVIOUS BENEFIT HISTORY ==================== --}}
    @elseif($activeTab === 'beneficiaries')
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-sanad-border flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="font-extrabold text-sanad-primary text-sm">
                        {{ $isAr ? 'جدول المستفيدين وبيانات الاستفادة السابقة' : 'Beneficiaries & Previous Benefit History' }}
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $isAr ? 'يعرض سجل المستفيدين وعدد مرات الاستفادة السابقة وآخر صنف وتاريخ التسليم الموثق.' : 'Tracks served beneficiaries, previous benefit count, last delivered item, and verification status.' }}
                    </p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المستفيد' : 'Beneficiary' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'الجوال' : 'Phone' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المحافظة' : 'Governorate' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'مرات الاستفادة السابقة' : 'Previous Benefits' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'آخر استفادة (الصنف والدفعة)' : 'Last Benefit (Item & Batch)' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'تاريخ آخر استفادة' : 'Last Benefit Date' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'حالة التوثيق' : 'Verification' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($beneficiaryHistory as $ben)
                            <tr>
                                <td class="px-4 py-3 font-extrabold text-sanad-primary">
                                    {{ $ben['label'] }}
                                </td>
                                <td class="px-4 py-3 text-xs font-bold text-slate-600 ltr-num">
                                    {{ $ben['phone'] ?? ($isAr ? 'محمي الخصوصية' : 'Privacy Protected') }}
                                </td>
                                <td class="px-4 py-3">{{ $ben['governorate'] }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full bg-sanad-primaryLight text-sanad-primary font-black text-xs ltr-num">
                                        {{ $ben['benefits_count'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-bold text-sanad-slate">{{ $ben['last_item'] }}</div>
                                    <div class="text-[11px] text-slate-400 ltr-num">{{ $ben['batch_code'] }}</div>
                                </td>
                                <td class="px-4 py-3 text-center text-xs text-slate-600 ltr-num">
                                    {{ $ben['last_date']?->format('Y-m-d') }}
                                </td>
                                <td class="px-4 py-3 text-end">
                                    @if($ben['delivery_status'] === 'delivered_otp')
                                        <span class="px-2.5 py-1 rounded-full bg-sanad-emeraldLight text-sanad-emerald text-xs font-bold">✓ Blind OTP</span>
                                    @elseif($ben['delivery_status'] === 'delivered_exception')
                                        <span class="px-2.5 py-1 rounded-full bg-sanad-goldLight text-sanad-goldDark text-xs font-bold">{{ $isAr ? 'تسليم استثنائي' : 'Exception' }}</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-bold">{{ $ben['delivery_status'] }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400 text-xs">{{ $isAr ? 'لا توجد استفادات مسجلة بعد.' : 'No previous benefits recorded yet.' }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    {{-- ==================== TAB 3: CANDIDATES (NOMINATED FOR NEW BENEFITS) ==================== --}}
    @elseif($activeTab === 'candidates')
        <!-- Add New Candidate Form -->
        <div class="bg-white rounded-2xl border border-sanad-gold/50 p-6 space-y-4 shadow-sm">
            <div>
                <h2 class="text-sm font-black text-sanad-primary">
                    ✦ {{ $isAr ? 'طرح مرشح جديد للاستفادة' : 'Nominate New Candidate for Benefit' }}
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ $isAr ? 'أضف بيانات الشخص أو الأسرة المطروحة للاستفادة الجديدة (تُحفظ البيانات الحساسة مشفّرة بالكامل).' : 'Add a person or family proposed for a new benefit (PII stored encrypted).' }}
                </p>
            </div>

            @if($errors->any())
                <div class="rounded-xl bg-red-50 border border-red-200 text-red-700 px-4 py-2.5 text-xs font-bold">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('organization.candidates.store') }}" class="grid grid-cols-1 md:grid-cols-6 gap-3 items-end">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">{{ $isAr ? 'اسم المرشح / الأسرة' : 'Candidate Name' }}</label>
                    <input type="text" name="full_name" required class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-semibold">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">{{ $isAr ? 'الجوال الفلسطيني' : 'Palestinian Phone' }}</label>
                    <input type="text" name="phone" required dir="ltr" placeholder="0599..." class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">{{ $isAr ? 'المحافظة' : 'Governorate' }}</label>
                    <select name="governorate_id" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-2.5 py-2 text-xs font-bold">
                        @foreach($governorates as $g)
                            <option value="{{ $g->id }}">{{ $g->localized('name') }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">{{ $isAr ? 'الأفراد' : 'Family Size' }}</label>
                    <input type="number" name="family_size" value="5" min="1" max="20" dir="ltr" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold text-center">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">{{ $isAr ? 'الصنف المقترح' : 'Proposed Item' }}</label>
                    <select name="proposed_item_id" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-2.5 py-2 text-xs font-bold">
                        @foreach($items as $it)
                            <option value="{{ $it->id }}">{{ $it->localized('name') }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="py-2 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition">
                    + {{ $isAr ? 'إضافة مرشح' : 'Add Candidate' }}
                </button>
                <div class="md:col-span-6">
                    <input type="text" name="vulnerability_note" placeholder="{{ $isAr ? 'ملاحظة حالة الاحتياج (اختياري — مثال: أسرة نازحة تضم أطفالاً)...' : 'Need / vulnerability note (optional)...' }}"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-xs font-medium">
                </div>
            </form>
        </div>

        <!-- Candidates Table -->
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-sanad-border font-extrabold text-sanad-primary text-sm">
                {{ $isAr ? 'قائمة المرشحين المطروحين للاستفادة الجديدة' : 'Candidates Nominated for New Benefits' }}
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المرشح' : 'Candidate' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'الجوال' : 'Phone' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المحافظة والأفراد' : 'Location & Size' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'الصنف المقترح والملاحظة' : 'Proposed Item & Note' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الحالة' : 'Status' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($candidates as $cand)
                            <tr>
                                <td class="px-4 py-3 font-extrabold text-sanad-primary">{{ $cand->full_name_encrypted }}</td>
                                <td class="px-4 py-3 text-xs font-bold text-slate-600 ltr-num">{{ $cand->phone_encrypted }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-bold">{{ $cand->governorate?->localized('name') }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $isAr ? 'عدد الأفراد:' : 'Size:' }} <span class="ltr-num font-bold">{{ $cand->family_size }}</span></div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-bold text-sanad-emerald">{{ $cand->proposedItem?->localized('name') ?? '—' }}</div>
                                    @if($cand->vulnerability_note)
                                        <div class="text-[11px] text-slate-500 mt-0.5">{{ $cand->vulnerability_note }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @php
                                        $badge = match($cand->status) {
                                            'approved' => ['bg-sanad-emeraldLight text-sanad-emerald', $isAr ? 'معتمد' : 'Approved'],
                                            'converted_to_order' => ['bg-sanad-primaryLight text-sanad-primary', $isAr ? 'تم التحويل لطلب' : 'Converted'],
                                            'rejected' => ['bg-red-50 text-red-600', $isAr ? 'مستبعد' : 'Rejected'],
                                            default => ['bg-sanad-goldLight text-sanad-goldDark', $isAr ? 'مرشح جديد' : 'Nominated'],
                                        };
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $badge[0] }}">{{ $badge[1] }}</span>
                                </td>
                                <td class="px-4 py-3 text-end space-x-1 rtl:space-x-reverse">
                                    @if($cand->status !== 'converted_to_order')
                                        @if($cand->status === 'nominated')
                                            <form method="POST" action="{{ route('organization.candidates.status', $cand) }}" class="inline">
                                                @csrf
                                                <input type="hidden" name="status" value="approved">
                                                <button class="px-2.5 py-1 rounded-lg bg-sanad-emeraldLight text-sanad-emerald text-xs font-bold hover:bg-sanad-emerald hover:text-white transition">
                                                    {{ $isAr ? 'اعتماد' : 'Approve' }}
                                                </button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('organization.candidates.status', $cand) }}" class="inline">
                                            @csrf
                                            <input type="hidden" name="status" value="converted_to_order">
                                            <button class="px-2.5 py-1 rounded-lg bg-sanad-primary text-white text-xs font-bold hover:bg-sanad-primaryDark transition">
                                                {{ $isAr ? 'تحويل لطلب' : 'Convert to Order' }}
                                            </button>
                                        </form>
                                        @if($cand->status !== 'rejected')
                                            <form method="POST" action="{{ route('organization.candidates.status', $cand) }}" class="inline">
                                                @csrf
                                                <input type="hidden" name="status" value="rejected">
                                                <button class="px-2.5 py-1 rounded-lg bg-red-50 text-red-600 text-xs font-bold hover:bg-red-100 transition">
                                                    {{ $isAr ? 'استبعاد' : 'Reject' }}
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        <span class="text-xs font-bold text-slate-400">✓</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400 text-xs">{{ $isAr ? 'لا يوجد مرشحون مضافون حالياً.' : 'No candidates nominated yet.' }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
