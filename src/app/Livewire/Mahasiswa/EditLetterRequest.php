<?php

namespace App\Livewire\Mahasiswa;

use App\Livewire\Concerns\HandlesLetterAttachments;
use App\Livewire\Forms\LetterRequestForm;
use App\Models\Agency;
use App\Models\LetterRequest;
use App\Models\LetterType;
use App\Services\LetterWorkflowService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Perbaiki Pengajuan Surat — TUNTAS')]
class EditLetterRequest extends Component
{
    use HandlesLetterAttachments;
    use WithFileUploads;

    public LetterRequest $letterRequest;

    public LetterRequestForm $form;

    /** @var array<int, int> */
    public array $removeAttachmentIds = [];

    public function mount(LetterRequest $letterRequest): void
    {
        $this->authorize('update', $letterRequest);

        $this->letterRequest = $letterRequest->load(['user', 'attachments', 'letterType', 'agency']);
        $this->form->fillFromLetterRequest($this->letterRequest);
    }

    public function toggleRemoveAttachment(int $attachmentId): void
    {
        $belongsToRequest = $this->letterRequest->attachments->contains('id', $attachmentId);

        if (! $belongsToRequest) {
            return;
        }

        if (in_array($attachmentId, $this->removeAttachmentIds, true)) {
            $this->removeAttachmentIds = array_values(array_diff($this->removeAttachmentIds, [$attachmentId]));
        } else {
            $this->removeAttachmentIds[] = $attachmentId;
        }
    }

    public function submit(LetterWorkflowService $workflowService): void
    {
        $this->authorize('update', $this->letterRequest);

        $this->form->validate();
        $this->validate($this->attachmentRules(), $this->attachmentMessages());

        $user = Auth::user();
        $trimmedPhone = trim($this->form->phone);

        if ($trimmedPhone !== '' && $user->phone !== $trimmedPhone) {
            $user->update(['phone' => $trimmedPhone]);
        }

        $updated = $workflowService->reviseRequest(
            letterRequest: $this->letterRequest,
            student: $user,
            data: $this->form->toPayload(),
            uploadedFiles: $this->attachments,
            removeAttachmentIds: $this->removeAttachmentIds,
        );

        session()->flash('success', 'Perbaikan pengajuan surat berhasil dikirim ulang untuk diverifikasi Admin Fakultas.');

        $this->redirectRoute('letters.show', ['letterRequest' => $updated], navigate: false);
    }

    public function render()
    {
        return view('livewire.mahasiswa.edit-letter-request', [
            'letterTypes' => LetterType::orderBy('name')->get(),
            'agencies' => Agency::orderBy('name')->get(),
        ]);
    }
}
