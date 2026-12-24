@extends('layouts.dashboard')

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="space-y-6">
    <!-- Top Tabs & New Gift Button -->
    <div class="bg-white rounded-2xl border border-sanad-border p-2 flex flex-wrap items-center justify-between gap-2 shadow-sm">
        <div class="flex flex-wrap gap-1.5">
            <a href="{{ route('customer.dashboard', ['tab' => 'orders']) }}"
               class="px-4 py-2 rounded-xl text-xs font-extrabold transition {{ $activeTab === 'orders' ? 'bg-sanad-primary text-white shadow-sm' : 'text-slate-600 hover:bg-sanad-surface' }}">
                📦 {{ $isAr ? 'مشترياتي وتتبع الحالة' : 'My Purchases & Tracking' }} ({{ $kpis['total_orders'] }})
            </a>
            <a href="{{ route('customer.dashboard', ['tab' => 'beneficiaries']) }}"
               class="px-4 py-2 rounded-xl text-xs font-extrabold transition {{ $activeTab === 'beneficiaries' ? 'bg-sanad-gold text-white shadow-sm' : 'text-slate-600 hover:bg-sanad-surface' }}">
                ❤ {{ $isAr ? 'سجل المستفيدين من مشترياتي' : 'My Recipients Log' }} ({{ $kpis['beneficiaries_count'] }})
            </a>
        </div>
        <a href="{{ route('gifts.index') }}"
           class="px-4 py-2 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
            + 🎁 {{ $isAr ? 'إهداء جديد' : 'Send New Gift' }}
        </a>
    </div>

    <!-- Customer KPIs -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-sanad-border p-5">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'إجمالي مشترياتي' : 'Total Purchases' }}</div>
            <div class="text-3xl font-black text-sanad-primary mt-1 ltr-num">{{ $kpis['total_orders'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sanad-border p-5">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'تم تسليمها بنجاح' : 'Delivered' }}</div>
            <div class="text-3xl font-black text-sanad-emerald mt-1 ltr-num">{{ $kpis['delivered'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sanad-border p-5">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'قيد التجهيز / التوصيل' : 'In Progress' }}</div>
            <div class="text-3xl font-black text-sanad-gold mt-1 ltr-num">{{ $kpis['in_progress'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sanad-border p-5">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'المستفيدون من إهداءاتي' : 'Recipients Gifted' }}</div>
            <div class="text-3xl font-black text-sanad-primary mt-1 ltr-num">{{ $kpis['beneficiaries_count'] }}</div>
        </div>
    </div>

    {{-- ==================== TAB 1: MY PURCHASES & LIVE TRACKING ==================== --}}
    @if($activeTab === 'orders')
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-sanad-border font-extrabold text-sanad-primary text-sm">
                {{ $isAr ? 'سجل مشترياتي وتتبع حالة التوصيل' : 'Purchase History & Live Delivery Status' }}
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'رقم الطلب والتاريخ' : 'Order & Date' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'السلة / الأصناف' : 'Basket / Items' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المستفيد والمحافظة' : 'Recipient & Gov' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'المبلغ المدفوع' : 'Paid' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'حالة التوصيل' : 'Delivery Status' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'وصل الفاتورة' : 'Invoice' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($orders as $order)
                            @php
                                $statusMap = match($order->delivery_status) {
                                    'delivered_otp' => ['bg-sanad-primaryLight text-sanad-primary', $isAr ? '✓ تم التسليم (موثق)' : '✓ Delivered'],
                                    'delivered_exception' => ['bg-sanad-primaryLight text-sanad-primary', $isAr ? '✓ تم التسليم' : '✓ Delivered'],
                                    'out_for_delivery' => ['bg-sanad-goldLight text-sanad-goldDark', $isAr ? '● بالطريق للتسليم' : '● Out for Delivery'],
                                    'assigned' => ['bg-sanad-goldLight text-sanad-goldDark', $isAr ? '● مع الموزع الميداني' : '● Assigned'],
                                    'cancelled' => ['bg-red-50 text-red-600', $isAr ? 'ملغى' : 'Cancelled'],
                                    default => ['bg-slate-100 text-slate-600', $isAr ? 'قيد التجهيز' : 'Preparing'],
                                };
                                $invoiceUrl = \Illuminate\Support\Facades\URL::signedRoute('orders.invoice', ['orderNumber' => $order->order_number]);
                                $downloadUrl = \Illuminate\Support\Facades\URL::signedRoute('orders.invoice.download', ['orderNumber' => $order->order_number]);
                            @endphp
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-extrabold text-sanad-primary ltr-num">{{ $order->order_number }}</div>
                                    <div class="text-[11px] text-slate-400 ltr-num">{{ $order->created_at?->format('Y-m-d H:i') }}</div>
                                </td>
                                <td class="px-4 py-3 font-bold text-sanad-slate">
                                    @foreach($order->items as $it)
                                        <div>{{ $it->localizedSnapshotName() }} (×<span class="ltr-num">{{ $it->quantity }}</span>)</div>
                                    @endforeach
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-bold text-sanad-primary">{{ $order->donorSafeRecipientLabel() }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $order->governorate?->localized('name') }}</div>
                                </td>
                                <td class="px-4 py-3 text-center font-black ltr-num">
                                    {{ number_format((float) $order->total_charged, 2) }} {{ $order->currency }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-extrabold {{ $statusMap[0] }}">
                                        {{ $statusMap[1] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-end space-x-1 rtl:space-x-reverse">
                                    <a href="{{ $invoiceUrl }}" target="_blank" class="inline-block px-2.5 py-1 rounded-lg border border-sanad-border text-xs font-bold text-sanad-primary hover:bg-sanad-surface">
                                        {{ $isAr ? 'عرض' : 'View' }}
                                    </a>
                                    <a href="{{ $downloadUrl }}" class="inline-block px-2.5 py-1 rounded-lg bg-sanad-goldLight text-sanad-goldDark text-xs font-bold hover:bg-sanad-gold hover:text-white transition">
                                        ⬇ {{ $isAr ? 'تحميل' : 'Download' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-slate-400 text-xs space-y-2">
                                    <div>{{ $isAr ? 'لم تقم بأي عملية إهداء بعد.' : 'You have no purchases yet.' }}</div>
                                    <a href="{{ route('gifts.index') }}" class="inline-block px-4 py-2 rounded-xl bg-sanad-gold text-white font-extrabold">
                                        🎁 {{ $isAr ? 'ابدأ أول إهداء الآن' : 'Send Your First Gift' }}
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    {{-- ==================== TAB 2: BENEFICIARIES FROM MY PURCHASES ==================== --}}
    @else
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-sanad-border">
                <h2 class="font-extrabold text-sanad-primary text-sm">
                    {{ $isAr ? 'سجل المستفيدين من مشترياتي' : 'Recipients Gifted Through My Purchases' }}
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ $isAr ? 'يعرض بيانات المستفيدين المحددين الذين أهديتهم سابقاً، مع حفظ خصوصية أسر الصدقة الخفية (Blind Pool).' : 'Lists specific recipients you gifted previously, while protecting Blind Pool family privacy.' }}
                </p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المستفيد' : 'Recipient' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'الجوال' : 'Phone' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المحافظة' : 'Governorate' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'عدد الهدايا' : 'Gifts Sent' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'آخر هدية وتاريخها' : 'Last Gift & Date' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'إعادة الإهداء' : 'Repeat Gift' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($beneficiaries as $ben)
                            <tr>
                                <td class="px-4 py-3 font-extrabold text-sanad-primary">{{ $ben['label'] }}</td>
                                <td class="px-4 py-3 text-xs font-bold text-slate-600 ltr-num">
                                    {{ $ben['phone'] ?? ($isAr ? 'محمي الخصوصية' : 'Privacy Protected') }}
                                </td>
                                <td class="px-4 py-3">{{ $ben['governorate'] }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full bg-sanad-primaryLight text-sanad-primary font-black text-xs ltr-num">
                                        {{ $ben['gifts_count'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-bold text-sanad-slate">{{ $ben['last_item'] }}</div>
                                    <div class="text-[11px] text-slate-400 ltr-num">{{ $ben['last_date']?->format('Y-m-d') }}</div>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <a href="{{ route('gift.checkout', ['governorate' => $ben['governorate_id'], 'mode' => $ben['is_blind_pool'] ? 'blind_pool' : 'specific_recipient']) }}"
                                       class="inline-block px-3.5 py-1.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition">
                                        🎁 {{ $isAr ? 'أهدِ مجدداً' : 'Gift Again' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-400 text-xs">
                                    {{ $isAr ? 'لا يوجد مستفيدون مسجلون من مشترياتك بعد.' : 'No recipients recorded yet.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
