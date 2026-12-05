<?php

use App\Services\LetterWorkflowService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('supabase:check-storage', function (LetterWorkflowService $workflowService) {
    $config = config('filesystems.disks.supabase', []);
    $activeDisk = $workflowService->storageDisk();

    $this->info("Active workflow disk: {$activeDisk}");

    if ($activeDisk !== 'supabase') {
        $this->error('Supabase Storage belum aktif. Pastikan SUPABASE_STORAGE_KEY, SUPABASE_STORAGE_SECRET, SUPABASE_STORAGE_ENDPOINT, dan SUPABASE_STORAGE_BUCKET terisi.');

        return self::FAILURE;
    }

    $probePath = '_healthcheck/probe-'.now()->format('YmdHis').'.txt';

    try {
        $disk = Storage::disk('supabase');
        $disk->put($probePath, 'tuntas-storage-probe');

        if (! $disk->exists($probePath)) {
            $this->error("Upload selesai tetapi file probe tidak ditemukan di bucket [{$config['bucket']}].");

            return self::FAILURE;
        }

        $signedUrl = $disk->temporaryUrl($probePath, now()->addMinutes(5));
        $disk->delete($probePath);

        $this->info("Koneksi Supabase Object Storage OK (bucket: {$config['bucket']}).");
        $this->line('Contoh signed URL berhasil dibuat: '.substr($signedUrl, 0, 80).'...');

        return self::SUCCESS;
    } catch (Throwable $exception) {
        $this->error('Gagal terhubung ke Supabase Object Storage: '.$exception->getMessage());

        return self::FAILURE;
    }
})->purpose('Verifikasi koneksi upload, signed URL, dan delete ke Supabase Object Storage');
