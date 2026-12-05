<?php

namespace App\Livewire\Admin;

use App\Enums\LetterStatus;
use App\Enums\ReceiptStatus;
use App\Enums\ResponseStatus;
use App\Models\Agency;
use App\Models\LetterRequest;
use App\Models\LetterType;
use Carbon\Carbon;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

#[Title('Arsip Digital — TUNTAS')]
class ArchiveIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $agencyFilter = '';

    #[Url(except: '')]
    public string $letterTypeFilter = '';

    #[Url(except: '')]
    public string $dateFrom = '';

    #[Url(except: '')]
    public string $dateTo = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedAgencyFilter(): void
    {
        $this->resetPage();
    }

    public function updatedLetterTypeFilter(): void
    {
        $this->resetPage();
    }

    public function updatedDateFrom(): void
    {
        $this->resetPage();
    }

    public function updatedDateTo(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'agencyFilter', 'letterTypeFilter', 'dateFrom', 'dateTo']);
        $this->resetPage();
    }

    private function parseBoundaryDate(string $value, bool $endOfDay): ?Carbon
    {
        $trimmed = trim($value);

        if ($trimmed === '') {
            return null;
        }

        try {
            $parsed = Carbon::parse($trimmed);

            return $endOfDay ? $parsed->endOfDay() : $parsed->startOfDay();
        } catch (Throwable) {
            return null;
        }
    }

    public function render()
    {
        $searchTerm = trim($this->search);
        $fromDate = $this->parseBoundaryDate($this->dateFrom, false);
        $toDate = $this->parseBoundaryDate($this->dateTo, true);

        $baseQuery = LetterRequest::query()
            ->where('status', LetterStatus::ARCHIVED);

        $archives = (clone $baseQuery)
            ->with(['user', 'letterType', 'agency'])
            ->withCount('attachments')
            ->when($this->agencyFilter !== '', fn ($q) => $q->where('agency_id', (int) $this->agencyFilter))
            ->when($this->letterTypeFilter !== '', fn ($q) => $q->where('letter_type_id', (int) $this->letterTypeFilter))
            ->when($fromDate !== null, fn ($q) => $q->where('archived_at', '>=', $fromDate))
            ->when($toDate !== null, fn ($q) => $q->where('archived_at', '<=', $toDate))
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
            ->orderByDesc('archived_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.admin.archive-index', [
            'archives' => $archives,
            'stats' => [
                'total_archived' => (clone $baseQuery)->count(),
                'received_count' => (clone $baseQuery)->where('receipt_status', ReceiptStatus::RECEIVED)->count(),
                'approved_count' => (clone $baseQuery)->where('response_status', ResponseStatus::APPROVED)->count(),
                'with_response_file' => (clone $baseQuery)->whereNotNull('response_file_path')->count(),
            ],
            'agencies' => Agency::orderBy('name')->get(),
            'letterTypes' => LetterType::orderBy('name')->get(),
        ]);
    }
}
