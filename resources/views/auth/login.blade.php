@php $isAr = app()->getLocale() === 'ar'; @endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isAr ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-wasanad-icon.png') }}?v=3">
    <title>{{ $isAr ? 'تسجيل الدخول — هديتي' : 'Sign In — Hadeyati' }}</title>

    @if(file_exists(public_path('vendor/fonts/cairo.css')))
        <link rel="stylesheet" href="{{ asset('vendor/fonts/cairo.css') }}">
    @else
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    @endif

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
                            surface: '#F8FAFC',
                            border: '#E2E8F0',
                            primary: '#0F6A5F',
                            primaryDark: '#0A4D45',
                            primaryLight: '#E6F4F1',
                            slate: '#1E293B',
                            gold: '#EA7226',
                            goldDark: '#C95B16',
                            goldLight: '#FFF4EC',
                        }
                    },
                    fontFamily: { sans: ['Cairo', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>
        *, *::before, *::after { font-family: 'Cairo', sans-serif; }
        .ltr-num { direction: ltr; unicode-bidi: isolate; display: inline-block; }
    </style>
</head>
<body class="h-screen w-screen overflow-hidden bg-white text-sanad-slate antialiased">
    <div class="h-full w-full grid grid-cols-1 lg:grid-cols-12">

        <!-- Visual Brand Side (Full-Color Gaza Courier Hero Photo + Clean Scrim) -->
        <div class="hidden lg:flex lg:col-span-6 relative bg-[#083D37] text-white flex-col justify-between p-10 overflow-hidden">
            <img src="{{ asset('images/hero-gifting.jpg') }}?v=7"
                 alt="{{ $isAr ? 'عامل توصيل هديتي في غزة' : 'Hadeyati Gaza Courier' }}"
                 class="absolute inset-0 w-full h-full object-cover object-center pointer-events-none">
            <!-- Clean Top & Bottom Gradient Scrims so Both Photo & Text Shine -->
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-b from-[#083D37]/80 via-[#083D37]/25 to-[#083D37]/90"></div>

            <!-- Brand Logo -->
            <div class="relative z-10">
                <x-brand-logo variant="dark" />
            </div>

            <!-- Center Message -->
            <div class="relative z-10 space-y-4 max-w-md">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 border border-sanad-gold/60 text-xs font-extrabold">
                    <span class="w-2 h-2 rounded-full bg-sanad-gold"></span>
                    {{ $isAr ? 'بوابة لوحات التحكم المخصصة' : 'Dedicated Role Dashboards' }}
                </span>
                <h2 class="text-3xl font-black leading-snug">
                    {{ $isAr ? 'الإهداء الكريم وحفظ الكرامة لكل محافظات قطاع غزة' : 'Dignified Gifting & Solidarity Across Gaza' }}
                </h2>
                <p class="text-sm text-white/80 leading-relaxed font-medium">
                    {{ __('wasanad.hadith') }}
                </p>
            </div>

            <!-- Bottom Badges -->
            <div class="relative z-10 flex items-center gap-3 text-xs text-white/80 font-bold">
                <span class="px-3 py-1 rounded-full bg-white/10 border border-white/15">Privacy-First</span>
                <span class="px-3 py-1 rounded-full bg-white/10 border border-white/15">Blind OTP</span>
                <span class="px-3 py-1 rounded-full bg-white/10 border border-white/15">5 Governorates</span>
            </div>
        </div>

        <!-- Compact Zero-Scroll Login Form Side -->
        <div class="lg:col-span-6 h-full flex flex-col justify-between p-6 sm:p-10 bg-sanad-surface overflow-hidden">
            <!-- Minimal Top Row (Back + Language) -->
            <div class="flex items-center justify-between text-xs font-bold">
                <a href="{{ route('home') }}" class="text-sanad-primary hover:text-sanad-gold transition flex items-center gap-1.5">
                    <span>{{ $isAr ? '→' : '←' }}</span>
                    <span>{{ $isAr ? 'العودة للموقع' : 'Back to Site' }}</span>
                </a>
                @if($isAr)
                    <a href="{{ route('preferences.locale', 'en') }}" class="px-3 py-1 rounded-lg border border-sanad-border bg-white text-sanad-primary hover:border-sanad-primary transition">English</a>
                @else
                    <a href="{{ route('preferences.locale', 'ar') }}" class="px-3 py-1 rounded-lg border border-sanad-border bg-white text-sanad-primary hover:border-sanad-primary transition">العربية</a>
                @endif
            </div>

            <!-- Centered Form Card -->
            <div class="w-full max-w-md mx-auto bg-white rounded-3xl border border-sanad-border p-7 shadow-xl shadow-sanad-primary/5 space-y-5">
                <div class="text-center">
                    <h1 class="text-2xl font-black text-sanad-primary">
                        {{ $isAr ? 'تسجيل الدخول' : 'Sign In' }}
                    </h1>
                    <p class="text-xs text-slate-500 mt-1 font-semibold">
                        {{ $isAr ? 'للمؤسسات والمبادرين، الموزعين الميدانيين، ومدير النظام' : 'Organizations & Initiatives, Field Distributors & Admins' }}
                    </p>
                </div>

                <form method="POST" action="{{ route('login.post') }}" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'البريد الإلكتروني' : 'Email' }}</label>
                        <input id="login-email" type="email" name="email" value="{{ old('email') }}" required dir="ltr" autofocus
                               class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:outline-none focus:border-sanad-primary focus:ring-2 focus:ring-sanad-primary/15 transition">
                        @error('email') <span class="text-xs text-red-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'كلمة المرور' : 'Password' }}</label>
                        <input id="login-password" type="password" name="password" required dir="ltr"
                               class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:outline-none focus:border-sanad-primary focus:ring-2 focus:ring-sanad-primary/15 transition">
                    </div>

                    <button type="submit"
                            class="w-full py-3 rounded-xl bg-gradient-to-r from-sanad-primary to-sanad-primaryDark hover:from-sanad-gold hover:to-sanad-goldDark text-white font-extrabold text-sm shadow-md transition duration-300">
                        {{ __('wasanad.nav_login') }}
                    </button>
                </form>

                <!-- Optional Buyer Registration Link -->
                <div class="text-center text-xs font-bold text-slate-600">
                    {{ $isAr ? 'مشتري جديد وتريد حفظ وتتبع مشترياتك؟' : 'New buyer wanting to save & track purchases?' }}
                    <a href="{{ route('register') }}" class="text-sanad-goldDark hover:underline ms-1">
                        {{ $isAr ? 'إنشاء حساب زبون' : 'Create Account' }}
                    </a>
                </div>

                <!-- Quick One-Click Demo Accounts -->
                <div class="bg-sanad-goldLight/70 rounded-2xl p-3.5 border border-sanad-gold/35 space-y-2">
                    <div class="text-[11px] font-extrabold text-sanad-primary">
                        {{ $isAr ? 'دخول سريع للحسابات التجريبية (اضغط للتعبئة):' : 'Quick fill demo accounts:' }}
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5 text-[11px]">
                        <button type="button" onclick="fillDemo('customer@hadeyati.com')"
                                class="py-1.5 px-2 rounded-lg bg-white border border-sanad-gold/50 font-bold text-sanad-goldDark hover:bg-sanad-gold hover:text-white transition">
                            {{ $isAr ? 'زبون / مشتري' : 'Customer' }}
                        </button>
                        <button type="button" onclick="fillDemo('admin@hadeyati.com')"
                                class="py-1.5 px-2 rounded-lg bg-white border border-sanad-border font-bold text-sanad-primary hover:border-sanad-gold transition">
                            {{ $isAr ? 'مدير النظام' : 'Admin' }}
                        </button>
                        <button type="button" onclick="fillDemo('org@hadeyati.com')"
                                class="py-1.5 px-2 rounded-lg bg-white border border-sanad-border font-bold text-sanad-primary hover:border-sanad-gold transition">
                            {{ $isAr ? 'مؤسسة / مبادر' : 'Organization' }}
                        </button>
                        <button type="button" onclick="fillDemo('distributor@hadeyati.com')"
                                class="py-1.5 px-2 rounded-lg bg-white border border-sanad-border font-bold text-sanad-primary hover:border-sanad-gold transition">
                            {{ $isAr ? 'موزع ميداني' : 'Distributor' }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Minimal Copyright Footer -->
            <div class="text-center text-[11px] text-slate-400 font-semibold ltr-num">
                &copy; {{ date('Y') }} Hadeyati — Hadeyati.com
            </div>
        </div>
    </div>

    <script>
        function fillDemo(email) {
            document.getElementById('login-email').value = email;
            document.getElementById('login-password').value = 'password';
        }
    </script>
</body>
</html>
