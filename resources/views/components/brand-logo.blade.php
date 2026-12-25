@props(['variant' => 'light', 'size' => 'md'])

@php
    $isDark = $variant === 'dark';
    $isAr = app()->getLocale() === 'ar';
    $boxClass = $size === 'sm' ? 'w-11 h-11 rounded-xl p-1' : 'w-12 h-12 rounded-2xl p-1';
    $titleClass = $size === 'sm' ? 'text-lg' : 'text-xl';
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3 select-none']) }}>
    <!-- Official Hadeyati Emblem -->
    <div class="{{ $boxClass }} bg-white {{ $isDark ? 'shadow-md border border-white/30' : 'border border-sanad-border/80 shadow-sm' }} flex items-center justify-center shrink-0 overflow-hidden transition duration-300 group-hover:scale-105">
        <img src="{{ asset('images/logo-wasanad-icon.png') }}?v=3"
             alt="{{ $isAr ? 'شعار هديتي' : 'Hadeyati Logo' }}"
             class="w-full h-full object-contain">
    </div>

    <div>
        <div class="{{ $titleClass }} font-black leading-tight tracking-tight {{ $isDark ? 'text-white' : 'text-[#0F6A5F]' }}">
            @if($isAr)
                هديتي<span class="text-[#EA7226]">.</span>
            @else
                Hadeyati<span class="text-[#EA7226]">.</span>
            @endif
        </div>
    </div>
</div>
