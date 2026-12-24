<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessExcelImportJob;
use App\Models\BeneficiaryPool;
use App\Models\ExcelImport;
use App\Models\Governorate;
use App\Models\Item;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrganizationBatch;
use App\Models\OrganizationCandidate;
use App\Services\BlindOtpService;
use App\Services\BlindPoolService;
use App\Services\CurrencyService;
use App\Services\DeliveryPricingService;
use App\Services\ExcelImportService;
use App\Services\OrdersCounterService;
use App\Services\SmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $activeTab = in_array($request->query('tab'), ['batches', 'beneficiaries', 'candidates'], true)
            ? $request->query('tab')
            : 'batches';

        $batches = OrganizationBatch::query()
            ->with(['governorate', 'city'])
            ->when(!$user->isAdmin(), fn ($q) => $q->where('organization_id', $user->id))
            ->latest()
            ->get();

        $imports = ExcelImport::query()
            ->with('batch')
            ->when(!$user->isAdmin(), fn ($q) => $q->where('organization_id', $user->id))
            ->latest()
            ->take(10)
            ->get();

        // Beneficiaries & Previous Benefit History for this Organization
        $beneficiaryOrders = Order::query()
            ->with(['governorate', 'items', 'beneficiary', 'batch', 'verification'])
            ->when(!$user->isAdmin(), fn ($q) => $q->where('donor_id', $user->id))
            ->latest()
            ->get();

        $beneficiaryHistory = $beneficiaryOrders
            ->groupBy(function (Order $order) {
                if ($order->isBlindPool() && $order->beneficiary_pool_id) {
                    return 'pool:' . $order->beneficiary_pool_id;
                }
                return 'phone:' . ($order->recipient_phone_encrypted ?? $order->id);
            })
            ->map(function ($ordersGroup) {
                /** @var Order $latest */
                $latest = $ordersGroup->first();
                return [
                    'label' => $latest->donorSafeRecipientLabel(),
                    'phone' => $latest->isBlindPool() ? null : $latest->recipient_phone_encrypted,
                    'is_blind_pool' => $latest->isBlindPool(),
                    'governorate' => $latest->governorate?->localized('name') ?? '—',
                    'benefits_count' => $ordersGroup->count(),
                    'last_item' => $latest->items->first()?->localizedSnapshotName() ?? '—',
                    'last_date' => $latest->delivered_at ?? $latest->created_at,
                    'delivery_status' => $latest->delivery_status,
                    'batch_code' => $latest->batch?->batch_code ?? '—',
                    'orders' => $ordersGroup,
                ];
            })
            ->values();

        // Candidates nominated for new benefits
        $candidates = OrganizationCandidate::query()
            ->with(['governorate', 'proposedItem'])
            ->when(!$user->isAdmin(), fn ($q) => $q->where('organization_id', $user->id))
            ->latest()
            ->get();

        $items = Item::query()->where('is_active', true)->orderBy('sort_order')->get();
        $governorates = Governorate::query()->where('is_active', true)->orderBy('sort_order')->get();

        $kpis = [
            'batches' => $batches->count(),
            'recipients' => (int) $batches->sum('total_recipients'),
            'delivered_otp' => (int) $batches->sum('delivered_count'),
            'exceptions' => (int) $batches->sum('exception_count'),
            'beneficiaries_unique' => $beneficiaryHistory->count(),
            'candidates_count' => $candidates->whereIn('status', ['nominated', 'approved'])->count(),
        ];

        return view('organization.dashboard', compact(
            'activeTab',
            'batches',
            'imports',
            'beneficiaryHistory',
            'candidates',
            'items',
            'governorates',
            'kpis'
        ));
    }

    public function downloadTemplate(ExcelImportService $excelService): Response
    {
        $csv = $excelService->generateBilingualTemplateCsv();

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="wasanad-bilingual-import-template.csv"',
        ]);
    }

    public function createBulkOrder(
        Request $request,
        CurrencyService $currencyService,
        DeliveryPricingService $deliveryPricingService,
        BlindPoolService $blindPoolService
    ): RedirectResponse {
        $data = $request->validate([
            'title' => 'required|string|max:160',
            'item_id' => 'required|exists:items,id',
            'governorate_id' => 'required|exists:governorates,id',
            'recipients_count' => 'required|integer|min:1|max:50',
        ]);

        $item = Item::query()->findOrFail($data['item_id']);
        $gov = Governorate::query()->findOrFail($data['governorate_id']);
        $currency = session('currency', 'ILS');
        $rate = $currencyService->getRate($currency);

        $createdCount = 0;
        DB::transaction(function () use (
            $request,
            $data,
            $item,
            $gov,
            $rate,
            $deliveryPricingService,
            $blindPoolService,
            &$createdCount
        ) {
            $batch = OrganizationBatch::create([
                'organization_id' => $request->user()->id,
                'batch_code' => 'BATCH-' . now()->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4)),
                'title' => $data['title'],
                'governorate_id' => $gov->id,
                'currency' => $rate->code,
                'fx_rate_snapshot' => $rate->rate_from_usd,
                'payment_status' => 'pending',
                'status' => 'ready_for_distribution',
            ]);

            $unitUsd = $item->effectivePriceUsd($gov->id);
            $deliveryUsd = $deliveryPricingService->resolveDeliveryFeeUsd($gov->id);
            $batchTotalUsd = 0.0;

            for ($i = 0; $i < (int) $data['recipients_count']; $i++) {
                $beneficiary = $blindPoolService->assignFamily($gov->id);
                if (!$beneficiary) {
                    break;
                }

                $orderTotalUsd = round($unitUsd + $deliveryUsd, 2);
                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'donor_id' => $request->user()->id,
                    'organization_batch_id' => $batch->id,
                    'order_type' => 'organization_child',
                    'fulfillment_mode' => 'blind_pool',
                    'beneficiary_pool_id' => $beneficiary->id,
                    'governorate_id' => $gov->id,
                    'donor_name' => $request->user()->organization_name ?? $request->user()->name,
                    'currency' => $rate->code,
                    'fx_rate_snapshot' => $rate->rate_from_usd,
                    'subtotal_usd' => $unitUsd,
                    'delivery_fee_usd' => $deliveryUsd,
                    'total_usd' => $orderTotalUsd,
                    'total_charged' => round($orderTotalUsd * (float) $rate->rate_from_usd, 2),
                    'payment_status' => 'pending',
                    'delivery_status' => 'pending',
                ]);

                OrderItem::create([
                    'order_id' => $order->id,
                    'item_id' => $item->id,
                    'item_name_ar_snapshot' => $item->name_ar,
                    'item_name_en_snapshot' => $item->name_en,
                    'unit_price_usd_snapshot' => $unitUsd,
                    'quantity' => 1,
                    'line_total_usd_snapshot' => $unitUsd,
                ]);

                $batchTotalUsd += $orderTotalUsd;
                $createdCount++;
            }

            $batch->update([
                'total_recipients' => $createdCount,
                'total_amount_usd' => round($batchTotalUsd, 2),
                'total_amount_charged' => round($batchTotalUsd * (float) $rate->rate_from_usd, 2),
            ]);
        });

        return back()->with('status', app()->getLocale() === 'ar'
            ? "تم إنشاء دفعة الكميات بنجاح لعدد ({$createdCount}) أسرة موثقة خارج فترة التبريد."
            : "Bulk campaign created for {$createdCount} verified families outside cooldown.");
    }

    public function uploadImport(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:160',
            'file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $file = $request->file('file');
        $path = $file->store('excel_imports');

        $batch = OrganizationBatch::create([
            'organization_id' => $request->user()->id,
            'batch_code' => 'BATCH-' . now()->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4)),
            'title' => $request->string('title')->toString(),
            'currency' => session('currency', 'ILS'),
            'fx_rate_snapshot' => 1.0,
            'payment_status' => 'pending',
            'status' => 'queued',
        ]);

        $import = ExcelImport::create([
            'organization_id' => $request->user()->id,
            'organization_batch_id' => $batch->id,
            'original_filename' => $file->getClientOriginalName(),
            'stored_path' => $path,
            'status' => 'pending',
        ]);

        ProcessExcelImportJob::dispatch($import->id);

        return back()->with('status', app()->getLocale() === 'ar'
            ? 'تم استلام الملف ومعالجته عبر قائمة الانتظار (Queue) بنجاح.'
            : 'File received and processed via Queue successfully.');
    }

    public function payBatch(
        OrganizationBatch $batch,
        OrdersCounterService $ordersCounterService,
        BlindOtpService $blindOtpService
    ): RedirectResponse {
        $batch->update([
            'payment_status' => 'paid',
            'paid_at' => now(),
            'status' => 'in_progress',
        ]);

        foreach ($batch->orders as $order) {
            $paidOrder = $ordersCounterService->markOrderPaidAndIncrementCounters($order, 'organization_wire', $batch->batch_code);
            $blindOtpService->issueOtp($paidOrder);
        }

        return back()->with('status', app()->getLocale() === 'ar'
            ? 'تم تأكيد دفع الدفعة وتحديث عدادات الطلبات وإصدار رموز Blind OTP.'
            : 'Batch marked paid, orders counters updated, and Blind OTPs issued.');
    }

    public function exportClosureCsv(OrganizationBatch $batch): Response
    {
        $batch->load(['orders.governorate', 'orders.verification', 'orders.items']);
        $bom = "\xEF\xBB\xBF";
        $lines = [
            implode(',', [
                'Order Number',
                'Governorate',
                'Item',
                'Total USD (Snapshot)',
                'Delivery Status',
                'Verification Method (OTP vs Exception)',
                'Exception Reason',
                'Verified At',
            ]),
        ];

        foreach ($batch->orders as $order) {
            $itemName = $order->items->first()?->item_name_en_snapshot ?? '-';
            $method = $order->verification?->verification_method ?? 'pending';
            $reason = $order->verification?->exception_reason ?? '';
            $verifiedAt = $order->verification?->verified_at?->toDateTimeString() ?? '';

            $lines[] = implode(',', array_map(
                fn ($v) => '"' . str_replace('"', '""', (string) $v) . '"',
                [
                    $order->order_number,
                    $order->governorate?->name_en ?? '',
                    $itemName,
                    $order->total_usd,
                    $order->delivery_status,
                    $method,
                    $reason,
                    $verifiedAt,
                ]
            ));
        }

        return response($bom . implode("\r\n", $lines), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="closure-report-' . $batch->batch_code . '.csv"',
        ]);
    }

    public function storeCandidate(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:120',
            'phone' => 'required|string|max:32',
            'governorate_id' => 'required|exists:governorates,id',
            'family_size' => 'required|integer|min:1|max:20',
            'proposed_item_id' => 'nullable|exists:items,id',
            'vulnerability_note' => 'nullable|string|max:500',
        ]);

        $normalized = SmsService::normalizePalestinianPhone($data['phone']);
        if (!$normalized) {
            return redirect()->route('organization.dashboard', ['tab' => 'candidates'])
                ->withErrors(['phone' => app()->getLocale() === 'ar'
                    ? 'يرجى إدخال رقم جوال فلسطيني صحيح (مثل 0599123456).'
                    : 'Please enter a valid Palestinian mobile number.']);
        }

        OrganizationCandidate::create([
            'organization_id' => $request->user()->id,
            'governorate_id' => $data['governorate_id'],
            'full_name_encrypted' => $data['full_name'],
            'phone_encrypted' => $normalized,
            'phone_hash' => BeneficiaryPool::hashPhone($normalized),
            'family_size' => $data['family_size'],
            'proposed_item_id' => $data['proposed_item_id'] ?? null,
            'vulnerability_note' => $data['vulnerability_note'] ?? null,
            'status' => 'nominated',
        ]);

        return redirect()->route('organization.dashboard', ['tab' => 'candidates'])
            ->with('status', app()->getLocale() === 'ar'
                ? 'تمت إضافة المرشح الجديد بنجاح مع تشفير بياناته.'
                : 'New candidate added with encrypted PII.');
    }

    public function updateCandidateStatus(
        Request $request,
        OrganizationCandidate $candidate,
        CurrencyService $currencyService,
        DeliveryPricingService $deliveryPricingService
    ): RedirectResponse {
        $data = $request->validate([
            'status' => 'required|in:approved,rejected,converted_to_order',
        ]);

        if ($data['status'] === 'converted_to_order' && $candidate->status !== 'converted_to_order') {
            DB::transaction(function () use ($request, $candidate, $currencyService, $deliveryPricingService) {
                $item = $candidate->proposedItem ?? Item::query()->where('is_active', true)->orderBy('sort_order')->firstOrFail();
                $rate = $currencyService->getRate('ILS');
                $unitUsd = $item->effectivePriceUsd($candidate->governorate_id);
                $deliveryUsd = $deliveryPricingService->resolveDeliveryFeeUsd($candidate->governorate_id);
                $totalUsd = round($unitUsd + $deliveryUsd, 2);

                $batch = OrganizationBatch::create([
                    'organization_id' => $candidate->organization_id,
                    'batch_code' => 'BATCH-' . now()->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4)),
                    'title' => (app()->getLocale() === 'ar' ? 'استفادة مرشح: ' : 'Candidate Benefit: ') . $candidate->full_name_encrypted,
                    'governorate_id' => $candidate->governorate_id,
                    'total_recipients' => 1,
                    'currency' => $rate->code,
                    'fx_rate_snapshot' => $rate->rate_from_usd,
                    'total_amount_usd' => $totalUsd,
                    'total_amount_charged' => round($totalUsd * (float) $rate->rate_from_usd, 2),
                    'payment_status' => 'pending',
                    'status' => 'ready_for_distribution',
                ]);

                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'donor_id' => $candidate->organization_id,
                    'organization_batch_id' => $batch->id,
                    'order_type' => 'organization_child',
                    'fulfillment_mode' => 'specific_recipient',
                    'governorate_id' => $candidate->governorate_id,
                    'recipient_name_encrypted' => $candidate->full_name_encrypted,
                    'recipient_phone_encrypted' => $candidate->phone_encrypted,
                    'donor_name' => $request->user()->organization_name ?? $request->user()->name,
                    'currency' => $rate->code,
                    'fx_rate_snapshot' => $rate->rate_from_usd,
                    'subtotal_usd' => $unitUsd,
                    'delivery_fee_usd' => $deliveryUsd,
                    'total_usd' => $totalUsd,
                    'total_charged' => round($totalUsd * (float) $rate->rate_from_usd, 2),
                    'payment_status' => 'pending',
                    'delivery_status' => 'pending',
                ]);

                OrderItem::create([
                    'order_id' => $order->id,
                    'item_id' => $item->id,
                    'item_name_ar_snapshot' => $item->name_ar,
                    'item_name_en_snapshot' => $item->name_en,
                    'unit_price_usd_snapshot' => $unitUsd,
                    'quantity' => 1,
                    'line_total_usd_snapshot' => $unitUsd,
                ]);

                $candidate->update(['status' => 'converted_to_order', 'reviewed_at' => now()]);
            });

            return redirect()->route('organization.dashboard', ['tab' => 'batches'])
                ->with('status', app()->getLocale() === 'ar'
                    ? 'تم تحويل المرشح إلى طلب إهداء جديد داخل قائمة الدفعات بنجاح.'
                    : 'Candidate converted into a new gift order in Batches.');
        }

        $candidate->update([
            'status' => $data['status'],
            'reviewed_at' => now(),
        ]);

        return redirect()->route('organization.dashboard', ['tab' => 'candidates'])
            ->with('status', app()->getLocale() === 'ar'
                ? 'تم تحديث حالة المرشح بنجاح.'
                : 'Candidate status updated.');
    }
}
