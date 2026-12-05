<?php

namespace App\Livewire\Concerns;

trait HandlesLetterAttachments
{
    /** @var array<int, mixed> */
    public array $attachments = [];

    /**
     * @return array<string, mixed>
     */
    protected function attachmentRules(): array
    {
        return [
            'attachments' => ['array', 'max:5'],
            'attachments.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function attachmentMessages(): array
    {
        return [
            'attachments.max' => 'Maksimal 5 file lampiran dapat diunggah sekaligus.',
            'attachments.*.file' => 'Lampiran harus berupa berkas yang valid.',
            'attachments.*.mimes' => 'Format lampiran harus berupa PDF, JPG, JPEG, atau PNG.',
            'attachments.*.max' => 'Ukuran setiap lampiran maksimal 5 MB.',
        ];
    }

    public function updatedAttachments(): void
    {
        $this->validate($this->attachmentRules(), $this->attachmentMessages());
    }

    public function removeNewAttachment(int $index): void
    {
        if (! array_key_exists($index, $this->attachments)) {
            return;
        }

        unset($this->attachments[$index]);
        $this->attachments = array_values($this->attachments);
        $this->resetValidation('attachments');
    }

    public function addGroupMember(): void
    {
        $this->form->addGroupMember();
    }

    public function removeGroupMember(int $index): void
    {
        $this->form->removeGroupMember($index);
    }

    public function setAgencyMode(string $mode): void
    {
        $this->form->switchAgencyMode($mode);
    }
}
