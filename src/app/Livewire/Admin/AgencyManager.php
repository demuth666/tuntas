<?php

namespace App\Livewire\Admin;

use App\Enums\UserRole;
use App\Models\Agency;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Kelola Instansi Eksternal — TUNTAS')]
class AgencyManager extends Component
{
    use WithPagination;

    public const AGENCY_TYPES = [
        'Dinas',
        'Kecamatan',
        'Desa',
        'Lembaga',
        'Perusahaan',
        'Lainnya',
    ];

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $typeFilter = '';

    public bool $showAgencyModal = false;

    public ?int $editingAgencyId = null;

    public string $name = '';

    public string $type = 'Dinas';

    public string $address = '';

    public string $email = '';

    public string $phone = '';

    public bool $showAccountModal = false;

    public ?int $accountAgencyId = null;

    public string $accountAgencyName = '';

    public string $accountName = '';

    public string $accountEmail = '';

    public string $accountPhone = '';

    public string $accountPassword = '';

    public function mount(): void
    {
        $this->ensureAdmin();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedTypeFilter(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'typeFilter']);
        $this->resetPage();
    }

    public function openCreateAgencyModal(): void
    {
        $this->ensureAdmin();
        $this->closeModals();
        $this->type = 'Dinas';
        $this->showAgencyModal = true;
    }

    public function openEditAgencyModal(int $agencyId): void
    {
        $this->ensureAdmin();
        $agency = Agency::findOrFail($agencyId);

        $this->closeModals();
        $this->editingAgencyId = $agency->id;
        $this->name = $agency->name;
        $this->type = $agency->type ?: 'Lainnya';
        $this->address = (string) ($agency->address ?? '');
        $this->email = (string) ($agency->email ?? '');
        $this->phone = (string) ($agency->phone ?? '');
        $this->showAgencyModal = true;
    }

    public function saveAgency(): void
    {
        $this->ensureAdmin();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('agencies', 'name')->ignore($this->editingAgencyId)],
            'type' => ['required', 'string', Rule::in(self::AGENCY_TYPES)],
            'address' => ['nullable', 'string', 'max:500'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
        ], [
            'name.required' => 'Nama instansi wajib diisi.',
            'name.unique' => 'Nama instansi sudah terdaftar.',
            'email.email' => 'Format email instansi tidak valid.',
        ], [
            'name' => 'nama instansi',
            'type' => 'jenis instansi',
            'address' => 'alamat',
            'email' => 'email',
            'phone' => 'nomor telepon',
        ]);

        $payload = [
            'name' => trim($validated['name']),
            'type' => $validated['type'],
            'address' => filled($validated['address'] ?? null) ? trim((string) $validated['address']) : null,
            'email' => filled($validated['email'] ?? null) ? trim((string) $validated['email']) : null,
            'phone' => filled($validated['phone'] ?? null) ? trim((string) $validated['phone']) : null,
        ];

        if ($this->editingAgencyId) {
            $agency = Agency::findOrFail($this->editingAgencyId);
            $agency->update($payload);
            session()->flash('success', "Data instansi \"{$agency->name}\" berhasil diperbarui.");
        } else {
            $agency = Agency::create($payload);
            session()->flash('success', "Instansi baru \"{$agency->name}\" berhasil ditambahkan.");
        }

        $this->closeModals();
    }

    public function deleteAgency(int $agencyId): void
    {
        $this->ensureAdmin();

        $agency = Agency::withCount(['users', 'letterRequests'])->findOrFail($agencyId);

        if ($agency->users_count > 0 || $agency->letter_requests_count > 0) {
            session()->flash('error', "Instansi \"{$agency->name}\" tidak dapat dihapus karena masih memiliki {$agency->users_count} akun login dan {$agency->letter_requests_count} surat terkait.");

            return;
        }

        $agencyName = $agency->name;
        $agency->delete();

        session()->flash('success', "Instansi \"{$agencyName}\" berhasil dihapus.");
    }

    public function openAccountModal(int $agencyId): void
    {
        $this->ensureAdmin();
        $agency = Agency::findOrFail($agencyId);

        $this->closeModals();
        $this->accountAgencyId = $agency->id;
        $this->accountAgencyName = $agency->name;
        $this->accountName = "Operator {$agency->name}";
        $this->accountEmail = (string) ($agency->email ?? '');
        $this->accountPhone = (string) ($agency->phone ?? '');
        $this->showAccountModal = true;
    }

    public function createAccount(): void
    {
        $this->ensureAdmin();
        $agency = Agency::findOrFail($this->accountAgencyId);

        $validated = $this->validate([
            'accountName' => ['required', 'string', 'max:255'],
            'accountEmail' => ['required', 'email', 'max:255', 'unique:users,email'],
            'accountPhone' => ['nullable', 'string', 'max:30'],
            'accountPassword' => ['required', 'string', 'min:8'],
        ], [
            'accountName.required' => 'Nama akun operator instansi wajib diisi.',
            'accountEmail.required' => 'Email login wajib diisi.',
            'accountEmail.email' => 'Format email login tidak valid.',
            'accountEmail.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'accountPassword.required' => 'Password akun wajib diisi.',
            'accountPassword.min' => 'Password minimal :min karakter.',
        ], [
            'accountName' => 'nama operator',
            'accountEmail' => 'email login',
            'accountPhone' => 'nomor telepon',
            'accountPassword' => 'password',
        ]);

        User::create([
            'name' => trim($validated['accountName']),
            'email' => strtolower(trim($validated['accountEmail'])),
            'phone' => filled($validated['accountPhone'] ?? null) ? trim((string) $validated['accountPhone']) : null,
            'password' => $validated['accountPassword'],
            'role' => UserRole::INSTANSI,
            'agency_id' => $agency->id,
            'email_verified_at' => now(),
        ]);

        session()->flash('success', "Akun login instansi untuk \"{$agency->name}\" ({$validated['accountEmail']}) berhasil dibuat.");
        $this->closeModals();
    }

    public function deleteAccount(int $userId): void
    {
        $this->ensureAdmin();

        $account = User::where('role', UserRole::INSTANSI)->findOrFail($userId);

        if ($account->statusLogs()->exists()) {
            session()->flash('error', "Akun \"{$account->email}\" tidak dapat dihapus karena tercatat pada riwayat audit surat.");

            return;
        }

        $email = $account->email;
        $account->delete();

        session()->flash('success', "Akun instansi \"{$email}\" berhasil dihapus.");
    }

    public function closeModals(): void
    {
        $this->reset([
            'showAgencyModal',
            'editingAgencyId',
            'name',
            'type',
            'address',
            'email',
            'phone',
            'showAccountModal',
            'accountAgencyId',
            'accountAgencyName',
            'accountName',
            'accountEmail',
            'accountPhone',
            'accountPassword',
        ]);
        $this->type = 'Dinas';
        $this->resetValidation();
    }

    private function ensureAdmin(): void
    {
        abort_unless(Auth::user()?->isAdmin(), 403);
    }

    public function render()
    {
        $searchTerm = trim($this->search);

        $agencies = Agency::query()
            ->with(['users' => fn ($q) => $q->where('role', UserRole::INSTANSI)->orderBy('name')])
            ->withCount(['users', 'letterRequests'])
            ->when($this->typeFilter !== '', fn ($q) => $q->where('type', $this->typeFilter))
            ->when($searchTerm !== '', function ($q) use ($searchTerm): void {
                $q->where(function ($sub) use ($searchTerm): void {
                    $sub->whereLike('name', "%{$searchTerm}%")
                        ->orWhereLike('address', "%{$searchTerm}%")
                        ->orWhereLike('email', "%{$searchTerm}%");
                });
            })
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.admin.agency-manager', [
            'agencies' => $agencies,
            'agencyTypes' => self::AGENCY_TYPES,
        ]);
    }
}
