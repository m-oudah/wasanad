<?php

namespace App\Jobs;

use App\Models\ExcelImport;
use App\Services\ExcelImportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessExcelImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(
        public int $excelImportId
    ) {}

    public function handle(ExcelImportService $service): void
    {
        $import = ExcelImport::query()->find($this->excelImportId);
        if (!$import) {
            return;
        }

        $service->processImport($import);
    }
}
