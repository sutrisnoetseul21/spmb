<?php

namespace App\Services;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use ZipArchive;

class BackupService
{
    protected $disk = 'backups';

    /**
     * Run the backup command.
     * $option: 'all', 'db', 'files'
     */
    public function runBackup(string $option = 'all')
    {
        $params = [];
        if ($option === 'db') {
            $params['--only-db'] = true;
        } elseif ($option === 'files') {
            $params['--only-files'] = true;
        }

        // Run cleanup before backup if needed
        // Artisan::call('backup:clean');

        return Artisan::call('backup:run', $params);
    }

    /**
     * Get list of backups from the disk.
     */
    public function getBackupList()
    {
        $files = Storage::disk($this->disk)->allFiles();
        $backups = [];
        $appName = config('backup.backup.name', 'PPDB App');

        foreach ($files as $file) {
            // Hanya ambil file yang berada di dalam folder nama aplikasi (backup resmi)
            // Dan abaikan folder 'restores' (file yang diupload user)
            if (Str::startsWith($file, $appName) && !Str::startsWith($file, 'restores')) {
                $backups[] = [
                    'name' => basename($file),
                    'path' => $file,
                    'size' => Storage::disk($this->disk)->size($file),
                    'date' => date('Y-m-d H:i:s', Storage::disk($this->disk)->lastModified($file)),
                ];
            }
        }

        // Sort by date descending
        usort($backups, function ($a, $b) {
            return strcmp($b['date'], $a['date']);
        });

        return $backups;
    }

    /**
     * Delete a backup file.
     */
    public function deleteBackup(string $fileName)
    {
        return Storage::disk($this->disk)->delete($fileName);
    }

    /**
     * Keep only the latest X backups.
     */
    public function cleanupOldBackups(int $maxFiles = 10)
    {
        $backups = $this->getBackupList();
        
        if (count($backups) > $maxFiles) {
            $toDelete = array_slice($backups, $maxFiles);
            foreach ($toDelete as $backup) {
                $this->deleteBackup($backup['path']);
            }
        }
    }

    /**
     * Restore database from a SQL file or ZIP containing SQL.
     */
    public function restoreDatabase(string $filePath)
    {
        $fullPath = Storage::disk($this->disk)->path($filePath);
        $tempPath = storage_path('app/temp-restore-' . Str::random(10));
        mkdir($tempPath, 0755, true);

        try {
            $sqlFile = null;

            if (Str::endsWith($filePath, '.zip')) {
                $zip = new ZipArchive();
                if ($zip->open($fullPath) === TRUE) {
                    $zip->extractTo($tempPath);
                    $zip->close();
                    
                    // Find the SQL file in extracted contents
                    $files = glob($tempPath . '/db-dumps/*.sql');
                    if (empty($files)) {
                        $files = glob($tempPath . '/*.sql');
                    }
                    
                    if (!empty($files)) {
                        $sqlFile = $files[0];
                    }
                }
            } else if (Str::endsWith($filePath, '.sql')) {
                $sqlFile = $fullPath;
            }

            if (!$sqlFile || !file_exists($sqlFile)) {
                throw new \Exception("SQL file not found in backup.");
            }

            // Get DB config
            $connection = config('database.default');
            $dbConfig = config("database.connections.$connection");

            if ($connection === 'mysql') {
                $command = sprintf(
                    'mysql --host=%s --port=%s --user=%s --password=%s %s < %s',
                    escapeshellarg($dbConfig['host']),
                    escapeshellarg($dbConfig['port'] ?? '3306'),
                    escapeshellarg($dbConfig['username']),
                    escapeshellarg($dbConfig['password']),
                    escapeshellarg($dbConfig['database']),
                    escapeshellarg($sqlFile)
                );
            } elseif ($connection === 'pgsql') {
                putenv('PGPASSWORD=' . $dbConfig['password']);
                $command = sprintf(
                    'psql -h %s -p %s -U %s -d %s -f %s',
                    escapeshellarg($dbConfig['host']),
                    escapeshellarg($dbConfig['port'] ?? '5432'),
                    escapeshellarg($dbConfig['username']),
                    escapeshellarg($dbConfig['database']),
                    escapeshellarg($sqlFile)
                );
            } else {
                throw new \Exception("Unsupported database driver: " . $connection);
            }

            $output = [];
            $returnVar = 0;
            exec($command . ' 2>&1', $output, $returnVar);

            if ($returnVar !== 0) {
                Log::error("Restore failed: " . implode("\n", $output));
                throw new \Exception("Database restore failed. Check logs.");
            }

            return true;
        } finally {
            // Cleanup temp
            $this->recursiveDelete($tempPath);
        }
    }

    /**
     * Restore storage from a ZIP file.
     */
    public function restoreStorage(string $filePath)
    {
        $fullPath = Storage::disk($this->disk)->path($filePath);
        $destPath = storage_path('app/public');

        if (!Str::endsWith($filePath, '.zip')) {
            throw new \Exception("Storage restore requires a ZIP file.");
        }

        $zip = new ZipArchive();
        if ($zip->open($fullPath) === TRUE) {
            // We need to handle the structure. 
            // spatie/laravel-backup zips often include absolute paths or specific structures.
            // Let's extract to a temp folder first.
            $tempPath = storage_path('app/temp-storage-' . Str::random(10));
            mkdir($tempPath, 0755, true);
            
            $zip->extractTo($tempPath);
            $zip->close();

            // Find the 'public' folder in extracted contents
            // It might be deep in the tree if absolute paths were used.
            // We'll search for the most relevant folder.
            $publicFolder = $this->findPublicFolder($tempPath);
            
            if ($publicFolder) {
                // Copy contents to storage/app/public
                $this->copyDirectory($publicFolder, $destPath);
            } else {
                // Fallback: extract everything to public if no specific structure found
                $this->copyDirectory($tempPath, $destPath);
            }

            $this->recursiveDelete($tempPath);
            return true;
        }

        throw new \Exception("Could not open ZIP file.");
    }

    protected function findPublicFolder($dir)
    {
        $it = new \RecursiveDirectoryIterator($dir);
        foreach (new \RecursiveIteratorIterator($it) as $file) {
            if ($file->isDir() && basename($file->getPath()) === 'public') {
                return $file->getPath();
            }
        }
        return null;
    }

    protected function copyDirectory($src, $dst)
    {
        $dir = opendir($src);
        @mkdir($dst);
        while (false !== ($file = readdir($dir))) {
            if (($file != '.') && ($file != '..')) {
                if (is_dir($src . '/' . $file)) {
                    $this->copyDirectory($src . '/' . $file, $dst . '/' . $file);
                } else {
                    copy($src . '/' . $file, $dst . '/' . $file);
                }
            }
        }
        closedir($dir);
    }

    protected function recursiveDelete($dir)
    {
        if (!file_exists($dir)) return;
        $it = new \RecursiveDirectoryIterator($dir, \RecursiveDirectoryIterator::SKIP_DOTS);
        $files = new \RecursiveIteratorIterator($it, \RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($files as $file) {
            if ($file->isDir()) {
                rmdir($file->getRealPath());
            } else {
                unlink($file->getRealPath());
            }
        }
        rmdir($dir);
    }
}
