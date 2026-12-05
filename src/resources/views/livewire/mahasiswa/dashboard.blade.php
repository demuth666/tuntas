<div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-medium tracking-tight text-[#0B1324]">
                Pengajuan Saya
            </h1>
            @if (auth()->user()->prodi || auth()->user()->nim)
                <p class="mt-1 text-sm text-[#4B5565] tabular-nums">
                    @if (auth()->user()->prodi)
                        {{ auth()->user()->prodi }}
                    @endif
                    @if (auth()->user()->prodi && auth()->user()->nim)
                        &middot;
                    @endif
                    @if (auth()->user()->nim)
                        <span class="font-mono text-xs text-[#6B7487]">NIM {{ auth()->user()->nim }}</span>
                    @endif
                </p>
            @endif
        </div>

        <a href="{{ route('mahasiswa.requests.create') }}"
           class="inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-[#0B1324] px-4 text-sm font-medium text-white hover:bg-[#17284A] active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B1324] focus-visible:ring-offset-2 transition-[background-color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)] shrink-0">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Ajukan surat baru
        </a>
    </div>

    {{-- Flash Message --}}
    @if (session('success'))
        <div class="rounded-xl border border-[#16A34A]/25 bg-[#F0FDF4] px-4 py-3 text-sm font-medium text-[#166534]">
            {{ session('success') }}
        </div>
    @endif

    {{-- Revision Highlight Banner --}}
    @if ($stats['revision'] > 0)
        <div class="rounded-xl border border-[#D97706]/30 bg-[#FFFBEB] px-4 py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="h-1.5 w-1.5 rounded-full bg-[#D97706] shrink-0" aria-hidden="true"></span>
                <p class="text-sm text-[#92400E]">
                    Ada <span class="font-medium font-mono tabular-nums">{{ $stats['revision'] }}</span> pengajuan yang perlu diperbaiki
                </p>
            </div>
            <button
                type="button"
                wire:click="$set('statusFilter', 'revision_needed')"
                class="self-start sm:self-auto shrink-0 h-8 rounded-lg border border-[#D97706]/35 bg-white px-3 text-xs font-medium text-[#92400E] hover:bg-[#FEF3C7] transition-colors duration-150 cursor-pointer"
            >
                Tampilkan revisi
            </button>
        </div>
    @endif

    {{-- Single Compact Stat Strip --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-px bg-[#0B1324]/8 border border-[#0B1324]/8 rounded-xl overflow-hidden">
        <div class="bg-white p-4 sm:p-5">
            <p class="text-xs text-[#6B7487]">Total pengajuan</p>
            <p class="mt-2 text-2xl sm:text-3xl leading-none font-medium tabular-nums text-[#0B1324]">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white p-4 sm:p-5">
            <p class="text-xs text-[#6B7487]">Sedang diproses</p>
            <p class="mt-2 text-2xl sm:text-3xl leading-none font-medium tabular-nums text-[#0B1324]">{{ $stats['processing'] }}</p>
        </div>
        <div class="bg-white p-4 sm:p-5">
            <p class="text-xs text-[#6B7487]">Perlu revisi</p>
            <p class="mt-2 text-2xl sm:text-3xl leading-none font-medium tabular-nums {{ $stats['revision'] > 0 ? 'text-[#B45309]' : 'text-[#0B1324]' }}">{{ $stats['revision'] }}</p>
        </div>
        <div class="bg-white p-4 sm:p-5">
            <p class="text-xs text-[#6B7487]">Terkirim &amp; selesai</p>
            <p class="mt-2 text-2xl sm:text-3xl leading-none font-medium tabular-nums text-[#0B1324]">{{ $stats['completed'] }}</p>
        </div>
    </div>

    {{-- History List Card --}}
    <div class="bg-white rounded-xl border border-[#0B1324]/8 overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-[#0B1324]/8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="text-base font-medium text-[#0B1324]">Riwayat pengajuan</h2>

            <div class="flex flex-col sm:flex-row gap-2">
                <input
                    wire:model.live.debounce.300ms="search"
                    type="search"
                    placeholder="Cari surat"
                    class="h-9 w-full sm:w-56 rounded-lg border border-[#0B1324]/12 bg-[#F8FAFD] px-3 text-sm text-[#0B1324] placeholder-[#6B7487] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/10 transition-colors duration-150"
                >

                <select
                    wire:model.live="statusFilter"
                    aria-label="Filter status utama"
                    class="h-9 w-full sm:w-44 rounded-lg border border-[#0B1324]/12 bg-[#F8FAFD] px-3 text-sm text-[#0B1324] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/10 transition-colors duration-150"
                >
                    <option value="">Semua status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}">{{ $status->label() }}</option>
                    @endforeach
                </select>

                @if ($search !== '' || $statusFilter !== '')
                    <button
                        type="button"
                        wire:click="resetFilters"
                        class="h-9 rounded-lg border border-[#0B1324]/12 bg-white px-3 text-xs font-medium text-[#4B5565] hover:bg-[#F4F7FC] hover:text-[#0B1324] transition-colors duration-150 cursor-pointer"
                    >
                        Reset
                    </button>
                @endif
            </div>
        </div>

        @if ($requests->isEmpty())
            <div class="p-10 sm:p-12 text-center">
                <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-lg bg-[#F4F7FC] text-[#6B7487]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-sm font-medium text-[#0B1324]">
                    @if ($search !== '' || $statusFilter !== '')
                        Tidak ada pengajuan yang cocok
                    @else
                        Belum ada pengajuan surat
                    @endif
                </h3>
                <p class="mt-1 text-xs text-[#6B7487]">
                    @if ($search !== '' || $statusFilter !== '')
                        Ubah kata kunci pencarian atau pilih status lain
                    @else
                        Ajukan surat observasi, penelitian, atau pengantar kegiatan
                    @endif
                </p>
                @if ($search === '' && $statusFilter === '')
                    <div class="mt-5">
                        <a href="{{ route('mahasiswa.requests.create') }}"
                           class="inline-flex h-9 items-center gap-2 rounded-lg bg-[#0B1324] px-4 text-xs font-medium text-white hover:bg-[#17284A] active:scale-[0.98] transition-[background-color,transform] duration-150">
                            Ajukan surat pertama
                        </a>
                    </div>
                @endif
            </div>
        @else
            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-[#0B1324]/8">
                    <thead class="bg-[#F8FAFD]">
                        <tr>
                            <th scope="col" class="px-5 py-3 text-left text-xs font-medium text-[#4B5565]">Surat</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-[#4B5565]">Instansi tujuan</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-[#4B5565]">Status internal</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-[#4B5565]">Tindak lanjut instansi</th>
                            <th scope="col" class="px-5 py-3 text-right text-xs font-medium text-[#4B5565]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#0B1324]/8 bg-white">
                        @foreach ($requests as $item)
                            <tr wire:key="letter-row-{{ $item->id }}" class="hover:bg-[#F8FAFD] transition-colors duration-150">
                                <td class="px-5 py-4 align-top">
                                    <div class="text-sm font-medium text-[#0B1324]">
                                        {{ $item->letterType->name }}
                                    </div>
                                    <div class="mt-0.5 text-xs text-[#4B5565] line-clamp-1">
                                        {{ $item->course_or_activity }}
                                    </div>
                                    <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 font-mono text-xs text-[#6B7487] tabular-nums">
                                        <span>{{ $item->planned_date->translatedFormat('d M Y') }}</span>
                                        @if ($item->letter_number)
                                            <span class="text-[#0B1324]">{{ $item->letter_number }}</span>
                                        @endif
                                        @if ($item->attachments_count > 0)
                                            <span>{{ $item->attachments_count }} lampiran</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-4 align-top">
                                    <div class="text-sm text-[#0B1324]">
                                        {{ $item->destinationAgencyName() }}
                                    </div>
                                </td>
                                <td class="px-4 py-4 align-top whitespace-nowrap">
                                    <span class="inline-flex items-center gap-2 text-xs font-medium text-[#0B1324]">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $item->status->dotColor() }} shrink-0" aria-hidden="true"></span>
                                        {{ $item->status->label() }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 align-top whitespace-nowrap">
                                    <div class="space-y-1">
                                        <div class="text-xs {{ $item->receipt_status === \App\Enums\ReceiptStatus::PENDING ? 'text-[#6B7487]' : 'font-medium text-[#0B1324]' }} inline-flex items-center gap-2">
                                            @if ($item->receipt_status !== \App\Enums\ReceiptStatus::PENDING)
                                                <span class="h-1.5 w-1.5 rounded-full {{ $item->receipt_status->dotColor() }} shrink-0" aria-hidden="true"></span>
                                            @endif
                                            <span>{{ $item->receipt_status->label() }}</span>
                                        </div>
                                        <div class="text-xs {{ $item->response_status === \App\Enums\ResponseStatus::PENDING ? 'text-[#6B7487]' : 'font-medium text-[#0B1324]' }} flex items-center gap-2">
                                            @if ($item->response_status !== \App\Enums\ResponseStatus::PENDING)
                                                <span class="h-1.5 w-1.5 rounded-full {{ $item->response_status->dotColor() }} shrink-0" aria-hidden="true"></span>
                                            @endif
                                            <span>{{ $item->response_status->label() }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 align-top whitespace-nowrap text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        @if ($item->isEditableByStudent())
                                            <a href="{{ route('mahasiswa.requests.edit', $item) }}"
                                               class="inline-flex h-8 items-center rounded-lg bg-[#0B1324] px-3 text-xs font-medium text-white hover:bg-[#17284A] active:scale-[0.98] transition-[background-color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]">
                                                Perbaiki
                                            </a>
                                        @endif
                                        <a href="{{ route('letters.show', $item) }}"
                                           class="inline-flex h-8 items-center rounded-lg border border-[#0B1324]/12 bg-white px-3 text-xs font-medium text-[#0B1324] hover:bg-[#F4F7FC] transition-colors duration-150">
                                            Detail
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Card List --}}
            <div class="md:hidden divide-y divide-[#0B1324]/8">
                @foreach ($requests as $item)
                    <div wire:key="letter-card-{{ $item->id }}" class="p-4 space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-[#0B1324]">
                                    {{ $item->letterType->name }}
                                </p>
                                <p class="mt-0.5 text-xs text-[#4B5565] line-clamp-1">
                                    {{ $item->course_or_activity }}
                                </p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-[#0B1324] shrink-0">
                                <span class="h-1.5 w-1.5 rounded-full {{ $item->status->dotColor() }} shrink-0" aria-hidden="true"></span>
                                {{ $item->status->label() }}
                            </span>
                        </div>

                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-[#6B7487] tabular-nums">
                            <span class="text-[#0B1324]">{{ $item->destinationAgencyName() }}</span>
                            <span>&middot;</span>
                            <span class="font-mono">{{ $item->planned_date->translatedFormat('d M Y') }}</span>
                            @if ($item->letter_number)
                                <span>&middot;</span>
                                <span class="font-mono text-[#0B1324]">{{ $item->letter_number }}</span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between gap-3 pt-1">
                            <div class="text-xs text-[#6B7487] space-y-0.5 min-w-0">
                                <p class="{{ $item->receipt_status === \App\Enums\ReceiptStatus::PENDING ? 'text-[#6B7487]' : 'font-medium text-[#0B1324]' }}">
                                    {{ $item->receipt_status->label() }}
                                </p>
                                <p class="{{ $item->response_status === \App\Enums\ResponseStatus::PENDING ? 'text-[#6B7487]' : 'font-medium text-[#0B1324]' }}">
                                    {{ $item->response_status->label() }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                @if ($item->isEditableByStudent())
                                    <a href="{{ route('mahasiswa.requests.edit', $item) }}"
                                       class="inline-flex h-8 items-center rounded-lg bg-[#0B1324] px-3 text-xs font-medium text-white hover:bg-[#17284A]">
                                        Perbaiki
                                    </a>
                                @endif
                                <a href="{{ route('letters.show', $item) }}"
                                   class="inline-flex h-8 items-center rounded-lg border border-[#0B1324]/12 bg-white px-3 text-xs font-medium text-[#0B1324] hover:bg-[#F4F7FC]">
                                    Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($requests->hasPages())
                <div class="px-4 sm:px-5 py-4 border-t border-[#0B1324]/8 bg-white">
                    {{ $requests->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
