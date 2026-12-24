@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="space-y-6">
    <!-- Top Header with Excel Import Wizard Trigger -->
    <div class="bg-white rounded-2xl border border-sanad-border p-6 flex flex-wrap items-center justify-between gap-4 shadow-sm">
        <div>
            <h2 class="text-xl font-black text-sanad-primary">
                {{ $isAr ? 'إنشاء حملة إهداء جديدة' : 'Create New Gifting Campaign' }}
            </h2>
            <p class="text-xs text-slate-500 mt-1 font-medium">
                {{ $isAr
                    ? 'اختر المستفيدين والمرشحين عبر مربعات الاختيار والفلاتر، أو استورد أسماء جديدة من Excel وقارنها تلقائياً.'
                    : 'Select beneficiaries and candidates with checkboxes & filters, or import from Excel with automatic comparison.' }}
            </p>
        </div>

        <button type="button" wire:click="openImportWizard"
                class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-sanad-gold to-sanad-goldDark text-white text-xs font-extrabold shadow-md hover:opacity-95 transition flex items-center gap-2">
            <span>⬆</span>
            <span>{{ $isAr ? 'استيراد الأسماء من ملف Excel (معالج المطابقة)' : 'Import from Excel (Matching Wizard)' }}</span>
        </button>
    </div>

    @if($notice)
        <div class="rounded-2xl bg-sanad-emeraldLight border border-sanad-emerald/40 text-sanad-emeraldDark px-4 py-3 text-sm font-bold">
            ✓ {{ $notice }}
        </div>
    @endif

    {{-- ==================== EXCEL IMPORT & COMPARISON WIZARD ==================== --}}
    @if($showImportWizard)
        <div class="bg-white rounded-3xl border-2 border-sanad-gold/60 p-6 shadow-xl space-y-5">
            <div class="flex items-center justify-between border-b border-sanad-border pb-4">
                <div>
                    <span class="text-xs font-extrabold text-sanad-gold">✦ {{ $isAr ? 'معالج الاستيراد والمطابقة الذكي' : 'Smart Excel Import & Comparison Wizard' }}</span>
                    <h3 class="text-lg font-black text-sanad-primary mt-0.5">
                        @if($wizardStep === 1)
                            {{ $isAr ? 'الخطوة 1: رفع ملف الأسماء (Excel / CSV)' : 'Step 1: Upload Excel / CSV File' }}
                        @elseif($wizardStep === 2)
                            {{ $isAr ? 'الخطوة 2: مقارنة ومطابقة الأسماء الجديدة مع المسجلين' : 'Step 2: Compare & Match Uploaded Names' }}
                        @else
                            {{ $isAr ? 'الخطوة 3: تم الدمج بنجاح' : 'Step 3: Merged Successfully' }}
                        @endif
                    </h3>
                </div>
                <button type="button" wire:click="closeImportWizard" class="w-8 h-8 rounded-xl bg-sanad-surface border border-sanad-border text-xs font-black hover:bg-red-50 hover:text-red-600">✕</button>
            </div>

            @if($wizardError)
                <div class="rounded-xl bg-red-50 border border-red-200 text-red-700 px-4 py-2.5 text-xs font-bold">{{ $wizardError }}</div>
            @endif

            @if($wizardStep === 1)
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                    <div class="md:col-span-8">
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? 'اختر ملف CSV (الأعمدة: الاسم، الجوال، رمز المحافظة)' : 'Select CSV File (Columns: Name, Phone, Governorate Code)' }}</label>
                        <input type="file" wire:model="excelFile" accept=".csv,.txt" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-xs">
                        @error('excelFile') <span class="text-xs text-red-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div class="md:col-span-4 flex items-center gap-2">
                        <button type="button" wire:click="analyzeUploadedFile" wire:loading.attr="disabled"
                                class="flex-1 py-2.5 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition">
                            <span wire:loading.remove>{{ $isAr ? 'تحليل ومقارنة الأسماء' : 'Analyze & Compare' }}</span>
                            <span wire:loading>{{ $isAr ? 'جاري المطابقة...' : 'Comparing...' }}</span>
                        </button>
                        <a href="{{ route('organization.template') }}" class="px-3 py-2.5 rounded-xl border border-sanad-border text-xs font-bold text-sanad-primary hover:bg-sanad-surface">
                            {{ $isAr ? 'نموذج' : 'Sample' }}
                        </a>
                    </div>
                </div>

            @elseif($wizardStep === 2)
                <!-- Comparison Quick Filters -->
                <div class="flex flex-wrap items-center justify-between gap-3 bg-sanad-surface rounded-2xl p-3.5 border border-sanad-border">
                    <div class="flex flex-wrap gap-2 text-xs font-bold">
                        <span class="px-2.5 py-1 rounded-full bg-sanad-emeraldLight text-sanad-emerald">● {{ $isAr ? 'جديد' : 'New' }}</span>
                        <span class="px-2.5 py-1 rounded-full bg-sanad-goldLight text-sanad-goldDark">● {{ $isAr ? 'مستفيد سابق' : 'Previous' }}</span>
                        <span class="px-2.5 py-1 rounded-full bg-sanad-primaryLight text-sanad-primary">● {{ $isAr ? 'مرشح مسجل' : 'Candidate' }}</span>
                        <span class="px-2.5 py-1 rounded-full bg-red-50 text-red-600">● {{ $isAr ? 'مكرر / خطأ' : 'Duplicate/Invalid' }}</span>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" wire:click="wizardSelectOnlyNew" class="px-3 py-1.5 rounded-lg bg-sanad-emerald text-white text-xs font-bold">
                            {{ $isAr ? 'تحديد الجدد فقط' : 'Select New Only' }}
                        </button>
                        <button type="button" wire:click="wizardSelectAllValid" class="px-3 py-1.5 rounded-lg border border-sanad-border bg-white text-sanad-primary text-xs font-bold">
                            {{ $isAr ? 'تحديد كل الصالحين' : 'Select All Valid' }}
                        </button>
                    </div>
                </div>

                <!-- Comparison Results Table -->
                <div class="overflow-x-auto max-h-72 border border-sanad-border rounded-2xl">
                    <table class="w-full text-xs">
                        <thead class="bg-sanad-surface text-slate-500 sticky top-0">
                            <tr>
                                <th class="px-3 py-2.5 text-center">{{ $isAr ? 'تضمين' : 'Include' }}</th>
                                <th class="px-3 py-2.5 text-start">{{ $isAr ? 'الاسم في الملف' : 'Name' }}</th>
                                <th class="px-3 py-2.5 text-start">{{ $isAr ? 'الجوال' : 'Phone' }}</th>
                                <th class="px-3 py-2.5 text-start">{{ $isAr ? 'المحافظة' : 'Governorate' }}</th>
                                <th class="px-3 py-2.5 text-start">{{ $isAr ? 'نتيجة المقارنة والمطابقة' : 'Comparison Result' }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sanad-border">
                            @foreach($comparedRows as $idx => $row)
                                @php
                                    $isBlocked = in_array($row['match_status'], ['invalid', 'duplicate_in_file'], true);
                                    $pill = match($row['match_status']) {
                                        'new' => 'bg-sanad-emeraldLight text-sanad-emerald',
                                        'previous_beneficiary' => 'bg-sanad-goldLight text-sanad-goldDark',
                                        'existing_candidate' => 'bg-sanad-primaryLight text-sanad-primary',
                                        default => 'bg-red-50 text-red-600',
                                    };
                                @endphp
                                <tr class="{{ $isBlocked ? 'opacity-60 bg-red-50/30' : '' }}">
                                    <td class="px-3 py-2 text-center">
                                        @if(!$isBlocked)
                                            <input type="checkbox" wire:model="wizardSelectedIndices" value="{{ $idx }}" class="rounded border-sanad-border text-sanad-emerald">
                                        @else
                                            <span class="text-red-500 font-bold">✕</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 font-bold text-sanad-primary">{{ $row['name'] ?: '—' }}</td>
                                    <td class="px-3 py-2 font-bold ltr-num">{{ $row['phone'] }}</td>
                                    <td class="px-3 py-2">{{ $row['governorate_name'] }}</td>
                                    <td class="px-3 py-2">
                                        <span class="px-2.5 py-0.5 rounded-full font-bold {{ $pill }}">{{ $row['match_note'] }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex items-center justify-between pt-2">
                    <button type="button" wire:click="$set('wizardStep', 1)" class="px-4 py-2 rounded-xl border border-sanad-border text-xs font-bold">
                        {{ $isAr ? 'رفع ملف آخر' : 'Upload Another File' }}
                    </button>
                    <button type="button" wire:click="mergeWizardSelection" class="px-6 py-2.5 rounded-xl bg-sanad-emerald text-white text-xs font-extrabold">
                        {{ $isAr ? 'دمج الأسماء المختارة في الحملة' : 'Merge Selected into Campaign' }} ({{ count($wizardSelectedIndices) }})
                    </button>
                </div>

            @elseif($wizardStep === 3)
                <div class="text-center py-4 space-y-3">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-sanad-emeraldLight text-sanad-emerald flex items-center justify-center text-2xl font-black">✓</div>
                    <p class="text-sm font-bold text-sanad-primary">
                        {{ $isAr ? 'تمت إضافة الأسماء المطابقة إلى جدول المستفيدين أدناه وتم تحديدها تلقائياً.' : 'Matched names were added to the table below and auto-selected.' }}
                    </p>
                    <button type="button" wire:click="closeImportWizard" class="px-6 py-2 rounded-xl bg-sanad-primary text-white text-xs font-extrabold">
                        {{ $isAr ? 'متابعة إعداد الحملة' : 'Continue Building Campaign' }}
                    </button>
                </div>
            @endif
        </div>
    @endif

    <!-- Campaign Details + Filters -->
    <div class="bg-white rounded-2xl border border-sanad-border p-6 space-y-5 shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? 'اسم الحملة' : 'Campaign Name' }}</label>
                <input type="text" wire:model="campaignTitle" placeholder="{{ $isAr ? 'مثال: حملة سلال الكرامة — ديسمبر' : 'e.g. Al-Karama Baskets Campaign' }}"
                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-semibold focus:outline-none focus:border-sanad-primary">
                @error('campaignTitle') <span class="text-xs text-red-600 font-bold mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? 'السلة أو الصنف الموحّد للحملة' : 'Campaign Basket / Item' }}</label>
                <select wire:model.live="itemId" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-bold">
                    @foreach($items as $it)
                        <option value="{{ $it->id }}">{{ $it->localized('name') }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Filters Bar -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 pt-4 border-t border-sanad-border items-center">
            <div class="md:col-span-3">
                <select wire:model.live="filterGovernorateId" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                    <option value="">{{ $isAr ? 'كل المحافظات الخمس' : 'All 5 Governorates' }}</option>
                    @foreach($governorates as $g)
                        <option value="{{ $g->id }}">{{ $g->localized('name') }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-3">
                <select wire:model.live="filterSource" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                    <option value="all">{{ $isAr ? 'كل المصادر (مرشحين + سابقين)' : 'All Sources' }}</option>
                    <option value="candidate">{{ $isAr ? 'مرشحين جدد فقط' : 'Candidates Only' }}</option>
                    <option value="previous_beneficiary">{{ $isAr ? 'مستفيدين سابقين فقط' : 'Previous Beneficiaries' }}</option>
                    <option value="imported">{{ $isAr ? 'مستوردين من Excel' : 'Imported from Excel' }}</option>
                </select>
            </div>
            <div class="md:col-span-4">
                <input type="text" wire:model.live.debounce.250ms="search" placeholder="{{ $isAr ? 'بحث بالاسم أو الجوال...' : 'Search name or phone...' }}"
                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-xs font-semibold">
            </div>
            <div class="md:col-span-2 flex gap-1.5">
                <button type="button" wire:click="selectAllFiltered" class="flex-1 py-2 rounded-xl bg-sanad-primaryLight text-sanad-primary text-[11px] font-extrabold hover:bg-sanad-primary hover:text-white transition">
                    {{ $isAr ? 'تحديد الكل' : 'Select All' }}
                </button>
                <button type="button" wire:click="clearSelection" class="px-2.5 py-2 rounded-xl border border-sanad-border text-[11px] font-bold text-slate-500">
                    ✕
                </button>
            </div>
        </div>
    </div>

    <!-- Recipients Selection Table with Checkboxes -->
    <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
        @error('selectedKeys')
            <div class="px-5 py-3 bg-red-50 border-b border-red-200 text-red-700 text-xs font-bold">{{ $message }}</div>
        @enderror
        <div class="overflow-x-auto">
            <table class="w-full text-xs sm:text-sm">
                <thead class="bg-sanad-surface text-xs text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-center w-12">✓</th>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'الاسم' : 'Recipient' }}</th>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'الجوال' : 'Phone' }}</th>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'المحافظة' : 'Governorate' }}</th>
                        <th class="px-4 py-3 text-center">{{ $isAr ? 'المصدر' : 'Source' }}</th>
                        <th class="px-4 py-3 text-center">{{ $isAr ? 'استفادات سابقة' : 'Prev. Benefits' }}</th>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'ملاحظات' : 'Notes' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sanad-border">
                    @forelse($filteredPool as $row)
                        @php $isChecked = in_array($row['key'], $selectedKeys, true); @endphp
                        <tr class="transition {{ $isChecked ? 'bg-sanad-emeraldLight/40' : 'hover:bg-sanad-surface/60' }}">
                            <td class="px-4 py-3 text-center">
                                <input type="checkbox" wire:model.live="selectedKeys" value="{{ $row['key'] }}"
                                       class="w-4 h-4 rounded border-sanad-border text-sanad-emerald focus:ring-sanad-emerald cursor-pointer">
                            </td>
                            <td class="px-4 py-3 font-extrabold text-sanad-primary">{{ $row['name'] }}</td>
                            <td class="px-4 py-3 text-xs font-bold text-slate-600 ltr-num">{{ $row['phone'] }}</td>
                            <td class="px-4 py-3">{{ $row['governorate_name'] }}</td>
                            <td class="px-4 py-3 text-center">
                                @if($row['source'] === 'imported')
                                    <span class="px-2.5 py-0.5 rounded-full bg-sanad-goldLight text-sanad-goldDark text-[11px] font-extrabold">Excel</span>
                                @elseif($row['source'] === 'candidate')
                                    <span class="px-2.5 py-0.5 rounded-full bg-sanad-emeraldLight text-sanad-emerald text-[11px] font-extrabold">{{ $isAr ? 'مرشح جديد' : 'Candidate' }}</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full bg-sanad-primaryLight text-sanad-primary text-[11px] font-extrabold">{{ $isAr ? 'مستفيد سابق' : 'Previous' }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center font-black ltr-num">{{ $row['previous_count'] }}</td>
                            <td class="px-4 py-3 text-xs text-slate-500">{{ $row['note'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400 text-xs">{{ $isAr ? 'لا توجد نتائج مطابقة للفلتر.' : 'No matching records.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Bottom Action Bar -->
        <div class="px-6 py-4 bg-sanad-surface border-t border-sanad-border flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-5 text-sm">
                <div>
                    <span class="text-slate-500 text-xs font-bold">{{ $isAr ? 'المستفيدون المختارون:' : 'Selected:' }}</span>
                    <span class="font-black text-sanad-primary text-base ltr-num ms-1">{{ count($selectedKeys) }}</span>
                </div>
                <div>
                    <span class="text-slate-500 text-xs font-bold">{{ $isAr ? 'التكلفة التقديرية للأصناف:' : 'Est. Items Cost:' }}</span>
                    <span class="font-black text-sanad-emerald text-base ltr-num ms-1">{{ $estimatedIls }}</span>
                </div>
            </div>

            <button type="button" wire:click="createCampaign" wire:loading.attr="disabled"
                    class="px-7 py-3 rounded-xl bg-gradient-to-r from-sanad-primary to-sanad-emerald text-white text-xs sm:text-sm font-extrabold hover:shadow-lg transition">
                <span wire:loading.remove>✓ {{ $isAr ? 'إنشاء الحملة واعتماد المستفيدين' : 'Create Campaign & Confirm List' }}</span>
                <span wire:loading>{{ $isAr ? 'جاري إنشاء الحملة...' : 'Creating Campaign...' }}</span>
            </button>
        </div>
    </div>
</div>
