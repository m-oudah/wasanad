<?php

namespace App\Http\Controllers;

use App\Services\DatabaseBackupService;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AdminBackupController extends Controller
{
    public function download(string $filename, DatabaseBackupService $backupService): BinaryFileResponse
    {
        $path = $backupService->resolveSafePath($filename);
        abort_unless($path !== null, 404);

        return response()->download($path, basename($path), [
            'Content-Type' => 'application/sql; charset=UTF-8',
        ]);
    }
}
