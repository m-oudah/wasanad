@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="max-w-4xl space-y-6">
    <!-- Distributor KPIs -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-sanad-border p-5">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'مهام بانتظار التسليم' : 'Pending Handovers' }}</div>
            <div class="text-3xl font-black text-sanad-primary mt-1 ltr-num">{{ $pendingOrders->count() }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sanad-border p-5">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'تم توثيقها بنجاح' : 'Verified Handovers' }}</div>
            <div class="text-3xl font-black text-sanad-emerald mt-1 ltr-num">{{ $completedOrders->count() }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sanad-border p-5">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'نطاق التوزيع' : 'Assigned Zone' }}</div>
            <div class="text-base font-extrabold text-sanad-goldDark mt-2">
                {{ auth()->user()->governorate?->localized('name') ?? ($isAr ? 'كل المحافظات' : 'All Governorates') }}
            </div>
        </div>
    </div>

    <!-- Lightweight PWA Tabs -->
    <div class="bg-white rounded-2xl border border-sanad-border p-1.5 inline-flex gap-1.5 shadow-sm">
        <button wire:click="setTab('pending')"
                class="px-4 py-2 rounded-xl text-xs font-extrabold transition {{ $activeTab === 'pending' ? 'bg-sanad-primary text-white' : 'text-slate-600 hover:bg-sanad-surface' }}">
            {{ $isAr ? 'بانتظار التسليم' : 'Pending Handovers' }} ({{ $pendingOrders->count() }})
        </button>
        <button wire:click="setTab('completed')"
                class="px-4 py-2 rounded-xl text-xs font-extrabold transition {{ $activeTab === 'completed' ? 'bg-sanad-emerald text-white' : 'text-slate-600 hover:bg-sanad-surface' }}">
            {{ $isAr ? 'سجل التسليمات المكتملة' : 'Completed Log' }} ({{ $completedOrders->count() }})
        </button>
    </div>

    @if($feedbackMessage)
        <div class="rounded-2xl px-4 py-3 text-sm font-bold {{ $feedbackSuccess ? 'bg-sanad-emeraldLight text-sanad-emeraldDark border border-sanad-emerald/35' : 'bg-red-50 text-red-700 border border-red-200' }}">
            {{ $feedbackMessage }}
        </div>
    @endif

    @if($activeTab === 'pending')
        <div class="space-y-4">
            @forelse($pendingOrders as $order)
                <div class="bg-white rounded-2xl border border-sanad-border p-5 shadow-sm space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="font-black text-sanad-primary ltr-num">{{ $order->order_number }}</span>
                            @if($order->hide_sender)
                                <span class="px-2 py-0.5 rounded-md bg-sanad-goldLight text-sanad-goldDark text-[11px] font-bold">
                                    {{ $isAr ? 'إهداء خفي' : 'Hide Sender' }}
                                </span>
                            @endif
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-sanad-primaryLight text-sanad-primary text-xs font-bold">
                            {{ $order->governorate?->localized('name') }}
                            {{ $order->city ? '• ' . $order->city->localized('name') : '' }}
                        </span>
                    </div>

                    <div class="text-xs text-slate-600 space-y-1">
                        @foreach($order->items as $item)
                            <div class="font-semibold">• {{ $item->localizedSnapshotName() }} (×<span class="ltr-num">{{ $item->quantity }}</span>)</div>
                        @endforeach
                        @if($order->pickupPoint)
                            <div class="text-sanad-emerald font-bold">📍 {{ $order->pickupPoint->localized('name') }}</div>
                        @endif
                    </div>

                    <!-- Blind OTP Input: Distributor NEVER sees raw OTP or otp_hash -->
                    <div class="flex items-center gap-2 pt-2 border-t border-sanad-border/70">
                        <input type="text"
                               wire:model="otpInputs.{{ $order->id }}"
                               dir="ltr"
                               maxlength="6"
                               inputmode="numeric"
                               placeholder="6-digit Blind OTP"
                               class="flex-1 rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-center font-black tracking-widest text-base focus:outline-none focus:border-sanad-emerald">
                        <button wire:click="verifyDelivery({{ $order->id }})"
                                class="px-5 py-2.5 rounded-xl bg-sanad-emerald text-white text-xs font-extrabold hover:bg-sanad-emeraldDark transition">
                            {{ $isAr ? 'تأكيد التسليم' : 'Verify Handover' }}
                        </button>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-sanad-border p-10 text-center text-slate-500 text-sm font-semibold">
                    {{ $isAr ? 'لا توجد طلبات مدفوعة بانتظار التسليم حالياً.' : 'No paid orders pending handover right now.' }}
                </div>
            @endforelse
        </div>
    @else
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <table class="w-full text-xs sm:text-sm">
                <thead class="bg-sanad-surface text-xs text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'الطلب' : 'Order' }}</th>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'المحافظة' : 'Governorate' }}</th>
                        <th class="px-4 py-3 text-center">{{ $isAr ? 'طريقة التوثيق' : 'Method' }}</th>
                        <th class="px-4 py-3 text-end">{{ $isAr ? 'وقت التسليم' : 'Delivered At' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sanad-border">
                    @forelse($completedOrders as $order)
                        <tr>
                            <td class="px-4 py-3 font-extrabold text-sanad-primary ltr-num">{{ $order->order_number }}</td>
                            <td class="px-4 py-3">{{ $order->governorate?->localized('name') }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $order->delivery_status === 'delivered_otp' ? 'bg-sanad-emeraldLight text-sanad-emerald' : 'bg-sanad-goldLight text-sanad-goldDark' }}">
                                    {{ $order->delivery_status === 'delivered_otp' ? 'Blind OTP' : ($isAr ? 'استثنائي' : 'Exception') }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-end text-xs text-slate-500 ltr-num">{{ $order->delivered_at?->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-8 text-center text-slate-400">{{ $isAr ? 'لا توجد تسليمات مكتملة بعد.' : 'No completed deliveries yet.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>
