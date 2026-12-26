@extends('layouts.app')

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div>
    <!-- Full-Width Gradient Header Banner (Matching Gifts & Baskets Catalog Style) -->
    <section class="bg-gradient-to-br from-[#083D37] via-[#0F6A5F] to-[#19534B] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-6">
            <div class="max-w-2xl space-y-2.5">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/15 border border-sanad-gold/50 text-xs font-extrabold">
                    ✦ {{ $isAr ? 'خدمات المؤسسات والجمعيات والمبادرات' : 'For Organizations, Charities & Initiatives' }}
                </span>
                <h1 class="text-2xl sm:text-4xl font-black leading-tight">
                    {{ $isAr ? 'بوابة المؤسسات لإدارة وتوزيع الطرود بكرامة' : 'Institutional Parcel Campaigns Delivered in Dignity' }}
                </h1>
                <p class="text-sm text-white/85 font-medium leading-relaxed">
                    {{ $isAr
                        ? 'نفّذ حملات توزيع السلال الغذائية والأصناف الأساسية في محافظات قطاع غزة الخمس عبر معالج Excel ذكي، متابعة لحظية، وتقارير إغلاق معتمدة.'
                        : 'Execute bulk food basket and essential item campaigns across all 5 Gaza governorates with Excel matching, live tracking, and auditable closure reports.' }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('organization.dashboard') }}"
                   class="btn-shimmer px-6 py-3 rounded-2xl bg-sanad-gold text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-goldDark transition shadow-lg">
                    {{ $isAr ? 'الدخول إلى لوحة المؤسسة' : 'Open Organization Portal' }}
                </a>
                <a href="{{ route('contact') }}"
                   class="px-5 py-3 rounded-2xl bg-white/15 border border-white/30 text-white text-xs sm:text-sm font-extrabold hover:bg-white/25 transition">
                    {{ $isAr ? 'طلب حساب مؤسسة' : 'Request Account' }}
                </a>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-16">
        <!-- Editorial Showcase 1: Dignified Field Distribution -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 relative">
                <div class="rounded-3xl overflow-hidden border border-sanad-border shadow-xl shadow-sanad-primary/10 bg-sanad-primaryDark aspect-[4/3] relative group">
                    <img src="{{ asset('images/org-distributing-parcels.jpg') }}?v=4"
                         alt="{{ $isAr ? 'منسق مؤسسة في غزة يسلم كرتونة تموينية كبيرة لمستلم من غزة بكرامة' : 'Organization coordinator in Gaza handing a large food carton to a recipient in dignity' }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 via-black/25 to-transparent p-5">
                        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-sanad-gold text-white text-xs font-extrabold shadow-sm">
                            ✦ {{ $isAr ? 'توزيع ميداني منظم يحفظ خصوصية وكرامة الأسر' : 'Organized field distribution preserving family dignity' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6 space-y-5">
                <div class="inline-flex items-center gap-2 text-xs font-extrabold text-sanad-gold">
                    <span class="w-1 h-4 bg-sanad-gold rounded-full"></span>
                    <span>{{ $isAr ? 'من التخطيط حتى باب الأسرة' : 'From Planning to Family Doorstep' }}</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black text-sanad-primary leading-snug">
                    {{ $isAr ? 'توزيع طرود مؤسسي بلا طوابير وبلا تصوير وجوه' : 'Institutional Distribution Without Queues or Exposure' }}
                </h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed font-medium">
                    {{ $isAr
                        ? 'تتولى فرق التوزيع المعتمدة لدى هديتي تجهيز طرود حملتكم وتوصيلها مباشرة إلى الأسر المستفيدة في الشمال وغزة والوسطى وخانيونس ورفح، مع إثبات تسليم أعمى عبر رمز Blind OTP يضمن وصول كل طرد لمستحقه دون أي إحراج.'
                        : 'Our vetted field coordinators prepare your campaign parcels and deliver them directly to beneficiary families across North, Gaza, Middle, Khan Yunis, and Rafah — verified via Blind OTP with zero face photography.' }}
                </p>

                <div class="grid grid-cols-3 gap-3 pt-2">
                    <div class="p-4 rounded-2xl bg-sanad-surface border border-sanad-border text-center">
                        <div class="text-xl sm:text-2xl font-black text-sanad-primary ltr-num">5</div>
                        <div class="text-[11px] font-bold text-slate-600 mt-1">{{ $isAr ? 'محافظات مغطاة' : 'Governorates' }}</div>
                    </div>
                    <div class="p-4 rounded-2xl bg-sanad-surface border border-sanad-border text-center">
                        <div class="text-xl sm:text-2xl font-black text-sanad-gold ltr-num">OTP</div>
                        <div class="text-[11px] font-bold text-slate-600 mt-1">{{ $isAr ? 'توثيق أعمى آمن' : 'Blind Verification' }}</div>
                    </div>
                    <div class="p-4 rounded-2xl bg-sanad-surface border border-sanad-border text-center">
                        <div class="text-xl sm:text-2xl font-black text-sanad-emerald ltr-num">100%</div>
                        <div class="text-[11px] font-bold text-slate-600 mt-1">{{ $isAr ? 'تقارير إغلاق دقيقة' : 'Auditable Reports' }}</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Editorial Showcase 2: Organized Packing & Smart Campaign Wizard -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center bg-white rounded-3xl border border-sanad-border p-6 sm:p-10 shadow-sm">
            <div class="lg:col-span-6 space-y-5 order-2 lg:order-1">
                <div class="inline-flex items-center gap-2 text-xs font-extrabold text-sanad-emerald">
                    <span class="w-1 h-4 bg-sanad-emerald rounded-full"></span>
                    <span>{{ $isAr ? 'تجهيز وتغليف بمعايير موحّدة' : 'Standardized Packing & Logistics' }}</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black text-sanad-primary leading-snug">
                    {{ $isAr ? 'إدارة كشوف المستفيدين والمرشحين في لوحة واحدة' : 'Manage Beneficiaries, Candidates & Excel Lists in One Place' }}
                </h2>
                <ul class="space-y-3.5 text-sm text-slate-700 font-medium">
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-lg bg-sanad-primaryLight text-sanad-primary flex items-center justify-center font-black text-xs shrink-0 mt-0.5">✓</span>
                        <span>{{ $isAr ? 'سجل متكامل للمستفيدين مع تاريخ الاستفادة السابقة ومنع التكرار تلقائياً.' : 'Complete beneficiary history with automated anti-duplication matching.' }}</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-lg bg-sanad-goldLight text-sanad-goldDark flex items-center justify-center font-black text-xs shrink-0 mt-0.5">✓</span>
                        <span>{{ $isAr ? 'استيراد قوائم Excel ومطابقة الأسماء الجديدة عبر معالج ذكي (Wizard) قبل الاعتماد.' : 'Import Excel sheets and cross-match new names through a guided verification wizard.' }}</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-lg bg-sanad-emeraldLight text-sanad-emerald flex items-center justify-center font-black text-xs shrink-0 mt-0.5">✓</span>
                        <span>{{ $isAr ? 'تجهيز سلال متكاملة أو أصناف منفردة (طحين، زيت، حليب أطفال) بتغليف لائق.' : 'Prepare curated food baskets or single essential items in dignified packaging.' }}</span>
                    </li>
                </ul>
                <div class="pt-2">
                    <a href="{{ route('organization.dashboard') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                        <span>{{ $isAr ? 'ابدأ إنشاء حملة جديدة' : 'Launch a Campaign' }}</span>
                        <span>{{ $isAr ? '←' : '→' }}</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6 order-1 lg:order-2">
                <div class="rounded-3xl overflow-hidden border border-sanad-border shadow-lg aspect-[4/3] relative group">
                    <img src="{{ asset('images/org-packing-parcels.jpg') }}?v=4"
                         alt="{{ $isAr ? 'منسقة مؤسسة في غزة تتحقق من بيانات مستفيد على اللابتوب وسط أكياس السلال الغذائية' : 'Organization coordinator in Gaza verifying beneficiary details on a laptop surrounded by food basket bags' }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/65 via-black/20 to-transparent p-4">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sanad-primary/90 text-white text-[11px] font-extrabold">
                            📦 {{ $isAr ? 'فحص وتجهيز ومطابقة رقمية لكل دفعة' : 'Digital verification & packing for every batch' }}
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Key Capabilities -->
        <section class="space-y-6">
            <div class="text-center max-w-2xl mx-auto">
                <span class="text-xs font-extrabold text-sanad-gold">{{ $isAr ? 'مزايا بوابة المؤسسات' : 'Portal Capabilities' }}</span>
                <h2 class="text-2xl sm:text-3xl font-black text-sanad-primary mt-1">
                    {{ $isAr ? 'كل ما تحتاجه مؤسستك لإدارة الحملات بكفاءة' : 'Everything Your Organization Needs' }}
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $features = [
                        [
                            'icon' => '01',
                            'title' => $isAr ? 'معالج استيراد Excel ذكي' : 'Smart Excel Matching Wizard',
                            'desc' => $isAr ? 'رفع كشوف المستفيدين ومقارنتها تلقائياً بالأسماء السابقة وكشف التكرار والتحقق من أرقام الجوال الفلسطينية.' : 'Upload beneficiary lists with automated duplicate comparison and Palestinian phone validation.',
                        ],
                        [
                            'icon' => '02',
                            'title' => $isAr ? 'سلال جاهزة أو أصناف منفردة' : 'Baskets or Single Items',
                            'desc' => $isAr ? 'إمكانية طلب مئات السلال الغذائية المتكاملة أو صنف أساسي منفرد (مثل أكياس الطحين أو الزيت أو حليب الأطفال).' : 'Order bulk curated baskets or single essential items like flour sacks, oil, or infant care packs.',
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
                        <h3 class="text-base font-extrabold text-sanad-primary">{{ $f['title'] }}</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-medium">{{ $f['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Governance & Contact CTA -->
        <section class="bg-gradient-to-r from-sanad-primaryLight/60 via-white to-sanad-goldLight/60 rounded-3xl border border-sanad-gold/50 p-7 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-6 shadow-sm">
            <div class="space-y-1.5">
                <h3 class="text-lg font-black text-sanad-primary">
                    ✦ {{ $isAr ? 'حوكمة مالية وشفافية كاملة لحملات المؤسسات' : 'Financial Governance & Full Campaign Transparency' }}
                </h3>
                <p class="text-sm text-slate-600 leading-relaxed max-w-2xl">
                    {{ $isAr
                        ? 'يتم تثبيت أسعار السلال والأصناف بالشيكل (₪) لحظة اعتماد الدفعة دون أي تغييرات لاحقة، مع فواتير رسمية وتقارير إغلاق قابلة للتدقيق وتشفير كامل لبيانات الأسر المستفيدة.'
                        : 'Basket and item prices are locked in NIS (₪) the moment a campaign batch is confirmed, backed by official invoices, auditable closure reports, and full beneficiary data encryption.' }}
                </p>
            </div>
            <a href="{{ route('contact') }}" class="shrink-0 btn-shimmer px-6 py-3 rounded-2xl bg-gradient-to-r from-sanad-primary to-sanad-emerald text-white font-extrabold text-sm shadow-md">
                {{ $isAr ? 'تواصل مع فريق المؤسسات' : 'Contact Institutional Team' }}
            </a>
        </section>
    </div>
</div>
@endsection
