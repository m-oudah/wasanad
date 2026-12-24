@extends('layouts.app')

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
    <!-- Hero Banner -->
    <section class="p-8 sm:p-10 rounded-3xl bg-gradient-to-r from-sanad-emerald via-sanad-primaryDark to-sanad-primary text-white shadow-xl shadow-sanad-emerald/15 relative overflow-hidden">
        <div class="max-w-3xl space-y-4">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/15 border border-white/25 text-xs font-extrabold">
                ✓ {{ $isAr ? 'خدمات الموزعين الميدانيين (PWA)' : 'For Field Distributors (PWA)' }}
            </span>
            <h1 class="text-2xl sm:text-4xl font-black leading-tight">
                {{ $isAr ? 'تسليم ميداني كريم وتوثيق أعمى يعمل حتى مع ضعف الشبكة' : 'Dignified Field Delivery with Low-Bandwidth Blind OTP Verification' }}
            </h1>
            <p class="text-sm sm:text-base text-white/85 leading-relaxed font-medium">
                {{ $isAr
                    ? 'صُممت بوابة الموزع الميداني في أهل وسند لتكون خفيفة وسريعة على الهواتف الذكية في قطاع غزة، مع توثيق التسليم عبر Blind OTP دون الحاجة لتصوير وجوه المستفيدين.'
                    : 'Our Distributor PWA is engineered for low-bandwidth mobile networks across Gaza, enabling fast Blind OTP handover verification without photographing recipients.' }}
            </p>
            <div class="pt-2 flex flex-wrap gap-3">
                <a href="{{ route('distributor.portal') }}" class="btn-shimmer px-6 py-3 rounded-2xl bg-sanad-gold text-white font-extrabold text-sm hover:bg-sanad-goldDark transition shadow-md">
                    {{ $isAr ? 'الدخول إلى بوابة الموزع' : 'Open Distributor PWA' }}
                </a>
                <a href="{{ route('contact') }}" class="px-6 py-3 rounded-2xl bg-white/15 border border-white/30 text-white font-extrabold text-sm hover:bg-white/25 transition">
                    {{ $isAr ? 'انضم كموزع ميداني' : 'Apply as a Field Distributor' }}
                </a>
            </div>
        </div>
    </section>

    <!-- Distributor Workflow Cards -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @php
            $cards = [
                [
                    'num' => '01',
                    'title' => $isAr ? 'تطبيق ويب خفيف (PWA)' : 'Lightweight Mobile PWA',
                    'desc' => $isAr ? 'واجهة بسيطة وسريعة تستهلك أقل قدر من البيانات وتعمل بكفاءة على الجوال في كافة المحافظات الخمس.' : 'Ultra-light mobile web app designed to stay responsive even under weak network connectivity.',
                ],
                [
                    'num' => '02',
                    'title' => $isAr ? 'تحقق أعمى آمن (Blind OTP)' : 'Secure Blind OTP Check',
                    'desc' => $isAr ? 'لا يرى الموزع الرمز السري مسبقاً؛ بل يتسلمه من المستفيد لحظة التسليم ويدخله للتحقق الفوري عبر تشفير Hash::check.' : 'Distributors never see the code in advance; they enter the recipient’s SMS code at handover for instant verification.',
                ],
                [
                    'num' => '03',
                    'title' => $isAr ? 'معالجة الحالات الاستثنائية' : 'Supervisor Exception Protocol',
                    'desc' => $isAr ? 'عند انقطاع شبكة الجوال لدى المستفيد، يمكن للمشرف الميداني اعتماد تسليم استثنائي موثق يظهر بوضوح في التقارير.' : 'When recipient SMS networks are down, field supervisors can approve an audited exceptional delivery.',
                ],
            ];
        @endphp
        @foreach($cards as $c)
            <div class="sanad-card bg-white rounded-3xl border border-sanad-border p-6 space-y-3">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-sanad-emerald to-sanad-primary text-white font-black text-sm flex items-center justify-center ltr-num">{{ $c['num'] }}</div>
                <h2 class="text-base font-extrabold text-sanad-primary">{{ $c['title'] }}</h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-medium">{{ $c['desc'] }}</p>
            </div>
        @endforeach
    </section>

    <!-- Dignity Charter -->
    <section class="bg-sanad-goldLight/70 rounded-3xl border border-sanad-gold/50 p-7 flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="space-y-1.5">
            <h3 class="text-lg font-black text-sanad-primary">
                ✦ {{ $isAr ? 'ميثاق الكرامة للموزع الميداني' : 'Field Distributor Dignity Charter' }}
            </h3>
            <p class="text-sm text-slate-700 leading-relaxed">
                {{ $isAr
                    ? 'الالتزام بتسليم الهدية بأسلوب لائق وهادئ، ومنع تصوير المستفيدين أو مشاركة بياناتهم، وتأكيد التسليم حصراً عبر رمز Blind OTP.'
                    : 'Deliver every gift calmly and respectfully, never photograph recipients or share personal info, and verify exclusively via Blind OTP.' }}
            </p>
        </div>
        <a href="{{ route('contact') }}" class="shrink-0 btn-shimmer px-6 py-3 rounded-2xl bg-sanad-primary text-white font-extrabold text-sm">
            {{ $isAr ? 'تواصل للانضمام للفريق الميداني' : 'Contact Field Operations' }}
        </a>
    </section>
</div>
@endsection
