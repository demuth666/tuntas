<?php

namespace App\Livewire\Admin;

use App\Enums\LetterStatus;
use App\Enums\UserRole;
use App\Models\Agency;
use App\Models\LetterRequest;
use App\Models\LetterType;
use App\Models\User;
use App\Services\LetterWorkflowService;
use Illuminate\Support\Facades\Auth;
use InvalidArgumentException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Title('Dashboard Admin Fakultas — TUNTAS')]
class Dashboard extends Component
{
    use WithFileUploads;
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $statusFilter = '';

    #[Url(except: '')]
    public string $prodiFilter = '';

    #[Url(except: '')]
    public string $letterTypeFilter = '';

    public ?int $selectedLetterId = null;

    public bool $showVerifyModal = false;

    public string $verifyNote = '';

    public string $revisionNote = '';

    public bool $showIssueModal = false;

    public string $letterNumber = '';

    public string $issueTargetStatus = 'ready_to_send';

    public mixed $issuedPdf = null;

    public string $issueNote = '';

    public bool $showSendModal = false;

    public ?int $sendAgencyId = null;

    public string $sendAt = '';

    public string $sendNote = '';

    public bool $showArchiveModal = false;

    public string $archiveNote = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedProdiFilter(): void
    {
        $this->resetPage();
    }

    public function updatedLetterTypeFilter(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'statusFilter', 'prodiFilter', 'letterTypeFilter']);
        $this->resetPage();
    }

    #[Computed]
    public function selectedLetter(): ?LetterRequest
    {
        if ($this->selectedLetterId === null) {
            return null;
        }

        return LetterRequest::with(['user', 'letterType', 'agency', 'attachments'])
            ->find($this->selectedLetterId);
    }

    public function openVerifyModal(int $letterRequestId): void
    {
        $letterRequest = LetterRequest::findOrFail($letterRequestId);
        $this->authorize('verify', $letterRequest);

        $this->closeModals();
        $this->selectedLetterId = $letterRequest->id;
        $this->showVerifyModal = true;
    }

    public function markVerifying(LetterWorkflowService $workflowService): void
    {
        $letterRequest = LetterRequest::findOrFail($this->selectedLetterId);
        $this->authorize('verify', $letterRequest);

        try {
            $workflowService->transitionMainStatus(
                letterRequest: $letterRequest,
                newStatus: LetterStatus::VERIFYING,
                actor: Auth::user(),
                note: 'Admin Fakultas mulai memverifikasi berkas pengajuan.'
            );
        } catch (InvalidArgumentException $e) {
            $this->addError('verifyNote', $e->getMessage());

            return;
        }

        session()->flash('success', "Pengajuan #{$letterRequest->id} ditandai sedang diverifikasi.");
        $this->closeModals();
    }

    public function approveVerification(LetterWorkflowService $workflowService): void
    {
        $letterRequest = LetterRequest::findOrFail($this->selectedLetterId);
        $this->authorize('verify', $letterRequest);

        $this->validate([
            'verifyNote' => ['nullable', 'string', 'max:500'],
        ], [], [
            'verifyNote' => 'catatan verifikasi',
        ]);

        try {
            $workflowService->approveForProcessing(
                letterRequest: $letterRequest,
                admin: Auth::user(),
                note: $this->verifyNote
            );
        } catch (InvalidArgumentException $e) {
            $this->addError('verifyNote', $e->getMessage());

            return;
        }

        session()->flash('success', "Pengajuan #{$letterRequest->id} disetujui dan masuk tahap Sedang Diproses.");
        $this->closeModals();
    }

    public function submitRevision(LetterWorkflowService $workflowService): void
    {
        $letterRequest = LetterRequest::findOrFail($this->selectedLetterId);
        $this->authorize('verify', $letterRequest);

        $this->validate([
            'revisionNote' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'revisionNote.required' => 'Catatan revisi wajib diisi saat mengembalikan pengajuan ke mahasiswa.',
            'revisionNote.min' => 'Catatan revisi minimal :min karakter agar mahasiswa memahami perbaikan yang diperlukan.',
        ], [
            'revisionNote' => 'catatan revisi',
        ]);

        try {
            $workflowService->returnForRevision(
                letterRequest: $letterRequest,
                admin: Auth::user(),
                revisionNote: $this->revisionNote
            );
        } catch (InvalidArgumentException $e) {
            $this->addError('revisionNote', $e->getMessage());

            return;
        }

        session()->flash('success', "Pengajuan #{$letterRequest->id} dikembalikan ke mahasiswa untuk perbaikan data.");
        $this->closeModals();
    }

    public function openIssueModal(int $letterRequestId): void
    {
        $letterRequest = LetterRequest::findOrFail($letterRequestId);
        $this->authorize('issue', $letterRequest);

        $this->closeModals();
        $this->selectedLetterId = $letterRequest->id;
        $this->letterNumber = (string) ($letterRequest->letter_number ?? '');
        $this->issueTargetStatus = in_array($letterRequest->status, [LetterStatus::AWAITING_SIGNATURE, LetterStatus::READY_TO_SEND], true)
            ? LetterStatus::READY_TO_SEND->value
            : LetterStatus::AWAITING_SIGNATURE->value;
        $this->showIssueModal = true;
    }

    public function submitIssue(LetterWorkflowService $workflowService): void
    {
        $letterRequest = LetterRequest::findOrFail($this->selectedLetterId);
        $this->authorize('issue', $letterRequest);

        $this->validate([
            'letterNumber' => ['required', 'string', 'max:100'],
            'issueTargetStatus' => ['required', 'in:awaiting_signature,ready_to_send'],
            'issuedPdf' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'issueNote' => ['nullable', 'string', 'max:500'],
        ], [
            'letterNumber.required' => 'Nomor surat resmi wajib diisi.',
            'issuedPdf.mimes' => 'Dokumen surat resmi harus berformat PDF.',
            'issuedPdf.max' => 'Ukuran file PDF maksimal 5 MB.',
        ], [
            'letterNumber' => 'nomor surat',
            'issueTargetStatus' => 'status penerbitan',
            'issuedPdf' => 'file PDF surat resmi',
            'issueNote' => 'catatan penerbitan',
        ]);

        if (
            $this->issueTargetStatus === LetterStatus::READY_TO_SEND->value
            && $this->issuedPdf === null
            && ! filled($letterRequest->issued_file_path)
        ) {
            $this->addError('issuedPdf', 'Unggah file PDF surat resmi terlebih dahulu sebelum menandai Siap Dikirim.');

            return;
        }

        try {
            $targetStatus = LetterStatus::from($this->issueTargetStatus);
            $workflowService->issueLetter(
                letterRequest: $letterRequest,
                admin: Auth::user(),
                letterNumber: $this->letterNumber,
                targetStatus: $targetStatus,
                issuedPdf: $this->issuedPdf,
                note: $this->issueNote
            );
        } catch (InvalidArgumentException $e) {
            $this->addError('letterNumber', $e->getMessage());

            return;
        }

        $statusLabel = LetterStatus::from($this->issueTargetStatus)->label();
        session()->flash('success', "Penerbitan surat #{$letterRequest->id} berhasil disimpan ({$statusLabel}).");
        $this->closeModals();
    }

    public function openSendModal(int $letterRequestId): void
    {
        $letterRequest = LetterRequest::findOrFail($letterRequestId);
        $this->authorize('send', $letterRequest);

        $this->closeModals();
        $this->selectedLetterId = $letterRequest->id;
        $this->sendAgencyId = $letterRequest->agency_id;
        $this->sendAt = now()->format('Y-m-d\TH:i');
        $this->showSendModal = true;
    }

    public function submitSend(LetterWorkflowService $workflowService): void
    {
        $letterRequest = LetterRequest::findOrFail($this->selectedLetterId);
        $this->authorize('send', $letterRequest);

        $this->validate([
            'sendAgencyId' => ['required', 'integer', 'exists:agencies,id'],
            'sendAt' => ['required', 'date'],
            'sendNote' => ['nullable', 'string', 'max:500'],
        ], [
            'sendAgencyId.required' => 'Pilih instansi tujuan pengiriman surat.',
            'sendAt.required' => 'Tanggal dan waktu pengiriman wajib diisi.',
        ], [
            'sendAgencyId' => 'instansi tujuan',
            'sendAt' => 'waktu pengiriman',
            'sendNote' => 'catatan pengiriman',
        ]);

        try {
            $workflowService->sendLetter(
                letterRequest: $letterRequest,
                admin: Auth::user(),
                agencyId: (int) $this->sendAgencyId,
                sentAt: $this->sendAt,
                note: $this->sendNote
            );
        } catch (InvalidArgumentException $e) {
            $this->addError('sendAgencyId', $e->getMessage());

            return;
        }

        session()->flash('success', "Pengiriman surat #{$letterRequest->id} berhasil dicatat dan status diubah menjadi Sudah Dikirim.");
        $this->closeModals();
    }

    public function openArchiveModal(int $letterRequestId): void
    {
        $letterRequest = LetterRequest::findOrFail($letterRequestId);
        $this->authorize('archive', $letterRequest);

        $this->closeModals();
        $this->selectedLetterId = $letterRequest->id;
        $this->showArchiveModal = true;
    }

    public function submitArchive(LetterWorkflowService $workflowService): void
    {
        $letterRequest = LetterRequest::findOrFail($this->selectedLetterId);
        $this->authorize('archive', $letterRequest);

        $this->validate([
            'archiveNote' => ['nullable', 'string', 'max:500'],
        ], [], [
            'archiveNote' => 'catatan arsip',
        ]);

        try {
            $workflowService->archiveLetter(
                letterRequest: $letterRequest,
                admin: Auth::user(),
                note: $this->archiveNote
            );
        } catch (InvalidArgumentException $e) {
            $this->addError('archiveNote', $e->getMessage());

            return;
        }

        session()->flash('success', "Surat #{$letterRequest->id} telah diselesaikan dan disimpan ke Arsip Digital.");
        $this->closeModals();
    }

    public function closeModals(): void
    {
        $this->reset([
            'selectedLetterId',
            'showVerifyModal',
            'verifyNote',
            'revisionNote',
            'showIssueModal',
            'letterNumber',
            'issueTargetStatus',
            'issuedPdf',
            'issueNote',
            'showSendModal',
            'sendAgencyId',
            'sendAt',
            'sendNote',
            'showArchiveModal',
            'archiveNote',
        ]);
        $this->issueTargetStatus = 'ready_to_send';
        $this->resetValidation();
        unset($this->selectedLetter);
    }

    public function render()
    {
        $searchTerm = trim($this->search);

        $requests = LetterRequest::query()
            ->with(['user', 'letterType', 'agency'])
            ->withCount('attachments')
            ->when($this->statusFilter !== '', fn ($q) => $q->where('status', $this->statusFilter))
            ->when($this->letterTypeFilter !== '', fn ($q) => $q->where('letter_type_id', (int) $this->letterTypeFilter))
            ->when($this->prodiFilter !== '', fn ($q) => $q->whereHas('user', fn ($u) => $u->where('prodi', $this->prodiFilter)))
            ->when($searchTerm !== '', function ($q) use ($searchTerm): void {
                $q->where(function ($sub) use ($searchTerm): void {
                    $sub->whereHas('user', function ($u) use ($searchTerm): void {
                        $u->whereLike('name', "%{$searchTerm}%")
                            ->orWhereLike('nim', "%{$searchTerm}%");
                    })
                        ->orWhereLike('course_or_activity', "%{$searchTerm}%")
                        ->orWhereLike('letter_number', "%{$searchTerm}%");
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10);

        $prodiOptions = User::query()
            ->where('role', UserRole::MAHASISWA)
            ->whereNotNull('prodi')
            ->where('prodi', '!=', '')
            ->distinct()
            ->orderBy('prodi')
            ->pluck('prodi');

        $statusCounts = LetterRequest::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $countFor = fn (array $statuses): int => collect($statuses)
            ->sum(fn (LetterStatus $status): int => (int) ($statusCounts[$status->value] ?? 0));

        return view('livewire.admin.dashboard', [
            'requests' => $requests,
            'stats' => [
                'total_requests' => (int) $statusCounts->sum(),
                'need_verification' => $countFor([LetterStatus::SUBMITTED, LetterStatus::VERIFYING]),
                'revision_needed' => $countFor([LetterStatus::REVISION_NEEDED]),
                'in_processing' => $countFor([LetterStatus::PROCESSING, LetterStatus::AWAITING_SIGNATURE, LetterStatus::READY_TO_SEND]),
                'sent_or_archived' => $countFor([LetterStatus::SENT, LetterStatus::ARCHIVED]),
            ],
            'statuses' => LetterStatus::cases(),
            'letterTypes' => LetterType::orderBy('name')->get(),
            'prodiOptions' => $prodiOptions,
            'agencies' => Agency::orderBy('name')->get(),
        ]);
    }
}
