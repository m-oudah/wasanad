<?php

namespace App\Livewire;

use App\Models\BeneficiaryPool;
use App\Models\Governorate;
use App\Models\Item;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrganizationBatch;
use App\Models\OrganizationCandidate;
use App\Services\CurrencyService;
use App\Services\DeliveryPricingService;
use App\Services\SmsService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.dashboard')]
class OrganizationCampaignCreate extends Component
{
    use WithFileUploads;

    // Campaign Header
    public string $campaignTitle = '';
    public ?int $itemId = null;
    public ?int $filterGovernorateId = null;
    public string $filterSource = 'all'; // all | candidate | previous_beneficiary | imported
    public string $search = '';

    // Selected recipient keys (e.g., "cand:1", "prev:+970599601001", "imp:0")
    public array $selectedKeys = [];

    // Excel Comparison & Matching Wizard
    public bool $showImportWizard = false;
    public int $wizardStep = 1; // 1: Upload, 2: Compare & Match, 3: Merged Summary
    public $excelFile = null;
    public array $comparedRows = [];
    public array $wizardSelectedIndices = [];
    public array $importedEntries = [];
    public ?string $wizardError = null;
    public ?string $notice = null;

    public function mount(): void
    {
        $this->itemId = Item::query()->where('is_active', true)->orderBy('sort_order')->value('id');
    }

    public function openImportWizard(): void
    {
        $this->showImportWizard = true;
        $this->wizardStep = 1;
        $this->wizardError = null;
    }

    public function closeImportWizard(): void
    {
        $this->showImportWizard = false;
        $this->wizardError = null;
    }

    /**
     * Step 1 -> Step 2: Parse CSV/Excel and compare every row against
     * existing Candidates and Previous Beneficiaries.
     */
    public function analyzeUploadedFile(): void
    {
        $this->wizardError = null;
        $this->validate([
            'excelFile' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $path = $this->excelFile->getRealPath();
        $handle = fopen($path, 'r');
        if (!$handle) {
            $this->wizardError = app()->getLocale() === 'ar' ? 'تعذر قراءة الملف المرفوع.' : 'Could not read uploaded file.';
            return;
        }

        // Strip UTF-8 BOM
        $bom = fread($handle, 3);
        if ($bom !== "\xEF\xBB\xBF") {
            rewind($handle);
        }

        $header = fgetcsv($handle);
        $user = auth()->user();

        // Build lookup maps for comparison
        $governoratesByCode = Governorate::query()->get()->keyBy('code');
        $defaultGov = Governorate::query()->orderBy('sort_order')->first();

        $existingCandidatesByHash = OrganizationCandidate::query()
            ->when(!$user->isAdmin(), fn ($q) => $q->where('organization_id', $user->id))
            ->get()
            ->keyBy('phone_hash');

        $previousOrders = Order::query()
            ->when(!$user->isAdmin(), fn ($q) => $q->where('donor_id', $user->id))
            ->where('fulfillment_mode', 'specific_recipient')
            ->latest()
            ->get();

        $previousByPhone = [];
        foreach ($previousOrders as $ord) {
            $p = $ord->recipient_phone_encrypted;
            if (!$p) {
                continue;
            }
            if (!isset($previousByPhone[$p])) {
                $previousByPhone[$p] = [
                    'count' => 0,
                    'last_date' => ($ord->delivered_at ?? $ord->created_at)?->format('Y-m-d'),
                    'name' => $ord->recipient_name_encrypted,
                ];
            }
            $previousByPhone[$p]['count']++;
        }

        $rows = [];
        $seenPhonesInFile = [];
        $rowNumber = 1;

        while (($cols = fgetcsv($handle)) !== false) {
            $rowNumber++;
            if (count(array_filter($cols, fn ($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }

            $name = trim((string) ($cols[0] ?? ''));
            $rawPhone = trim((string) ($cols[1] ?? ''));
            $govCode = strtolower(trim((string) ($cols[2] ?? 'gaza')));
            $normalizedPhone = SmsService::normalizePalestinianPhone($rawPhone);
            $gov = $governoratesByCode->get($govCode) ?? $defaultGov;

            $matchStatus = 'new'; // new | previous_beneficiary | existing_candidate | duplicate_in_file | invalid
            $matchNote = app()->getLocale() === 'ar' ? 'اسم جديد غير مسجل مسبقاً' : 'New recipient (no prior record)';
            $prevCount = 0;

            if ($name === '' || !$normalizedPhone) {
                $matchStatus = 'invalid';
                $matchNote = app()->getLocale() === 'ar' ? 'الاسم أو رقم الجوال الفلسطيني غير صالح' : 'Invalid name or Palestinian phone';
            } elseif (isset($seenPhonesInFile[$normalizedPhone])) {
                $matchStatus = 'duplicate_in_file';
                $matchNote = app()->getLocale() === 'ar' ? 'رقم مكرر داخل نفس الملف' : 'Duplicate phone inside uploaded file';
            } else {
                $seenPhonesInFile[$normalizedPhone] = true;
                $phoneHash = BeneficiaryPool::hashPhone($normalizedPhone);

                if (isset($previousByPhone[$normalizedPhone])) {
                    $matchStatus = 'previous_beneficiary';
                    $prevCount = $previousByPhone[$normalizedPhone]['count'];
                    $lastDate = $previousByPhone[$normalizedPhone]['last_date'];
                    $matchNote = app()->getLocale() === 'ar'
                        ? "مستفيد سابق ({$prevCount} مرة — آخرها {$lastDate})"
                        : "Previous beneficiary ({$prevCount}x — last {$lastDate})";
                } elseif ($existingCandidatesByHash->has($phoneHash)) {
                    $matchStatus = 'existing_candidate';
                    $matchNote = app()->getLocale() === 'ar'
                        ? 'مطابق مع مرشح مسجل مسبقاً'
                        : 'Matches an existing candidate';
                }
            }

            $rows[] = [
                'row_number' => $rowNumber,
                'name' => $name,
                'phone' => $normalizedPhone ?? $rawPhone,
                'governorate_id' => $gov?->id,
                'governorate_name' => $gov?->localized('name') ?? '—',
                'match_status' => $matchStatus,
                'match_note' => $matchNote,
                'previous_count' => $prevCount,
            ];
        }
        fclose($handle);

        if (empty($rows)) {
            $this->wizardError = app()->getLocale() === 'ar' ? 'الملف فارغ ولا يحتوي على صفوف.' : 'The uploaded file contains no rows.';
            return;
        }

        $this->comparedRows = $rows;
        // Auto-select only NEW and EXISTING_CANDIDATE rows by default (skip previous beneficiaries & invalid)
        $this->wizardSelectedIndices = [];
        foreach ($rows as $idx => $r) {
            if (in_array($r['match_status'], ['new', 'existing_candidate'], true)) {
                $this->wizardSelectedIndices[] = $idx;
            }
        }

        $this->wizardStep = 2;
    }

    public function wizardSelectOnlyNew(): void
    {
        $this->wizardSelectedIndices = [];
        foreach ($this->comparedRows as $idx => $r) {
            if ($r['match_status'] === 'new') {
                $this->wizardSelectedIndices[] = $idx;
            }
        }
    }

    public function wizardSelectAllValid(): void
    {
        $this->wizardSelectedIndices = [];
        foreach ($this->comparedRows as $idx => $r) {
            if (!in_array($r['match_status'], ['invalid', 'duplicate_in_file'], true)) {
                $this->wizardSelectedIndices[] = $idx;
            }
        }
    }

    /**
     * Step 2 -> Step 3: Merge selected Excel rows into the campaign recipient pool & auto-check them.
     */
    public function mergeWizardSelection(): void
    {
        $added = 0;
        foreach ($this->wizardSelectedIndices as $idx) {
            if (!isset($this->comparedRows[$idx])) {
                continue;
            }
            $row = $this->comparedRows[$idx];
            if (in_array($row['match_status'], ['invalid', 'duplicate_in_file'], true)) {
                continue;
            }

            $key = 'imp:' . $row['phone'];
            $this->importedEntries[$key] = [
                'key' => $key,
                'source' => 'imported',
                'name' => $row['name'],
                'phone' => $row['phone'],
                'governorate_id' => $row['governorate_id'],
                'governorate_name' => $row['governorate_name'],
                'previous_count' => $row['previous_count'],
                'note' => $row['match_note'],
            ];

            if (!in_array($key, $this->selectedKeys, true)) {
                $this->selectedKeys[] = $key;
            }
            $added++;
        }

        $this->wizardStep = 3;
        $this->notice = app()->getLocale() === 'ar'
            ? "تمت مطابقة ودمج ({$added}) اسم من ملف Excel وتحديدهم تلقائياً في الحملة."
            : "Matched and merged {$added} recipients from Excel into your campaign.";
    }

    public function selectAllFiltered(): void
    {
        $pool = $this->buildFilteredPool();
        $this->selectedKeys = array_values(array_unique(array_merge(
            $this->selectedKeys,
            array_column($pool, 'key')
        )));
    }

    public function clearSelection(): void
    {
        $this->selectedKeys = [];
    }

    public function createCampaign(
        CurrencyService $currencyService,
        DeliveryPricingService $deliveryPricingService
    ) {
        $this->validate([
            'campaignTitle' => 'required|string|max:160',
            'itemId' => 'required|exists:items,id',
            'selectedKeys' => 'required|array|min:1',
        ], [
            'selectedKeys.required' => app()->getLocale() === 'ar'
                ? 'يرجى تحديد مستفيد واحد على الأقل عبر مربعات الاختيار (Checkbox).'
                : 'Please select at least one recipient using the checkboxes.',
        ]);

        $allPool = collect($this->buildFullPool())->keyBy('key');
        $chosen = collect($this->selectedKeys)
            ->map(fn ($k) => $allPool->get($k))
            ->filter()
            ->values();

        if ($chosen->isEmpty()) {
            $this->addError('selectedKeys', app()->getLocale() === 'ar' ? 'لم يتم العثور على مستفيدين محددين.' : 'No valid recipients selected.');
            return;
        }

        $item = Item::query()->findOrFail($this->itemId);
        $rate = $currencyService->getRate('ILS');
        $user = auth()->user();

        DB::transaction(function () use ($chosen, $item, $rate, $user, $deliveryPricingService) {
            $firstGovId = $chosen->first()['governorate_id'];
            $batch = OrganizationBatch::create([
                'organization_id' => $user->id,
                'batch_code' => 'BATCH-' . now()->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4)),
                'title' => $this->campaignTitle,
                'governorate_id' => $firstGovId,
                'total_recipients' => $chosen->count(),
                'currency' => $rate->code,
                'fx_rate_snapshot' => $rate->rate_from_usd,
                'payment_status' => 'pending',
                'status' => 'ready_for_distribution',
            ]);

            $batchTotalUsd = 0.0;

            foreach ($chosen as $entry) {
                $govId = $entry['governorate_id'];
                $unitUsd = $item->effectivePriceUsd($govId);
                $deliveryUsd = $deliveryPricingService->resolveDeliveryFeeUsd($govId);
                $orderTotalUsd = round($unitUsd + $deliveryUsd, 2);

                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'donor_id' => $user->id,
                    'organization_batch_id' => $batch->id,
                    'order_type' => 'organization_child',
                    'fulfillment_mode' => 'specific_recipient',
                    'governorate_id' => $govId,
                    'recipient_name_encrypted' => $entry['name'],
                    'recipient_phone_encrypted' => $entry['phone'],
                    'donor_name' => $user->organization_name ?? $user->name,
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

                if ($entry['source'] === 'candidate' && !empty($entry['candidate_id'])) {
                    OrganizationCandidate::query()
                        ->whereKey($entry['candidate_id'])
                        ->update(['status' => 'converted_to_order', 'reviewed_at' => now()]);
                }

                $batchTotalUsd += $orderTotalUsd;
            }

            $batch->update([
                'total_amount_usd' => round($batchTotalUsd, 2),
                'total_amount_charged' => round($batchTotalUsd * (float) $rate->rate_from_usd, 2),
            ]);
        });

        session()->flash('status', app()->getLocale() === 'ar'
            ? "تم إنشاء الحملة «{$this->campaignTitle}» بنجاح لعدد ({$chosen->count()}) مستفيد."
            : "Campaign '{$this->campaignTitle}' created for {$chosen->count()} recipients.");

        return $this->redirect(route('organization.dashboard', ['tab' => 'batches']));
    }

    protected function buildFullPool(): array
    {
        $user = auth()->user();
        $entries = [];

        // 1. Imported Excel entries (top priority)
        foreach ($this->importedEntries as $imp) {
            $entries[$imp['key']] = $imp;
        }

        // 2. Candidates
        $candidates = OrganizationCandidate::query()
            ->with(['governorate', 'proposedItem'])
            ->when(!$user->isAdmin(), fn ($q) => $q->where('organization_id', $user->id))
            ->whereIn('status', ['nominated', 'approved'])
            ->latest()
            ->get();

        foreach ($candidates as $c) {
            $key = 'cand:' . $c->id;
            $entries[$key] = [
                'key' => $key,
                'candidate_id' => $c->id,
                'source' => 'candidate',
                'name' => $c->full_name_encrypted,
                'phone' => $c->phone_encrypted,
                'governorate_id' => $c->governorate_id,
                'governorate_name' => $c->governorate?->localized('name') ?? '—',
                'previous_count' => 0,
                'note' => $c->vulnerability_note ?? ($c->proposedItem?->localized('name') ?? ''),
            ];
        }

        // 3. Previous Beneficiaries
        $prevOrders = Order::query()
            ->with('governorate')
            ->when(!$user->isAdmin(), fn ($q) => $q->where('donor_id', $user->id))
            ->where('fulfillment_mode', 'specific_recipient')
            ->latest()
            ->get()
            ->groupBy('recipient_phone_encrypted');

        foreach ($prevOrders as $phone => $group) {
            if (!$phone) {
                continue;
            }
            $latest = $group->first();
            $key = 'prev:' . $phone;
            $entries[$key] = [
                'key' => $key,
                'source' => 'previous_beneficiary',
                'name' => $latest->recipient_name_encrypted,
                'phone' => $phone,
                'governorate_id' => $latest->governorate_id,
                'governorate_name' => $latest->governorate?->localized('name') ?? '—',
                'previous_count' => $group->count(),
                'note' => (app()->getLocale() === 'ar' ? 'آخر استفادة: ' : 'Last benefit: ') . ($latest->delivered_at ?? $latest->created_at)?->format('Y-m-d'),
            ];
        }

        return array_values($entries);
    }

    protected function buildFilteredPool(): array
    {
        $pool = $this->buildFullPool();

        return array_values(array_filter($pool, function ($row) {
            if ($this->filterGovernorateId && (int) $row['governorate_id'] !== $this->filterGovernorateId) {
                return false;
            }
            if ($this->filterSource !== 'all' && $row['source'] !== $this->filterSource) {
                return false;
            }
            if (trim($this->search) !== '') {
                $needle = mb_strtolower(trim($this->search));
                $haystack = mb_strtolower($row['name'] . ' ' . $row['phone'] . ' ' . $row['governorate_name']);
                if (!str_contains($haystack, $needle)) {
                    return false;
                }
            }
            return true;
        }));
    }

    public function render(CurrencyService $currencyService)
    {
        $items = Item::query()->where('is_active', true)->orderBy('sort_order')->get();
        $governorates = Governorate::query()->where('is_active', true)->orderBy('sort_order')->get();
        $filteredPool = $this->buildFilteredPool();

        $selectedItem = $items->firstWhere('id', $this->itemId);
        $estimatedUsd = $selectedItem ? ((float) $selectedItem->price_usd * count($this->selectedKeys)) : 0.0;

        return view('livewire.organization-campaign-create', [
            'items' => $items,
            'governorates' => $governorates,
            'filteredPool' => $filteredPool,
            'estimatedIls' => $currencyService->format($estimatedUsd, 'ILS'),
        ]);
    }
}
