<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class BackupVideos extends Command
{
    protected $signature = 'backup:videos';
    protected $description = 'Backup only new videos today and keep last 7 days only';

    public function handle()
    {
        $today = date('Y-m-d');
        $videoSource = storage_path('app/public/uploads/videos');
        $backupRoot = storage_path('app/backup/videos');
        $backupFolder = $backupRoot . '/' . $today;

        // Tạo folder hôm nay nếu chưa tồn tại
        File::ensureDirectoryExists($backupFolder);

        // Lọc và copy video mới hôm nay
        $files = File::files($videoSource);
        $todayStart = strtotime("today 00:00:00");
        $todayEnd = strtotime("tomorrow 00:00:00") - 1;
        $count = 0;

        foreach ($files as $file) {
            $created = filemtime($file);
            if ($created >= $todayStart && $created <= $todayEnd) {
                File::copy($file, $backupFolder . '/' . $file->getFilename());
                $count++;
            }
        }

        $this->info("Backup {$count} new video(s) for {$today} completed.");

        // Xóa folder backup cũ hơn 7 ngày
        $folders = File::directories($backupRoot);
        sort($folders); // sắp xếp theo tên folder (YYYY-MM-DD) → folder cũ nhất đầu tiên

        while (count($folders) > 7) {
            $oldest = array_shift($folders);
            File::deleteDirectory(directory: $oldest);
            $this->info("Deleted old backup folder: {$oldest}");
        }
    }
}
