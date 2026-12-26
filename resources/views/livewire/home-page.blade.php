@php $isAr = app()->getLocale() === 'ar'; @endphp
<div>
    <!-- Hero Section: Full-Bleed Half Photo with Diagonal Slanted Divider & Light Ornament Overlay -->
    <section class="relative bg-gradient-to-br from-[#073832] via-[#0F6A5F] to-[#17554C] text-white border-b border-sanad-primaryDark overflow-hidden">
        <style>
            @media (min-width: 1024px) {
                .hero-slant-rtl {
                    clip-path: polygon(0 0, 88% 0, 100% 100%, 0 100%);
                }
                .hero-slant-ltr {
                    clip-path: polygon(12% 0, 100% 0, 100% 100%, 0 100%);
                }
            }
        </style>

        <!-- Warm Orange & Soft Teal Ambient Glows -->
        <div aria-hidden="true" class="pointer-events-none absolute -top-28 -start-20 w-[420px] h-[420px] rounded-full bg-sanad-gold/25 blur-3xl animate-blob"></div>
        <div aria-hidden="true" class="pointer-events-none absolute bottom-0 start-1/4 w-80 h-80 rounded-full bg-[#147D70]/35 blur-3xl animate-blob-delayed"></div>

        <!-- Text Content Column (Right Half in RTL / Left Half in LTR) -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
            <div class="w-full lg:w-[49%] lg:pe-8 space-y-6 reveal-up is-visible">
                <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-sm border border-sanad-gold/70 text-white text-xs font-extrabold shadow-sm">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-sanad-gold opacity-80"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-sanad-gold"></span>
                    </span>
                    <span>🎁 {{ $isAr ? 'منصة العطاء والإهداء الكريم لأهلنا في غزة' : 'Dignified Giving & Gifting for Families in Gaza' }}</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black leading-[1.25] tracking-tight text-white">
                    @if($isAr)
                        اجعل عطاءك <span class="text-[#FFB37B]">هديةً كريمة</span>
                        <span class="block mt-1">وسنداً خفيّاً يُسعد القلوب</span>
                    @else
                        Turn Your Generosity into a <span class="text-[#FFB37B]">Dignified Gift</span>
                    @endif
                </h1>

                <p class="text-base sm:text-lg text-white/90 leading-relaxed font-medium">
                    {{ $isAr
                        ? 'أرسل سلة غذائية مغلفة كهدية، أو طرد رعاية للأطفال، أو أصنافاً أساسية لعائلة تعرفها في غزة — أو تبرّع بها لأسرة موثقة عبر ميزة الصدقة الخفية مع توثيق أعمى يحفظ الكرامة.'
                        : 'Send a gift-wrapped food basket, infant care pack, or essential staples to a family you know in Gaza — or donate discreetly to a verified family with privacy-first Blind OTP proof.' }}
                </p>

                <!-- Primary Giving CTAs -->
                <div class="flex flex-wrap items-center gap-3.5 pt-1">
                    <a href="{{ route('gift.checkout', ['mode' => 'blind_pool']) }}"
                       class="btn-shimmer px-7 py-4 rounded-2xl bg-sanad-gold text-white font-black text-sm hover:bg-sanad-goldDark hover:shadow-xl hover:shadow-sanad-gold/35 hover:-translate-y-0.5 transition duration-300 flex items-center gap-2">
                        <span>🎁</span>
                        <span>{{ $isAr ? 'أهدِ أسرة موثقة الآن' : 'Gift a Verified Family Now' }}</span>
                    </a>
                    <a href="{{ route('gifts.index') }}"
                       class="btn-shimmer px-7 py-4 rounded-2xl bg-white/15 backdrop-blur-sm text-white border-2 border-white/40 font-extrabold text-sm hover:bg-white hover:text-sanad-primaryDark hover:shadow-lg hover:-translate-y-0.5 transition duration-300">
                        {{ __('wasanad.hero_cta_primary') }}
                    </a>
                </div>

                <!-- Quick Giving Impact Counters -->
                <div class="grid grid-cols-3 gap-3.5 pt-5 border-t border-white/15">
                    <div class="p-3.5 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/15 hover:border-sanad-gold/60 transition">
                        <div class="text-2xl sm:text-3xl font-black text-[#FFB37B] ltr-num">{{ number_format($totalGiftedCount) }}+</div>
                        <div class="text-xs font-bold text-white/85 mt-0.5">{{ $isAr ? 'هدية وسلة وصلت' : 'Gifts Delivered' }}</div>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/15 hover:border-sanad-gold/60 transition">
                        <div class="text-2xl sm:text-3xl font-black text-white ltr-num">5</div>
                        <div class="text-xs font-bold text-white/85 mt-0.5">{{ $isAr ? 'محافظات في غزة' : 'Gaza Governorates' }}</div>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/15 hover:border-sanad-gold/60 transition">
                        <div class="text-2xl sm:text-3xl font-black text-[#FFB37B] ltr-num">100%</div>
                        <div class="text-xs font-bold text-white/85 mt-0.5">{{ $isAr ? 'خصوصية وكرامة' : 'Privacy & Dignity' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Full-Bleed Left-Half Photo (RTL) / Right-Half Photo (LTR) with Slanted Diagonal Divider -->
        <div class="relative h-80 sm:h-96 lg:h-auto lg:absolute lg:inset-y-0 lg:end-0 lg:w-[51%] overflow-hidden {{ $isAr ? 'hero-slant-rtl' : 'hero-slant-ltr' }}">
            <img src="{{ asset('images/hero-gifting.jpg') }}?v=7"
                 onerror="this.src='{{ asset('images/hero-gifting.svg') }}'"
                 alt="{{ $isAr ? 'عامل توصيل على دراجة كهربائية يسلّم كيس هدية مرتباً لطفل عند مدخل بيت في غزة عبر هديتي' : 'Palestinian courier on an electric bike handing a gift bag to a child at a Gaza home doorway via Hadeyati' }}"
                 class="w-full h-full object-cover object-center">

            <!-- Soft Edge & Bottom Tint for Blending -->
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#073832]/60 via-transparent to-[#073832]/15"></div>

            <!-- Subtle Diagonal Orange Accent Line along the Slanted Divider -->
            <svg aria-hidden="true" class="hidden lg:block pointer-events-none absolute inset-0 w-full h-full z-10" viewBox="0 0 100 100" preserveAspectRatio="none">
                @if($isAr)
                    <line x1="88" y1="0" x2="100" y2="100" stroke="#EA7226" stroke-width="0.9" stroke-opacity="0.85" />
                @else
                    <line x1="12" y1="0" x2="0" y2="100" stroke="#EA7226" stroke-width="0.9" stroke-opacity="0.85" />
                @endif
            </svg>

            <!-- Caption Pill on Bottom of Photo -->
            <div class="absolute bottom-5 start-6 lg:start-14 z-20">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-sanad-gold/95 text-white text-xs font-extrabold shadow-lg">
                    ✦ {{ $isAr ? 'هدية مغلّفة ببطاقة دعاء ومحبة' : 'Gift-wrapped with a personal prayer card' }}
                </div>
            </div>
        </div>
    </section>

    <!-- Warm Giving Philosophy Quote Strip -->
    <section class="bg-gradient-to-r from-[#FFF6EE] via-white to-[#EEF8F6] border-b border-sanad-border/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col lg:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-sanad-gold text-white flex items-center justify-center text-xl shadow-md shrink-0">❤</div>
                <div>
                    <div class="text-xs font-extrabold text-sanad-goldDark">
                        {{ $isAr ? 'فلسفة العطاء الخفي في هديتي' : 'Our Discreet Generosity Philosophy' }}
                    </div>
                    <p class="text-sm sm:text-base font-extrabold text-sanad-primary mt-0.5">
                        {{ __('wasanad.hadith') }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 text-xs font-extrabold">
                <span class="px-3.5 py-2 rounded-xl bg-white border border-sanad-gold/40 text-sanad-primary shadow-sm">
                    🎀 {{ $isAr ? 'تغليف هدية وبطاقة إهداء' : 'Gift Wrap & Personal Card' }}
                </span>
                <span class="px-3.5 py-2 rounded-xl bg-white border border-sanad-primary/25 text-sanad-primary shadow-sm">
                    🔒 {{ $isAr ? 'خيار إخفاء اسم المرسل' : 'Hide Sender Option' }}
                </span>
                <span class="px-3.5 py-2 rounded-xl bg-white border border-sanad-primary/25 text-sanad-primary shadow-sm">
                    ✓ {{ $isAr ? 'أسعار مثبّتة بالشيكل' : 'Locked Prices in ILS' }}
                </span>
            </div>
        </div>
    </section>

    <!-- Featured 4 Gifts in a Single Row -->
    <section id="catalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-8 reveal-up">
            <div>
                <span class="inline-flex items-center gap-1.5 text-xs font-extrabold text-sanad-gold">
                    <span>🎁</span>
                    <span>{{ $isAr ? 'سلال وهدايا مختارة بعناية' : 'Thoughtfully Curated Gifts' }}</span>
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-sanad-primary mt-1">
                    {{ $isAr ? 'اختر هديتك أو سلة العطاء' : 'Choose Your Gift Basket' }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">
                    {{ $isAr ? 'كل سلة تُجهّز وتُغلّف كهدية كريمة وتصل مع بطاقة إهداء خاصة بك.' : 'Every basket is wrapped as a dignified gift with your personal card.' }}
                </p>
            </div>
            <a href="{{ route('gifts.index') }}"
               class="btn-shimmer px-5 py-2.5 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                {{ $isAr ? 'عرض جميع السلال والهدايا ←' : 'View All Gifts & Filters →' }}
            </a>
        </div>

        <!-- Strictly 4 Gifts in One Single Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($items as $item)
                @php
                    $status = $item->aggregateAvailability(null);
                    $priceUsd = $item->effectivePriceUsd(null);
                    $showCounter = $globalShowCounter && $item->show_orders_count;
                @endphp
                <article class="reveal-up sanad-card bg-white rounded-3xl border border-sanad-border overflow-hidden flex flex-col group">
                    <div class="relative aspect-[4/3] bg-sanad-surface overflow-hidden">
                        <img src="{{ $item->imageUrl() }}"
                             alt="{{ $item->localized('image_alt') ?? $item->localized('name') }}"
                             onerror="this.src='{{ asset('images/fallback-basket.svg') }}'"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-700 ease-out">

                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-transparent"></div>

                        <div class="absolute top-3 start-3">
                            @if($status === 'available')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-sanad-primary text-white shadow-md">
                                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                    {{ __('wasanad.status_available') }}
                                </span>
                            @elseif($status === 'limited')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-sanad-gold text-white shadow-md">
                                    ● {{ __('wasanad.status_limited') }}
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-slate-600 text-white shadow-md">
                                    ● {{ __('wasanad.status_out_of_stock') }}
                                </span>
                            @endif
                        </div>

                        @if($showCounter)
                            <div class="absolute top-3 end-3 px-2.5 py-1 rounded-full bg-white/95 border border-sanad-gold/50 text-[10px] font-extrabold text-sanad-primary shadow-sm flex items-center gap-1">
                                <span class="ltr-num text-sanad-gold font-black">{{ number_format($item->orders_count) }}</span>
                                <span>{{ $isAr ? 'إهداء' : 'gifts' }}</span>
                            </div>
                        @endif

                        <!-- Warm Gift Tag at Image Bottom -->
                        <div class="absolute bottom-2.5 start-3">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg bg-white/90 backdrop-blur-sm text-[10px] font-extrabold text-sanad-primary">
                                🎀 {{ $isAr ? 'تغليف هدية + بطاقة' : 'Gift Wrap + Card' }}
                            </span>
                        </div>
                    </div>

                    <div class="p-5 flex-1 flex flex-col">
                        <div class="text-[11px] font-extrabold text-sanad-gold mb-1">
                            {{ $item->category?->localized('name') }}
                        </div>
                        <h3 class="text-base font-extrabold text-sanad-primary leading-snug group-hover:text-sanad-goldDark transition">
                            {{ $item->localized('name') }}
                        </h3>
                        <p class="text-xs text-slate-600 mt-1.5 leading-relaxed line-clamp-2">
                            {{ $item->localized('short_desc') }}
                        </p>

                        <div class="mt-auto pt-4 space-y-3 border-t border-sanad-border/60 mt-4">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <div class="text-lg font-black text-sanad-slate ltr-num">
                                        {{ $currencyService->format($priceUsd, 'ILS') }}
                                    </div>
                                    <div class="text-[10px] font-semibold text-slate-400">{{ $isAr ? 'شامل التغليف الكريم' : 'Dignified wrap incl.' }}</div>
                                </div>

                                <a href="{{ route('gift.checkout', ['item' => $item->slug]) }}"
                                   class="btn-shimmer px-3.5 py-2 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                                    🎁 {{ $isAr ? 'أهدِ الآن' : 'Gift Now' }}
                                </a>
                            </div>

                            <button type="button" wire:click="showDetails({{ $item->id }})"
                                    class="w-full py-2 rounded-xl border border-sanad-primary/30 bg-sanad-primaryLight/40 text-sanad-primary text-xs font-extrabold hover:bg-sanad-primary hover:text-white transition">
                                {{ $isAr ? 'عرض تفاصيل السلة والمحتويات' : 'View Basket Details' }}
                            </button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <!-- Warm Spotlight Banner: "I Don't Know a Specific Family" (Discreet Charity) -->
        <div class="mt-10 rounded-3xl bg-gradient-to-r from-[#FFF4EC] via-white to-[#E6F4F1] border-2 border-sanad-gold/45 p-7 sm:p-9 flex flex-col lg:flex-row items-center justify-between gap-6 shadow-md reveal-up">
            <div class="flex items-start gap-4 max-w-2xl">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-sanad-gold to-sanad-goldDark text-white flex items-center justify-center text-2xl shadow-lg shrink-0">
                    ✦
                </div>
                <div class="space-y-1.5">
                    <div class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-sanad-gold/15 text-sanad-goldDark text-[11px] font-extrabold">
                        {{ $isAr ? 'الصدقة الخفية — الأكثر اختياراً' : 'Discreet Giving — Most Popular' }}
                    </div>
                    <h3 class="text-xl sm:text-2xl font-black text-sanad-primary">
                        {{ $isAr ? 'لا تعرف عائلة معينة في غزة؟ دعنا نوصل هديتك لمن يستحقها' : 'Don’t Know a Specific Family? Let Us Match Your Gift' }}
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-medium">
                        {{ __('wasanad.blind_pool_desc') }}
                    </p>
                </div>
            </div>
            <a href="{{ route('gift.checkout', ['mode' => 'blind_pool']) }}"
               class="shrink-0 btn-shimmer px-7 py-4 rounded-2xl bg-sanad-gold text-white font-black text-sm hover:bg-sanad-goldDark hover:shadow-xl hover:shadow-sanad-gold/30 transition">
                🎁 {{ $isAr ? 'تبرّع بهدية لأسرة موثقة' : 'Gift a Verified Family' }}
            </a>
        </div>
    </section>

    <!-- 3 Governance & Dignity Pillars -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="reveal-up sanad-card bg-white rounded-3xl p-6 border border-sanad-gold/45 relative overflow-hidden group">
                <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-sanad-gold to-sanad-primary"></div>
                <div class="w-12 h-12 rounded-2xl bg-sanad-goldLight text-sanad-goldDark flex items-center justify-center font-black text-xl mb-4 group-hover:scale-110 transition duration-300">🎁</div>
                <h3 class="font-extrabold text-sanad-primary text-lg">{{ $isAr ? 'تجربة إهداء حقيقية لا استجداء' : 'True Gifting, Never Begging' }}</h3>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ $isAr ? 'نقدّم السلال والطرود بتغليف هدايا أنيق وبطاقة دعاء دافئة تعزز الفرح والكرامة داخل كل بيت.' : 'Every parcel is presented in clean gift packaging with a warm prayer card that honors family dignity.' }}</p>
            </div>

            <div class="reveal-up sanad-card bg-white rounded-3xl p-6 border border-sanad-primary/30 relative overflow-hidden group" style="transition-delay: 80ms;">
                <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-sanad-primary to-sanad-gold"></div>
                <div class="w-12 h-12 rounded-2xl bg-sanad-primaryLight text-sanad-primary flex items-center justify-center font-black text-xl mb-4 group-hover:scale-110 transition duration-300">✓</div>
                <h3 class="font-extrabold text-sanad-primary text-lg">{{ __('wasanad.privacy_first_title') }}</h3>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ __('wasanad.privacy_first_desc') }}</p>
            </div>

            <div class="reveal-up sanad-card bg-white rounded-3xl p-6 border border-sanad-primary/25 relative overflow-hidden group" style="transition-delay: 160ms;">
                <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-sanad-primary to-sanad-emerald"></div>
                <div class="w-12 h-12 rounded-2xl bg-sanad-emeraldLight text-sanad-emerald flex items-center justify-center font-black text-xl mb-4 group-hover:scale-110 transition duration-300">◈</div>
                <h3 class="font-extrabold text-sanad-primary text-lg">{{ __('wasanad.snapshot_title') }}</h3>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ __('wasanad.snapshot_desc') }}</p>
            </div>
        </div>
    </section>

    <!-- How Hadeyati Works + Interactive 5-Governorates Route Map -->
    <section id="how-it-works" class="mt-14 bg-gradient-to-b from-[#07342F] via-[#0B4A42] to-[#07342F] text-white py-20 relative overflow-hidden">
        <!-- Subtle Ambient Glows -->
        <div aria-hidden="true" class="pointer-events-none absolute -top-24 start-1/4 w-96 h-96 rounded-full bg-sanad-gold/10 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute bottom-0 end-1/4 w-96 h-96 rounded-full bg-sanad-emerald/15 blur-3xl"></div>

        <!-- Subtle Large White Arabic-Islamic Geometric Ornament -->
        <svg aria-hidden="true" class="pointer-events-none absolute -top-40 -end-36 w-[660px] h-[660px] text-white opacity-[0.07]" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="4.2" stroke-linejoin="round">
            <rect x="34" y="34" width="132" height="132"/>
            <rect x="34" y="34" width="132" height="132" transform="rotate(45 100 100)"/>
            <rect x="60" y="60" width="80" height="80"/>
            <rect x="60" y="60" width="80" height="80" transform="rotate(45 100 100)"/>
            <rect x="80" y="80" width="40" height="40"/>
            <rect x="80" y="80" width="40" height="40" transform="rotate(45 100 100)"/>
        </svg>

        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20">
            <!-- Part 1: 3 Animated SVG Icon Step Cards -->
            <div>
                <div class="text-center max-w-2xl mx-auto mb-12 reveal-up">
                    <div class="inline-flex items-center gap-2 text-xs font-extrabold text-[#EA7226] tracking-wide">
                        <span class="w-0.5 h-4 bg-[#EA7226] rounded-full"></span>
                        <span>{{ $isAr ? 'بخطوات واضحة' : 'Clear & Dignified' }}</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-black text-white mt-3">
                        {{ $isAr ? 'كيف يصل إهداؤك بكرامة؟' : 'How Your Gift Arrives in Dignity' }}
                    </h2>
                    <p class="text-xs sm:text-sm text-emerald-100/80 mt-2.5 font-medium">
                        {{ $isAr ? 'من لحظة الاختيار حتى تأكيد الاستلام — دون تصوير أو إحراج' : 'From selection to verified handover — with zero exposure' }}
                    </p>
                </div>

                <div class="grid gap-6 md:grid-cols-3">
                    {{-- Step 01: Animated Gift Package --}}
                    <div class="group reveal-up relative rounded-2xl border border-emerald-200/20 bg-[#0c4f47]/60 p-7 transition duration-300 hover:border-[#EA7226]/70 hover:bg-[#0e5a50]/70">
                        <span class="absolute top-5 end-5 font-mono text-xs font-bold text-[#EA7226]" dir="ltr">01</span>
                        <div class="mb-5 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-[#0F6A5F] text-white shadow-md">
                            <svg class="h-8 w-8 overflow-visible" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8">
                                <g class="anim-lid">
                                    <path d="M5 12h22v4H5z" stroke="#EA7226" />
                                    <path d="M16 12c-1.5-3-5-4-6-2s1.5 2 6 2zm0 0c1.5-3 5-4 6-2s-1.5 2-6 2z" stroke="#EA7226" />
                                </g>
                                <path d="M7 16v11h18V16" />
                                <path d="M16 12v15" stroke="#EA7226" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-extrabold text-white">
                            {{ $isAr ? 'اختر السلة أو الصنف' : 'Choose Basket or Item' }}
                        </h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-emerald-100/80 font-medium">
                            {{ $isAr
                                ? 'سلال غذائية وأصناف أساسية متوفرة حسب المحافظة، مع إمكانية الطلب الفردي أو كشف Excel للمؤسسات.'
                                : 'Choose a basket or item by governorate, for individuals or Excel bulk orders.' }}
                        </p>
                    </div>

                    {{-- Step 02: Gift Card & Privacy Seal --}}
                    <div class="group reveal-up relative rounded-2xl border border-emerald-200/20 bg-[#0c4f47]/60 p-7 transition duration-300 hover:border-[#EA7226]/70 hover:bg-[#0e5a50]/70" style="transition-delay: 90ms;">
                        <span class="absolute top-5 end-5 font-mono text-xs font-bold text-[#EA7226]" dir="ltr">02</span>
                        <div class="mb-5 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-[#0F6A5F] text-white shadow-md">
                            <svg class="h-8 w-8 transition-transform duration-300 group-hover:-translate-y-0.5" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="4" y="8" width="24" height="16" rx="3" />
                                <path d="M5 10l11 8 11-8" />
                                <circle cx="24" cy="22" r="5" fill="#0F6A5F" stroke="#EA7226" />
                                <path d="M22.2 22l1.3 1.3 2.5-2.6" stroke="#EA7226" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-extrabold text-white">
                            {{ $isAr ? 'خصّص الإهداء وأتمّ الدفع' : 'Personalize & Pay' }}
                        </h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-emerald-100/80 font-medium">
                            {{ $isAr
                                ? 'حدّد المستفيد أو فعّل «لا أعرف عائلة معينة»، أضف بطاقة دعاء مع إخفاء اسم المرسل، وادفع بعملتك.'
                                : 'Pick a recipient or blind pool, add a private note, and pay in your currency.' }}
                        </p>
                    </div>

                    {{-- Step 03: Dignified Delivery & Bringing Joy to a Family --}}
                    <div class="group reveal-up relative rounded-2xl border border-emerald-200/20 bg-[#0c4f47]/60 p-7 transition duration-300 hover:border-[#EA7226]/70 hover:bg-[#0e5a50]/70" style="transition-delay: 180ms;">
                        <span class="absolute top-5 end-5 font-mono text-xs font-bold text-[#EA7226]" dir="ltr">03</span>
                        <div class="relative mb-5 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-[#0F6A5F] text-white shadow-md">
                            <span class="anim-otp-ring pointer-events-none absolute inset-1 rounded-xl border border-[#EA7226]"></span>
                            <svg class="relative h-8 w-8" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 15L16 6l11 9" />
                                <path d="M8 13.5V26h16V13.5" />
                                <path d="M16 22.2c-2.6-1.8-4.2-3.2-4.2-4.8a2.3 2.3 0 0 1 4.2-1.2 2.3 2.3 0 0 1 4.2 1.2c0 1.6-1.6 3-4.2 4.8z" stroke="#EA7226" fill="#EA7226" fill-opacity="0.2" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-extrabold text-white">
                            {{ $isAr ? 'توصيل كريم وإسعاد أسرة' : 'Dignified Delivery & Family Joy' }}
                        </h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-emerald-100/80 font-medium">
                            {{ $isAr
                                ? 'يصل إهداؤك إلى باب الأسرة بتغليفٍ لائق وبطاقة دعاء تُدخل السرور — دون تصوير أو إحراج، مع توثيق Blind OTP متاح لحملات المؤسسات.'
                                : 'Your gift arrives at the family doorstep in dignified wrap with a warm note — zero exposure, with Blind OTP verification available for organization campaigns.' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Part 2: Cross-Border Dignity & Joy Bridge (From the World to Gaza's 5 Governorates) -->
            @php
                $regions = [
                    [
                        'id' => 'gulf',
                        'code' => 'MENA',
                        'label' => $isAr ? 'إهداء للأهل والأقارب' : 'Gift Family & Loved Ones',
                        'gift' => $isAr ? 'أرسل سلة غذائية أو أصنافاً أساسية مباشرةً لبيت عائلتك وأحبابك في غزة.' : 'Send a food basket or essential staples directly to your family and loved ones in Gaza.',
                        'families' => $isAr ? 'توصيل مباشر' : 'Direct Delivery',
                        'x' => 45,
                        'y' => 78,
                    ],
                    [
                        'id' => 'europe',
                        'code' => 'EU',
                        'label' => $isAr ? 'إهداء خفي لأسرة موثقة' : 'Discreet Gift to a Verified Family',
                        'gift' => $isAr ? 'لا تعرف عائلة معينة؟ نُوصل هديتك لأسرة مستحقة بسرّية تامة وحفظ للكرامة.' : 'Don’t know a specific family? We deliver your gift to a verified family in complete privacy.',
                        'families' => $isAr ? 'خصوصية تامة' : 'Full Privacy',
                        'x' => 52,
                        'y' => 210,
                    ],
                    [
                        'id' => 'americas',
                        'code' => 'US',
                        'label' => $isAr ? 'حملات المؤسسات والمبادرات' : 'Organization & Initiative Campaigns',
                        'gift' => $isAr ? 'إدارة كشوف المستفيدين والتوزيع عبر متاجرنا المعتمدة وتقارير إغلاق دقيقة.' : 'Manage beneficiary lists, local partner store distribution, and auditable closure reports.',
                        'families' => $isAr ? 'توثيق معتمد' : 'Verified Proof',
                        'x' => 48,
                        'y' => 332,
                    ],
                ];

                $gazaClusters = [
                    ['id' => 'north',  'name' => $isAr ? 'الشمال' : 'North',      'cx' => 355, 'cy' => 92,  'region' => 'gulf'],
                    ['id' => 'gaza',   'name' => $isAr ? 'غزة' : 'Gaza',          'cx' => 338, 'cy' => 156, 'region' => 'europe'],
                    ['id' => 'middle', 'name' => $isAr ? 'الوسطى' : 'Middle',     'cx' => 318, 'cy' => 222, 'region' => 'europe'],
                    ['id' => 'khan',   'name' => $isAr ? 'خانيونس' : 'Khan Yunis','cx' => 296, 'cy' => 288, 'region' => 'americas'],
                    ['id' => 'rafah',  'name' => $isAr ? 'رفح' : 'Rafah',         'cx' => 274, 'cy' => 348, 'region' => 'gulf'],
                ];

                $impactPillars = [
                    [
                        'tag' => $isAr ? 'أثر عائلي' : 'Family Impact',
                        'title' => $isAr ? 'سلال تطعم بيوتاً' : 'Baskets That Nourish Homes',
                        'desc' => $isAr ? 'إهداء واحد قد يغطي احتياج أسرة لأسابيع دون إحراج.' : 'A single gift can support a family for weeks with dignity.',
                    ],
                    [
                        'tag' => $isAr ? 'مشاركة جماعية' : 'Shared Giving',
                        'title' => $isAr ? 'تهدي باسم أحبابك' : 'Gift Together with Loved Ones',
                        'desc' => $isAr ? 'أسر في الخارج تتشارك في «لا أعرف عائلة معينة» لتوسيع الأثر.' : 'Families abroad unite through our Blind Pool to multiply impact.',
                    ],
                    [
                        'tag' => $isAr ? 'ستر وأمان' : 'Discreet & Safe',
                        'title' => $isAr ? 'وصول دون انكشاف' : 'Arrival Without Exposure',
                        'desc' => $isAr ? 'توثيق يحفظ خصوصية الأسرة وصمت العطاء دون تصوير وجوه.' : 'Verified handover preserving complete family privacy and zero photos.',
                    ],
                ];
            @endphp

            <div x-data="{ activeRegion: 'europe', hoveredNode: null }" class="pt-4 reveal-up">
                <div class="grid items-stretch gap-8 lg:grid-cols-12">
                    {{-- Headlines & Interactive Regions --}}
                    <div class="space-y-5 lg:col-span-6">
                        <div>
                            <div class="inline-flex items-center gap-2 text-xs font-extrabold text-[#EA7226]">
                                <span class="w-0.5 h-4 bg-[#EA7226] rounded-full"></span>
                                <span>{{ $isAr ? 'من العالم إلى بيوت الكرامة' : 'From the World to Homes of Dignity' }}</span>
                            </div>
                            <h3 class="mt-2 text-2xl font-black leading-snug text-white sm:text-3xl">
                                @if($isAr)
                                    إهداؤك يعبر الحدود ليصنع <span class="text-[#EA7226]">سعادة وطمأنينة</span> لعدة أسر
                                @else
                                    Your Gift Crosses Borders to <span class="text-[#EA7226]">Uplift Families</span>
                                @endif
                            </h3>
                            <p class="mt-2.5 text-sm leading-relaxed text-emerald-100/80 font-medium">
                                {{ $isAr
                                    ? 'هديتي ليس مجرد توصيل؛ بل جسر إنساني يربط قلوب المانحين في الخارج بأسرٍ في محافظات غزة الخمس بسرّية تامة وحفظ كامل للكرامة.'
                                    : 'Hadeyati is more than delivery — it is a dignified solidarity bridge connecting donors worldwide with families across all 5 Gaza governorates in complete privacy.' }}
                            </p>
                        </div>

                        <div class="space-y-3">
                            @foreach ($regions as $r)
                                <button type="button"
                                        @mouseenter="activeRegion = '{{ $r['id'] }}'"
                                        @click="activeRegion = '{{ $r['id'] }}'"
                                        :class="activeRegion === '{{ $r['id'] }}' ? 'border-[#EA7226] bg-[#0e5c52] shadow-md' : 'border-emerald-200/15 bg-[#0c4f47]/60'"
                                        class="flex w-full items-center justify-between gap-3 rounded-xl border px-4 py-3.5 text-start transition duration-200">
                                    <div>
                                        <div class="text-sm font-extrabold text-white">{{ $r['label'] }}</div>
                                        <div class="text-xs text-emerald-100/75 mt-0.5">{{ $r['gift'] }}</div>
                                    </div>
                                    <span class="rounded-full bg-emerald-950/70 px-3 py-1 text-xs font-extrabold text-[#EA7226]">
                                        {{ $r['families'] }}
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Full-Width Accurate World Map with Animated Cross-Border Gifting Arcs to Palestine / Gaza --}}
                    <div class="rounded-2xl border border-emerald-200/20 bg-[#0b4a42]/80 p-4 sm:p-5 lg:col-span-6 shadow-xl flex flex-col justify-between h-full">
                        <div class="mb-3 flex items-center justify-between text-xs text-emerald-100/80 font-bold">
                            <span>{{ $isAr ? 'جسر الإهداء من دول العالم ← فلسطين (غزة)' : 'Global Gifting Bridge → Palestine (Gaza)' }}</span>
                            <span class="text-[#EA7226] font-extrabold">{{ $isAr ? 'خصوصية محمية' : 'Privacy Protected' }}</span>
                        </div>

                        <div class="flex-1 flex items-center rounded-xl bg-[#07342F] border border-emerald-200/15 overflow-hidden">
                        <svg viewBox="0 0 1000 500" preserveAspectRatio="xMidYMid meet" class="w-full h-full select-none" role="img" aria-label="{{ $isAr ? 'خريطة العالم تظهر أسهم الإهداء من دول مختلفة نحو فلسطين وقطاع غزة' : 'World map showing gifting arcs from around the world to Palestine and Gaza' }}">
                            <defs>
                                <marker id="wasanadArrow" viewBox="0 0 10 10" refX="7" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                                    <path d="M 0 1.5 L 8 5 L 0 8.5 z" fill="#EA7226" />
                                </marker>
                                <radialGradient id="gazaGlow" cx="50%" cy="50%" r="50%">
                                    <stop offset="0%" stop-color="#EA7226" stop-opacity="0.55"/>
                                    <stop offset="100%" stop-color="#EA7226" stop-opacity="0"/>
                                </radialGradient>
                            </defs>

                            {{-- Subtle Ocean Graticule Grid --}}
                            <g stroke="#5eead4" stroke-opacity="0.07" stroke-width="1" stroke-dasharray="4 6">
                                <line x1="0" y1="125" x2="1000" y2="125"/>
                                <line x1="0" y1="250" x2="1000" y2="250"/>
                                <line x1="0" y1="375" x2="1000" y2="375"/>
                                <line x1="250" y1="0" x2="250" y2="500"/>
                                <line x1="500" y1="0" x2="500" y2="500"/>
                                <line x1="750" y1="0" x2="750" y2="500"/>
                            </g>

                            {{-- Geographically Accurate World Map Continents --}}
                            <g fill="#147D70" fill-opacity="0.48" stroke="#5eead4" stroke-opacity="0.35" stroke-width="1.2" stroke-linejoin="round">
                                {{-- North America --}}
                                <path d="M72 86 L128 62 L195 54 L268 60 L306 88 L294 116 L262 128 L272 152 L248 182 L222 192 L205 216 L216 232 L198 242 L176 226 L160 198 L138 184 L118 158 L98 138 L76 112 Z"/>
                                {{-- Greenland --}}
                                <path d="M332 34 L394 28 L424 52 L404 92 L366 98 L342 74 Z"/>
                                {{-- South America --}}
                                <path d="M236 254 L274 252 L318 278 L346 312 L334 358 L306 404 L286 446 L268 452 L258 416 L252 362 L234 316 L224 278 Z"/>
                                {{-- Europe --}}
                                <path d="M454 148 L462 122 L488 108 L498 82 L528 64 L568 68 L592 92 L584 124 L562 142 L538 152 L516 144 L498 158 L472 156 Z"/>
                                {{-- UK & Ireland --}}
                                <path d="M452 104 L466 96 L472 114 L456 122 Z"/>
                                {{-- Africa --}}
                                <path d="M454 182 L508 172 L556 184 L582 198 L602 238 L628 264 L612 314 L588 358 L566 404 L538 412 L518 372 L506 324 L484 282 L454 268 L434 236 L438 202 Z"/>
                                {{-- Madagascar --}}
                                <path d="M622 338 L634 334 L636 368 L620 374 Z"/>
                                {{-- Middle East & Arabian Peninsula --}}
                                <path d="M582 192 L614 188 L652 214 L668 242 L642 266 L612 262 L592 224 Z"/>
                                {{-- Asia (Russia, Central, South & East Asia) --}}
                                <path d="M584 124 L616 74 L696 58 L792 64 L886 82 L916 112 L884 146 L856 178 L832 218 L792 238 L762 254 L738 228 L718 262 L696 248 L678 214 L652 214 L614 188 L588 168 Z"/>
                                {{-- Japan --}}
                                <path d="M874 156 L888 144 L896 168 L880 184 Z"/>
                                {{-- Indonesia / Maritime SE Asia --}}
                                <path d="M768 278 L804 284 L832 292 L826 304 L782 296 Z"/>
                                {{-- Australia --}}
                                <path d="M786 334 L848 322 L898 346 L908 392 L878 424 L828 416 L788 392 L776 362 Z"/>
                                {{-- New Zealand --}}
                                <path d="M936 418 L952 406 L958 428 L940 438 Z"/>
                            </g>

                            {{-- Palestine / Gaza Glowing Beacon on Eastern Mediterranean --}}
                            <g class="cursor-pointer"
                               @mouseenter="hoveredNode = 'palestine'"
                               @mouseleave="hoveredNode = null">
                                <circle cx="585" cy="196" r="34" fill="url(#gazaGlow)"/>
                                <circle cx="585" cy="196" r="14" fill="none" stroke="#EA7226" stroke-width="2" class="wasanad-node-ripple"/>
                                <circle cx="585" cy="196"
                                        :r="hoveredNode === 'palestine' ? 12 : 7"
                                        fill="#EA7226" stroke="#FFFFFF" stroke-width="2.2"
                                        style="transition: r 200ms ease;"/>
                                <rect x="448" y="176" width="118" height="24" rx="12" fill="#093832" stroke="#EA7226" stroke-width="1.6"/>
                                <text x="507" y="192" text-anchor="middle" fill="#FFFFFF" font-size="12.5" font-weight="800">
                                    {{ $isAr ? 'فلسطين • غزة' : 'Palestine • Gaza' }}
                                </text>
                            </g>

                            {{-- Animated Gifting Arcs & Full-Name Interactive Nodes (7 Countries) --}}
                            @php
                                $mapNodes = [
                                    [
                                        'id' => 'belgium',
                                        'region' => 'europe',
                                        'name' => $isAr ? 'بلجيكا' : 'Belgium',
                                        'cx' => 486,
                                        'cy' => 118,
                                        'arc' => 'M 492 122 Q 536 146 579 190',
                                        'labelX' => 424,
                                        'labelY' => 116,
                                        'pillW' => 84,
                                        'hoverPillW' => 132,
                                    ],
                                    [
                                        'id' => 'germany',
                                        'region' => 'europe',
                                        'name' => $isAr ? 'ألمانيا' : 'Germany',
                                        'cx' => 528,
                                        'cy' => 112,
                                        'arc' => 'M 533 117 Q 564 142 582 189',
                                        'labelX' => 532,
                                        'labelY' => 82,
                                        'pillW' => 84,
                                        'hoverPillW' => 132,
                                    ],
                                    [
                                        'id' => 'turkey',
                                        'region' => 'gulf',
                                        'name' => $isAr ? 'تركيا' : 'Turkey',
                                        'cx' => 598,
                                        'cy' => 156,
                                        'arc' => 'M 596 163 Q 594 176 588 189',
                                        'labelX' => 654,
                                        'labelY' => 146,
                                        'pillW' => 78,
                                        'hoverPillW' => 126,
                                    ],
                                    [
                                        'id' => 'egypt',
                                        'region' => 'gulf',
                                        'name' => $isAr ? 'مصر' : 'Egypt',
                                        'cx' => 558,
                                        'cy' => 222,
                                        'arc' => 'M 564 216 Q 572 206 580 201',
                                        'labelX' => 502,
                                        'labelY' => 244,
                                        'pillW' => 74,
                                        'hoverPillW' => 120,
                                    ],
                                    [
                                        'id' => 'saudi',
                                        'region' => 'gulf',
                                        'name' => $isAr ? 'السعودية' : 'Saudi Arabia',
                                        'cx' => 634,
                                        'cy' => 236,
                                        'arc' => 'M 628 231 Q 612 212 592 200',
                                        'labelX' => 692,
                                        'labelY' => 256,
                                        'pillW' => 98,
                                        'hoverPillW' => 156,
                                    ],
                                    [
                                        'id' => 'malaysia',
                                        'region' => 'americas',
                                        'name' => $isAr ? 'ماليزيا' : 'Malaysia',
                                        'cx' => 788,
                                        'cy' => 266,
                                        'arc' => 'M 781 262 Q 695 206 593 196',
                                        'labelX' => 848,
                                        'labelY' => 246,
                                        'pillW' => 88,
                                        'hoverPillW' => 140,
                                    ],
                                    [
                                        'id' => 'indonesia',
                                        'region' => 'americas',
                                        'name' => $isAr ? 'أندونيسيا' : 'Indonesia',
                                        'cx' => 816,
                                        'cy' => 298,
                                        'arc' => 'M 809 294 Q 710 242 593 201',
                                        'labelX' => 826,
                                        'labelY' => 332,
                                        'pillW' => 98,
                                        'hoverPillW' => 154,
                                    ],
                                ];
                            @endphp

                            {{-- Arcs Layer --}}
                            @foreach($mapNodes as $node)
                                <path d="{{ $node['arc'] }}"
                                      fill="none"
                                      stroke="#EA7226"
                                      :stroke-width="hoveredNode === '{{ $node['id'] }}' ? 3.8 : 2.3"
                                      marker-end="url(#wasanadArrow)"
                                      class="wasanad-arc-dash"
                                      :opacity="(hoveredNode === '{{ $node['id'] }}' || activeRegion === '{{ $node['region'] }}') ? '1' : '0.48'"
                                      style="transition: opacity 200ms ease, stroke-width 200ms ease;"/>
                            @endforeach

                            {{-- Interactive Country Nodes Layer --}}
                            @foreach($mapNodes as $node)
                                <g class="cursor-pointer"
                                   @mouseenter="hoveredNode = '{{ $node['id'] }}'; activeRegion = '{{ $node['region'] }}'"
                                   @mouseleave="hoveredNode = null"
                                   @click="activeRegion = '{{ $node['region'] }}'">
                                    {{-- Hover Halo --}}
                                    <circle cx="{{ $node['cx'] }}" cy="{{ $node['cy'] }}"
                                            :r="hoveredNode === '{{ $node['id'] }}' ? 22 : 0"
                                            fill="#EA7226" fill-opacity="0.28"
                                            style="transition: r 220ms ease;"/>
                                    {{-- Main Interactive Dot (Enlarges on Hover) --}}
                                    <circle cx="{{ $node['cx'] }}" cy="{{ $node['cy'] }}"
                                            :r="hoveredNode === '{{ $node['id'] }}' ? 14 : 7.5"
                                            fill="#EA7226"
                                            stroke="#FFFFFF"
                                            :stroke-width="hoveredNode === '{{ $node['id'] }}' ? 3 : 2"
                                            style="transition: r 200ms ease, stroke-width 200ms ease;"/>
                                    {{-- Default Country Name Label (Hidden when Enlarged Hover Pill Shows) --}}
                                    <g x-show="hoveredNode !== '{{ $node['id'] }}'">
                                        <rect x="{{ $node['labelX'] - ($node['pillW'] / 2) }}"
                                              y="{{ $node['labelY'] - 13 }}"
                                              width="{{ $node['pillW'] }}"
                                              height="22"
                                              rx="11"
                                              fill="#093832"
                                              fill-opacity="0.92"
                                              stroke="#EA7226"
                                              stroke-opacity="0.6"
                                              stroke-width="1.2"/>
                                        <text x="{{ $node['labelX'] }}" y="{{ $node['labelY'] + 2 }}"
                                              text-anchor="middle"
                                              fill="#FFFFFF"
                                              font-size="13"
                                              font-weight="800">{{ $node['name'] }}</text>
                                    </g>
                                </g>
                            @endforeach

                            {{-- Enlarged Large-Font Hover Country Name Layer (Always on Top) --}}
                            @foreach($mapNodes as $node)
                                <g x-show="hoveredNode === '{{ $node['id'] }}'"
                                   style="display: none;"
                                   class="pointer-events-none">
                                    <rect x="{{ $node['labelX'] - ($node['hoverPillW'] / 2) }}"
                                          y="{{ $node['labelY'] - 21 }}"
                                          width="{{ $node['hoverPillW'] }}"
                                          height="40"
                                          rx="20"
                                          fill="#07342F"
                                          stroke="#EA7226"
                                          stroke-width="2.6"/>
                                    <text x="{{ $node['labelX'] }}" y="{{ $node['labelY'] + 6 }}"
                                          text-anchor="middle"
                                          fill="#FFFFFF"
                                          font-size="22"
                                          font-weight="900">{{ $node['name'] }}</text>
                                </g>
                            @endforeach

                            {{-- Enlarged Hover Label for Palestine • Gaza --}}
                            <g x-show="hoveredNode === 'palestine'"
                               style="display: none;"
                               class="pointer-events-none">
                                <rect x="412" y="166" width="190" height="40" rx="20" fill="#07342F" stroke="#EA7226" stroke-width="2.6"/>
                                <text x="507" y="193" text-anchor="middle" fill="#FFFFFF" font-size="22" font-weight="900">
                                    {{ $isAr ? 'فلسطين • غزة' : 'Palestine • Gaza' }}
                                </text>
                            </g>
                        </svg>
                        </div>

                        <div class="mt-3 flex flex-wrap items-center justify-center gap-2 text-[11px] font-bold text-emerald-100/80">
                            <span class="px-2.5 py-0.5 rounded-full bg-white/10">{{ $isAr ? 'الشمال' : 'North' }}</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-white/10">{{ $isAr ? 'غزة' : 'Gaza' }}</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-white/10">{{ $isAr ? 'الوسطى' : 'Middle' }}</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-white/10">{{ $isAr ? 'خانيونس' : 'Khan Yunis' }}</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-white/10">{{ $isAr ? 'رفح' : 'Rafah' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dedicated Section: Services for Organizations & Field Distributors -->
    <section id="partners-services" class="bg-sanad-surface py-16 border-t border-sanad-border">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10 reveal-up">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-sanad-primaryLight text-sanad-primary text-xs font-extrabold border border-sanad-primary/20">
                    ✦ {{ $isAr ? 'شركاء العطاء الميداني' : 'Solidarity Partners' }}
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-sanad-primary mt-3">
                    {{ $isAr ? 'خدمات المؤسسات والموزعين الميدانيين' : 'For Organizations & Field Distributors' }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-2 font-medium">
                    {{ $isAr ? 'أدوات متكاملة للجمعيات والمبادرين وفرق التوزيع الميداني في كافة محافظات قطاع غزة.' : 'Dedicated tools for charities, initiatives, and field distribution teams across Gaza.' }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 reveal-up">
                <!-- Organizations Box -->
                <div class="sanad-card rounded-3xl bg-white border border-sanad-gold/45 p-7 flex flex-col justify-between gap-5 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-sanad-gold to-sanad-primary"></div>
                    <div class="space-y-3">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sanad-goldLight text-sanad-goldDark text-xs font-extrabold border border-sanad-gold/40">
                            ✦ {{ $isAr ? 'خدمات المؤسسات والمبادرين' : 'Organizations & Initiatives' }}
                        </div>
                        <h3 class="text-xl font-black text-sanad-primary">
                            {{ $isAr ? 'حملات الكميات وتقارير الإغلاق للمؤسسات' : 'Bulk Campaigns & Closure Reports' }}
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-medium">
                            {{ $isAr
                                ? 'اطلب كميات من السلال أو الأصناف المنفردة، استورد قوائم المستفيدين عبر معالج مطابقة Excel، تابع التسليم لحظياً، وصدّر تقارير إغلاق دقيقة.'
                                : 'Order bulk baskets or single items, upload Excel lists via our matching wizard, track handovers live, and export closure reports.' }}
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="{{ route('services.organizations') }}"
                           class="btn-shimmer px-5 py-2.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                            {{ $isAr ? 'تعرّف على خدمات المؤسسات' : 'Explore Organization Services' }}
                        </a>
                    </div>
                </div>

                <!-- Distributors Box -->
                <div class="sanad-card rounded-3xl bg-white border border-sanad-primary/30 p-7 flex flex-col justify-between gap-5 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-sanad-primary to-sanad-gold"></div>
                    <div class="space-y-3">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sanad-primaryLight text-sanad-primary text-xs font-extrabold border border-sanad-primary/25">
                            ✓ {{ $isAr ? 'خدمات الموزعين الميدانيين' : 'Field Distributor Services' }}
                        </div>
                        <h3 class="text-xl font-black text-sanad-primary">
                            {{ $isAr ? 'توثيق ميداني أعمى (Blind OTP) بتطبيق خفيف' : 'Low-Bandwidth Blind OTP Field PWA' }}
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-medium">
                            {{ $isAr
                                ? 'بوابة PWA خفيفة مصممة للعمل مع ضعف الشبكة في محافظات قطاع غزة الخمس، تتيح للموزعين توثيق التسليم الكريم عبر Blind OTP دون تصوير وجوه.'
                                : 'A lightweight PWA built for weak mobile networks across Gaza, enabling field teams to verify dignified handovers via Blind OTP.' }}
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="{{ route('services.distributors') }}"
                           class="btn-shimmer px-5 py-2.5 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                            {{ $isAr ? 'تعرّف على خدمات الموزعين' : 'Explore Distributor Services' }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Frequently Asked Questions (FAQ) Section -->
    <section id="faq" class="bg-white border-t border-sanad-border py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 reveal-up">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-sanad-goldLight text-sanad-primary text-xs font-extrabold border border-sanad-gold/45">
                    ? {{ $isAr ? 'إجابات واضحة وشفافة' : 'Clear & Transparent Answers' }}
                </span>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-sanad-primary mt-4">
                    {{ $isAr ? 'الأسئلة الشائعة' : 'Frequently Asked Questions' }}
                </h2>
                <p class="text-sm sm:text-base text-slate-600 mt-2.5 font-medium">
                    {{ $isAr ? 'كل ما تحتاج معرفته حول الإهداء الكريم، الخصوصية، الدفع، والتوصيل في قطاع غزة.' : 'Everything you need to know about dignified gifting, privacy, payments, and delivery across Gaza.' }}
                </p>
            </div>

            @php
                $faqs = [
                    [
                        'q' => $isAr ? 'كيف تضمن منصة هديتي خصوصية وكرامة المستفيد؟' : 'How does Hadeyati protect recipient dignity and privacy?',
                        'a' => $isAr
                            ? 'تعتمد المنصة فلسفة «الإهداء لا الاستجداء» ومبدأ الخصوصية أولاً: لا يتم تصوير وجوه المستفيدين نهائياً، وجميع بياناتهم مشفّرة بالكامل. يتم إثبات التسليم عبر نظام التحقق الأعمى (Blind OTP) حيث يصل رمز سري عبر SMS للمستفيد فقط ويؤكده الموزع عند الاستلام دون أن يراه مسبقاً.'
                            : 'We follow a strict Privacy-First dignity model: zero face photography, encrypted recipient PII, and Blind OTP Proof where a hashed private code is sent via SMS solely to the recipient and verified at handover.',
                    ],
                    [
                        'q' => $isAr ? 'ماذا لو كنت لا أعرف عائلة معينة في قطاع غزة؟' : 'What if I don’t know a specific family in Gaza?',
                        'a' => $isAr
                            ? 'يمكنك اختيار ميزة «لا أعرف عائلة معينة» في الخطوة الأولى من الإهداء. يقوم النظام تلقائياً بإسناد هديتك إلى أسرة موثقة من سجلنا المعتمد في المحافظة التي تختارها، مع فصل كامل لبياناتها عن المشتري وتطبيق فترة تبريد (Cooldown) تمنع تكرار الإسناد لضمان عدالة التوزيع.'
                            : 'Choose “I Don’t Know a Specific Family” in Step 1. Our Blind Pool automatically assigns your gift to a verified family in your chosen governorate with strict privacy separation and anti-duplication cooldown.',
                    ],
                    [
                        'q' => $isAr ? 'ما هي المحافظات التي تغطيها المنصة وهل توجد نقاط استلام مجانية؟' : 'Which governorates are covered and are pickup points available?',
                        'a' => $isAr
                            ? 'تغطي منصة هديتي كافة محافظات قطاع غزة الخمس: شمال غزة، غزة، المحافظة الوسطى، خانيونس، ورفح. يمكنك اختيار التوصيل المباشر لعنوان المستفيد بتسعيرة هرمية واضحة، أو الاستلام من إحدى نقاط التسليم الكريمة مجاناً.'
                            : 'Hadeyati covers all 5 Gaza Strip governorates (North Gaza, Gaza, Middle Area, Khan Yunis, and Rafah) with both direct delivery and free dignified pickup hubs.',
                    ],
                    [
                        'q' => $isAr ? 'ما هي طرق الدفع والعملات المتاحة على المنصة؟' : 'What payment methods and currencies are supported?',
                        'a' => $isAr
                            ? 'ندعم الدفع الآمن عبر البطاقة البنكية الدولية (Stripe — Visa / Mastercard) وكذلك عبر محفظة جوال بي (Jawwal Pay)، بعملة الشيكل المعتمدة على المنصة مع تثبيت السعر لحظة الدفع وإصدار وصل فاتورة قابل للتحميل.'
                            : 'We support international bank cards via Stripe and Palestinian Jawwal Pay e-wallets with ILS pricing, locked snapshots, and downloadable invoice receipts.',
                    ],
                    [
                        'q' => $isAr ? 'هل يمكنني إخفاء اسمي عند إرسال الهدية؟' : 'Can I hide my name when sending a gift?',
                        'a' => $isAr
                            ? 'نعم بكل تأكيد. في الخطوة الثالثة (طريقة التغليف وبطاقة الإهداء) يمكنك تفعيل خيار «إخفاء اسم المرسل عن المستفيد (صدقة خفية)»، وستصل الهدية مرفقة ببطاقة تحمل عبارة «هدية كريمة من هديتي» دون إظهار اسمك.'
                            : 'Yes. In Step 3 (Packaging & Gift Card), simply check “Hide my name from the recipient” so the gift arrives discreetly from Hadeyati.',
                    ],
                    [
                        'q' => $isAr ? 'كيف تستفيد المؤسسات والمبادرون من منصة هديتي؟' : 'How can organizations & initiatives run bulk campaigns?',
                        'a' => $isAr
                            ? 'توفر لوحة المؤسسة / المبادر إنشاء الحملات بالاختيار المباشر (Checkbox) والفلاتر، مع معالج استيراد ومطابقة ملفات Excel، متابعة التسليم لحظياً، وتقارير إغلاق تفصل بوضوح بين Blind OTP والتسليم الاستثنائي.'
                            : 'Organizations get a dedicated dashboard with checkbox campaign building, an Excel matching wizard, live delivery tracking, and auditable closure reports.',
                    ],
                ];
            @endphp

            <div x-data="{ openFaq: null }" class="space-y-3.5">
                @foreach($faqs as $idx => $faq)
                    <div class="reveal-up rounded-2xl border transition duration-300"
                         :class="openFaq === {{ $idx }} ? 'bg-white border-sanad-primary/45 shadow-md' : 'bg-sanad-surface border-sanad-border'">
                        <button type="button"
                                @click="openFaq = (openFaq === {{ $idx }} ? null : {{ $idx }})"
                                :aria-expanded="openFaq === {{ $idx }}"
                                class="w-full text-start px-6 py-4 flex items-center justify-between gap-4 font-extrabold text-sm sm:text-base text-sanad-primary select-none">
                            <span>{{ $faq['q'] }}</span>
                            <span class="w-8 h-8 rounded-xl border flex items-center justify-center text-sm font-black transition duration-300 shrink-0"
                                  :class="openFaq === {{ $idx }} ? 'bg-sanad-primary text-white border-sanad-primary rotate-45' : 'bg-white border-sanad-border text-sanad-primary'">
                                +
                            </span>
                        </button>
                        <div x-show="openFaq === {{ $idx }}" x-cloak
                             class="px-6 pb-5 pt-2 text-xs sm:text-sm text-slate-600 leading-relaxed font-medium border-t border-sanad-border/60">
                            {{ $faq['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Warm Closing Generosity Call to Action -->
            <div class="mt-12 rounded-3xl bg-gradient-to-r from-[#083D37] via-[#0F6A5F] to-[#17554C] p-8 sm:p-10 text-center text-white shadow-xl shadow-sanad-primary/15 reveal-up relative overflow-hidden">
                <div aria-hidden="true" class="pointer-events-none absolute -top-16 -end-16 w-56 h-56 rounded-full bg-sanad-gold/25 blur-3xl"></div>
                <div class="relative z-10">
                    <span class="inline-block px-3.5 py-1 rounded-full bg-white/10 border border-sanad-gold/50 text-xs font-extrabold text-[#FFB37B] mb-3">
                        🎁 {{ $isAr ? 'العطاء يبدأ بخطوة' : 'Generosity Begins With One Step' }}
                    </span>
                    <h3 class="text-xl sm:text-2xl font-black">
                        {{ $isAr ? 'جاهز لإرسال هديتك الكريمة وإدخال السرور اليوم؟' : 'Ready to Send Your Dignified Gift Today?' }}
                    </h3>
                    <p class="text-xs sm:text-sm text-white/85 mt-2 max-w-xl mx-auto">
                        {{ $isAr ? 'اختر سلة أو صنفاً أساسياً وأتمّ الإهداء في 4 خطوات بسيطة مع وصل فاتورة فوري وتوثيق Blind OTP.' : 'Choose a basket or essential item and complete your gift in 4 simple steps with instant receipt and Blind OTP.' }}
                    </p>
                    <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                        <a href="{{ route('gift.checkout', ['mode' => 'blind_pool']) }}" class="btn-shimmer px-7 py-3.5 rounded-2xl bg-sanad-gold text-white font-extrabold text-sm hover:bg-sanad-goldDark hover:shadow-lg transition">
                            🎁 {{ $isAr ? 'تبرّع بهدية لأسرة موثقة' : 'Gift a Verified Family' }}
                        </a>
                        <a href="{{ route('gifts.index') }}" class="btn-shimmer px-7 py-3.5 rounded-2xl bg-white text-sanad-primary font-extrabold text-sm hover:shadow-lg transition">
                            {{ __('wasanad.hero_cta_primary') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Basket / Item Details Popup Modal -->
    <x-item-details-modal :item="$modalItem" :currencyService="$currencyService" :globalShowCounter="$globalShowCounter" />
</div>
