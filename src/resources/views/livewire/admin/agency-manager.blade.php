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
                Manajemen Instansi Eksternal
            </h1>
            <p class="mt-1 text-sm text-[#4B5565]">
                Kelola daftar mitra instansi tujuan dan akun login portal untuk masing-masing instansi.
            </p>
        </div>

        <button
            type="button"
            wire:click="openCreateAgencyModal"
            class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#0F2347] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#163264] active:scale-[0.98] transition-[background-color,transform] duration-150 cursor-pointer shrink-0"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Tambah instansi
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

    {{-- Table Card --}}
    <div class="bg-white rounded-xl border border-[#0F2347]/10 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-[#0F2347]/8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex flex-col sm:flex-row gap-2.5 flex-1">
                <input
                    wire:model.live.debounce.300ms="search"
                    type="search"
                    placeholder="Cari nama instansi, alamat, atau email..."
                    class="w-full sm:w-72 rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2 text-sm text-[#111827] placeholder-[#6B7487] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                >

                <select
                    wire:model.live="typeFilter"
                    aria-label="Filter jenis instansi"
                    class="w-full sm:w-48 rounded-lg border border-slate-200 bg-[#F5F7FA] px-3 py-2 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                >
                    <option value="">Semua jenis</option>
                    @foreach ($agencyTypes as $agencyType)
                        <option value="{{ $agencyType }}">{{ $agencyType }}</option>
                    @endforeach
                </select>

                @if ($search !== '' || $typeFilter !== '')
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

        @if ($agencies->isEmpty())
            <div class="p-12 text-center">
                <p class="text-sm font-semibold text-[#0F2347]">Belum ada data instansi yang cocok</p>
                <p class="mt-1 text-xs text-[#6B7487]">Tambahkan instansi baru atau ubah kata kunci pencarian.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#0F2347]/8">
                    <thead class="bg-[#F5F7FA]">
                        <tr>
                            <th scope="col" class="px-5 py-3 text-left text-xs font-semibold text-[#4B5565]">Instansi</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-[#4B5565]">Kontak &amp; Alamat</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-[#4B5565]">Akun Login Instansi</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-[#4B5565]">Surat</th>
                            <th scope="col" class="px-5 py-3 text-right text-xs font-semibold text-[#4B5565]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#0F2347]/8 bg-white">
                        @foreach ($agencies as $agency)
                            <tr wire:key="agency-row-{{ $agency->id }}" class="hover:bg-[#F5F7FA]/70 transition-colors duration-100">
                                <td class="px-5 py-4 align-top">
                                    <div class="text-sm font-semibold text-[#0F2347]">{{ $agency->name }}</div>
                                    <span class="mt-1 inline-flex items-center rounded-md border border-slate-200 bg-[#F5F7FA] px-2 py-0.5 text-[11px] font-medium text-[#4B5565]">
                                        {{ $agency->type }}
                                    </span>
                                </td>

                                <td class="px-4 py-4 align-top text-xs text-[#4B5565] space-y-1">
                                    <p>{{ $agency->address ?: 'Alamat belum diisi' }}</p>
                                    @if ($agency->email || $agency->phone)
                                        <p class="text-[#6B7487] tabular-nums">
                                            {{ $agency->email ?: '-' }}
                                            @if ($agency->phone)
                                                &middot; {{ $agency->phone }}
                                            @endif
                                        </p>
                                    @endif
                                </td>

                                <td class="px-4 py-4 align-top">
                                    @if ($agency->users->isEmpty())
                                        <span class="text-xs text-[#6B7487] italic">Belum ada akun login</span>
                                    @else
                                        <ul class="space-y-1.5">
                                            @foreach ($agency->users as $account)
                                                <li class="flex items-center justify-between gap-2 rounded-lg border border-slate-200 bg-[#F5F7FA] px-2.5 py-1.5 text-xs">
                                                    <div class="min-w-0">
                                                        <p class="font-medium text-[#0F2347] truncate">{{ $account->name }}</p>
                                                        <p class="text-[11px] text-[#6B7487] truncate">{{ $account->email }}</p>
                                                    </div>
                                                    <button
                                                        type="button"
                                                        wire:click="deleteAccount({{ $account->id }})"
                                                        wire:confirm="Hapus akun login {{ $account->email }}?"
                                                        class="shrink-0 text-[11px] font-medium text-rose-700 hover:underline cursor-pointer"
                                                    >
                                                        Hapus
                                                    </button>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </td>

                                <td class="px-4 py-4 align-top whitespace-nowrap text-sm font-medium text-[#0F2347] tabular-nums">
                                    {{ $agency->letter_requests_count }}
                                </td>

                                <td class="px-5 py-4 align-top whitespace-nowrap text-right">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                        <button
                                            type="button"
                                            wire:click="openAccountModal({{ $agency->id }})"
                                            class="inline-flex items-center rounded-lg bg-[#0F2347] px-3 py-1.5 text-xs font-medium text-white hover:bg-[#163264] cursor-pointer"
                                        >
                                            Buat Akun
                                        </button>
                                        <button
                                            type="button"
                                            wire:click="openEditAgencyModal({{ $agency->id }})"
                                            class="inline-flex items-center rounded-lg border border-[#0F2347]/15 bg-white px-3 py-1.5 text-xs font-medium text-[#0F2347] hover:bg-[#EFF6FF] cursor-pointer"
                                        >
                                            Edit
                                        </button>
                                        <button
                                            type="button"
                                            wire:click="deleteAgency({{ $agency->id }})"
                                            wire:confirm="Hapus instansi {{ $agency->name }}?"
                                            class="inline-flex items-center rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-medium text-rose-700 hover:bg-rose-100 cursor-pointer"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($agencies->hasPages())
                <div class="px-5 py-4 border-t border-[#0F2347]/8 bg-white">
                    {{ $agencies->links() }}
                </div>
            @endif
        @endif
    </div>

    {{-- Modal: Create / Edit Agency --}}
    @if ($showAgencyModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-[#0F2347]/50 backdrop-blur-xs p-4" role="dialog" aria-modal="true">
            <div class="w-full max-w-lg rounded-2xl bg-white border border-[#0F2347]/15 shadow-xl overflow-hidden">
                <div class="px-6 py-4 bg-[#0F2347] text-white flex items-center justify-between">
                    <h3 class="text-base font-semibold">
                        {{ $editingAgencyId ? 'Edit Data Instansi' : 'Tambah Instansi Eksternal' }}
                    </h3>
                    <button type="button" wire:click="closeModals" class="rounded-lg p-1 text-sky-200 hover:bg-white/10 cursor-pointer" aria-label="Tutup">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="saveAgency" class="p-6 space-y-4">
                    <div>
                        <label for="agencyName" class="block text-xs font-semibold text-[#0F2347]">
                            Nama Instansi <span class="text-rose-600">*</span>
                        </label>
                        <input
                            id="agencyName"
                            type="text"
                            wire:model="name"
                            placeholder="Contoh: Dinas Pendidikan Kota"
                            class="mt-1 w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                        >
                        @error('name')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="agencyType" class="block text-xs font-semibold text-[#0F2347]">
                            Jenis Instansi <span class="text-rose-600">*</span>
                        </label>
                        <select
                            id="agencyType"
                            wire:model="type"
                            class="mt-1 w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                        >
                            @foreach ($agencyTypes as $agencyType)
                                <option value="{{ $agencyType }}">{{ $agencyType }}</option>
                            @endforeach
                        </select>
                        @error('type')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="agencyEmail" class="block text-xs font-semibold text-[#0F2347]">Email Instansi</label>
                            <input
                                id="agencyEmail"
                                type="email"
                                wire:model="email"
                                placeholder="humas@instansi.go.id"
                                class="mt-1 w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                            >
                            @error('email')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="agencyPhone" class="block text-xs font-semibold text-[#0F2347]">Telepon</label>
                            <input
                                id="agencyPhone"
                                type="text"
                                wire:model="phone"
                                placeholder="021-5550199"
                                class="mt-1 w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                            >
                            @error('phone')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="agencyAddress" class="block text-xs font-semibold text-[#0F2347]">Alamat Lengkap</label>
                        <textarea
                            id="agencyAddress"
                            wire:model="address"
                            rows="2"
                            placeholder="Alamat kantor instansi..."
                            class="mt-1 w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                        ></textarea>
                        @error('address')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                        <button type="button" wire:click="closeModals" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-[#4B5565] hover:bg-slate-50 cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled" class="rounded-lg bg-[#0F2347] px-4 py-2 text-xs font-semibold text-white hover:bg-[#163264] cursor-pointer">
                            {{ $editingAgencyId ? 'Simpan Perubahan' : 'Tambah Instansi' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Modal: Create Instansi Login Account --}}
    @if ($showAccountModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-[#0F2347]/50 backdrop-blur-xs p-4" role="dialog" aria-modal="true">
            <div class="w-full max-w-lg rounded-2xl bg-white border border-[#0F2347]/15 shadow-xl overflow-hidden">
                <div class="px-6 py-4 bg-[#0F2347] text-white flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-semibold">Buat Akun Login Instansi</h3>
                        <p class="text-xs text-sky-200/80">{{ $accountAgencyName }}</p>
                    </div>
                    <button type="button" wire:click="closeModals" class="rounded-lg p-1 text-sky-200 hover:bg-white/10 cursor-pointer" aria-label="Tutup">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="createAccount" class="p-6 space-y-4">
                    <div>
                        <label for="accountName" class="block text-xs font-semibold text-[#0F2347]">
                            Nama Operator / PIC <span class="text-rose-600">*</span>
                        </label>
                        <input
                            id="accountName"
                            type="text"
                            wire:model="accountName"
                            class="mt-1 w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                        >
                        @error('accountName')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="accountEmail" class="block text-xs font-semibold text-[#0F2347]">
                                Email Login <span class="text-rose-600">*</span>
                            </label>
                            <input
                                id="accountEmail"
                                type="email"
                                wire:model="accountEmail"
                                placeholder="operator@instansi.go.id"
                                class="mt-1 w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                            >
                            @error('accountEmail')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="accountPhone" class="block text-xs font-semibold text-[#0F2347]">No. HP / Telepon</label>
                            <input
                                id="accountPhone"
                                type="text"
                                wire:model="accountPhone"
                                placeholder="0812..."
                                class="mt-1 w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                            >
                            @error('accountPhone')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="accountPassword" class="block text-xs font-semibold text-[#0F2347]">
                            Password Login <span class="text-rose-600">*</span>
                        </label>
                        <input
                            id="accountPassword"
                            type="password"
                            wire:model="accountPassword"
                            placeholder="Minimal 8 karakter"
                            class="mt-1 w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                        >
                        @error('accountPassword')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                        <button type="button" wire:click="closeModals" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-[#4B5565] hover:bg-slate-50 cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled" class="rounded-lg bg-[#0F2347] px-4 py-2 text-xs font-semibold text-white hover:bg-[#163264] cursor-pointer">
                            Buat Akun Login
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
