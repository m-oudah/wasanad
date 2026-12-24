<?php

namespace App\Services;

use App\Models\ExcelImport;
use App\Models\Governorate;
use App\Models\Item;
use App\Models\ItemGovernorateStock;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrganizationBatch;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ExcelImportService
{
    public function __construct(
        protected CurrencyService $currencyService,
        protected DeliveryPricingService $deliveryPricingService,
        protected OrdersCounterService $ordersCounterService,
        protected BlindOtpService $blindOtpService
    ) {}

    /**
     * Generate bilingual CSV template (Excel-compatible UTF-8 with BOM).
     */
    public function generateBilingualTemplateCsv(): string
    {
        $bom = "\xEF\xBB\xBF";
        $headers = [
            'recipient_name / اسم المستفيد',
            'phone / رقم الجوال الفلسطيني',
            'governorate_code / رمز المحافظة (north,gaza,middle,khan_yunis,rafah)',
            'item_slug / رمز الصنف أو السلة',
            'quantity / الكمية',
            'gift_message / رسالة الإهداء (اختياري)',
        ];
        $sampleRows = [
            ['عائلة أبو خالد', '0599123456', 'gaza', 'al-karama-family-basket', '1', 'هدية كريمة من مؤسسة السند'],
            ['عائلة أم محمد', '+970569654321', 'middle', 'flour-sack-25kg', '2', 'مع أطيب التمنيات'],
        ];

        $lines = [implode(',', array_map(fn ($v) => '"' . str_replace('"', '""', $v) . '"', $headers))];
        foreach ($sampleRows as $row) {
            $lines[] = implode(',', array_map(fn ($v) => '"' . str_replace('"', '""', $v) . '"', $row));
        }

        return $bom . implode("\r\n", $lines);
    }

    /**
     * Validate and process an uploaded CSV/Excel file for an Organization Batch.
     */
    public function processImport(ExcelImport $import): ExcelImport
    {
        $import->update(['status' => 'validating']);

        $fullPath = Storage::path($import->stored_path);
        if (!file_exists($fullPath)) {
            $import->update([
                'status' => 'failed',
                'errors_json' => [['row' => 0, 'error' => 'Uploaded file not found.']],
                'processed_at' => now(),
            ]);
            return $import->fresh();
        }

        $handle = fopen($fullPath, 'r');
        if (!$handle) {
            $import->update([
                'status' => 'failed',
                'errors_json' => [['row' => 0, 'error' => 'Unable to open uploaded file.']],
                'processed_at' => now(),
            ]);
            return $import->fresh();
        }

        // Strip UTF-8 BOM if present
        $bom = fread($handle, 3);
        if ($bom !== "\xEF\xBB\xBF") {
            rewind($handle);
        }

        $header = fgetcsv($handle);
        $validRows = [];
        $errors = [];
        $seenPhones = [];
        $rowNum = 1;

        $governoratesByCode = Governorate::query()->get()->keyBy('code');
        $itemsBySlug = Item::query()->where('is_active', true)->get()->keyBy('slug');
        $stockMap = ItemGovernorateStock::query()->get()
            ->keyBy(fn ($s) => $s->item_id . ':' . $s->governorate_id);

        $reservedStock = [];

        while (($row = fgetcsv($handle)) !== false) {
            $rowNum++;
            if (count(array_filter($row, fn ($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }

            $name = trim((string) ($row[0] ?? ''));
            $rawPhone = trim((string) ($row[1] ?? ''));
            $govCode = strtolower(trim((string) ($row[2] ?? '')));
            $itemSlug = trim((string) ($row[3] ?? ''));
            $qty = max(1, (int) ($row[4] ?? 1));
            $message = trim((string) ($row[5] ?? ''));

            $rowErrors = [];
            if ($name === '') {
                $rowErrors[] = 'اسم المستفيد مطلوب / Recipient name is required';
            }

            $normalizedPhone = SmsService::normalizePalestinianPhone($rawPhone);
            if (!$normalizedPhone) {
                $rowErrors[] = "رقم جوال فلسطيني غير صالح ({$rawPhone}) / Invalid Palestinian phone";
            } elseif (isset($seenPhones[$normalizedPhone])) {
                $rowErrors[] = "رقم مكرر في الملف ({$normalizedPhone}) / Duplicate phone in file";
            }

            $gov = $governoratesByCode->get($govCode);
            if (!$gov) {
                $rowErrors[] = "رمز محافظة غير صالح ({$govCode}) / Invalid governorate code";
            }

            $item = $itemsBySlug->get($itemSlug);
            if (!$item) {
                $rowErrors[] = "رمز صنف غير صالح ({$itemSlug}) / Invalid item slug";
            }

            if ($gov && $item) {
                $key = $item->id . ':' . $gov->id;
                $stock = $stockMap->get($key);
                $availableQty = $stock ? $stock->stock_quantity : 0;
                $alreadyReserved = $reservedStock[$key] ?? 0;
                if (($availableQty - $alreadyReserved) < $qty) {
                    $rowErrors[] = "المخزون غير كافٍ في {$gov->name_ar} / Insufficient stock in {$gov->name_en}";
                }
            }

            if (!empty($rowErrors)) {
                $errors[] = ['row' => $rowNum, 'errors' => $rowErrors];
                continue;
            }

            $seenPhones[$normalizedPhone] = true;
            $key = $item->id . ':' . $gov->id;
            $reservedStock[$key] = ($reservedStock[$key] ?? 0) + $qty;

            $validRows[] = [
                'name' => $name,
                'phone' => $normalizedPhone,
                'governorate' => $gov,
                'item' => $item,
                'quantity' => $qty,
                'message' => $message,
            ];
        }
        fclose($handle);

        $totalRows = count($validRows) + count($errors);
        $import->update([
            'status' => 'processing',
            'total_rows' => $totalRows,
            'valid_rows' => count($validRows),
            'invalid_rows' => count($errors),
            'errors_json' => $errors,
        ]);

        if (empty($validRows)) {
            $import->update(['status' => 'failed', 'processed_at' => now()]);
            return $import->fresh();
        }

        // Create child orders inside DB::transaction
        DB::transaction(function () use ($import, $validRows) {
            /** @var OrganizationBatch $batch */
            $batch = $import->batch ?? OrganizationBatch::create([
                'organization_id' => $import->organization_id,
                'batch_code' => 'BATCH-' . now()->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4)),
                'title' => pathinfo($import->original_filename, PATHINFO_FILENAME),
                'governorate_id' => $validRows[0]['governorate']->id,
                'currency' => 'USD',
                'fx_rate_snapshot' => 1.0,
                'payment_status' => 'pending',
                'status' => 'processing',
            ]);

            $rate = $this->currencyService->getRate($batch->currency);
            $batchTotalUsd = 0.0;

            foreach ($validRows as $entry) {
                /** @var Governorate $gov */
                $gov = $entry['governorate'];
                /** @var Item $item */
                $item = $entry['item'];
                $unitUsd = $item->effectivePriceUsd($gov->id);
                $lineTotalUsd = round($unitUsd * $entry['quantity'], 2);
                $deliveryUsd = $this->deliveryPricingService->resolveDeliveryFeeUsd($gov->id);
                $orderTotalUsd = round($lineTotalUsd + $deliveryUsd, 2);
                $orderCharged = round($orderTotalUsd * (float) $rate->rate_from_usd, 2);

                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'donor_id' => $import->organization_id,
                    'organization_batch_id' => $batch->id,
                    'order_type' => 'organization_child',
                    'fulfillment_mode' => 'specific_recipient',
                    'governorate_id' => $gov->id,
                    'recipient_name_encrypted' => $entry['name'],
                    'recipient_phone_encrypted' => $entry['phone'],
                    'donor_name' => $batch->organization?->organization_name ?? $batch->organization?->name,
                    'gift_message' => $entry['message'] ?: null,
                    'currency' => $rate->code,
                    'fx_rate_snapshot' => $rate->rate_from_usd,
                    'subtotal_usd' => $lineTotalUsd,
                    'delivery_fee_usd' => $deliveryUsd,
                    'total_usd' => $orderTotalUsd,
                    'total_charged' => $orderCharged,
                    'payment_status' => $batch->payment_status,
                    'delivery_status' => 'pending',
                ]);

                OrderItem::create([
                    'order_id' => $order->id,
                    'item_id' => $item->id,
                    'item_name_ar_snapshot' => $item->name_ar,
                    'item_name_en_snapshot' => $item->name_en,
                    'unit_price_usd_snapshot' => $unitUsd,
                    'quantity' => $entry['quantity'],
                    'line_total_usd_snapshot' => $lineTotalUsd,
                ]);

                $batchTotalUsd += $orderTotalUsd;
            }

            $batch->update([
                'total_recipients' => $batch->orders()->count(),
                'fx_rate_snapshot' => $rate->rate_from_usd,
                'total_amount_usd' => round($batchTotalUsd, 2),
                'total_amount_charged' => round($batchTotalUsd * (float) $rate->rate_from_usd, 2),
                'status' => 'ready_for_distribution',
            ]);

            $import->update([
                'organization_batch_id' => $batch->id,
                'status' => 'completed',
                'processed_at' => now(),
            ]);
        });

        return $import->fresh(['batch']);
    }
}
