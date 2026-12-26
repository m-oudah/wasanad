<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0A4D45">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-wasanad-icon.png') }}?v=3">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <title>{{ $title ?? (app()->getLocale() === 'ar' ? 'لوحة التحكم — هديتي' : 'Dashboard — Hadeyati') }}</title>

    @if(file_exists(public_path('vendor/fonts/cairo.css')))
        <link rel="stylesheet" href="{{ asset('vendor/fonts/cairo.css') }}">
    @else
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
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
                    }
                }
            }
        }
    </script>
    <style>
        *, *::before, *::after { font-family: 'Cairo', sans-serif; }
        .ltr-num { direction: ltr; unicode-bidi: isolate; display: inline-block; }
    </style>
    @livewireStyles
</head>
<body class="min-h-screen bg-sanad-surface text-sanad-slate antialiased">
    @php
        $user = auth()->user();
        $isAr = app()->getLocale() === 'ar';
        $roleLabel = match($user?->role) {
            'admin' => $isAr ? 'مدير النظام' : 'System Admin',
            'organization' => $isAr ? 'لوحة المؤسسة / المبادر' : 'Organization / Initiative Portal',
            'distributor' => $isAr ? 'الموزع الميداني (PWA)' : 'Field Distributor PWA',
            'customer' => $isAr ? 'لوحة الزبون — مشترياتي' : 'Customer Dashboard',
            default => $isAr ? 'لوحة التحكم' : 'Dashboard',
        };
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Dedicated Role Sidebar -->
        <aside class="w-full lg:w-68 lg:w-72 bg-sanad-primaryDark text-white flex flex-col shrink-0 shadow-xl">
            <!-- Brand Header -->
            <div class="p-5 border-b border-white/10">
                <x-brand-logo variant="dark" size="sm" />
            </div>

            <!-- Role Info Card -->
            <div class="px-5 py-4 border-b border-white/10 bg-black/15">
                <div class="text-xs font-extrabold truncate">{{ $user?->organization_name ?? $user?->name }}</div>
                <div class="text-[11px] text-white/70 truncate ltr-num">{{ $user?->email }}</div>
                @if($user?->governorate)
                    <div class="mt-2 inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-sanad-emerald/30 border border-sanad-emerald/50 text-[10px] font-bold">
                        ● {{ $user->governorate->localized('name') }}
                    </div>
                @endif
            </div>

            <!-- Role-Specific Navigation -->
            <nav class="p-4 flex-1 space-y-1 text-sm font-bold overflow-y-auto">
                @if($user?->isAdmin())
                    @php
                        $currentAdminSection = request()->routeIs('admin.*') ? (request()->route('section') ?? 'overview') : null;
                        $adminLinks = [
                            ['section' => 'overview',      'icon' => '◈', 'label' => $isAr ? 'نظرة عامة' : 'Overview'],
                            ['section' => 'baskets',       'icon' => '🎁', 'label' => $isAr ? 'إدارة السلال' : 'Manage Baskets'],
                            ['section' => 'catalog',       'icon' => '📦', 'label' => $isAr ? 'إدارة الأصناف' : 'Manage Items'],
                            ['section' => 'pricing',       'icon' => '₪', 'label' => $isAr ? 'تسعيرة المحافظات' : 'Delivery Pricing'],
                            ['section' => 'beneficiaries', 'icon' => '✦', 'label' => $isAr ? 'سجل الأسر (Blind Pool)' : 'Beneficiary Pool'],
                            ['section' => 'orders',        'icon' => '✓', 'label' => $isAr ? 'الطلبات والاستثناءات' : 'Orders & Exceptions'],
                            ['section' => 'sms-settings',  'icon' => '⚙', 'label' => $isAr ? 'قوالب SMS والإعدادات' : 'SMS & Settings'],
                            ['section' => 'contacts',      'icon' => '✉', 'label' => $isAr ? 'رسائل التواصل' : 'Contact Messages'],
                            ['section' => 'backups',       'icon' => '🗄', 'label' => $isAr ? 'النسخ الاحتياطي' : 'Database Backups'],
                        ];
                    @endphp
                    @foreach($adminLinks as $link)
                        @php
                            $href = $link['section'] === 'overview'
                                ? route('admin.dashboard')
                                : route('admin.section', ['section' => $link['section']]);
                            $isActive = $currentAdminSection === $link['section'];
                        @endphp
                        <a href="{{ $href }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl transition {{ $isActive ? 'bg-white text-sanad-primaryDark shadow-sm' : 'text-white/85 hover:bg-white/10' }}">
                            <span class="w-5 text-center">{{ $link['icon'] }}</span>
                            <span>{{ $link['label'] }}</span>
                        </a>
                    @endforeach

                    <div class="pt-3 mt-3 border-t border-white/10 space-y-1">
                        <a href="{{ route('organization.dashboard') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs {{ request()->routeIs('organization.*') ? 'bg-white text-sanad-primaryDark shadow-sm' : 'text-white/75 hover:bg-white/10' }}">
                            <span>▤</span><span>{{ $isAr ? 'بوابة المؤسسات' : 'Organizations View' }}</span>
                        </a>
                        <a href="{{ route('distributor.portal') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs {{ request()->routeIs('distributor.*') ? 'bg-white text-sanad-primaryDark shadow-sm' : 'text-white/75 hover:bg-white/10' }}">
                            <span>✓</span><span>{{ $isAr ? 'بوابة الموزع الميداني' : 'Distributor View' }}</span>
                        </a>
                    </div>
                @elseif($user?->isOrganization())
                    <a href="{{ route('organization.campaigns.create') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('organization.campaigns.create') ? 'bg-sanad-gold text-white shadow-sm' : 'bg-sanad-gold/20 text-sanad-goldLight hover:bg-sanad-gold hover:text-white transition' }}">
                        <span>+</span><span>{{ $isAr ? 'إنشاء حملة جديدة' : 'Create Campaign' }}</span>
                    </a>
                    <a href="{{ route('organization.dashboard', ['tab' => 'batches']) }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('organization.dashboard') && request('tab', 'batches') === 'batches' ? 'bg-white text-sanad-primaryDark shadow-sm' : 'text-white/85 hover:bg-white/10' }}">
                        <span>▤</span><span>{{ $isAr ? 'الدفعات والحملات' : 'Batches & Campaigns' }}</span>
                    </a>
                    <a href="{{ route('organization.dashboard', ['tab' => 'beneficiaries']) }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('organization.dashboard') && request('tab') === 'beneficiaries' ? 'bg-white text-sanad-primaryDark shadow-sm' : 'text-white/85 hover:bg-white/10' }}">
                        <span>✓</span><span>{{ $isAr ? 'المستفيدين وسجل الاستفادة' : 'Beneficiaries & History' }}</span>
                    </a>
                    <a href="{{ route('organization.dashboard', ['tab' => 'candidates']) }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('organization.dashboard') && request('tab') === 'candidates' ? 'bg-white text-sanad-primaryDark shadow-sm' : 'text-white/85 hover:bg-white/10' }}">
                        <span>✦</span><span>{{ $isAr ? 'مرشحين للاستفادة' : 'Candidates' }}</span>
                    </a>
                @elseif($user?->isDistributor())
                    <a href="{{ route('distributor.portal') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-white text-sanad-primaryDark shadow-sm">
                        <span>✓</span><span>{{ $isAr ? 'مهام التسليم (Blind OTP)' : 'Handover Tasks (Blind OTP)' }}</span>
                    </a>
                @elseif($user?->isCustomer())
                    <a href="{{ route('gifts.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-sanad-gold text-white shadow-sm hover:bg-sanad-goldDark transition">
                        <span>+</span><span>{{ $isAr ? 'إهداء جديد' : 'Send New Gift' }}</span>
                    </a>
                    <a href="{{ route('customer.dashboard', ['tab' => 'orders']) }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request('tab', 'orders') === 'orders' ? 'bg-white text-sanad-primaryDark shadow-sm' : 'text-white/85 hover:bg-white/10' }}">
                        <span>📦</span><span>{{ $isAr ? 'مشترياتي وتتبع الحالة' : 'My Purchases' }}</span>
                    </a>
                    <a href="{{ route('customer.dashboard', ['tab' => 'beneficiaries']) }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request('tab') === 'beneficiaries' ? 'bg-white text-sanad-primaryDark shadow-sm' : 'text-white/85 hover:bg-white/10' }}">
                        <span>❤</span><span>{{ $isAr ? 'سجل المستفيدين' : 'My Recipients' }}</span>
                    </a>
                @endif

                <div class="pt-4 mt-4 border-t border-white/10 space-y-1.5">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs text-white/75 hover:bg-white/10 hover:text-white transition">
                        <span>↗</span><span>{{ $isAr ? 'الانتقال إلى الموقع العام' : 'View Public Website' }}</span>
                    </a>
                </div>
            </nav>

            <!-- Sidebar Footer -->
            <div class="p-4 border-t border-white/10 text-center text-[11px] text-white/60 font-semibold ltr-num">
                &copy; {{ date('Y') }} Hadeyati
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Workspace Bar -->
            <header class="bg-white border-b border-sanad-border px-6 py-4 flex flex-wrap items-center justify-between gap-3 sticky top-0 z-30">
                <div>
                    <h1 class="text-lg sm:text-xl font-black text-sanad-primary">{{ $roleLabel }}</h1>
                    <p class="text-xs text-slate-500 font-medium">
                        {{ $isAr ? 'مساحة عمل مخصصة بصلاحيات دورك — هديتي' : 'Dedicated role-based workspace — Hadeyati' }}
                    </p>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-xl bg-red-50 border border-red-200 text-red-700 hover:bg-red-600 hover:text-white font-extrabold transition">
                            {{ $isAr ? 'تسجيل الخروج' : 'Sign Out' }}
                        </button>
                    </form>
                </div>
            </header>

            @if(session('status'))
                <div class="px-6 pt-4">
                    <div class="rounded-2xl bg-sanad-emeraldLight border border-sanad-emerald/35 text-sanad-emeraldDark px-4 py-3 text-sm font-bold">
                        ✓ {{ session('status') }}
                    </div>
                </div>
            @endif

            <main class="p-6 flex-1">
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>
