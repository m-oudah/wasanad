@php $isAr = app()->getLocale() === 'ar'; @endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isAr ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-wasanad-icon.png') }}?v=3">
    <title>{{ $isAr ? 'إنشاء حساب لحفظ مشترياتك — هديتي' : 'Create Buyer Account — Hadeyati' }}</title>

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
        <!-- Visual Brand Side -->
        <div class="hidden lg:flex lg:col-span-6 relative bg-[#083D37] text-white flex-col justify-between p-10 overflow-hidden">
            <img src="{{ asset('images/hero-gifting.jpg') }}?v=4" alt=""
                 class="absolute inset-0 w-full h-full object-cover object-center pointer-events-none">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-b from-[#083D37]/80 via-[#083D37]/25 to-[#083D37]/90"></div>

            <div class="relative z-10">
                <x-brand-logo variant="dark" />
            </div>

            <div class="relative z-10 space-y-3 max-w-md">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/15 border border-sanad-gold/60 text-xs font-extrabold">
                    🎁 {{ $isAr ? 'حساب اختياري للمتبرعين والمشترين' : 'Optional Buyer Account' }}
                </span>
                <h2 class="text-3xl font-black leading-snug">
                    {{ $isAr ? 'احفظ سجل هداياك وتابع وصولها بكل سهولة' : 'Save Your Gift History & Track Every Delivery' }}
                </h2>
                <p class="text-sm text-white/85 leading-relaxed font-medium">
                    {{ $isAr ? 'إذا كنت تنوي الإهداء أكثر من مرة، يتيح لك حساب الزبون تتبع حالة مشترياتك وسجل المستفيدين وتحميل فواتيرك في أي وقت.' : 'Track all your past and active gifts, view recipients, and download receipts anytime.' }}
                </p>
            </div>

            <div class="relative z-10 flex items-center gap-3 text-xs text-white/80 font-bold">
                <span class="px-3 py-1 rounded-full bg-white/10 border border-white/15">{{ $isAr ? 'تتبع لحظي' : 'Live Tracking' }}</span>
                <span class="px-3 py-1 rounded-full bg-white/10 border border-white/15">{{ $isAr ? 'سجل المستفيدين' : 'Recipients Log' }}</span>
            </div>
        </div>

        <!-- Compact Zero-Scroll Registration Form Side -->
        <div class="lg:col-span-6 h-full flex flex-col justify-between p-6 sm:p-8 bg-sanad-surface overflow-y-auto">
            <div class="flex items-center justify-between text-xs font-bold">
                <a href="{{ route('home') }}" class="text-sanad-primary hover:text-sanad-gold transition flex items-center gap-1.5">
                    <span>{{ $isAr ? '→' : '←' }}</span>
                    <span>{{ $isAr ? 'العودة للموقع' : 'Back to Site' }}</span>
                </a>
                <a href="{{ route('login') }}" class="text-sanad-goldDark hover:underline">
                    {{ $isAr ? 'لديك حساب؟ سجّل دخولك' : 'Already have an account? Sign In' }}
                </a>
            </div>

            <div class="w-full max-w-md mx-auto bg-white rounded-3xl border border-sanad-border p-6 shadow-xl shadow-sanad-primary/5 space-y-4 my-auto">
                <div class="text-center">
                    <h1 class="text-xl sm:text-2xl font-black text-sanad-primary">
                        {{ $isAr ? 'إنشاء حساب مشتري' : 'Create Buyer Account' }}
                    </h1>
                    <p class="text-xs text-slate-500 mt-1 font-semibold">
                        {{ $isAr ? 'اختياري لحفظ مشترياتك وتتبع حالتها وسجل المستفيدين' : 'Optional to save your purchases & track deliveries' }}
                    </p>
                </div>

                <form method="POST" action="{{ route('register.post') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'الاسم الكامل' : 'Full Name' }}</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-sm font-semibold focus:outline-none focus:border-sanad-primary">
                        @error('name') <span class="text-xs text-red-600 font-bold">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'البريد الإلكتروني' : 'Email' }}</label>
                            <input type="email" name="email" value="{{ old('email') }}" required dir="ltr"
                                   class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-sm font-semibold focus:outline-none focus:border-sanad-primary">
                            @error('email') <span class="text-xs text-red-600 font-bold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'رقم الجوال (اختياري)' : 'Phone (Optional)' }}</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" dir="ltr"
                                   class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-sm font-semibold focus:outline-none focus:border-sanad-primary">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'كلمة المرور' : 'Password' }}</label>
                            <input type="password" name="password" required dir="ltr"
                                   class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-sm font-semibold focus:outline-none focus:border-sanad-primary">
                            @error('password') <span class="text-xs text-red-600 font-bold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'تأكيد كلمة المرور' : 'Confirm Password' }}</label>
                            <input type="password" name="password_confirmation" required dir="ltr"
                                   class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-sm font-semibold focus:outline-none focus:border-sanad-primary">
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full py-2.5 rounded-xl bg-sanad-gold hover:bg-sanad-goldDark text-white font-extrabold text-sm shadow-md transition">
                        {{ $isAr ? 'إنشاء الحساب والانتقال للوحة مشترياتي' : 'Create Account & Open My Dashboard' }}
                    </button>
                </form>
            </div>

            <div class="text-center text-[11px] text-slate-400 font-semibold ltr-num">
                &copy; {{ date('Y') }} Hadeyati
            </div>
        </div>
    </div>
</body>
</html>
