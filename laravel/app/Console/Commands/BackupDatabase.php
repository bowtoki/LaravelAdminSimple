<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\DbDumper\Databases\MySql;
use Illuminate\Support\Facades\File;
use Spatie\DbDumper\Compressors\GzipCompressor;

class BackupDatabase extends Command
{
    protected $signature = 'backup:db';
    protected $description = 'Backup database using spatie/db-dumper';

    public function handle()
    {
        $date = date('Y-m-d_H-i-s');
        $filename = storage_path("app/backupsdata/db_backup_{$date}.sql.gz");

        // Backup database và nén gzip
        MySql::create()
            ->setDbName(env('DB_DATABASE'))
            ->setUserName(env('DB_USERNAME'))
            ->setPassword(env('DB_PASSWORD'))
            ->setHost(env('DB_HOST', '127.0.0.1'))
            ->useCompressor(new GzipCompressor())
            ->addExtraOption('--skip-ssl')
            ->dumpToFile($filename);

        $this->info("Backup created: {$filename}");

        // Giữ tối đa 7 file backup gần nhất
        $this->cleanupOldBackups();
    }

    protected function cleanupOldBackups()
    {
        $files = File::files(storage_path('app/backupsdata'));
        usort($files, fn($a, $b) => filemtime($a) - filemtime($b));

        while (count($files) > 7) {
            $old = array_shift($files);
            File::delete($old);
            $this->info("Deleted old backup: {$old}");
        }
    }
}
