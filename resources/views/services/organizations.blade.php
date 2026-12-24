@extends('layouts.app')

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
    <!-- Hero Banner -->
    <section class="p-8 sm:p-10 rounded-3xl bg-gradient-to-r from-sanad-primary via-sanad-primaryDark to-sanad-emerald text-white shadow-xl shadow-sanad-primary/15 relative overflow-hidden">
        <div class="max-w-3xl space-y-4">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/15 border border-white/25 text-xs font-extrabold">
                ✦ {{ $isAr ? 'خدمات المؤسسات والجمعيات' : 'For Organizations & Charities' }}
            </span>
            <h1 class="text-2xl sm:text-4xl font-black leading-tight">
                {{ $isAr ? 'إدارة حملات الإهداء والكميات بشفافية وتقارير إغلاق دقيقة' : 'Run Bulk Solidarity Campaigns with Live Tracking & Closure Reports' }}
            </h1>
            <p class="text-sm sm:text-base text-white/85 leading-relaxed font-medium">
                {{ $isAr
                    ? 'تمكّن منصة أهل وسند المؤسسات والجمعيات والمبادرات الخيرية من تنفيذ حملات توزيع السلال الغذائية والأصناف الأساسية في محافظات قطاع غزة الخمس بأعلى معايير الحوكمة وحفظ الكرامة.'
                    : 'Wa Sanad empowers NGOs, charities, and corporate donors to execute bulk food basket and essential item campaigns across all 5 Gaza governorates with complete governance and dignity.' }}
            </p>
            <div class="pt-2 flex flex-wrap gap-3">
                <a href="{{ route('organization.dashboard') }}" class="btn-shimmer px-6 py-3 rounded-2xl bg-sanad-gold text-white font-extrabold text-sm hover:bg-sanad-goldDark transition shadow-md">
                    {{ $isAr ? 'الدخول إلى بوابة المؤسسات' : 'Open Organization Portal' }}
                </a>
                <a href="{{ route('contact') }}" class="px-6 py-3 rounded-2xl bg-white/15 border border-white/30 text-white font-extrabold text-sm hover:bg-white/25 transition">
                    {{ $isAr ? 'طلب حساب مؤسسة جديد' : 'Request an Organization Account' }}
                </a>
            </div>
        </div>
    </section>

    <!-- Key Capabilities -->
    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @php
            $features = [
                [
                    'icon' => '01',
                    'title' => $isAr ? 'استيراد Excel ثنائي اللغة' : 'Bilingual Excel Imports',
                    'desc' => $isAr ? 'قالب جاهز (عربي/إنجليزي) يتحقق تلقائياً من صيغة الأرقام الفلسطينية وكشف التكرار وتوفر المخزون حسب المحافظة عبر Queues.' : 'Ready AR/EN template with automated Palestinian phone validation, duplicate detection, and governorate stock checks via queues.',
                ],
                [
                    'icon' => '02',
                    'title' => $isAr ? 'طلبات سلال أو صنف منفرد' : 'Baskets or Single Items',
                    'desc' => $isAr ? 'إمكانية طلب مئات السلال الغذائية المتكاملة أو صنف أساسي منفرد (مثل أكياس الطحين أو الزيت أو حليب الأطفال).' : 'Order bulk curated baskets or single essential items like flour sacks, cooking oil, or infant care packs.',
                ],
                [
                    'icon' => '03',
                    'title' => $isAr ? 'متابعة التسليم لحظياً' : 'Live Batch Tracking',
                    'desc' => $isAr ? 'تقسيم الدفعة تلقائياً حسب المحافظة والمدينة ومتابعة نسب التسليم المؤكد عبر Blind OTP أولاً بأول.' : 'Automatic batching by governorate and city with real-time Blind OTP delivery progress monitoring.',
                ],
                [
                    'icon' => '04',
                    'title' => $isAr ? 'تقارير إغلاق معتمدة' : 'Auditable Closure Reports',
                    'desc' => $isAr ? 'تصدير تقارير إغلاق (CSV/Excel) تفصل بوضوح بين التسليم الموثق بـ Blind OTP والتسليم الاستثنائي المعتمد من المشرف.' : 'Export closure reports clearly separating Blind OTP verified deliveries from supervisor-approved exceptions.',
                ],
            ];
        @endphp
        @foreach($features as $f)
            <div class="sanad-card bg-white rounded-3xl border border-sanad-border p-6 space-y-3">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-sanad-primary to-sanad-emerald text-white font-black text-sm flex items-center justify-center ltr-num">{{ $f['icon'] }}</div>
                <h2 class="text-base font-extrabold text-sanad-primary">{{ $f['title'] }}</h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-medium">{{ $f['desc'] }}</p>
            </div>
        @endforeach
    </section>

    <!-- Governance Note -->
    <section class="bg-white rounded-3xl border border-sanad-gold/50 p-7 flex flex-col md:flex-row items-center justify-between gap-6 shadow-sm">
        <div class="space-y-1.5">
            <h3 class="text-lg font-black text-sanad-primary">
                ✦ {{ $isAr ? 'حوكمة مالية وتثبيت أسعار لحظة الدفع' : 'Financial Governance & Locked Price Snapshots' }}
            </h3>
            <p class="text-sm text-slate-600 leading-relaxed">
                {{ $isAr
                    ? 'يتم تثبيت أسعار الأصناف وسعر الصرف (Price & FX Snapshots) بعملات USD / EUR / JOD / ILS لحظة اعتماد الدفعة، مع تشفير كامل لبيانات المستفيدين.'
                    : 'Item prices and FX rates (USD, EUR, JOD, ILS) are immutably locked at payment with full encryption of beneficiary records.' }}
            </p>
        </div>
        <a href="{{ route('contact') }}" class="shrink-0 btn-shimmer px-6 py-3 rounded-2xl bg-gradient-to-r from-sanad-primary to-sanad-emerald text-white font-extrabold text-sm">
            {{ $isAr ? 'تواصل مع فريق المؤسسات' : 'Contact Institutional Team' }}
        </a>
    </section>
</div>
@endsection
