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

#[Title('Ajukan Surat Baru — TUNTAS')]
class CreateLetterRequest extends Component
{
    use HandlesLetterAttachments;
    use WithFileUploads;

    public LetterRequestForm $form;

    public function mount(): void
    {
        $this->authorize('create', LetterRequest::class);
        $this->form->fillFromUser(Auth::user());
    }

    public function submit(LetterWorkflowService $workflowService): void
    {
        $this->authorize('create', LetterRequest::class);

        $this->form->validate();
        $this->validate($this->attachmentRules(), $this->attachmentMessages());

        $user = Auth::user();
        $trimmedPhone = trim($this->form->phone);

        if ($trimmedPhone !== '' && $user->phone !== $trimmedPhone) {
            $user->update(['phone' => $trimmedPhone]);
        }

        $letterRequest = $workflowService->createRequest(
            student: $user,
            data: $this->form->toPayload(),
            uploadedFiles: $this->attachments,
        );

        session()->flash('success', 'Pengajuan surat berhasil dikirim dan sedang menunggu verifikasi Admin Fakultas.');

        $this->redirectRoute('letters.show', ['letterRequest' => $letterRequest], navigate: false);
    }

    public function render()
    {
        return view('livewire.mahasiswa.create-letter-request', [
            'letterTypes' => LetterType::active()->orderBy('name')->get(),
            'agencies' => Agency::orderBy('name')->get(),
        ]);
    }
}
