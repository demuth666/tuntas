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
                Manajemen Jenis Surat
            </h1>
            <p class="mt-1 text-sm text-[#4B5565]">
                Kelola kategori jenis surat akademik yang tersedia pada formulir pengajuan mahasiswa.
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
            Tambah jenis surat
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
                    placeholder="Cari nama atau kode jenis surat..."
                    class="w-full sm:w-72 rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2 text-sm text-[#111827] placeholder-[#6B7487] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                >

                <select
                    wire:model.live="statusFilter"
                    aria-label="Filter status aktif"
                    class="w-full sm:w-44 rounded-lg border border-slate-200 bg-[#F5F7FA] px-3 py-2 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                >
                    <option value="">Semua status</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Nonaktif</option>
                </select>

                @if ($search !== '' || $statusFilter !== '')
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

        @if ($letterTypes->isEmpty())
            <div class="p-12 text-center">
                <p class="text-sm font-semibold text-[#0F2347]">Tidak ada jenis surat ditemukan</p>
                <p class="mt-1 text-xs text-[#6B7487]">Tambahkan jenis surat baru atau ubah filter pencarian.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#0F2347]/8">
                    <thead class="bg-[#F5F7FA]">
                        <tr>
                            <th scope="col" class="px-5 py-3 text-left text-xs font-semibold text-[#4B5565]">Kode</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-[#4B5565]">Nama &amp; Deskripsi</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-[#4B5565]">Status</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-[#4B5565]">Pengajuan</th>
                            <th scope="col" class="px-5 py-3 text-right text-xs font-semibold text-[#4B5565]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#0F2347]/8 bg-white">
                        @foreach ($letterTypes as $letterType)
                            <tr wire:key="letter-type-row-{{ $letterType->id }}" class="hover:bg-[#F5F7FA]/70 transition-colors duration-100">
                                <td class="px-5 py-4 align-top whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-md border border-[#0F2347]/15 bg-[#EFF6FF] px-2.5 py-1 text-xs font-semibold text-[#0F2347] tabular-nums">
                                        {{ $letterType->code }}
                                    </span>
                                </td>

                                <td class="px-4 py-4 align-top">
                                    <div class="text-sm font-semibold text-[#0F2347]">{{ $letterType->name }}</div>
                                    @if ($letterType->description)
                                        <p class="mt-0.5 text-xs text-[#4B5565] line-clamp-2">{{ $letterType->description }}</p>
                                    @endif
                                </td>

                                <td class="px-4 py-4 align-top whitespace-nowrap">
                                    @if ($letterType->is_active)
                                        <span class="inline-flex items-center rounded-md border border-emerald-200 bg-emerald-100 px-2.5 py-1 text-xs font-medium text-emerald-800">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-md border border-slate-200 bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-4 align-top whitespace-nowrap text-sm font-medium text-[#0F2347] tabular-nums">
                                    {{ $letterType->letter_requests_count }}
                                </td>

                                <td class="px-5 py-4 align-top whitespace-nowrap text-right">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                        <button
                                            type="button"
                                            wire:click="toggleActive({{ $letterType->id }})"
                                            class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-[#4B5565] hover:bg-slate-50 cursor-pointer"
                                        >
                                            {{ $letterType->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                        <button
                                            type="button"
                                            wire:click="openEditModal({{ $letterType->id }})"
                                            class="inline-flex items-center rounded-lg border border-[#0F2347]/15 bg-white px-3 py-1.5 text-xs font-medium text-[#0F2347] hover:bg-[#EFF6FF] cursor-pointer"
                                        >
                                            Edit
                                        </button>
                                        <button
                                            type="button"
                                            wire:click="deleteLetterType({{ $letterType->id }})"
                                            wire:confirm="Hapus jenis surat {{ $letterType->name }}?"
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

            @if ($letterTypes->hasPages())
                <div class="px-5 py-4 border-t border-[#0F2347]/8 bg-white">
                    {{ $letterTypes->links() }}
                </div>
            @endif
        @endif
    </div>

    {{-- Modal: Create / Edit Letter Type --}}
    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-[#0F2347]/50 backdrop-blur-xs p-4" role="dialog" aria-modal="true">
            <div class="w-full max-w-lg rounded-2xl bg-white border border-[#0F2347]/15 shadow-xl overflow-hidden">
                <div class="px-6 py-4 bg-[#0F2347] text-white flex items-center justify-between">
                    <h3 class="text-base font-semibold">
                        {{ $editingId ? 'Edit Jenis Surat' : 'Tambah Jenis Surat Baru' }}
                    </h3>
                    <button type="button" wire:click="closeModal" class="rounded-lg p-1 text-sky-200 hover:bg-white/10 cursor-pointer" aria-label="Tutup">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="p-6 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2">
                            <label for="letterTypeName" class="block text-xs font-semibold text-[#0F2347]">
                                Nama Jenis Surat <span class="text-rose-600">*</span>
                            </label>
                            <input
                                id="letterTypeName"
                                type="text"
                                wire:model="name"
                                placeholder="Contoh: Surat Izin Observasi"
                                class="mt-1 w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                            >
                            @error('name')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="letterTypeCode" class="block text-xs font-semibold text-[#0F2347]">
                                Kode <span class="text-rose-600">*</span>
                            </label>
                            <input
                                id="letterTypeCode"
                                type="text"
                                wire:model="code"
                                placeholder="OBS"
                                class="mt-1 w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2 text-sm uppercase text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                            >
                            @error('code')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="letterTypeDescription" class="block text-xs font-semibold text-[#0F2347]">Deskripsi</label>
                        <textarea
                            id="letterTypeDescription"
                            wire:model="description"
                            rows="3"
                            placeholder="Penjelasan singkat kegunaan jenis surat ini..."
                            class="mt-1 w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                        ></textarea>
                        @error('description')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex items-center gap-2.5 text-sm text-[#0F2347] cursor-pointer">
                        <input
                            type="checkbox"
                            wire:model="is_active"
                            class="h-4 w-4 rounded border-slate-300 text-[#0F2347] focus:ring-[#0F2347]"
                        >
                        <span>Aktif dan dapat dipilih mahasiswa pada formulir pengajuan</span>
                    </label>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                        <button type="button" wire:click="closeModal" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-[#4B5565] hover:bg-slate-50 cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled" class="rounded-lg bg-[#0F2347] px-4 py-2 text-xs font-semibold text-white hover:bg-[#163264] cursor-pointer">
                            {{ $editingId ? 'Simpan Perubahan' : 'Tambah Jenis Surat' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
