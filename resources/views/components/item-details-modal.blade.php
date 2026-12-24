@props(['item', 'currencyService', 'globalShowCounter' => true])

@if($item)
    @php
        $isAr = app()->getLocale() === 'ar';
        $status = $item->aggregateAvailability(null);
        $priceUsd = $item->effectivePriceUsd(null);
    @endphp
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
         wire:click.self="closeDetails"
         role="dialog" aria-modal="true">
        <div class="bg-white rounded-3xl border border-sanad-border shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto relative">
            <!-- Close Button -->
            <button type="button" wire:click="closeDetails" aria-label="Close"
                    class="absolute top-4 end-4 z-10 w-9 h-9 rounded-xl bg-white/90 hover:bg-sanad-gold hover:text-white text-sanad-primary font-black text-sm shadow-md flex items-center justify-center transition">
                ✕
            </button>

            <!-- Top Real Photo -->
            <div class="relative aspect-[16/9] bg-sanad-surface overflow-hidden">
                <img src="{{ $item->imageUrl() }}"
                     alt="{{ $item->localized('image_alt') ?? $item->localized('name') }}"
                     onerror="this.src='{{ asset('images/fallback-basket.svg') }}'"
                     class="w-full h-full object-cover">
                <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-black/55 to-transparent"></div>

                <div class="absolute bottom-3.5 start-4 flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-sanad-primary text-white shadow-sm">
                        {{ $item->category?->localized('name') }}
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-sanad-gold text-white shadow-sm">
                        {{ match($item->type) {
                            'basket' => $isAr ? 'سلة غذائية جاهزة' : 'Ready Basket',
                            'single_item' => $isAr ? 'صنف أساسي منفرد' : 'Single Essential Item',
                            default => $isAr ? 'باكج / سلة مخصصة' : 'Custom Package',
                        } }}
                    </span>
                    @if($globalShowCounter && $item->show_orders_count)
                        <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-white/95 text-sanad-primary shadow-sm ltr-num">
                            {{ number_format($item->orders_count) }} {{ $isAr ? 'إهداء' : 'gifts' }}
                        </span>
                    @endif
                </div>
            </div>

            <!-- Modal Body -->
            <div class="p-6 sm:p-7 space-y-5">
                <div>
                    <h2 class="text-xl sm:text-2xl font-black text-sanad-primary leading-snug">
                        {{ $item->localized('name') }}
                    </h2>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed font-medium">
                        {{ $item->localized('description') ?? $item->localized('short_desc') }}
                    </p>
                </div>

                <!-- Basket / Package Contents Breakdown -->
                <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-5 space-y-3">
                    <h3 class="text-sm font-black text-sanad-primary flex items-center gap-2">
                        <span>📦</span>
                        <span>{{ $isAr ? 'تفاصيل الأصناف ومحتويات السلة / الباكج' : 'Items Included in This Basket / Package' }}</span>
                    </h3>

                    @if($item->basketItems->isNotEmpty())
                        <ul class="divide-y divide-sanad-border/80">
                            @foreach($item->basketItems as $component)
                                <li class="py-2.5 flex items-center justify-between gap-3 text-sm">
                                    <span class="font-bold text-sanad-slate flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-sanad-gold shrink-0"></span>
                                        {{ $component->localized('label') }}
                                    </span>
                                    <span class="px-3 py-0.5 rounded-lg bg-white border border-sanad-border text-xs font-extrabold text-sanad-primary shrink-0">
                                        {{ $component->localized('quantity_label') }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="text-xs sm:text-sm text-slate-600 font-semibold py-1">
                            • {{ $item->localized('name') }} — {{ $isAr ? 'صنف أساسي منفرد مغلّف بشكل كريم وآمن.' : 'Single essential item packaged cleanly and securely.' }}
                        </div>
                    @endif
                </div>

                <!-- Governorate Availability Summary -->
                @if($item->governorateStocks->isNotEmpty())
                    <div class="space-y-2">
                        <div class="text-xs font-extrabold text-slate-500">
                            {{ $isAr ? 'حالة التوفر في محافظات قطاع غزة الخمس:' : 'Availability across all 5 Gaza Governorates:' }}
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach($item->governorateStocks as $st)
                                @php
                                    $pill = match($st->availability_status) {
                                        'available' => 'bg-sanad-primaryLight text-sanad-primary border-sanad-primary/25',
                                        'limited' => 'bg-sanad-goldLight text-sanad-goldDark border-sanad-gold/40',
                                        default => 'bg-slate-100 text-slate-400 border-slate-200',
                                    };
                                @endphp
                                <span class="px-3 py-1 rounded-full border text-[11px] font-extrabold {{ $pill }}">
                                    {{ $st->governorate?->localized('name') }}
                                    ({{ match($st->availability_status) {
                                        'available' => $isAr ? 'متوفر' : 'Available',
                                        'limited' => $isAr ? 'محدود' : 'Limited',
                                        default => $isAr ? 'نافد' : 'Out',
                                    } }})
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Price & Direct Gift CTA -->
                <div class="pt-4 border-t border-sanad-border flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'السعر (شامل التغليف الكريم)' : 'Price (Dignified Wrap Included)' }}</div>
                        <div class="text-2xl font-black text-sanad-primary ltr-num">
                            {{ $currencyService->format($priceUsd, 'ILS') }}
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <button type="button" wire:click="closeDetails"
                                class="px-4 py-3 rounded-xl border border-sanad-border text-xs font-extrabold text-slate-600 hover:border-sanad-primary transition">
                            {{ $isAr ? 'إغلاق' : 'Close' }}
                        </button>
                        @if($status !== 'out_of_stock')
                            <a href="{{ route('gift.checkout', ['item' => $item->slug]) }}"
                               class="btn-shimmer px-6 py-3 rounded-xl bg-sanad-gold text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-goldDark transition shadow-md">
                                🎁 {{ $isAr ? 'أهدِ هذا الصنف الآن' : 'Gift This Now' }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
