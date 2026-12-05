<?php

namespace App\Livewire\Admin;

use App\Models\LetterType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Kelola Jenis Surat — TUNTAS')]
class LetterTypeManager extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $statusFilter = '';

    public bool $showModal = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $code = '';

    public string $description = '';

    public bool $is_active = true;

    public function mount(): void
    {
        $this->ensureAdmin();
    }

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

    public function openCreateModal(): void
    {
        $this->ensureAdmin();
        $this->closeModal();
        $this->is_active = true;
        $this->showModal = true;
    }

    public function openEditModal(int $letterTypeId): void
    {
        $this->ensureAdmin();
        $letterType = LetterType::findOrFail($letterTypeId);

        $this->closeModal();
        $this->editingId = $letterType->id;
        $this->name = $letterType->name;
        $this->code = $letterType->code;
        $this->description = (string) ($letterType->description ?? '');
        $this->is_active = (bool) $letterType->is_active;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->ensureAdmin();
        $this->code = strtoupper(trim($this->code));

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', Rule::unique('letter_types', 'code')->ignore($this->editingId)],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['boolean'],
        ], [
            'name.required' => 'Nama jenis surat wajib diisi.',
            'code.required' => 'Kode surat wajib diisi.',
            'code.unique' => 'Kode surat sudah digunakan oleh jenis surat lain.',
        ], [
            'name' => 'nama jenis surat',
            'code' => 'kode surat',
            'description' => 'deskripsi',
            'is_active' => 'status aktif',
        ]);

        $payload = [
            'name' => trim($validated['name']),
            'code' => strtoupper(trim($validated['code'])),
            'description' => filled($validated['description'] ?? null) ? trim((string) $validated['description']) : null,
            'is_active' => (bool) $validated['is_active'],
        ];

        if ($this->editingId) {
            $letterType = LetterType::findOrFail($this->editingId);
            $letterType->update($payload);
            session()->flash('success', "Jenis surat \"{$letterType->name}\" berhasil diperbarui.");
        } else {
            $letterType = LetterType::create($payload);
            session()->flash('success', "Jenis surat \"{$letterType->name}\" berhasil ditambahkan.");
        }

        $this->closeModal();
    }

    public function toggleActive(int $letterTypeId): void
    {
        $this->ensureAdmin();
        $letterType = LetterType::findOrFail($letterTypeId);

        $letterType->update([
            'is_active' => ! $letterType->is_active,
        ]);

        $statusLabel = $letterType->is_active ? 'diaktifkan' : 'dinonaktifkan';
        session()->flash('success', "Jenis surat \"{$letterType->name}\" berhasil {$statusLabel}.");
    }

    public function deleteLetterType(int $letterTypeId): void
    {
        $this->ensureAdmin();
        $letterType = LetterType::withCount('letterRequests')->findOrFail($letterTypeId);

        if ($letterType->letter_requests_count > 0) {
            session()->flash('error', "Jenis surat \"{$letterType->name}\" tidak dapat dihapus karena sudah digunakan pada {$letterType->letter_requests_count} pengajuan. Nonaktifkan jika tidak lagi ditawarkan.");

            return;
        }

        $name = $letterType->name;
        $letterType->delete();

        session()->flash('success', "Jenis surat \"{$name}\" berhasil dihapus.");
    }

    public function closeModal(): void
    {
        $this->reset(['showModal', 'editingId', 'name', 'code', 'description', 'is_active']);
        $this->is_active = true;
        $this->resetValidation();
    }

    private function ensureAdmin(): void
    {
        abort_unless(Auth::user()?->isAdmin(), 403);
    }

    public function render()
    {
        $searchTerm = trim($this->search);

        $letterTypes = LetterType::query()
            ->withCount('letterRequests')
            ->when($this->statusFilter === 'active', fn ($q) => $q->where('is_active', true))
            ->when($this->statusFilter === 'inactive', fn ($q) => $q->where('is_active', false))
            ->when($searchTerm !== '', function ($q) use ($searchTerm): void {
                $q->where(function ($sub) use ($searchTerm): void {
                    $sub->whereLike('name', "%{$searchTerm}%")
                        ->orWhereLike('code', "%{$searchTerm}%");
                });
            })
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.admin.letter-type-manager', [
            'letterTypes' => $letterTypes,
        ]);
    }
}
