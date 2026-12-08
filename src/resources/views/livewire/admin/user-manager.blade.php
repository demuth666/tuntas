<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-[#1E4287] hover:text-[#0F2347]">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Dashboard
            </a>
            <h1 class="mt-2 text-2xl sm:text-3xl font-semibold tracking-tight text-[#0F2347]">
                Manajemen Pengguna
            </h1>
            <p class="mt-1 text-sm text-[#4B5565]">
                Kelola akun Admin Fakultas, Mahasiswa, dan operator Instansi Eksternal.
            </p>
        </div>

        <button
            type="button"
            wire:click="openCreateModal"
            class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#0F2347] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#163264] active:scale-[0.98] transition-[background-color,transform] duration-150 cursor-pointer shrink-0"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Tambah pengguna
        </button>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
            {{ session('error') }}
        </div>
    @endif

    {{-- Summary Stats --}}
    <div class="bg-white rounded-xl border border-[#0F2347]/10 shadow-xs grid grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-[#0F2347]/8">
        <div class="p-4 sm:p-5">
            <p class="text-xs text-[#6B7487]">Total pengguna</p>
            <p class="mt-2 text-2xl leading-none font-semibold tabular-nums text-[#0F2347]">{{ $stats['total'] }}</p>
        </div>
        <div class="p-4 sm:p-5">
            <p class="text-xs text-[#6B7487]">Admin Fakultas</p>
            <p class="mt-2 text-2xl leading-none font-semibold tabular-nums text-[#0F2347]">{{ $stats['admin'] }}</p>
        </div>
        <div class="p-4 sm:p-5">
            <p class="text-xs text-[#6B7487]">Mahasiswa</p>
            <p class="mt-2 text-2xl leading-none font-semibold tabular-nums text-[#0F2347]">{{ $stats['mahasiswa'] }}</p>
        </div>
        <div class="p-4 sm:p-5">
            <p class="text-xs text-[#6B7487]">Instansi Eksternal</p>
            <p class="mt-2 text-2xl leading-none font-semibold tabular-nums text-[#0F2347]">{{ $stats['instansi'] }}</p>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-xl border border-[#0F2347]/10 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-[#0F2347]/8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex flex-col sm:flex-row gap-2.5 flex-1">
                <input
                    wire:model.live.debounce.300ms="search"
                    type="search"
                    placeholder="Cari nama, email, NIM, prodi, atau instansi..."
                    class="w-full sm:w-80 rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2 text-sm text-[#111827] placeholder-[#6B7487] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                >

                <select
                    wire:model.live="roleFilter"
                    aria-label="Filter peran pengguna"
                    class="w-full sm:w-48 rounded-lg border border-slate-200 bg-[#F5F7FA] px-3 py-2 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                >
                    <option value="">Semua peran</option>
                    @foreach ($roles as $userRole)
                        <option value="{{ $userRole->value }}">{{ $userRole->label() }}</option>
                    @endforeach
                </select>

                @if ($search !== '' || $roleFilter !== '')
                    <button
                        type="button"
                        wire:click="resetFilters"
                        class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-[#4B5565] hover:bg-slate-50 cursor-pointer"
                    >
                        Reset
                    </button>
                @endif
            </div>
        </div>

        @if ($users->isEmpty())
            <div class="p-12 text-center">
                <p class="text-sm font-semibold text-[#0F2347]">Tidak ada pengguna yang cocok</p>
                <p class="mt-1 text-xs text-[#6B7487]">Tambahkan pengguna baru atau ubah kata kunci pencarian.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#0F2347]/8">
                    <thead class="bg-[#F5F7FA]">
                        <tr>
                            <th scope="col" class="px-5 py-3 text-left text-xs font-semibold text-[#4B5565]">Pengguna</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-[#4B5565]">Peran</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-[#4B5565]">Identitas / Instansi</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-[#4B5565]">Aktivitas</th>
                            <th scope="col" class="px-5 py-3 text-right text-xs font-semibold text-[#4B5565]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#0F2347]/8 bg-white">
                        @foreach ($users as $user)
                            <tr wire:key="user-row-{{ $user->id }}" class="hover:bg-[#F5F7FA]/70 transition-colors duration-100">
                                <td class="px-5 py-4 align-top">
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-semibold text-[#0F2347]">{{ $user->name }}</span>
                                        @if ($user->id === auth()->id())
                                            <span class="inline-flex items-center rounded-md border border-sky-200 bg-sky-50 px-1.5 py-0.5 text-[10px] font-semibold text-sky-800">
                                                Anda
                                            </span>
                                        @endif
                                    </div>
                                    <p class="mt-0.5 text-xs text-[#4B5565]">{{ $user->email }}</p>
                                    @if ($user->phone)
                                        <p class="mt-0.5 text-xs text-[#6B7487] tabular-nums">{{ $user->phone }}</p>
                                    @endif
                                </td>

                                <td class="px-4 py-4 align-top whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-md border px-2.5 py-1 text-xs font-medium {{ $user->role->color() }}">
                                        {{ $user->role->label() }}
                                    </span>
                                </td>

                                <td class="px-4 py-4 align-top text-xs text-[#4B5565]">
                                    @if ($user->isMahasiswa())
                                        <p class="font-mono font-medium text-[#0F2347] tabular-nums">{{ $user->nim ?: '-' }}</p>
                                        <p class="mt-0.5 text-[#6B7487]">{{ $user->prodi ?: 'Program studi belum diisi' }}</p>
                                    @elseif ($user->isInstansi())
                                        @if ($user->agency)
                                            <p class="font-medium text-[#0F2347]">{{ $user->agency->name }}</p>
                                            <p class="mt-0.5 text-[#6B7487]">{{ $user->agency->type }}</p>
                                        @else
                                            <span class="italic text-[#6B7487]">Belum terhubung ke instansi</span>
                                        @endif
                                    @else
                                        <span class="text-[#6B7487]">Administrator Portal</span>
                                    @endif
                                </td>

                                <td class="px-4 py-4 align-top whitespace-nowrap text-xs text-[#4B5565] tabular-nums">
                                    @if ($user->isMahasiswa())
                                        <span>{{ $user->letter_requests_count }} pengajuan</span>
                                    @else
                                        <span>{{ $user->status_logs_count }} catatan log</span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 align-top whitespace-nowrap text-right">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                        <button
                                            type="button"
                                            wire:click="openEditModal({{ $user->id }})"
                                            class="inline-flex items-center rounded-lg border border-[#0F2347]/15 bg-white px-3 py-1.5 text-xs font-medium text-[#0F2347] hover:bg-[#EFF6FF] cursor-pointer"
                                        >
                                            Edit
                                        </button>

                                        @if ($user->id !== auth()->id())
                                            <button
                                                type="button"
                                                wire:click="deleteUser({{ $user->id }})"
                                                wire:confirm="Hapus akun pengguna {{ $user->name }} ({{ $user->email }})?"
                                                class="inline-flex items-center rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-medium text-rose-700 hover:bg-rose-100 cursor-pointer"
                                            >
                                                Hapus
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="px-5 py-4 border-t border-[#0F2347]/8 bg-white">
                    {{ $users->links() }}
                </div>
            @endif
        @endif
    </div>

    {{-- Modal: Create / Edit User --}}
    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-[#0F2347]/50 backdrop-blur-xs p-4" role="dialog" aria-modal="true">
            <div class="w-full max-w-lg max-h-[90vh] flex flex-col rounded-2xl bg-white border border-[#0F2347]/15 shadow-xl overflow-hidden">
                <div class="px-6 py-4 bg-[#0F2347] text-white flex items-center justify-between shrink-0">
                    <h3 class="text-base font-semibold">
                        {{ $editingUserId ? 'Edit Data Pengguna' : 'Tambah Pengguna Baru' }}
                    </h3>
                    <button type="button" wire:click="closeModal" class="rounded-lg p-1 text-sky-200 hover:bg-white/10 cursor-pointer" aria-label="Tutup">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="p-6 space-y-4 overflow-y-auto">
                    <div>
                        <label for="userRole" class="block text-xs font-semibold text-[#0F2347]">
                            Peran Pengguna <span class="text-rose-600">*</span>
                        </label>
                        <select
                            id="userRole"
                            wire:model.live="role"
                            @disabled($isEditingSelf)
                            class="mt-1 w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15 disabled:opacity-60 disabled:cursor-not-allowed"
                        >
                            @foreach ($roles as $userRole)
                                <option value="{{ $userRole->value }}">{{ $userRole->label() }}</option>
                            @endforeach
                        </select>
                        @if ($isEditingSelf)
                            <p class="mt-1 text-xs text-[#6B7487]">Peran akun Anda sendiri tidak dapat diubah dari Admin Fakultas.</p>
                        @endif
                        @error('role')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="userName" class="block text-xs font-semibold text-[#0F2347]">
                            Nama Lengkap <span class="text-rose-600">*</span>
                        </label>
                        <input
                            id="userName"
                            type="text"
                            wire:model="name"
                            placeholder="Nama lengkap pengguna"
                            class="mt-1 w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                        >
                        @error('name')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="userEmail" class="block text-xs font-semibold text-[#0F2347]">
                                Email Login <span class="text-rose-600">*</span>
                            </label>
                            <input
                                id="userEmail"
                                type="email"
                                wire:model="email"
                                placeholder="nama@kampus.ac.id"
                                class="mt-1 w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                            >
                            @error('email')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="userPhone" class="block text-xs font-semibold text-[#0F2347]">
                                No. HP / WA
                            </label>
                            <input
                                id="userPhone"
                                type="text"
                                wire:model="phone"
                                placeholder="081234567890"
                                class="mt-1 w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2 text-sm text-[#111827] tabular-nums focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                            >
                            @error('phone')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    @if ($role === \App\Enums\UserRole::MAHASISWA->value)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="userNim" class="block text-xs font-semibold text-[#0F2347]">
                                    NIM <span class="text-rose-600">*</span>
                                </label>
                                <input
                                    id="userNim"
                                    type="text"
                                    wire:model="nim"
                                    placeholder="22011001"
                                    class="mt-1 w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2 text-sm text-[#111827] tabular-nums focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                                >
                                @error('nim')
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="userProdi" class="block text-xs font-semibold text-[#0F2347]">
                                    Program Studi <span class="text-rose-600">*</span>
                                </label>
                                <input
                                    id="userProdi"
                                    type="text"
                                    wire:model="prodi"
                                    placeholder="Contoh: Ilmu Komunikasi"
                                    class="mt-1 w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                                >
                                @error('prodi')
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    @endif

                    @if ($role === \App\Enums\UserRole::INSTANSI->value)
                        <div>
                            <label for="userAgency" class="block text-xs font-semibold text-[#0F2347]">
                                Instansi Eksternal <span class="text-rose-600">*</span>
                            </label>
                            <select
                                id="userAgency"
                                wire:model="agency_id"
                                class="mt-1 w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                            >
                                <option value="">Pilih instansi...</option>
                                @foreach ($agencies as $agency)
                                    <option value="{{ $agency->id }}">{{ $agency->name }} ({{ $agency->type }})</option>
                                @endforeach
                            </select>
                            @if ($agencies->isEmpty())
                                <p class="mt-1 text-xs text-amber-700">
                                    Belum ada instansi terdaftar. Tambahkan terlebih dahulu di menu
                                    <a href="{{ route('admin.agencies') }}" class="underline font-medium">Instansi</a>.
                                </p>
                            @endif
                            @error('agency_id')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    <div x-data="{ showPassword: false }">
                        <label for="userPassword" class="block text-xs font-semibold text-[#0F2347]">
                            Kata Sandi
                            @if (! $editingUserId)
                                <span class="text-rose-600">*</span>
                            @endif
                        </label>
                        <div class="relative mt-1">
                            <input
                                id="userPassword"
                                :type="showPassword ? 'text' : 'password'"
                                wire:model="password"
                                autocomplete="new-password"
                                placeholder="{{ $editingUserId ? 'Kosongkan jika tidak ingin mengubah kata sandi' : 'Minimal 8 karakter' }}"
                                class="w-full rounded-lg border border-slate-200 bg-[#F5F7FA] pl-3.5 pr-10 py-2 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-[#6B7487] hover:text-[#0F2347] cursor-pointer"
                                aria-label="Tampilkan atau sembunyikan kata sandi"
                            >
                                <svg x-show="!showPassword" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="showPassword" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                        <button type="button" wire:click="closeModal" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-[#4B5565] hover:bg-slate-50 cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled" class="rounded-lg bg-[#0F2347] px-4 py-2 text-xs font-semibold text-white hover:bg-[#163264] cursor-pointer">
                            {{ $editingUserId ? 'Simpan Perubahan' : 'Tambah Pengguna' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
