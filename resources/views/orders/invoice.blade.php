@php
    $isAr = app()->getLocale() === 'ar';
    $fx = (float) ($order->fx_rate_snapshot ?: 1);
    $fmt = fn ($usd) => number_format(round((float) $usd * $fx, 2), 2) . ' ' . $order->currency;
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isAr ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $isAr ? 'وصل فاتورة إهداء — ' : 'Gift Invoice Receipt — ' }}{{ $order->order_number }}</title>
    @if(file_exists(public_path('vendor/fonts/cairo.css')))
        <link rel="stylesheet" href="{{ asset('vendor/fonts/cairo.css') }}">
    @else
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    @endif
    <style>
        body { font-family: 'Cairo', sans-serif; background: #F8FAFC; color: #1E293B; margin: 0; padding: 24px; }
        .invoice-box { max-width: 820px; margin: 0 auto; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 20px; overflow: hidden; box-shadow: 0 12px 32px rgba(15,106,95,0.08); }
        .header { background: linear-gradient(120deg, #083D37, #0F6A5F); color: #FFFFFF; padding: 28px 32px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; }
        .brand { font-size: 24px; font-weight: 900; }
        .brand span { color: #EA7226; }
        .badge { display: inline-block; padding: 6px 14px; border-radius: 999px; background: rgba(234,114,38,0.22); border: 1px solid #EA7226; color: #FFFFFF; font-size: 12px; font-weight: 800; }
        .body { padding: 28px 32px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 18px; margin-bottom: 24px; }
        .card { background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 14px; padding: 16px 18px; }
        .card h3 { margin: 0 0 10px 0; font-size: 14px; color: #0F6A5F; font-weight: 900; border-bottom: 1px solid #E2E8F0; padding-bottom: 8px; }
        .row { display: flex; justify-content: space-between; gap: 12px; font-size: 13px; margin-bottom: 6px; }
        .label { color: #64748B; }
        .val { font-weight: 700; color: #1E293B; }
        .ltr { direction: ltr; unicode-bidi: isolate; display: inline-block; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; font-size: 13px; }
        th { background: #E6F4F1; color: #0A4D45; text-align: start; padding: 10px 12px; font-weight: 800; }
        td { padding: 10px 12px; border-bottom: 1px solid #E2E8F0; }
        .totals { margin-top: 18px; max-width: 340px; margin-inline-start: auto; background: #FFF4EC; border: 1px solid rgba(234,114,38,0.4); border-radius: 14px; padding: 14px 18px; }
        .totals .grand { border-top: 1px solid rgba(234,114,38,0.35); padding-top: 10px; margin-top: 8px; font-size: 16px; font-weight: 900; color: #0F6A5F; }
        .footer { background: #F8FAFC; border-top: 1px solid #E2E8F0; padding: 16px 32px; font-size: 11px; color: #64748B; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
        .actions { max-width: 820px; margin: 0 auto 16px; display: flex; justify-content: flex-end; gap: 10px; }
        .btn { padding: 10px 20px; border-radius: 12px; border: none; font-family: 'Cairo', sans-serif; font-weight: 800; font-size: 13px; cursor: pointer; text-decoration: none; }
        .btn-primary { background: #0F6A5F; color: #FFFFFF; }
        .btn-orange { background: #EA7226; color: #FFFFFF; }
        @media print { .actions { display: none; } body { background: #FFFFFF; padding: 0; } .invoice-box { box-shadow: none; border: none; } }
    </style>
</head>
<body>
    @if(empty($isDownload))
        <div class="actions">
            <button onclick="window.print()" class="btn btn-primary">{{ $isAr ? 'طباعة / حفظ كـ PDF' : 'Print / Save as PDF' }}</button>
            <a href="{{ \Illuminate\Support\Facades\URL::signedRoute('orders.invoice.download', ['orderNumber' => $order->order_number]) }}" class="btn btn-orange">
                ⬇ {{ $isAr ? 'تحميل ملف الفاتورة' : 'Download Receipt File' }}
            </a>
        </div>
    @endif

    <div class="invoice-box">
        <div class="header">
            <div style="display:flex; align-items:center; gap:14px;">
                <div style="width:52px; height:52px; border-radius:14px; background:#FFFFFF; padding:4px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <img src="{{ asset('images/logo-wasanad-icon.png') }}?v=3" alt="هديتي" style="width:100%; height:100%; object-fit:contain;">
                </div>
                <div>
                    <div class="brand">{{ $isAr ? 'منصة هديتي' : 'Hadeyati' }}<span>.</span></div>
                    <div style="font-size:12px; opacity:0.85;">Hadeyati.com — {{ $isAr ? 'وصل فاتورة إهداء كريم وتفاصيل الشراء' : 'Dignified Gift Invoice & Purchase Receipt' }}</div>
                </div>
            </div>
            <div style="text-align: end;">
                <span class="badge">✓ {{ $isAr ? 'مدفوع ومؤكد' : 'PAID & CONFIRMED' }}</span>
                <div style="font-size:13px; margin-top:6px; font-weight:800;" class="ltr">{{ $order->order_number }}</div>
            </div>
        </div>

        <div class="body">
            <div class="grid">
                <!-- Purchase & Payment Info -->
                <div class="card">
                    <h3>{{ $isAr ? 'بيانات عملية الشراء والدفع' : 'Purchase & Payment Details' }}</h3>
                    <div class="row"><span class="label">{{ $isAr ? 'رقم الطلب' : 'Order #' }}</span><span class="val ltr">{{ $order->order_number }}</span></div>
                    <div class="row"><span class="label">{{ $isAr ? 'المرجع المالي' : 'Payment Ref' }}</span><span class="val ltr">{{ $order->payment_reference ?? '—' }}</span></div>
                    <div class="row"><span class="label">{{ $isAr ? 'طريقة الدفع' : 'Payment Method' }}</span><span class="val">{{ $order->payment_gateway === 'jawwal_pay' ? ($isAr ? 'جوال بي (Jawwal Pay)' : 'Jawwal Pay') : ($isAr ? 'البطاقة البنكية (Stripe)' : 'Bank Card (Stripe)') }}</span></div>
                    <div class="row"><span class="label">{{ $isAr ? 'تاريخ الدفع' : 'Paid At' }}</span><span class="val ltr">{{ ($order->paid_at ?? $order->created_at)?->format('Y-m-d H:i') }}</span></div>
                    <div class="row"><span class="label">{{ $isAr ? 'المانح' : 'Donor' }}</span><span class="val">{{ $order->donor_name }}</span></div>
                    <div class="row"><span class="label">{{ $isAr ? 'البريد الإلكتروني' : 'Email' }}</span><span class="val ltr">{{ $order->donor_email }}</span></div>
                </div>

                <!-- Gifted Person / Recipient Details -->
                <div class="card">
                    <h3>{{ $isAr ? 'بيانات الشخص المُهدى إليه' : 'Recipient (Gifted Person) Details' }}</h3>
                    <div class="row"><span class="label">{{ $isAr ? 'نمط الإهداء' : 'Gifting Mode' }}</span><span class="val">{{ $order->isBlindPool() ? ($isAr ? 'لا أعرف عائلة معينة (Blind Pool)' : 'Blind Pool') : ($isAr ? 'مستفيد محدد' : 'Specific Recipient') }}</span></div>
                    <div class="row"><span class="label">{{ $isAr ? 'المستفيد' : 'Recipient' }}</span><span class="val">{{ $order->donorSafeRecipientLabel() }}</span></div>
                    @if(!$order->isBlindPool())
                        <div class="row"><span class="label">{{ $isAr ? 'رقم الجوال' : 'Phone' }}</span><span class="val ltr">{{ $order->recipient_phone_encrypted }}</span></div>
                    @endif
                    <div class="row"><span class="label">{{ $isAr ? 'المحافظة' : 'Governorate' }}</span><span class="val">{{ $order->governorate?->localized('name') }}</span></div>
                    @if($order->city)
                        <div class="row"><span class="label">{{ $isAr ? 'المدينة / الحي' : 'City' }}</span><span class="val">{{ $order->city->localized('name') }}</span></div>
                    @endif
                    @if($order->pickupPoint)
                        <div class="row"><span class="label">{{ $isAr ? 'نقطة الاستلام' : 'Pickup Point' }}</span><span class="val">{{ $order->pickupPoint->localized('name') }}</span></div>
                    @elseif(!$order->isBlindPool() && $order->recipient_address_encrypted)
                        <div class="row"><span class="label">{{ $isAr ? 'العنوان' : 'Address' }}</span><span class="val">{{ $order->recipient_address_encrypted }}</span></div>
                    @endif
                    <div class="row"><span class="label">{{ $isAr ? 'إخفاء اسم المرسل' : 'Hide Sender' }}</span><span class="val">{{ $order->hide_sender ? ($isAr ? 'نعم (إهداء خفي)' : 'Yes (Discreet)') : ($isAr ? 'لا' : 'No') }}</span></div>
                </div>
            </div>

            <!-- Items Breakdown Table -->
            <h3 style="font-size:15px; color:#0F6A5F; font-weight:900; margin:0 0 8px 0;">
                {{ $isAr ? 'تفاصيل الأصناف والسلال المشتراة' : 'Purchased Items & Packaging Breakdown' }}
            </h3>
            <table>
                <thead>
                    <tr>
                        <th>{{ $isAr ? 'الصنف / السلة' : 'Item / Basket' }}</th>
                        <th style="text-align:center;">{{ $isAr ? 'الكمية' : 'Qty' }}</th>
                        <th style="text-align:end;">{{ $isAr ? 'سعر الوحدة' : 'Unit Price' }}</th>
                        <th style="text-align:end;">{{ $isAr ? 'الإجمالي' : 'Subtotal' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td style="font-weight:700;">{{ $item->localizedSnapshotName() }}</td>
                            <td style="text-align:center;" class="ltr">{{ $item->quantity }}</td>
                            <td style="text-align:end;" class="ltr">{{ $fmt($item->unit_price_usd_snapshot) }}</td>
                            <td style="text-align:end; font-weight:800;" class="ltr">{{ $fmt($item->line_total_usd_snapshot) }}</td>
                        </tr>
                    @endforeach
                    @if($order->packaging)
                        <tr>
                            <td>{{ $isAr ? 'التغليف وبطاقة الإهداء: ' : 'Packaging & Card: ' }}{{ $isAr ? $order->packaging->packaging_name_ar_snapshot : $order->packaging->packaging_name_en_snapshot }}</td>
                            <td style="text-align:center;" class="ltr">1</td>
                            <td style="text-align:end;" class="ltr">{{ $fmt($order->packaging->price_usd_snapshot) }}</td>
                            <td style="text-align:end; font-weight:800;" class="ltr">{{ $fmt($order->packaging->price_usd_snapshot) }}</td>
                        </tr>
                    @endif
                </tbody>
            </table>

            @if($order->gift_message)
                <div class="card" style="margin-top:16px; background:#FFF4EC; border-color:rgba(234,114,38,0.35);">
                    <div style="font-size:12px; font-weight:800; color:#C95B16;">{{ $isAr ? 'رسالة بطاقة الإهداء:' : 'Gift Card Message:' }}</div>
                    <div style="font-size:13px; margin-top:4px;">{{ $order->gift_message }}</div>
                </div>
            @endif

            <!-- Totals Summary -->
            <div class="totals">
                <div class="row"><span class="label">{{ $isAr ? 'قيمة الأصناف' : 'Items Subtotal' }}</span><span class="val ltr">{{ $fmt($order->subtotal_usd) }}</span></div>
                <div class="row"><span class="label">{{ $isAr ? 'رسوم التغليف' : 'Packaging Fee' }}</span><span class="val ltr">{{ $fmt($order->packaging_fee_usd) }}</span></div>
                <div class="row"><span class="label">{{ $isAr ? 'رسوم التوصيل' : 'Delivery Fee' }}</span><span class="val ltr">{{ $fmt($order->delivery_fee_usd) }}</span></div>
                <div class="row grand">
                    <span>{{ $isAr ? 'الإجمالي المدفوع' : 'Total Paid' }}</span>
                    <span class="ltr">{{ number_format((float) $order->total_charged, 2) }} {{ $order->currency }}</span>
                </div>
            </div>
        </div>

        <div class="footer">
            <span>{{ $isAr ? 'منصة هديتي (Hadeyati.com) — الإهداء الكريم والخصوصية أولاً' : 'Hadeyati (Hadeyati.com) — Dignified Gifting, Privacy First' }}</span>
            <span>Blind OTP Verification • Price Snapshot Locked</span>
        </div>
    </div>
</body>
</html>
