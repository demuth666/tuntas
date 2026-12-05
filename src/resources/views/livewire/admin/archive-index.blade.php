<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <p class="text-xs font-medium text-[#1E4287]">{{ auth()->user()->role->label() }}</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-semibold tracking-tight text-[#0F2347]">
                Arsip Digital Surat
            </h1>
            <p class="mt-1 text-sm text-[#4B5565]">
                Dokumentasi seluruh surat yang telah selesai diproses lengkap dengan riwayat pengiriman, penerimaan, respons instansi, dan dokumen PDF.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center gap-1.5 rounded-lg border border-[#0F2347]/15 bg-white px-3.5 py-2 text-xs font-medium text-[#0F2347] hover:bg-[#EFF6FF] transition-colors duration-150">
                &larr; Kembali ke Dashboard
            </a>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white rounded-xl border border-[#0F2347]/10 p-5 shadow-xs">
            <p class="text-xs font-medium text-[#6B7487]">Total surat diarsipkan</p>
            <p class="mt-2 text-3xl font-medium tabular-nums text-[#0F2347]">{{ $stats['total_archived'] }}</p>
            <p class="mt-1 text-xs text-[#6B7487]">Surat selesai sepanjang waktu</p>
        </div>
        <div class="bg-white rounded-xl border border-[#0F2347]/10 p-5 shadow-xs">
            <p class="text-xs font-medium text-[#6B7487]">Diterima instansi</p>
            <p class="mt-2 text-3xl font-medium tabular-nums text-emerald-700">{{ $stats['received_count'] }}</p>
            <p class="mt-1 text-xs text-[#6B7487]">Terkonfirmasi diterima tujuan</p>
        </div>
        <div class="bg-white rounded-xl border border-[#0F2347]/10 p-5 shadow-xs">
            <p class="text-xs font-medium text-[#6B7487]">Disetujui instansi</p>
            <p class="mt-2 text-3xl font-medium tabular-nums text-[#1E4287]">{{ $stats['approved_count'] }}</p>
            <p class="mt-1 text-xs text-[#6B7487]">Respons tindak lanjut disetujui</p>
        </div>
        <div class="bg-white rounded-xl border border-[#0F2347]/10 p-5 shadow-xs">
            <p class="text-xs font-medium text-[#6B7487]">Dengan surat balasan</p>
            <p class="mt-2 text-3xl font-medium tabular-nums text-indigo-700">{{ $stats['with_response_file'] }}</p>
            <p class="mt-1 text-xs text-[#6B7487]">Memiliki lampiran balasan instansi</p>
        </div>
    </div>

    {{-- Filters & Archive List --}}
    <div class="bg-white rounded-xl border border-[#0F2347]/10 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-[#0F2347]/8 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h2 class="text-base font-semibold text-[#0F2347]">Daftar Arsip Surat</h2>
                    <p class="mt-0.5 text-xs text-[#6B7487]">Cari berdasarkan nomor surat atau filter menurut tanggal arsip, instansi tujuan, dan jenis surat.</p>
                </div>

                @if ($search !== '' || $agencyFilter !== '' || $letterTypeFilter !== '' || $dateFrom !== '' || $dateTo !== '')
                    <button
                        type="button"
                        wire:click="resetFilters"
                        class="self-start sm:self-auto rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-[#4B5565] hover:bg-slate-50 cursor-pointer"
                    >
                        Reset filter
                    </button>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <div class="lg:col-span-1">
                    <label for="archive-search" class="block text-[11px] font-medium text-[#6B7487] mb-1">Nomor Surat / Mahasiswa</label>
                    <input
                        id="archive-search"
                        wire:model.live.debounce.300ms="search"
                        type="search"
                        placeholder="Nomor surat, NIM, nama..."
                        class="w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3 py-2 text-sm text-[#111827] placeholder-[#6B7487] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                    >
                </div>

                <div>
                    <label for="archive-agency" class="block text-[11px] font-medium text-[#6B7487] mb-1">Instansi Tujuan</label>
                    <select
                        id="archive-agency"
                        wire:model.live="agencyFilter"
                        class="w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3 py-2 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                    >
                        <option value="">Semua instansi</option>
                        @foreach ($agencies as $agency)
                            <option value="{{ $agency->id }}">{{ $agency->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="archive-letter-type" class="block text-[11px] font-medium text-[#6B7487] mb-1">Jenis Surat</label>
                    <select
                        id="archive-letter-type"
                        wire:model.live="letterTypeFilter"
                        class="w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3 py-2 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                    >
                        <option value="">Semua jenis surat</option>
                        @foreach ($letterTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="archive-date-from" class="block text-[11px] font-medium text-[#6B7487] mb-1">Dari Tanggal Arsip</label>
                    <input
                        id="archive-date-from"
                        wire:model.live="dateFrom"
                        type="date"
                        class="w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3 py-2 text-sm text-[#111827] tabular-nums focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                    >
                </div>

                <div>
                    <label for="archive-date-to" class="block text-[11px] font-medium text-[#6B7487] mb-1">Sampai Tanggal Arsip</label>
                    <input
                        id="archive-date-to"
                        wire:model.live="dateTo"
                        type="date"
                        class="w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3 py-2 text-sm text-[#111827] tabular-nums focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                    >
                </div>
            </div>
        </div>

        @if ($archives->isEmpty())
            <div class="p-12 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-[#EFF6FF] text-[#0F2347]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                    </svg>
                </div>
                <h3 class="mt-4 text-sm font-semibold text-[#0F2347]">Tidak ada arsip surat ditemukan</h3>
                <p class="mt-1 text-xs text-[#6B7487]">
                    @if ($search !== '' || $agencyFilter !== '' || $letterTypeFilter !== '' || $dateFrom !== '' || $dateTo !== '')
                        Coba ubah kata kunci pencarian atau sesuaikan filter arsip yang dipilih.
                    @else
                        Belum ada surat yang ditandai selesai dan diarsipkan.
                    @endif
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#0F2347]/8">
                    <thead class="bg-[#F5F7FA]">
                        <tr>
                            <th scope="col" class="px-5 py-3 text-left text-xs font-semibold text-[#4B5565]">Nomor &amp; Jenis Surat</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-[#4B5565]">Pemohon</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-[#4B5565]">Instansi &amp; Pengiriman</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-[#4B5565]">Penerimaan &amp; Respons</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-[#4B5565]">Dokumen</th>
                            <th scope="col" class="px-5 py-3 text-right text-xs font-semibold text-[#4B5565]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#0F2347]/8 bg-white">
                        @foreach ($archives as $item)
                            <tr wire:key="archive-row-{{ $item->id }}" class="hover:bg-[#F5F7FA]/70 transition-colors duration-100">
                                <td class="px-5 py-4 align-top">
                                    <div class="text-sm font-semibold text-[#0F2347] tabular-nums">
                                        {{ $item->letter_number ?? 'Tanpa Nomor' }}
                                    </div>
                                    <div class="mt-0.5 text-xs font-medium text-[#1E4287]">
                                        {{ $item->letterType->name }}
                                    </div>
                                    <div class="mt-0.5 text-xs text-[#4B5565] line-clamp-1">
                                        {{ $item->course_or_activity }}
                                    </div>
                                    @if ($item->archived_at)
                                        <p class="mt-1.5 text-[11px] text-[#6B7487] tabular-nums">
                                            Diarsipkan: {{ $item->archived_at->translatedFormat('d M Y, H:i') }}
                                        </p>
                                    @endif
                                </td>

                                <td class="px-4 py-4 align-top">
                                    <div class="text-sm font-semibold text-[#0F2347]">{{ $item->user->name }}</div>
                                    <div class="mt-0.5 text-xs text-[#4B5565] tabular-nums">{{ $item->user->nim ?? '-' }}</div>
                                    @if ($item->user->prodi)
                                        <div class="mt-0.5 text-xs text-[#6B7487]">{{ $item->user->prodi }}</div>
                                    @endif
                                </td>

                                <td class="px-4 py-4 align-top">
                                    <div class="text-sm font-medium text-[#111827]">{{ $item->destinationAgencyName() }}</div>
                                    @if ($item->sent_at)
                                        <p class="mt-1 text-xs text-[#6B7487] tabular-nums">
                                            Dikirim: {{ $item->sent_at->translatedFormat('d M Y, H:i') }}
                                        </p>
                                    @endif
                                </td>

                                <td class="px-4 py-4 align-top">
                                    <div class="flex flex-col items-start gap-1.5">
                                        <span class="inline-flex items-center rounded-md border px-2 py-0.5 text-[11px] font-medium {{ $item->receipt_status->color() }}">
                                            {{ $item->receipt_status->label() }}
                                        </span>
                                        <span class="inline-flex items-center rounded-md border px-2 py-0.5 text-[11px] font-medium {{ $item->response_status->color() }}">
                                            {{ $item->response_status->label() }}
                                        </span>
                                    </div>
                                    @if ($item->response_note)
                                        <p class="mt-1.5 text-xs text-[#4B5565] line-clamp-2 max-w-xs">{{ $item->response_note }}</p>
                                    @endif
                                </td>

                                <td class="px-4 py-4 align-top whitespace-nowrap">
                                    <div class="flex flex-col items-start gap-1.5">
                                        @if ($item->issued_file_path)
                                            <div class="inline-flex items-center gap-1.5">
                                                <a href="{{ route('letters.documents.preview', [$item, 'issued']) }}"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   class="rounded-md border border-[#0F2347]/15 bg-white px-2.5 py-1 text-[11px] font-medium text-[#0F2347] hover:bg-[#EFF6FF]">
                                                    Preview PDF
                                                </a>
                                                <a href="{{ route('letters.documents.download', [$item, 'issued']) }}"
                                                   class="rounded-md bg-[#0F2347] px-2.5 py-1 text-[11px] font-medium text-white hover:bg-[#163264]">
                                                    Unduh PDF
                                                </a>
                                            </div>
                                        @else
                                            <span class="text-xs text-[#6B7487]">-</span>
                                        @endif

                                        @if ($item->response_file_path)
                                            <a href="{{ route('letters.documents.download', [$item, 'response']) }}"
                                               class="inline-flex items-center rounded-md border border-sky-200 bg-sky-50 px-2.5 py-1 text-[11px] font-medium text-sky-900 hover:bg-sky-100">
                                                Unduh Balasan
                                            </a>
                                        @endif
                                    </div>
                                </td>

                                <td class="px-5 py-4 align-top whitespace-nowrap text-right">
                                    <a href="{{ route('letters.show', $item) }}"
                                       class="inline-flex items-center rounded-lg border border-[#0F2347]/15 bg-white px-3 py-1.5 text-xs font-medium text-[#0F2347] hover:bg-[#EFF6FF] transition-colors duration-150">
                                        Detail &amp; Timeline
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($archives->hasPages())
                <div class="px-5 py-4 border-t border-[#0F2347]/8 bg-white">
                    {{ $archives->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
