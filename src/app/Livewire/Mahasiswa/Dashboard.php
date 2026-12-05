<?php

namespace App\Livewire\Mahasiswa;

use App\Enums\LetterStatus;
use App\Models\LetterRequest;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Dashboard Mahasiswa — TUNTAS')]
class Dashboard extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $statusFilter = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'statusFilter']);
        $this->resetPage();
    }

    public function render()
    {
        $userId = Auth::id();
        $searchTerm = trim($this->search);

        $requests = LetterRequest::query()
            ->with(['letterType', 'agency'])
            ->withCount('attachments')
            ->where('user_id', $userId)
            ->when($this->statusFilter !== '', fn ($q) => $q->where('status', $this->statusFilter))
            ->when($searchTerm !== '', function ($q) use ($searchTerm): void {
                $q->where(function ($sub) use ($searchTerm): void {
                    $sub->whereLike('course_or_activity', "%{$searchTerm}%")
                        ->orWhereLike('letter_number', "%{$searchTerm}%")
                        ->orWhereLike('custom_agency_name', "%{$searchTerm}%")
                        ->orWhereHas('agency', fn ($agency) => $agency->whereLike('name', "%{$searchTerm}%"))
                        ->orWhereHas('letterType', fn ($type) => $type->whereLike('name', "%{$searchTerm}%"));
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10);

        $statusCounts = LetterRequest::query()
            ->where('user_id', $userId)
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $countFor = fn (array $statuses): int => collect($statuses)
            ->sum(fn (LetterStatus $status): int => (int) ($statusCounts[$status->value] ?? 0));

        return view('livewire.mahasiswa.dashboard', [
            'requests' => $requests,
            'statuses' => LetterStatus::cases(),
            'stats' => [
                'total' => (int) $statusCounts->sum(),
                'processing' => $countFor([
                    LetterStatus::SUBMITTED,
                    LetterStatus::VERIFYING,
                    LetterStatus::PROCESSING,
                    LetterStatus::AWAITING_SIGNATURE,
                    LetterStatus::READY_TO_SEND,
                ]),
                'revision' => $countFor([LetterStatus::REVISION_NEEDED]),
                'completed' => $countFor([LetterStatus::SENT, LetterStatus::ARCHIVED]),
            ],
        ]);
    }
}
