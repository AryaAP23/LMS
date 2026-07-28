<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CleanChunkUploads extends Command
{
    protected $signature   = 'chunks:clean {--hours= : Hapus chunk lebih dari N jam (default dari config)}';
    protected $description = 'Bersihkan folder chunk upload yang tidak selesai / kedaluwarsa';

    public function handle(): int
    {
        $hours   = (int) ($this->option('hours') ?: config('upload.chunk_ttl_hours', 24));
        $baseDir = storage_path('app/' . config('upload.chunk_dir', 'chunks'));

        if (!is_dir($baseDir)) {
            $this->info('Folder chunk tidak ditemukan. Tidak ada yang perlu dibersihkan.');
            return self::SUCCESS;
        }

        $deleted   = 0;
        $threshold = now()->subHours($hours)->timestamp;

        foreach (glob($baseDir . '/*', GLOB_ONLYDIR) as $dir) {
            if (filemtime($dir) < $threshold) {
                // Hapus semua file di dalam folder
                foreach (glob($dir . '/*') as $file) {
                    unlink($file);
                }
                rmdir($dir);
                $deleted++;
            }
        }

        $this->info("Berhasil menghapus {$deleted} folder chunk kedaluwarsa (>{$hours} jam).");

        return self::SUCCESS;
    }
}
