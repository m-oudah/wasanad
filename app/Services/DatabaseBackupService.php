<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use PDO;

class DatabaseBackupService
{
    public function backupDirectory(): string
    {
        $dir = storage_path('app/backups');
        File::ensureDirectoryExists($dir);
        return $dir;
    }

    protected function manifestPath(): string
    {
        return $this->backupDirectory() . DIRECTORY_SEPARATOR . 'manifest.json';
    }

    protected function readManifest(): array
    {
        $path = $this->manifestPath();
        if (!File::exists($path)) {
            return [];
        }
        $decoded = json_decode((string) File::get($path), true);
        return is_array($decoded) ? $decoded : [];
    }

    protected function writeManifest(array $manifest): void
    {
        File::put($this->manifestPath(), json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * Generate a full SQL dump of the active database and save it inside storage/app/backups.
     *
     * @return array<string, mixed>
     */
    public function createBackup(?string $note = null, ?string $createdBy = null): array
    {
        $connection = DB::connection();
        $pdo = $connection->getPdo();
        $driver = $connection->getDriverName();
        $dbName = $connection->getDatabaseName();

        $filename = 'hadeyati-backup-' . now()->format('Y-m-d_H-i-s') . '.sql';
        $fullPath = $this->backupDirectory() . DIRECTORY_SEPARATOR . $filename;

        $sql = [];
        $sql[] = '-- ==========================================================';
        $sql[] = '-- Hadeyati Platform (Hadeyati.com) — Database SQL Backup';
        $sql[] = '-- Generated At: ' . now()->toDateTimeString();
        $sql[] = '-- Database: ' . $dbName . ' (' . $driver . ')';
        if ($note) {
            $sql[] = '-- Note: ' . str_replace(["\r", "\n"], ' ', $note);
        }
        $sql[] = '-- ==========================================================';
        $sql[] = '';

        $tablesCount = 0;
        $rowsCount = 0;

        if ($driver === 'mysql') {
            $sql[] = 'SET NAMES utf8mb4;';
            $sql[] = 'SET FOREIGN_KEY_CHECKS = 0;';
            $sql[] = 'SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";';
            $sql[] = '';

            $tables = $connection->select('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"');
            foreach ($tables as $row) {
                $table = array_values((array) $row)[0];
                $tablesCount++;

                $createRow = $connection->selectOne("SHOW CREATE TABLE `{$table}`");
                $createSql = array_values((array) $createRow)[1] ?? '';

                $sql[] = "-- ----------------------------------------------------------";
                $sql[] = "-- Table structure for `{$table}`";
                $sql[] = "-- ----------------------------------------------------------";
                $sql[] = "DROP TABLE IF EXISTS `{$table}`;";
                $sql[] = $createSql . ';';
                $sql[] = '';

                $rows = $connection->table($table)->get();
                if ($rows->isNotEmpty()) {
                    $columns = array_keys((array) $rows->first());
                    $colList = '`' . implode('`, `', $columns) . '`';

                    foreach ($rows as $r) {
                        $rowsCount++;
                        $vals = [];
                        foreach ((array) $r as $val) {
                            if ($val === null) {
                                $vals[] = 'NULL';
                            } elseif (is_bool($val)) {
                                $vals[] = $val ? '1' : '0';
                            } elseif (is_int($val) || is_float($val)) {
                                $vals[] = (string) $val;
                            } else {
                                $vals[] = $pdo->quote((string) $val, PDO::PARAM_STR);
                            }
                        }
                        $sql[] = "INSERT INTO `{$table}` ({$colList}) VALUES (" . implode(', ', $vals) . ");";
                    }
                    $sql[] = '';
                }
            }

            $sql[] = 'SET FOREIGN_KEY_CHECKS = 1;';
        } else {
            // Generic SQLite fallback
            $tables = $connection->select("SELECT name, sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
            foreach ($tables as $t) {
                $table = $t->name;
                $tablesCount++;
                $sql[] = "DROP TABLE IF EXISTS \"{$table}\";";
                $sql[] = $t->sql . ';';
                $rows = $connection->table($table)->get();
                foreach ($rows as $r) {
                    $rowsCount++;
                    $arr = (array) $r;
                    $cols = '"' . implode('", "', array_keys($arr)) . '"';
                    $vals = array_map(fn ($v) => $v === null ? 'NULL' : $pdo->quote((string) $v), array_values($arr));
                    $sql[] = "INSERT INTO \"{$table}\" ({$cols}) VALUES (" . implode(', ', $vals) . ");";
                }
                $sql[] = '';
            }
        }

        File::put($fullPath, implode("\n", $sql) . "\n");
        $sizeBytes = File::size($fullPath);

        $meta = [
            'filename' => $filename,
            'size_bytes' => $sizeBytes,
            'size_human' => $this->formatBytes($sizeBytes),
            'tables_count' => $tablesCount,
            'rows_count' => $rowsCount,
            'note' => trim((string) $note),
            'created_by' => $createdBy ?? 'Admin',
            'created_at' => now()->toDateTimeString(),
        ];

        $manifest = $this->readManifest();
        $manifest[$filename] = $meta;
        $this->writeManifest($manifest);

        return $meta;
    }

    /**
     * List all saved SQL backups newest-first.
     *
     * @return array<int, array<string, mixed>>
     */
    public function listBackups(): array
    {
        $dir = $this->backupDirectory();
        $manifest = $this->readManifest();
        $items = [];

        foreach (File::files($dir) as $file) {
            $name = $file->getFilename();
            if (!preg_match('/^hadeyati-backup-[A-Za-z0-9_\-]+\.sql$/', $name)) {
                continue;
            }
            $size = $file->getSize();
            $meta = $manifest[$name] ?? [];
            $items[] = [
                'filename' => $name,
                'size_bytes' => $size,
                'size_human' => $this->formatBytes($size),
                'tables_count' => (int) ($meta['tables_count'] ?? 0),
                'rows_count' => (int) ($meta['rows_count'] ?? 0),
                'note' => (string) ($meta['note'] ?? ''),
                'created_by' => (string) ($meta['created_by'] ?? 'Admin'),
                'created_at' => (string) ($meta['created_at'] ?? date('Y-m-d H:i:s', $file->getMTime())),
                'mtime' => $file->getMTime(),
            ];
        }

        usort($items, fn ($a, $b) => $b['mtime'] <=> $a['mtime']);

        return $items;
    }

    public function resolveSafePath(string $filename): ?string
    {
        $clean = basename($filename);
        if (!preg_match('/^hadeyati-backup-[A-Za-z0-9_\-]+\.sql$/', $clean)) {
            return null;
        }
        $path = $this->backupDirectory() . DIRECTORY_SEPARATOR . $clean;
        return File::exists($path) ? $path : null;
    }

    public function deleteBackup(string $filename): bool
    {
        $path = $this->resolveSafePath($filename);
        if (!$path) {
            return false;
        }
        $clean = basename($filename);
        File::delete($path);

        $manifest = $this->readManifest();
        unset($manifest[$clean]);
        $this->writeManifest($manifest);

        return true;
    }

    protected function formatBytes(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }
}
