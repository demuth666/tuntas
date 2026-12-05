<?php

namespace App\Livewire\Instansi;

use App\Enums\LetterStatus;
use App\Enums\ReceiptStatus;
use App\Enums\ResponseStatus;
use App\Models\LetterRequest;
use App\Services\LetterWorkflowService;
use Illuminate\Support\Facades\Auth;
use InvalidArgumentException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Title('Portal Instansi Eksternal — TUNTAS')]
class Dashboard extends Component
{
    use WithFileUploads;
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $receiptFilter = '';

    #[Url(except: '')]
    public string $responseFilter = '';

    public ?int $selectedLetterId = null;

    public bool $showReceiptModal = false;

    public string $receiptStatus = 'received';

    public string $receiptNote = '';

    public bool $showResponseModal = false;

    public string $responseStatus = '';

    public string $responseNote = '';

    public mixed $responseFile = null;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedReceiptFilter(): void
    {
        $this->resetPage();
    }

    public function updatedResponseFilter(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'receiptFilter', 'responseFilter']);
        $this->resetPage();
    }

    #[Computed]
    public function selectedLetter(): ?LetterRequest
    {
        if ($this->selectedLetterId === null) {
            return null;
        }

        return LetterRequest::with(['user', 'letterType', 'agency'])
            ->find($this->selectedLetterId);
    }

    public function openReceiptModal(int $letterRequestId): void
    {
        $letterRequest = LetterRequest::findOrFail($letterRequestId);
        $this->authorize('confirmReceipt', $letterRequest);

        $this->closeModals();
        $this->selectedLetterId = $letterRequest->id;
        $this->receiptStatus = in_array($letterRequest->receipt_status, [ReceiptStatus::RECEIVED, ReceiptStatus::NOT_RECEIVED], true)
            ? $letterRequest->receipt_status->value
            : ReceiptStatus::RECEIVED->value;
        $this->showReceiptModal = true;
    }

    public function submitReceipt(LetterWorkflowService $workflowService): void
    {
        $letterRequest = LetterRequest::findOrFail($this->selectedLetterId);
        $this->authorize('confirmReceipt', $letterRequest);

        $this->validate([
            'receiptStatus' => ['required', 'in:received,not_received'],
            'receiptNote' => ['nullable', 'string', 'max:500'],
        ], [
            'receiptStatus.required' => 'Pilih status konfirmasi penerimaan surat.',
        ], [
            'receiptStatus' => 'status penerimaan',
            'receiptNote' => 'catatan penerimaan',
        ]);

        try {
            $status = ReceiptStatus::from($this->receiptStatus);
            $workflowService->confirmReceipt(
                letterRequest: $letterRequest,
                instansiUser: Auth::user(),
                receiptStatus: $status,
                note: $this->receiptNote
            );
        } catch (InvalidArgumentException $e) {
            $this->addError('receiptStatus', $e->getMessage());

            return;
        }

        session()->flash('success', "Konfirmasi penerimaan surat #{$letterRequest->id} disimpan ({$status->label()}).");
        $this->closeModals();
    }

    public function openResponseModal(int $letterRequestId): void
    {
        $letterRequest = LetterRequest::findOrFail($letterRequestId);
        $this->authorize('respond', $letterRequest);

        $this->closeModals();
        $this->selectedLetterId = $letterRequest->id;
        $this->responseStatus = $letterRequest->response_status !== ResponseStatus::PENDING
            ? $letterRequest->response_status->value
            : '';
        $this->responseNote = (string) ($letterRequest->response_note ?? '');
        $this->showResponseModal = true;
    }

    public function submitResponse(LetterWorkflowService $workflowService): void
    {
        $letterRequest = LetterRequest::findOrFail($this->selectedLetterId);
        $this->authorize('respond', $letterRequest);

        $this->validate([
            'responseStatus' => ['required', 'in:in_progress,approved,rejected,needs_info'],
            'responseNote' => ['required', 'string', 'min:5', 'max:1000'],
            'responseFile' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ], [
            'responseStatus.required' => 'Pilih status respons tindak lanjut surat.',
            'responseNote.required' => 'Catatan respons atau tindak lanjut wajib diisi.',
            'responseNote.min' => 'Catatan respons minimal :min karakter.',
            'responseFile.mimes' => 'Surat balasan harus berformat PDF, JPG, JPEG, atau PNG.',
            'responseFile.max' => 'Ukuran file surat balasan maksimal 5 MB.',
        ], [
            'responseStatus' => 'status respons',
            'responseNote' => 'catatan respons',
            'responseFile' => 'file surat balasan',
        ]);

        try {
            $status = ResponseStatus::from($this->responseStatus);
            $workflowService->submitAgencyResponse(
                letterRequest: $letterRequest,
                instansiUser: Auth::user(),
                responseStatus: $status,
                responseNote: $this->responseNote,
                responseFile: $this->responseFile
            );
        } catch (InvalidArgumentException $e) {
            $this->addError('responseStatus', $e->getMessage());

            return;
        }

        session()->flash('success', "Respons instansi untuk surat #{$letterRequest->id} berhasil dikirim ({$status->label()}).");
        $this->closeModals();
    }

    public function closeModals(): void
    {
        $this->reset([
            'selectedLetterId',
            'showReceiptModal',
            'receiptStatus',
            'receiptNote',
            'showResponseModal',
            'responseStatus',
            'responseNote',
            'responseFile',
        ]);
        $this->receiptStatus = ReceiptStatus::RECEIVED->value;
        $this->resetValidation();
        unset($this->selectedLetter);
    }

    public function render()
    {
        $agencyId = Auth::user()->agency_id;
        $searchTerm = trim($this->search);

        $baseQuery = LetterRequest::query()
            ->whereIn('status', [LetterStatus::SENT, LetterStatus::ARCHIVED])
            ->when(
                $agencyId,
                fn ($q) => $q->where('agency_id', $agencyId),
                fn ($q) => $q->whereRaw('1 = 0')
            );

        $letters = (clone $baseQuery)
            ->with(['user', 'letterType', 'agency'])
            ->when($this->receiptFilter !== '', fn ($q) => $q->where('receipt_status', $this->receiptFilter))
            ->when($this->responseFilter !== '', fn ($q) => $q->where('response_status', $this->responseFilter))
            ->when($searchTerm !== '', function ($q) use ($searchTerm): void {
                $q->where(function ($sub) use ($searchTerm): void {
                    $sub->whereLike('letter_number', "%{$searchTerm}%")
                        ->orWhereLike('course_or_activity', "%{$searchTerm}%")
                        ->orWhereHas('user', function ($u) use ($searchTerm): void {
                            $u->whereLike('name', "%{$searchTerm}%")
                                ->orWhereLike('nim', "%{$searchTerm}%");
                        });
                });
            })
            ->orderByDesc('sent_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.instansi.dashboard', [
            'agency' => Auth::user()->agency,
            'letters' => $letters,
            'stats' => [
                'total_incoming' => (clone $baseQuery)->count(),
                'pending_receipt' => (clone $baseQuery)->where('receipt_status', ReceiptStatus::PENDING)->count(),
                'pending_response' => (clone $baseQuery)->where('response_status', ResponseStatus::PENDING)->count(),
                'responded' => (clone $baseQuery)->where('response_status', '!=', ResponseStatus::PENDING)->count(),
                'approved_response' => (clone $baseQuery)->where('response_status', ResponseStatus::APPROVED)->count(),
                'in_progress_response' => (clone $baseQuery)->whereIn('response_status', [ResponseStatus::IN_PROGRESS, ResponseStatus::NEEDS_INFO])->count(),
                'rejected_response' => (clone $baseQuery)->where('response_status', ResponseStatus::REJECTED)->count(),
            ],
            'receiptFilters' => ReceiptStatus::cases(),
            'responseFilters' => ResponseStatus::cases(),
            'responseActionOptions' => [
                ResponseStatus::IN_PROGRESS,
                ResponseStatus::APPROVED,
                ResponseStatus::REJECTED,
                ResponseStatus::NEEDS_INFO,
            ],
        ]);
    }
}
