<?php

namespace App\Http\Controllers;

use App\Models\LetterAttachment;
use App\Models\LetterRequest;
use App\Services\LetterWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class LetterFileController extends Controller
{
    public function downloadAttachment(
        LetterRequest $letterRequest,
        LetterAttachment $attachment,
        LetterWorkflowService $workflowService
    ): StreamedResponse {
        Gate::authorize('view', $letterRequest);

        if ($attachment->letter_request_id !== $letterRequest->id) {
            abort(404);
        }

        $disk = $workflowService->storageDisk();

        if (! Storage::disk($disk)->exists($attachment->file_path)) {
            abort(404, 'Berkas lampiran tidak ditemukan.');
        }

        return Storage::disk($disk)->download($attachment->file_path, $attachment->file_name);
    }

    public function downloadDocument(
        LetterRequest $letterRequest,
        string $type,
        LetterWorkflowService $workflowService
    ): StreamedResponse {
        Gate::authorize('view', $letterRequest);

        [$disk, $path, $filename] = $this->resolveDocument($letterRequest, $type, $workflowService);

        return Storage::disk($disk)->download($path, $filename);
    }

    public function previewDocument(
        LetterRequest $letterRequest,
        string $type,
        LetterWorkflowService $workflowService
    ): RedirectResponse|StreamedResponse {
        Gate::authorize('view', $letterRequest);

        [$disk, $path, $filename] = $this->resolveDocument($letterRequest, $type, $workflowService);

        if ($disk === 'supabase' && ! app()->runningUnitTests() && Storage::disk($disk)->providesTemporaryUrls()) {
            try {
                $signedUrl = Storage::disk($disk)->temporaryUrl(
                    $path,
                    now()->addMinutes(10),
                    ['ResponseContentDisposition' => "inline; filename=\"{$filename}\""]
                );

                return redirect()->away($signedUrl);
            } catch (Throwable) {
                // Fall back to direct inline streaming if signed URL generation fails.
            }
        }

        return Storage::disk($disk)->response($path, $filename);
    }

    /**
     * Resolve and validate existence of a letter document on storage.
     *
     * @return array{0: string, 1: string, 2: string}
     */
    private function resolveDocument(
        LetterRequest $letterRequest,
        string $type,
        LetterWorkflowService $workflowService
    ): array {
        $path = match ($type) {
            'issued' => $letterRequest->issued_file_path,
            'response' => $letterRequest->response_file_path,
            default => null,
        };

        if (! filled($path)) {
            abort(404, 'Dokumen tidak tersedia.');
        }

        $disk = $workflowService->storageDisk();

        if (! Storage::disk($disk)->exists($path)) {
            abort(404, 'Berkas dokumen tidak ditemukan.');
        }

        $filename = match ($type) {
            'issued' => "surat-resmi-{$letterRequest->id}.pdf",
            'response' => "surat-balasan-{$letterRequest->id}.".(pathinfo($path, PATHINFO_EXTENSION) ?: 'pdf'),
        };

        return [$disk, $path, $filename];
    }
}
