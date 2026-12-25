@extends('layouts.app')

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div>
    <!-- Full-Width Gradient Header Banner (Matching Gifts & Organizations Pages) -->
    <section class="bg-gradient-to-br from-[#083D37] via-[#0F6A5F] to-[#19534B] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-6">
            <div class="max-w-2xl space-y-2.5">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/15 border border-sanad-gold/50 text-xs font-extrabold">
                    🏪 {{ $isAr ? 'بوابة المتاجر والموزعين المعتمدين' : 'For Partner Stores & Distribution Points' }}
                </span>
                <h1 class="text-2xl sm:text-4xl font-black leading-tight">
                    {{ $isAr ? 'شركاء التوزيع: متاجر معتمدة لتجهيز وتسليم الهدايا والسلال' : 'Partner Stores Preparing & Handing Over Gifts in Dignity' }}
                </h1>
                <p class="text-sm text-white/85 font-medium leading-relaxed">
                    {{ $isAr
                        ? 'انضم كمتجر أو نقطة توزيع معتمدة في محافظات قطاع غزة الخمس لتجهيز السلال الغذائية والأصناف الأساسية وتسليمها للأسر بكرامة، مع توثيق فوري عبر Blind OTP وتسوية مالية منتظمة بالشيكل.'
                        : 'Join Hadeyati as a certified local store across Gaza’s 5 governorates to prepare food baskets and essential items, hand them over with complete dignity via Blind OTP, and receive transparent settlements in NIS.' }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('distributor.portal') }}"
                   class="btn-shimmer px-6 py-3 rounded-2xl bg-sanad-gold text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-goldDark transition shadow-lg">
                    {{ $isAr ? 'الدخول إلى لوحة المتجر الموزع' : 'Open Store Portal' }}
                </a>
                <a href="{{ route('contact') }}"
                   class="px-5 py-3 rounded-2xl bg-white/15 border border-white/30 text-white text-xs sm:text-sm font-extrabold hover:bg-white/25 transition">
                    {{ $isAr ? 'سجّل متجرك كموزع معتمد' : 'Register Your Store' }}
                </a>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-16">
        <!-- Editorial Showcase 1: Dignified In-Store Handover -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 relative">
                <div class="rounded-3xl overflow-hidden border border-sanad-border shadow-xl shadow-sanad-primary/10 bg-sanad-primaryDark aspect-[4/3] relative group">
                    <img src="{{ asset('images/store-distributor-handover.jpg') }}?v=2"
                         alt="{{ $isAr ? 'متجر معتمد يسلّم سلة هدية مغلفة بعناية لأسرة مستفيدة بخصوصية وكرامة' : 'Certified partner store respectfully handing a gift-wrapped basket over the counter' }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 via-black/25 to-transparent p-5">
                        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-sanad-gold text-white text-xs font-extrabold shadow-sm">
                            ✦ {{ $isAr ? 'استلام كريم داخل المتجر كأي متسوق بلا إحراج أو تصوير' : 'Dignified in-store pickup with zero exposure or photos' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6 space-y-5">
                <div class="inline-flex items-center gap-2 text-xs font-extrabold text-sanad-gold">
                    <span class="w-1 h-4 bg-sanad-gold rounded-full"></span>
                    <span>{{ $isAr ? 'دور المتاجر المعتمدة في هديتي' : 'How Partner Stores Power Hadeyati' }}</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black text-sanad-primary leading-snug">
                    {{ $isAr ? 'متجرك هو جسر العطاء القريب من أهل منطقتك' : 'Your Local Store Is the Trusted Bridge for Your Neighborhood' }}
                </h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed font-medium">
                    {{ $isAr
                        ? 'بدلاً من التعقيد اللوجستي، تعتمد منصة هديتي على شبكة من المتاجر والمحال التموينية الموثوقة في كل محافظة؛ تتلقى الطلبات مباشرة على لوحة المتجر، وتُجهّز السلال والأصناف الطازجة، ليحضر المستفيد ويستلم هديته بهدوء وكرامة عبر رمز Blind OTP أو التوصيل المحلي.'
                        : 'Hadeyati partners directly with trusted local grocery and gift stores in every governorate. Your store receives verified orders on a simple dashboard, prepares fresh baskets and items, and hands them over discreetly via Blind OTP.' }}
                </p>

                <div class="grid grid-cols-3 gap-3 pt-2">
                    <div class="p-4 rounded-2xl bg-sanad-surface border border-sanad-border text-center">
                        <div class="text-xl sm:text-2xl font-black text-sanad-primary ltr-num">5</div>
                        <div class="text-[11px] font-bold text-slate-600 mt-1">{{ $isAr ? 'محافظات مغطاة' : 'Governorates' }}</div>
                    </div>
                    <div class="p-4 rounded-2xl bg-sanad-surface border border-sanad-border text-center">
                        <div class="text-xl sm:text-2xl font-black text-sanad-gold ltr-num">OTP</div>
                        <div class="text-[11px] font-bold text-slate-600 mt-1">{{ $isAr ? 'تسليم موثق وآمن' : 'Verified Handover' }}</div>
                    </div>
                    <div class="p-4 rounded-2xl bg-sanad-surface border border-sanad-border text-center">
                        <div class="text-xl sm:text-2xl font-black text-sanad-emerald ltr-num">₪</div>
                        <div class="text-[11px] font-bold text-slate-600 mt-1">{{ $isAr ? 'تسوية مالية بالشيكل' : 'NIS Settlements' }}</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Editorial Showcase 2: In-Store Order Preparation & Simple POS/PWA -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center bg-white rounded-3xl border border-sanad-border p-6 sm:p-10 shadow-sm">
            <div class="lg:col-span-6 space-y-5 order-2 lg:order-1">
                <div class="inline-flex items-center gap-2 text-xs font-extrabold text-sanad-emerald">
                    <span class="w-1 h-4 bg-sanad-emerald rounded-full"></span>
                    <span>{{ $isAr ? 'إدارة سلسة للطلبات داخل المتجر' : 'Effortless In-Store Order Management' }}</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black text-sanad-primary leading-snug">
                    {{ $isAr ? 'جهّز السلال والطلبات من شاشة خفيفة تعمل على الجوال أو التابلت' : 'Prepare Baskets & Verify Pickups from Any Phone or Tablet' }}
                </h2>
                <ul class="space-y-3.5 text-sm text-slate-700 font-medium">
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-lg bg-sanad-primaryLight text-sanad-primary flex items-center justify-center font-black text-xs shrink-0 mt-0.5">✓</span>
                        <span>{{ $isAr ? 'استقبال فوري لطلبات السلال والأصناف الفردية وحملات المؤسسات المخصصة لمنطقتك.' : 'Instant order notifications for individual gifts, baskets, and institutional campaigns in your area.' }}</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-lg bg-sanad-goldLight text-sanad-goldDark flex items-center justify-center font-black text-xs shrink-0 mt-0.5">✓</span>
                        <span>{{ $isAr ? 'توثيق الاستلام عبر Blind OTP: يُملي المستفيد الرمز السري عند الكاشير لإغلاق الطلب وتثبيت مستحقات المتجر فوراً.' : 'Blind OTP confirmation: the recipient provides their SMS code at the counter to instantly confirm handover and lock store credit.' }}</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-lg bg-sanad-emeraldLight text-sanad-emerald flex items-center justify-center font-black text-xs shrink-0 mt-0.5">✓</span>
                        <span>{{ $isAr ? 'تنشيط الحركة التجارية المحلية بدعم المتاجر داخل قطاع غزة بدلاً من التوريد الخارجي المعقد.' : 'Strengthening the local economy by sourcing directly from trusted partner stores inside Gaza.' }}</span>
                    </li>
                </ul>
                <div class="pt-2">
                    <a href="{{ route('distributor.portal') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                        <span>{{ $isAr ? 'افتح لوحة المتجر الموزع' : 'Open Store Dashboard' }}</span>
                        <span>{{ $isAr ? '←' : '→' }}</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6 order-1 lg:order-2">
                <div class="rounded-3xl overflow-hidden border border-sanad-border shadow-lg aspect-[4/3] relative group">
                    <img src="{{ asset('images/store-distributor-prep.jpg') }}?v=2"
                         alt="{{ $isAr ? 'صاحب متجر يجهز السلال الغذائية والأصناف الأساسية ويرتبها لتسليمها عبر منصة هديتي' : 'Store owner preparing and checking gift-wrapped food baskets on a tablet at the store counter' }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/65 via-black/20 to-transparent p-4">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sanad-primary/90 text-white text-[11px] font-extrabold">
                            🏪 {{ $isAr ? 'تجهيز السلال والهدايا الطازجة داخل المتجر' : 'Fresh in-store basket & gift preparation' }}
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Key Partner Store Capabilities (4 Cards) -->
        <section class="space-y-6">
            <div class="text-center max-w-2xl mx-auto">
                <span class="text-xs font-extrabold text-sanad-gold">{{ $isAr ? 'مزايا الانضمام كمتجر موزع' : 'Partner Store Benefits' }}</span>
                <h2 class="text-2xl sm:text-3xl font-black text-sanad-primary mt-1">
                    {{ $isAr ? 'شراكة تجارية موثوقة وأثر إنساني مستدام' : 'Reliable Store Partnership & Lasting Community Impact' }}
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $cards = [
                        [
                            'num' => '01',
                            'title' => $isAr ? 'تطبيق متجر خفيف (PWA)' : 'Lightweight Store PWA',
                            'desc' => $isAr ? 'لوحة متجر سريعة تعمل على أي جوال أو تابلت داخل المحل حتى مع ضعف الإنترنت.' : 'Fast web app running smoothly on any phone or tablet inside your shop even on weak connections.',
                        ],
                        [
                            'num' => '02',
                            'title' => $isAr ? 'توثيق تسليم أعمى (Blind OTP)' : 'Secure Blind OTP Proof',
                            'desc' => $isAr ? 'يتحقق المتجر من هوية الاستلام عبر رمز SMS سري يقدمه المستفيد دون كشفه مسبقاً.' : 'Confirm every handover via the recipient’s private SMS code without exposing it in advance.',
                        ],
                        [
                            'num' => '03',
                            'title' => $isAr ? 'طلبات أفراد وحملات مؤسسات' : 'Individual & Bulk Orders',
                            'desc' => $isAr ? 'استقبال طلبات السلال الفردية ودفعات المؤسسات الموجهة لمنطقتك لزيادة مبيعات المتجر.' : 'Receive both individual gift orders and institutional batches assigned to your area.',
                        ],
                        [
                            'num' => '04',
                            'title' => $isAr ? 'كشف حساب وتسوية بالشيكل' : 'Clear NIS Settlements',
                            'desc' => $isAr ? 'توثيق تلقائي لكل طلب مُسلّم مع كشف حساب شفاف ومستحقات مثبتة بعملة الشيكل (₪).' : 'Every verified handover is automatically logged with transparent settlement statements in NIS (₪).',
                        ],
                    ];
                @endphp
                @foreach($cards as $c)
                    <div class="sanad-card bg-white rounded-3xl border border-sanad-border p-6 space-y-3">
                        <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-sanad-emerald to-sanad-primary text-white font-black text-sm flex items-center justify-center ltr-num">{{ $c['num'] }}</div>
                        <h3 class="text-base font-extrabold text-sanad-primary">{{ $c['title'] }}</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-medium">{{ $c['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Partner Store Dignity & Quality Charter -->
        <section class="bg-gradient-to-r from-sanad-primaryLight/60 via-white to-sanad-goldLight/60 rounded-3xl border border-sanad-gold/50 p-7 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-6 shadow-sm">
            <div class="space-y-1.5">
                <h3 class="text-lg font-black text-sanad-primary">
                    ✦ {{ $isAr ? 'ميثاق الجودة والكرامة للمتاجر المعتمدة' : 'Partner Store Quality & Dignity Charter' }}
                </h3>
                <p class="text-sm text-slate-600 leading-relaxed max-w-2xl">
                    {{ $isAr
                        ? 'تلتزم جميع المتاجر الشريكة بجودة وتاريخ صلاحية الأصناف، والتغليف اللائق لكل سلة أو هدية، وحسن استقبال الأسر المستفيدة دون أي تصوير أو إحراج، مع تسوية مالية شفافة بالشيكل (₪).'
                        : 'All partner stores commit to fresh product quality, dignified gift wrapping, warm respectful service with zero photography, and transparent financial settlements in NIS (₪).' }}
                </p>
            </div>
            <a href="{{ route('contact') }}" class="shrink-0 btn-shimmer px-6 py-3 rounded-2xl bg-gradient-to-r from-sanad-primary to-sanad-emerald text-white font-extrabold text-sm shadow-md">
                {{ $isAr ? 'سجّل متجرك معنا الآن' : 'Register Your Store Now' }}
            </a>
        </section>
    </div>
</div>
@endsection
