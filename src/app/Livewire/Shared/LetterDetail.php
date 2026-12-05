<?php

namespace App\Livewire\Shared;

use App\Enums\LetterStatus;
use App\Enums\ReceiptStatus;
use App\Enums\ResponseStatus;
use App\Models\LetterRequest;
use App\Services\LetterWorkflowService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Detail Surat & Riwayat Status — TUNTAS')]
class LetterDetail extends Component
{
    public LetterRequest $letterRequest;

    public function mount(LetterRequest $letterRequest): void
    {
        $this->authorize('view', $letterRequest);

        $this->letterRequest = $letterRequest->load([
            'user',
            'letterType',
            'agency',
            'attachments',
            'logs.user',
        ]);
    }

    public function statusTypeLabel(string $statusType): string
    {
        return match ($statusType) {
            LetterWorkflowService::STATUS_TYPE_MAIN => 'Alur Internal',
            LetterWorkflowService::STATUS_TYPE_RECEIPT => 'Penerimaan Instansi',
            LetterWorkflowService::STATUS_TYPE_RESPONSE => 'Respons Instansi',
            default => ucfirst($statusType),
        };
    }

    public function statusBadgeLabel(string $statusType, ?string $value): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        return match ($statusType) {
            LetterWorkflowService::STATUS_TYPE_MAIN => LetterStatus::tryFrom($value)?->label() ?? $value,
            LetterWorkflowService::STATUS_TYPE_RECEIPT => ReceiptStatus::tryFrom($value)?->label() ?? $value,
            LetterWorkflowService::STATUS_TYPE_RESPONSE => ResponseStatus::tryFrom($value)?->label() ?? $value,
            default => $value,
        };
    }

    public function statusBadgeColor(string $statusType, ?string $value): string
    {
        if ($value === null || $value === '') {
            return 'bg-slate-100 text-slate-700 border-slate-200';
        }

        return match ($statusType) {
            LetterWorkflowService::STATUS_TYPE_MAIN => LetterStatus::tryFrom($value)?->color() ?? 'bg-slate-100 text-slate-700 border-slate-200',
            LetterWorkflowService::STATUS_TYPE_RECEIPT => ReceiptStatus::tryFrom($value)?->color() ?? 'bg-slate-100 text-slate-700 border-slate-200',
            LetterWorkflowService::STATUS_TYPE_RESPONSE => ResponseStatus::tryFrom($value)?->color() ?? 'bg-slate-100 text-slate-700 border-slate-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    public function render()
    {
        return view('livewire.shared.letter-detail', [
            'backRoute' => Auth::user()->dashboardRoute(),
        ]);
    }
}
