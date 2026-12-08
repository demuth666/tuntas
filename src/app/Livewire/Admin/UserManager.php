<?php

namespace App\Livewire\Admin;

use App\Enums\UserRole;
use App\Models\Agency;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Kelola Pengguna — TUNTAS')]
class UserManager extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $roleFilter = '';

    public bool $showModal = false;

    public ?int $editingUserId = null;

    public string $name = '';

    public string $email = '';

    public string $role = UserRole::MAHASISWA->value;

    public string $nim = '';

    public string $prodi = '';

    public string $phone = '';

    public string $agency_id = '';

    public string $password = '';

    public function mount(): void
    {
        Gate::authorize('viewAny', User::class);
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedRoleFilter(): void
    {
        $this->resetPage();
    }

    public function updatedRole(string $value): void
    {
        if ($value === UserRole::MAHASISWA->value) {
            $this->agency_id = '';
            $this->resetErrorBag(['agency_id']);
        } elseif ($value === UserRole::INSTANSI->value) {
            $this->nim = '';
            $this->prodi = '';
            $this->resetErrorBag(['nim', 'prodi']);
        } else {
            $this->nim = '';
            $this->prodi = '';
            $this->agency_id = '';
            $this->resetErrorBag(['nim', 'prodi', 'agency_id']);
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'roleFilter']);
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        Gate::authorize('create', User::class);

        $this->closeModal();
        $this->role = UserRole::MAHASISWA->value;
        $this->showModal = true;
    }

    public function openEditModal(int $userId): void
    {
        $user = User::findOrFail($userId);
        Gate::authorize('update', $user);

        $this->closeModal();
        $this->editingUserId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = ($user->role ?? UserRole::MAHASISWA)->value;
        $this->nim = (string) ($user->nim ?? '');
        $this->prodi = (string) ($user->prodi ?? '');
        $this->phone = (string) ($user->phone ?? '');
        $this->agency_id = $user->agency_id ? (string) $user->agency_id : '';
        $this->password = '';
        $this->showModal = true;
    }

    public function save(): void
    {
        $editingUser = null;

        if ($this->editingUserId !== null) {
            $editingUser = User::findOrFail($this->editingUserId);
            Gate::authorize('update', $editingUser);
        } else {
            Gate::authorize('create', User::class);
        }

        $this->name = trim($this->name);
        $this->email = Str::lower(trim($this->email));
        $this->nim = trim($this->nim);
        $this->prodi = trim($this->prodi);
        $this->phone = trim($this->phone);

        if ($editingUser !== null && $editingUser->id === Auth::id() && $this->role !== UserRole::ADMIN->value) {
            $this->addError('role', 'Anda tidak dapat mengubah peran akun Anda sendiri dari Admin Fakultas.');

            return;
        }

        $isMahasiswa = $this->role === UserRole::MAHASISWA->value;
        $isInstansi = $this->role === UserRole::INSTANSI->value;

        $rules = [
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->editingUserId)],
            'role' => ['required', 'string', Rule::in(array_column(UserRole::cases(), 'value'))],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => $this->editingUserId !== null
                ? ['nullable', 'string', 'min:8']
                : ['required', 'string', 'min:8'],
        ];

        if ($isMahasiswa) {
            $rules['nim'] = [
                'required',
                'string',
                'min:5',
                'max:30',
                'regex:/^[A-Za-z0-9._-]+$/',
                Rule::unique('users', 'nim')->ignore($this->editingUserId),
            ];
            $rules['prodi'] = ['required', 'string', 'min:2', 'max:150'];
        }

        if ($isInstansi) {
            $rules['agency_id'] = ['required', 'integer', 'exists:agencies,id'];
        }

        $validated = $this->validate($rules, [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal :min karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'role.required' => 'Peran pengguna wajib dipilih.',
            'role.in' => 'Peran pengguna tidak valid.',
            'nim.required' => 'NIM wajib diisi untuk pengguna mahasiswa.',
            'nim.min' => 'NIM minimal :min karakter.',
            'nim.regex' => 'NIM hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung tanpa spasi.',
            'nim.unique' => 'NIM ini sudah terdaftar pada akun lain.',
            'prodi.required' => 'Program studi wajib diisi untuk pengguna mahasiswa.',
            'agency_id.required' => 'Instansi tujuan wajib dipilih untuk akun instansi.',
            'agency_id.exists' => 'Instansi yang dipilih tidak ditemukan.',
            'password.required' => 'Kata sandi wajib diisi untuk pengguna baru.',
            'password.min' => 'Kata sandi minimal :min karakter.',
        ], [
            'name' => 'nama lengkap',
            'email' => 'email',
            'role' => 'peran',
            'nim' => 'NIM',
            'prodi' => 'program studi',
            'phone' => 'nomor telepon',
            'agency_id' => 'instansi',
            'password' => 'kata sandi',
        ]);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => UserRole::from($validated['role']),
            'phone' => filled($validated['phone'] ?? null) ? $validated['phone'] : null,
            'nim' => $isMahasiswa ? $validated['nim'] : null,
            'prodi' => $isMahasiswa ? $validated['prodi'] : null,
            'agency_id' => $isInstansi ? (int) $validated['agency_id'] : null,
        ];

        if (filled($validated['password'] ?? null)) {
            $payload['password'] = $validated['password'];
        }

        if ($editingUser !== null) {
            $editingUser->update($payload);
            session()->flash('success', "Data pengguna \"{$editingUser->name}\" berhasil diperbarui.");
        } else {
            $createdUser = User::create($payload);
            $createdUser->forceFill(['email_verified_at' => now()])->save();
            session()->flash('success', "Pengguna baru \"{$createdUser->name}\" ({$createdUser->role->label()}) berhasil ditambahkan.");
        }

        $this->closeModal();
    }

    public function deleteUser(int $userId): void
    {
        Gate::authorize('viewAny', User::class);

        $user = User::withCount(['letterRequests', 'statusLogs'])->findOrFail($userId);

        if ($user->id === Auth::id()) {
            session()->flash('error', 'Anda tidak dapat menghapus akun Anda sendiri.');

            return;
        }

        Gate::authorize('delete', $user);

        if ($user->letter_requests_count > 0 || $user->status_logs_count > 0) {
            session()->flash(
                'error',
                "Pengguna \"{$user->name}\" tidak dapat dihapus karena masih memiliki {$user->letter_requests_count} pengajuan surat dan {$user->status_logs_count} catatan riwayat audit."
            );

            return;
        }

        $userName = $user->name;
        $user->delete();

        session()->flash('success', "Pengguna \"{$userName}\" berhasil dihapus.");
    }

    public function closeModal(): void
    {
        $this->reset([
            'showModal',
            'editingUserId',
            'name',
            'email',
            'role',
            'nim',
            'prodi',
            'phone',
            'agency_id',
            'password',
        ]);
        $this->role = UserRole::MAHASISWA->value;
        $this->resetValidation();
    }

    public function render()
    {
        $searchTerm = trim($this->search);

        $users = User::query()
            ->with('agency')
            ->withCount(['letterRequests', 'statusLogs'])
            ->when($this->roleFilter !== '', fn ($q) => $q->where('role', $this->roleFilter))
            ->when($searchTerm !== '', function ($q) use ($searchTerm): void {
                $q->where(function ($sub) use ($searchTerm): void {
                    $sub->whereLike('name', "%{$searchTerm}%")
                        ->orWhereLike('email', "%{$searchTerm}%")
                        ->orWhereLike('nim', "%{$searchTerm}%")
                        ->orWhereLike('prodi', "%{$searchTerm}%")
                        ->orWhereLike('phone', "%{$searchTerm}%")
                        ->orWhereHas('agency', fn ($agencyQuery) => $agencyQuery->whereLike('name', "%{$searchTerm}%"));
                });
            })
            ->orderByRaw("CASE role WHEN 'admin' THEN 1 WHEN 'instansi' THEN 2 ELSE 3 END")
            ->orderBy('name')
            ->paginate(10);

        $roleCounts = User::query()
            ->toBase()
            ->selectRaw('role, count(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        $stats = [
            'total' => (int) $roleCounts->sum(),
            'admin' => (int) ($roleCounts[UserRole::ADMIN->value] ?? 0),
            'mahasiswa' => (int) ($roleCounts[UserRole::MAHASISWA->value] ?? 0),
            'instansi' => (int) ($roleCounts[UserRole::INSTANSI->value] ?? 0),
        ];

        return view('livewire.admin.user-manager', [
            'users' => $users,
            'roles' => UserRole::cases(),
            'agencies' => Agency::orderBy('name')->get(['id', 'name', 'type']),
            'stats' => $stats,
            'isEditingSelf' => $this->editingUserId !== null && $this->editingUserId === Auth::id(),
        ]);
    }
}
