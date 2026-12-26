<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0F6A5F">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-wasanad-icon.png') }}?v=3">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <title>{{ $title ?? __('wasanad.brand_name') }} — {{ __('wasanad.brand_en') }}</title>

    <!-- Primary Font: Cairo (Local Offline Copy with Automatic Fallback) -->
    @if(file_exists(public_path('vendor/fonts/cairo.css')))
        <link rel="stylesheet" href="{{ asset('vendor/fonts/cairo.css') }}">
    @else
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @endif

    <!-- Tailwind CSS (Local Offline Copy with Automatic Fallback) -->
    @if(file_exists(public_path('vendor/tailwindcss.min.js')))
        <script src="{{ asset('vendor/tailwindcss.min.js') }}"></script>
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sanad: {
                            bg: '#FFFFFF',
                            surface: '#F8FAFC',
                            border: '#E2E8F0',
                            primary: '#0F6A5F',
                            primaryDark: '#0A4D45',
                            primaryLight: '#E6F4F1',
                            slate: '#1E293B',
                            emerald: '#147D70',
                            emeraldDark: '#0D5C52',
                            emeraldLight: '#E8F7F4',
                            gold: '#EA7226',
                            goldDark: '#C95B16',
                            goldLight: '#FFF4EC',
                        }
                    },
                    fontFamily: {
                        sans: ['Cairo', 'sans-serif'],
                        arabic: ['Cairo', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        *, *::before, *::after {
            font-family: 'Cairo', sans-serif;
        }
        [x-cloak] { display: none !important; }
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #F8FAFC;
            color: #1E293B;
            overflow-x: hidden;
        }
        .ltr-num {
            direction: ltr;
            unicode-bidi: isolate;
            display: inline-block;
        }

        /* Clean Teal Green & Warm Orange Accents (No Top Ribbon Wave) */
        .bg-sanad-animated {
            background: linear-gradient(90deg, #0A4D45 0%, #0F6A5F 60%, #EA7226 100%);
        }
        .text-sanad-gradient {
            background: linear-gradient(120deg, #0F6A5F 0%, #147D70 50%, #EA7226 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        /* Soft Floating Motion */
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        @keyframes floatReverse {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(8px); }
        }
        @keyframes blobDrift {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(18px, -14px) scale(1.06); }
            66% { transform: translate(-14px, 12px) scale(0.96); }
        }
        .animate-float-slow {
            animation: floatSlow 6s ease-in-out infinite;
        }
        .animate-float-reverse {
            animation: floatReverse 5.5s ease-in-out infinite;
        }
        .animate-blob {
            animation: blobDrift 11s ease-in-out infinite;
        }
        .animate-blob-delayed {
            animation: blobDrift 13s ease-in-out 2.5s infinite;
        }

        /* Shimmer Button Effect */
        .btn-shimmer {
            position: relative;
            overflow: hidden;
        }
        .btn-shimmer::after {
            content: '';
            position: absolute;
            top: 0;
            inset-inline-start: -120%;
            width: 75%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.35), transparent);
            transform: skewX(-22deg);
            transition: inset-inline-start 0.7s ease;
        }
        .btn-shimmer:hover::after {
            inset-inline-start: 140%;
        }

        /* Card Hover & Color Glow */
        .sanad-card {
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.3s ease;
        }
        .sanad-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px -15px rgba(15, 106, 95, 0.18), 0 8px 16px -8px rgba(234, 114, 38, 0.14);
            border-color: rgba(234, 114, 38, 0.55);
        }

        /* Scroll Reveal Animations */
        .reveal-up {
            opacity: 0;
            transform: translateY(22px);
            transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .reveal-up.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Nav Link Animated Underline */
        .nav-link-fx {
            position: relative;
        }
        .nav-link-fx::after {
            content: '';
            position: absolute;
            bottom: -4px;
            inset-inline-start: 0;
            width: 0%;
            height: 2.5px;
            border-radius: 999px;
            background: linear-gradient(90deg, #0F6A5F, #EA7226);
            transition: width 0.3s ease;
        }
        .nav-link-fx:hover::after,
        .nav-link-fx.active::after {
            width: 100%;
        }

        @keyframes wasanad-lid {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-3px); }
        }
        @keyframes wasanad-pulse {
            0% { transform: scale(0.92); opacity: 0.7; }
            70% { transform: scale(1.35); opacity: 0; }
            100% { transform: scale(1.35); opacity: 0; }
        }
        @keyframes wasanad-route-dash {
            to { stroke-dashoffset: -28; }
        }
        @keyframes wasanad-node-ripple {
            0% { transform: scale(0.85); opacity: 0.85; }
            100% { transform: scale(2.1); opacity: 0; }
        }
        .group:hover .anim-lid { animation: wasanad-lid 0.9s ease-in-out infinite; }
        .anim-otp-ring {
            transform-origin: center;
            animation: wasanad-pulse 2.8s cubic-bezier(0.22, 1, 0.36, 1) infinite;
        }
        .wasanad-route-line {
            stroke-dasharray: 5 5;
            animation: wasanad-route-dash 2.2s linear infinite;
        }
        .wasanad-node-ripple {
            transform-box: fill-box;
            transform-origin: center;
            animation: wasanad-node-ripple 2.4s cubic-bezier(0.22, 1, 0.36, 1) infinite;
        }

        @keyframes wasanad-arc-flow {
            to { stroke-dashoffset: -48; }
        }
        @keyframes wasanad-family-glow {
            0%, 100% { transform: translateY(0); opacity: 0.85; }
            50% { transform: translateY(-2.5px); opacity: 1; }
        }
        .wasanad-arc-dash {
            stroke-dasharray: 6 6;
            animation: wasanad-arc-flow 3.2s linear infinite;
        }
        .wasanad-family-pop {
            transform-box: fill-box;
            transform-origin: center;
            animation: wasanad-family-glow 2.8s ease-in-out infinite;
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
            .group:hover .anim-lid,
            .anim-otp-ring,
            .wasanad-route-line,
            .wasanad-node-ripple,
            .wasanad-arc-dash,
            .wasanad-family-pop {
                animation: none !important;
            }
            .reveal-up {
                opacity: 1;
                transform: none;
            }
        }
    </style>
    @livewireStyles
</head>
<body class="min-h-screen flex flex-col bg-sanad-surface text-sanad-slate antialiased selection:bg-sanad-gold/25 selection:text-sanad-primary">
    <!-- Top Solid Teal-Green Hadith & Language Bar (No Color Wave) -->
    <div class="bg-sanad-primaryDark text-white text-xs py-2.5 px-4 border-b border-white/10">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <p class="font-semibold tracking-wide flex items-center gap-2">
                <span class="inline-block w-2 h-2 rounded-full bg-sanad-gold"></span>
                {{ __('wasanad.hadith') }}
            </p>
            <div class="flex items-center gap-2.5">
                <!-- Single-Button Language Switcher -->
                @if(app()->getLocale() === 'ar')
                    <a href="{{ route('preferences.locale', 'en') }}"
                       class="px-3.5 py-1 rounded-lg border border-white/30 bg-white/15 hover:bg-white hover:text-sanad-primary text-white text-xs font-extrabold transition backdrop-blur-sm">
                        English
                    </a>
                @else
                    <a href="{{ route('preferences.locale', 'ar') }}"
                       class="px-3.5 py-1 rounded-lg border border-white/30 bg-white/15 hover:bg-white hover:text-sanad-primary text-white text-xs font-extrabold transition backdrop-blur-sm">
                        العربية
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Glassmorphism Sticky Navigation -->
    <header class="bg-white/85 backdrop-blur-md border-b border-sanad-border/80 sticky top-0 z-40 shadow-[0_4px_20px_-10px_rgba(29,91,121,0.12)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-18 py-3 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="group">
                <x-brand-logo variant="light" />
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-bold text-sanad-slate">
                <a href="{{ route('home') }}" class="nav-link-fx hover:text-sanad-primary transition {{ request()->routeIs('home') ? 'active text-sanad-primary' : '' }}">
                    {{ __('wasanad.nav_home') }}
                </a>
                <a href="{{ route('gifts.index') }}" class="nav-link-fx hover:text-sanad-gold transition {{ request()->routeIs('gifts.*') ? 'active text-sanad-gold' : '' }}">
                    {{ app()->getLocale() === 'ar' ? 'السلال والهدايا' : 'Gifts & Baskets' }}
                </a>
                <a href="{{ route('home') }}#how-it-works" class="nav-link-fx hover:text-sanad-primary transition">
                    {{ app()->getLocale() === 'ar' ? 'كيف نعمل' : 'How It Works' }}
                </a>
                <a href="{{ route('services.organizations') }}" class="nav-link-fx hover:text-sanad-primary transition {{ request()->routeIs('services.organizations') ? 'active text-sanad-primary' : '' }}">
                    {{ app()->getLocale() === 'ar' ? 'المؤسسات' : 'Organizations' }}
                </a>
                <a href="{{ route('services.distributors') }}" class="nav-link-fx hover:text-sanad-primary transition {{ request()->routeIs('services.distributors') ? 'active text-sanad-primary' : '' }}">
                    {{ app()->getLocale() === 'ar' ? 'الموزعين' : 'Distributors' }}
                </a>
                <a href="{{ route('contact') }}" class="nav-link-fx hover:text-sanad-primary transition {{ request()->routeIs('contact') ? 'active text-sanad-primary' : '' }}">
                    {{ app()->getLocale() === 'ar' ? 'تواصل معنا' : 'Contact Us' }}
                </a>
               
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="nav-link-fx text-sanad-goldDark hover:text-sanad-gold transition {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                            {{ __('wasanad.nav_admin') }}
                        </a>
                    @elseif(auth()->user()->isCustomer())
                        <a href="{{ route('customer.dashboard') }}" class="nav-link-fx text-sanad-goldDark hover:text-sanad-gold transition {{ request()->routeIs('customer.*') ? 'active' : '' }}">
                            {{ app()->getLocale() === 'ar' ? 'مشترياتي' : 'My Purchases' }}
                        </a>
                    @endif
                @endauth
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <span class="hidden sm:inline-flex items-center gap-2 text-xs font-bold text-slate-700 bg-sanad-surface px-3 py-1.5 rounded-xl border border-sanad-border">
                        <span class="w-2 h-2 rounded-full bg-sanad-emerald"></span>
                        {{ auth()->user()->name }}
                        <span class="px-2 py-0.5 rounded-md bg-sanad-primaryLight text-[10px] font-extrabold text-sanad-primary">
                            {{ auth()->user()->role }}
                        </span>
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-xs font-bold px-3.5 py-2 rounded-xl border border-sanad-border hover:border-sanad-primary hover:text-sanad-primary hover:bg-sanad-primaryLight/40 transition">
                            {{ __('wasanad.nav_logout') }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-shimmer text-xs font-extrabold px-4 sm:px-5 py-2.5 rounded-xl bg-gradient-to-r from-sanad-primary to-sanad-emerald text-white hover:shadow-lg hover:shadow-sanad-primary/25 transition duration-300">
                        {{ __('wasanad.nav_login') }}
                    </a>
                @endauth

                <!-- Mobile Burger Menu Button -->
                <button type="button" id="mobile-menu-btn" aria-label="Menu" aria-expanded="false"
                        onclick="toggleSanadMobileMenu()"
                        class="md:hidden w-10 h-10 rounded-xl border border-sanad-border bg-sanad-surface text-sanad-primary flex items-center justify-center hover:border-sanad-gold hover:text-sanad-gold transition">
                    <svg id="burger-icon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="close-icon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Collapsible Navigation Drawer -->
        <div id="mobile-nav" class="hidden md:hidden border-t border-sanad-border bg-white px-4 py-4 space-y-1.5 shadow-lg">
            <a href="{{ route('home') }}" onclick="toggleSanadMobileMenu(false)"
               class="block px-4 py-2.5 rounded-xl text-sm font-bold {{ request()->routeIs('home') ? 'bg-sanad-primaryLight text-sanad-primary' : 'text-sanad-slate hover:bg-sanad-surface' }}">
                {{ __('wasanad.nav_home') }}
            </a>
            <a href="{{ route('gifts.index') }}" onclick="toggleSanadMobileMenu(false)"
               class="block px-4 py-2.5 rounded-xl text-sm font-bold {{ request()->routeIs('gifts.*') ? 'bg-sanad-goldLight text-sanad-goldDark' : 'text-sanad-slate hover:bg-sanad-surface' }}">
                {{ app()->getLocale() === 'ar' ? 'السلال والهدايا' : 'Gifts & Baskets' }}
            </a>
            <a href="{{ route('home') }}#how-it-works" onclick="toggleSanadMobileMenu(false)"
               class="block px-4 py-2.5 rounded-xl text-sm font-bold text-sanad-slate hover:bg-sanad-surface">
                {{ app()->getLocale() === 'ar' ? 'كيف نعمل' : 'How It Works' }}
            </a>
            <a href="{{ route('services.organizations') }}" onclick="toggleSanadMobileMenu(false)"
               class="block px-4 py-2.5 rounded-xl text-sm font-bold {{ request()->routeIs('services.organizations') ? 'bg-sanad-primaryLight text-sanad-primary' : 'text-sanad-slate hover:bg-sanad-surface' }}">
                {{ app()->getLocale() === 'ar' ? 'المؤسسات' : 'Organizations' }}
            </a>
            <a href="{{ route('services.distributors') }}" onclick="toggleSanadMobileMenu(false)"
               class="block px-4 py-2.5 rounded-xl text-sm font-bold {{ request()->routeIs('services.distributors') ? 'bg-sanad-primaryLight text-sanad-primary' : 'text-sanad-slate hover:bg-sanad-surface' }}">
                {{ app()->getLocale() === 'ar' ? 'الموزعين' : 'Distributors' }}
            </a>
            <a href="{{ route('contact') }}" onclick="toggleSanadMobileMenu(false)"
               class="block px-4 py-2.5 rounded-xl text-sm font-bold {{ request()->routeIs('contact') ? 'bg-sanad-primaryLight text-sanad-primary' : 'text-sanad-slate hover:bg-sanad-surface' }}">
                {{ app()->getLocale() === 'ar' ? 'تواصل معنا' : 'Contact Us' }}
            </a>
            <a href="{{ route('gift.checkout') }}" onclick="toggleSanadMobileMenu(false)"
               class="block px-4 py-2.5 rounded-xl text-sm font-extrabold text-center bg-sanad-gold text-white hover:bg-sanad-goldDark transition mt-2">
                ✦ {{ __('wasanad.nav_gift') }}
            </a>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 rounded-xl text-sm font-bold text-sanad-primary bg-sanad-primaryLight/60">
                        {{ __('wasanad.nav_admin') }}
                    </a>
                @endif
            @endauth
        </div>
    </header>

    <!-- Flash Alerts -->
    @if(session('status'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="rounded-2xl bg-gradient-to-r from-sanad-emeraldLight to-white border border-sanad-emerald/35 text-sanad-emeraldDark px-5 py-3.5 text-sm font-bold shadow-sm flex items-center gap-2.5">
                <span class="w-6 h-6 rounded-full bg-sanad-emerald text-white flex items-center justify-center text-xs">✓</span>
                <span>{{ session('status') }}</span>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-1">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <!-- Footer with Subtle Gradient Top Border -->
    <footer class="bg-white border-t border-sanad-border mt-20 relative overflow-hidden">
        <div class="h-1 w-full bg-sanad-animated"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col md:flex-row items-center justify-between gap-6 text-sm text-slate-500">
            <div class="text-center md:text-start">
                <p class="font-extrabold text-base text-sanad-primary">
                    {{ __('wasanad.brand_name') }} — <span class="ltr-num text-sanad-gold">Hadeyati.com</span>
                </p>
                <p class="text-xs mt-1.5 text-slate-500">{{ __('wasanad.footer_note') }}</p>
            </div>

            <!-- Social Media & WhatsApp Icons -->
            <div class="flex items-center gap-2.5" aria-label="{{ app()->getLocale() === 'ar' ? 'روابط التواصل الاجتماعي وواتساب' : 'Social Media & WhatsApp' }}">
                <!-- WhatsApp -->
                <a href="https://wa.me/970599000001" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" title="WhatsApp"
                   class="w-10 h-10 rounded-xl bg-[#EAF9F0] border border-[#25D366]/35 text-[#1DA851] hover:bg-[#25D366] hover:text-white hover:-translate-y-0.5 flex items-center justify-center transition duration-200 shadow-sm">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12.03 2C6.5 2 2 6.48 2 12c0 1.94.55 3.75 1.51 5.29L2 22l4.86-1.48A9.96 9.96 0 0 0 12.03 22C17.55 22 22 17.52 22 12S17.55 2 12.03 2zm5.82 14.12c-.25.7-1.45 1.34-2 1.42-.52.08-1.18.11-1.9-.12-.44-.14-1-.33-1.72-.64-3.03-1.31-5-4.38-5.15-4.58-.15-.2-1.23-1.64-1.23-3.12 0-1.49.78-2.22 1.05-2.52.28-.3.61-.38.81-.38h.58c.19 0 .44-.07.69.52.25.6.85 2.08.93 2.23.08.15.13.33.03.53-.1.2-.15.33-.3.5-.15.18-.32.4-.45.54-.15.15-.31.32-.13.62.18.3.79 1.3 1.69 2.11 1.16 1.04 2.15 1.36 2.45 1.51.3.15.48.13.66-.08.18-.2.75-.88.95-1.18.2-.3.4-.25.68-.15.28.1 1.75.83 2.05.98.3.15.5.22.58.35.08.13.08.73-.17 1.43z"/>
                    </svg>
                </a>

                <!-- Facebook -->
                <a href="https://facebook.com/wasanad" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook"
                   class="w-10 h-10 rounded-xl bg-sanad-surface border border-sanad-border text-sanad-primary hover:bg-sanad-primary hover:text-white hover:border-sanad-primary hover:-translate-y-0.5 flex items-center justify-center transition duration-200 shadow-sm">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M13.5 22v-8.2h2.8l.4-3.2h-3.2V8.6c0-.9.3-1.6 1.6-1.6h1.7V4.1c-.3 0-1.3-.1-2.5-.1-2.5 0-4.1 1.5-4.1 4.2v2.4H7.5v3.2h2.7V22h3.3z"/>
                    </svg>
                </a>

                <!-- Instagram -->
                <a href="https://instagram.com/wasanad" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram"
                   class="w-10 h-10 rounded-xl bg-sanad-surface border border-sanad-border text-sanad-primary hover:bg-sanad-gold hover:text-white hover:border-sanad-gold hover:-translate-y-0.5 flex items-center justify-center transition duration-200 shadow-sm">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                    </svg>
                </a>

                <!-- X (Twitter) -->
                <a href="https://x.com/wasanad" target="_blank" rel="noopener noreferrer" aria-label="X" title="X"
                   class="w-10 h-10 rounded-xl bg-sanad-surface border border-sanad-border text-sanad-primary hover:bg-sanad-slate hover:text-white hover:border-sanad-slate hover:-translate-y-0.5 flex items-center justify-center transition duration-200 shadow-sm">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                    </svg>
                </a>

                <!-- YouTube -->
                <a href="https://youtube.com/@wasanad" target="_blank" rel="noopener noreferrer" aria-label="YouTube" title="YouTube"
                   class="w-10 h-10 rounded-xl bg-sanad-surface border border-sanad-border text-sanad-primary hover:bg-red-600 hover:text-white hover:border-red-600 hover:-translate-y-0.5 flex items-center justify-center transition duration-200 shadow-sm">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31.4 31.4 0 0 0 24 12a31.4 31.4 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/>
                    </svg>
                </a>
            </div>
        </div>
    </footer>

    <!-- Floating AI Chatbot Assistant -->
    <livewire:ai-chatbot />

    @livewireScripts
    <script>
        function toggleSanadMobileMenu(forceState) {
            const nav = document.getElementById('mobile-nav');
            const btn = document.getElementById('mobile-menu-btn');
            const burger = document.getElementById('burger-icon');
            const close = document.getElementById('close-icon');
            if (!nav) return;

            const shouldOpen = typeof forceState === 'boolean' ? forceState : nav.classList.contains('hidden');
            nav.classList.toggle('hidden', !shouldOpen);
            if (burger && close) {
                burger.classList.toggle('hidden', shouldOpen);
                close.classList.toggle('hidden', !shouldOpen);
            }
            if (btn) btn.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
        }

        function initSanadReveals() {
            const els = document.querySelectorAll('.reveal-up');
            if (!('IntersectionObserver' in window)) {
                els.forEach(el => el.classList.add('is-visible'));
                return;
            }
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.08 });
            els.forEach(el => observer.observe(el));
        }

        document.addEventListener('DOMContentLoaded', initSanadReveals);
        document.addEventListener('livewire:navigated', initSanadReveals);
        document.addEventListener('livewire:initialized', () => {
            if (window.Livewire && Livewire.hook) {
                Livewire.hook('commit', ({ succeed }) => {
                    succeed(() => requestAnimationFrame(initSanadReveals));
                });
            }
        });
    </script>
</body>
</html>
