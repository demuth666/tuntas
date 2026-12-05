@php
    $totalRequests = max(1, $stats['total_requests']);
    $verifyPct = round(($stats['need_verification'] / $totalRequests) * 100, 2);
    $processPct = round(($stats['in_processing'] / $totalRequests) * 100, 2);
    $revisionPct = round(($stats['revision_needed'] / $totalRequests) * 100, 2);
    $donePct = max(0, round(100 - $verifyPct - $processPct - $revisionPct, 2));
@endphp

<div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-medium tracking-tight text-[#0B1324]">
                Pengajuan Surat
            </h1>
            <p class="mt-1 text-sm text-[#4B5565]">
                Verifikasi berkas, penerbitan nomor &amp; PDF resmi, serta pencatatan pengiriman ke instansi
            </p>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('admin.archives') }}"
               class="inline-flex h-9 items-center gap-2 rounded-lg border border-[#0B1324]/12 bg-white px-4 text-xs font-medium text-[#0B1324] hover:bg-[#F8FAFD] transition-colors duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]">
                Arsip digital
            </a>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="rounded-xl border border-[#16A34A]/25 bg-[#F0FDF4] px-4 py-3 text-sm font-medium text-[#166534]">
            {{ session('success') }}
        </div>
    @endif

    {{-- Overview Band: Compact Stats + Proportional Stage Bar --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <div class="lg:col-span-7 bg-white rounded-xl border border-[#0B1324]/8 grid grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-[#0B1324]/8">
            <div class="p-5">
                <p class="text-xs text-[#6B7487]">Total pengajuan</p>
                <p class="mt-3 text-3xl leading-none font-medium tabular-nums text-[#0B1324]">{{ $stats['total_requests'] }}</p>
                <p class="mt-2 text-xs text-[#6B7487]">Seluruh berkas masuk</p>
            </div>
            <div class="p-5">
                <p class="inline-flex items-center gap-2 text-xs text-[#6B7487]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#3B6AF5]" aria-hidden="true"></span>
                    Perlu verifikasi
                </p>
                <p class="mt-3 text-3xl leading-none font-medium tabular-nums text-[#0B1324]">{{ $stats['need_verification'] }}</p>
                <p class="mt-2 text-xs text-[#6B7487]">Masuk &amp; ditinjau</p>
            </div>
            <div class="p-5">
                <p class="text-xs text-[#6B7487]">Proses &amp; sah</p>
                <p class="mt-3 text-3xl leading-none font-medium tabular-nums text-[#0B1324]">{{ $stats['in_processing'] }}</p>
                <p class="mt-2 text-xs text-[#6B7487]">Siap tanda tangan</p>
            </div>
            <div class="p-5">
                <p class="inline-flex items-center gap-2 text-xs text-[#6B7487]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#16A34A]" aria-hidden="true"></span>
                    Terkirim &amp; arsip
                </p>
                <p class="mt-3 text-3xl leading-none font-medium tabular-nums text-[#0B1324]">{{ $stats['sent_or_archived'] }}</p>
                <p class="mt-2 text-xs text-[#6B7487]">Sudah dikirim</p>
            </div>
        </div>

        <div class="lg:col-span-5 bg-white rounded-xl border border-[#0B1324]/8 p-5 flex flex-col justify-between gap-4">
            <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-medium text-[#0B1324]">Distribusi alur surat</p>
                <span class="font-mono text-xs text-[#6B7487] tabular-nums">{{ $stats['total_requests'] }} berkas</span>
            </div>

            <div class="h-2 w-full rounded-full bg-[#F4F7FC] overflow-hidden flex gap-0.5" role="img" aria-label="Proporsi status alur surat">
                @if ($stats['total_requests'] > 0)
                    @if ($stats['need_verification'] > 0)
                        <div class="h-full bg-[#3B6AF5]" style="width: {{ $verifyPct }}%"></div>
                    @endif
                    @if ($stats['in_processing'] > 0)
                        <div class="h-full bg-[#0B1324]" style="width: {{ $processPct }}%"></div>
                    @endif
                    @if ($stats['revision_needed'] > 0)
                        <div class="h-full bg-[#D97706]" style="width: {{ $revisionPct }}%"></div>
                    @endif
                    @if ($stats['sent_or_archived'] > 0)
                        <div class="h-full bg-[#16A34A]" style="width: {{ $donePct }}%"></div>
                    @endif
                @endif
            </div>

            <div class="grid grid-cols-2 gap-x-4 gap-y-2 text-xs">
                <div class="flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-2 text-[#4B5565]">
                        <span class="h-2 w-2 rounded-full bg-[#3B6AF5] shrink-0" aria-hidden="true"></span>
                        Verifikasi
                    </span>
                    <span class="font-mono tabular-nums text-[#0B1324]">{{ $stats['need_verification'] }}</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-2 text-[#4B5565]">
                        <span class="h-2 w-2 rounded-full bg-[#0B1324] shrink-0" aria-hidden="true"></span>
                        Proses &amp; sah
                    </span>
                    <span class="font-mono tabular-nums text-[#0B1324]">{{ $stats['in_processing'] }}</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-2 text-[#4B5565]">
                        <span class="h-2 w-2 rounded-full bg-[#D97706] shrink-0" aria-hidden="true"></span>
                        Perlu revisi
                    </span>
                    <span class="font-mono tabular-nums text-[#0B1324]">{{ $stats['revision_needed'] }}</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-2 text-[#4B5565]">
                        <span class="h-2 w-2 rounded-full bg-[#16A34A] shrink-0" aria-hidden="true"></span>
                        Terkirim &amp; arsip
                    </span>
                    <span class="font-mono tabular-nums text-[#0B1324]">{{ $stats['sent_or_archived'] }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Requests Table & Filters --}}
    <div class="bg-white rounded-xl border border-[#0B1324]/8 overflow-hidden">
        <div class="p-5 border-b border-[#0B1324]/8 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h2 class="text-base font-medium text-[#0B1324]">Daftar pengajuan mahasiswa</h2>
                    <p class="mt-1 text-xs text-[#6B7487]">Kelola verifikasi, nomor surat, PDF resmi, dan pengiriman ke instansi</p>
                </div>

                @if ($search !== '' || $statusFilter !== '' || $prodiFilter !== '' || $letterTypeFilter !== '')
                    <button
                        type="button"
                        wire:click="resetFilters"
                        class="self-start sm:self-auto h-8 rounded-lg border border-[#0B1324]/12 bg-white px-3 text-xs font-medium text-[#4B5565] hover:bg-[#F4F7FC] hover:text-[#0B1324] transition-colors duration-150 cursor-pointer"
                    >
                        Reset filter
                    </button>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <input
                    wire:model.live.debounce.300ms="search"
                    type="search"
                    placeholder="Cari NIM, nama, atau kegiatan"
                    class="h-9 w-full rounded-lg border border-[#0B1324]/12 bg-[#F8FAFD] px-3 text-sm text-[#0B1324] placeholder-[#6B7487] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/10 transition-colors duration-150"
                >

                <select
                    wire:model.live="statusFilter"
                    aria-label="Filter status utama"
                    class="h-9 w-full rounded-lg border border-[#0B1324]/12 bg-[#F8FAFD] px-3 text-sm text-[#0B1324] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/10 transition-colors duration-150"
                >
                    <option value="">Semua status utama</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}">{{ $status->label() }}</option>
                    @endforeach
                </select>

                <select
                    wire:model.live="prodiFilter"
                    aria-label="Filter program studi"
                    class="h-9 w-full rounded-lg border border-[#0B1324]/12 bg-[#F8FAFD] px-3 text-sm text-[#0B1324] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/10 transition-colors duration-150"
                >
                    <option value="">Semua program studi</option>
                    @foreach ($prodiOptions as $prodi)
                        <option value="{{ $prodi }}">{{ $prodi }}</option>
                    @endforeach
                </select>

                <select
                    wire:model.live="letterTypeFilter"
                    aria-label="Filter jenis surat"
                    class="h-9 w-full rounded-lg border border-[#0B1324]/12 bg-[#F8FAFD] px-3 text-sm text-[#0B1324] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/10 transition-colors duration-150"
                >
                    <option value="">Semua jenis surat</option>
                    @foreach ($letterTypes as $type)
                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        @if ($requests->isEmpty())
            <div class="p-12 text-center">
                <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-lg bg-[#F4F7FC] text-[#6B7487]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-sm font-medium text-[#0B1324]">Tidak ada pengajuan ditemukan</h3>
                <p class="mt-1 text-xs text-[#6B7487]">
                    @if ($search !== '' || $statusFilter !== '' || $prodiFilter !== '' || $letterTypeFilter !== '')
                        Ubah kata kunci pencarian atau sesuaikan filter yang dipilih
                    @else
                        Belum ada pengajuan surat yang masuk dari mahasiswa
                    @endif
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#0B1324]/8">
                    <thead class="bg-[#F8FAFD]">
                        <tr>
                            <th scope="col" class="px-5 py-3 text-left text-xs font-medium text-[#4B5565]">Mahasiswa</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-[#4B5565]">Surat &amp; kegiatan</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-[#4B5565]">Instansi tujuan</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-[#4B5565]">Alur internal</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-[#4B5565]">Penerimaan &amp; respons</th>
                            <th scope="col" class="px-5 py-3 text-right text-xs font-medium text-[#4B5565]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#0B1324]/8 bg-white">
                        @foreach ($requests as $item)
                            <tr wire:key="admin-letter-row-{{ $item->id }}" class="hover:bg-[#F8FAFD] transition-colors duration-150">
                                <td class="px-5 py-4 align-top">
                                    <div class="text-sm font-medium text-[#0B1324]">{{ $item->user->name }}</div>
                                    <div class="mt-1 font-mono text-xs text-[#4B5565] tabular-nums">
                                        {{ $item->user->nim ?? '-' }}
                                    </div>
                                    @if ($item->user->prodi)
                                        <div class="mt-1 text-xs text-[#6B7487]">{{ $item->user->prodi }}</div>
                                    @endif
                                </td>

                                <td class="px-4 py-4 align-top">
                                    <div class="text-sm font-medium text-[#0B1324]">{{ $item->letterType->name }}</div>
                                    <div class="mt-1 text-xs text-[#4B5565] line-clamp-1">{{ $item->course_or_activity }}</div>
                                    <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 font-mono text-xs text-[#6B7487] tabular-nums">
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
                                    @if ($item->agency_id === null)
                                        <span class="mt-1 inline-flex items-center rounded-md border border-[#0B1324]/10 bg-[#F4F7FC] px-2 py-0.5 font-mono text-xs text-[#4B5565]">
                                            Input manual
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-4 align-top whitespace-nowrap">
                                    <span class="inline-flex items-center gap-2 text-xs font-medium text-[#0B1324]">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $item->status->dotColor() }} shrink-0" aria-hidden="true"></span>
                                        {{ $item->status->label() }}
                                    </span>
                                    @if ($item->sent_at)
                                        <p class="mt-1 font-mono text-xs text-[#6B7487] tabular-nums">
                                            {{ $item->sent_at->translatedFormat('d M Y, H:i') }}
                                        </p>
                                    @endif
                                </td>

                                <td class="px-4 py-4 align-top whitespace-nowrap">
                                    <div class="flex flex-col items-start gap-2">
                                        <span class="inline-flex items-center gap-2 text-xs {{ $item->receipt_status === \App\Enums\ReceiptStatus::PENDING ? 'text-[#6B7487]' : 'font-medium text-[#0B1324]' }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $item->receipt_status->dotColor() }} shrink-0" aria-hidden="true"></span>
                                            {{ $item->receipt_status->label() }}
                                        </span>
                                        <span class="inline-flex items-center gap-2 text-xs {{ $item->response_status === \App\Enums\ResponseStatus::PENDING ? 'text-[#6B7487]' : 'font-medium text-[#0B1324]' }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $item->response_status->dotColor() }} shrink-0" aria-hidden="true"></span>
                                            {{ $item->response_status->label() }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-5 py-4 align-top whitespace-nowrap text-right">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                        @if (in_array($item->status, [\App\Enums\LetterStatus::SUBMITTED, \App\Enums\LetterStatus::VERIFYING], true))
                                            <button
                                                type="button"
                                                wire:click="openVerifyModal({{ $item->id }})"
                                                class="inline-flex h-8 items-center rounded-lg bg-[#0B1324] px-3 text-xs font-medium text-white hover:bg-[#17284A] active:scale-[0.98] cursor-pointer transition-[background-color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]"
                                            >
                                                Verifikasi
                                            </button>
                                        @endif

                                        @if (in_array($item->status, [\App\Enums\LetterStatus::PROCESSING, \App\Enums\LetterStatus::AWAITING_SIGNATURE, \App\Enums\LetterStatus::READY_TO_SEND], true))
                                            <button
                                                type="button"
                                                wire:click="openIssueModal({{ $item->id }})"
                                                class="inline-flex h-8 items-center rounded-lg px-3 text-xs font-medium cursor-pointer transition-[background-color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)] {{ $item->status === \App\Enums\LetterStatus::READY_TO_SEND ? 'border border-[#0B1324]/12 bg-white text-[#0B1324] hover:bg-[#F4F7FC]' : 'bg-[#0B1324] text-white hover:bg-[#17284A] active:scale-[0.98]' }}"
                                            >
                                                {{ $item->status === \App\Enums\LetterStatus::PROCESSING ? 'Terbitkan' : 'Pengesahan' }}
                                            </button>
                                        @endif

                                        @if ($item->status === \App\Enums\LetterStatus::READY_TO_SEND)
                                            <button
                                                type="button"
                                                wire:click="openSendModal({{ $item->id }})"
                                                class="inline-flex h-8 items-center rounded-lg bg-[#0B1324] px-3 text-xs font-medium text-white hover:bg-[#17284A] active:scale-[0.98] cursor-pointer transition-[background-color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]"
                                            >
                                                Catat kirim
                                            </button>
                                        @endif

                                        @if ($item->status === \App\Enums\LetterStatus::SENT)
                                            <button
                                                type="button"
                                                wire:click="openArchiveModal({{ $item->id }})"
                                                class="inline-flex h-8 items-center rounded-lg bg-[#0B1324] px-3 text-xs font-medium text-white hover:bg-[#17284A] active:scale-[0.98] cursor-pointer transition-[background-color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]"
                                            >
                                                Selesaikan &amp; arsipkan
                                            </button>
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

            @if ($requests->hasPages())
                <div class="px-5 py-4 border-t border-[#0B1324]/8 bg-white">
                    {{ $requests->links() }}
                </div>
            @endif
        @endif
    </div>

    {{-- Modal 1: Verifikasi Pengajuan --}}
    @if ($showVerifyModal && $this->selectedLetter)
        @php($letter = $this->selectedLetter)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-[#0B1324]/40 p-4" role="dialog" aria-modal="true">
            <div class="w-full max-w-xl rounded-2xl bg-white border border-[#0B1324]/10 shadow-[0_16px_48px_rgba(11,19,36,0.14)] overflow-hidden">
                <div class="px-6 py-4 bg-[#F8FAFD] border-b border-[#0B1324]/8 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-medium text-[#0B1324]">
                            Verifikasi pengajuan <span class="font-mono text-[#6B7487]">#{{ $letter->id }}</span>
                        </h3>
                        <p class="mt-1 font-mono text-xs text-[#6B7487] tabular-nums">{{ $letter->user->name }} &middot; {{ $letter->user->nim ?? '-' }}</p>
                    </div>
                    <button type="button" wire:click="closeModals" class="h-8 w-8 inline-flex items-center justify-center rounded-lg text-[#6B7487] hover:bg-white hover:text-[#0B1324] cursor-pointer transition-colors duration-150" aria-label="Tutup">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="p-6 space-y-5 max-h-[80vh] overflow-y-auto">
                    <div class="rounded-xl bg-[#F8FAFD] border border-[#0B1324]/8 p-4 text-xs space-y-2">
                        <p class="text-[#4B5565]"><span class="font-medium text-[#0B1324]">Jenis surat:</span> {{ $letter->letterType->name }}</p>
                        <p class="text-[#4B5565]"><span class="font-medium text-[#0B1324]">Kegiatan:</span> {{ $letter->course_or_activity }}</p>
                        <p class="text-[#4B5565]"><span class="font-medium text-[#0B1324]">Instansi tujuan:</span> {{ $letter->destinationAgencyName() }}</p>
                        <p class="text-[#4B5565]"><span class="font-medium text-[#0B1324]">Tujuan:</span> {{ $letter->purpose }}</p>
                        <p class="pt-1">
                            <a href="{{ route('letters.show', $letter) }}" class="font-medium text-[#3B6AF5] hover:text-[#2952CC]">
                                Buka detail &amp; lampiran ({{ $letter->attachments->count() }}) &rarr;
                            </a>
                        </p>
                    </div>

                    {{-- Setujui untuk diproses --}}
                    <div class="rounded-xl border border-[#0B1324]/10 bg-white p-4 space-y-3">
                        <h4 class="text-sm font-medium text-[#0B1324]">Setujui untuk diproses</h4>
                        <div>
                            <label for="verifyNote" class="block text-xs font-medium text-[#4B5565]">Catatan verifikasi (opsional)</label>
                            <textarea
                                id="verifyNote"
                                wire:model="verifyNote"
                                rows="2"
                                placeholder="Berkas lengkap, diteruskan untuk konsep surat"
                                class="mt-2 w-full rounded-lg border border-[#0B1324]/12 bg-[#F8FAFD] px-3 py-2 text-sm text-[#0B1324] placeholder-[#6B7487] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/10"
                            ></textarea>
                            @error('verifyNote')
                                <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex flex-wrap items-center justify-end gap-2">
                            @if ($letter->status === \App\Enums\LetterStatus::SUBMITTED)
                                <button
                                    type="button"
                                    wire:click="markVerifying"
                                    wire:loading.attr="disabled"
                                    class="h-9 rounded-lg border border-[#0B1324]/12 bg-white px-4 text-xs font-medium text-[#0B1324] hover:bg-[#F4F7FC] cursor-pointer transition-colors duration-150"
                                >
                                    Tandai sedang diverifikasi
                                </button>
                            @endif
                            <button
                                type="button"
                                wire:click="approveVerification"
                                wire:loading.attr="disabled"
                                class="h-9 rounded-lg bg-[#0B1324] px-4 text-xs font-medium text-white hover:bg-[#17284A] active:scale-[0.98] cursor-pointer transition-[background-color,transform] duration-150"
                            >
                                Setujui untuk diproses
                            </button>
                        </div>
                    </div>

                    {{-- Kembalikan untuk revisi --}}
                    <div class="rounded-xl border border-[#D97706]/30 bg-[#FFFBEB] p-4 space-y-3">
                        <h4 class="text-sm font-medium text-[#92400E]">Kembalikan untuk perbaikan data</h4>
                        <div>
                            <label for="revisionNote" class="block text-xs font-medium text-[#92400E]">
                                Catatan revisi <span class="text-[#DC2626]">*</span>
                            </label>
                            <textarea
                                id="revisionNote"
                                wire:model="revisionNote"
                                rows="3"
                                placeholder="Jelaskan data atau lampiran yang harus diperbaiki mahasiswa"
                                class="mt-2 w-full rounded-lg border border-[#D97706]/35 bg-white px-3 py-2 text-sm text-[#0B1324] placeholder-[#6B7487] focus:border-[#92400E] focus:outline-none focus:ring-2 focus:ring-[#D97706]/20"
                            ></textarea>
                            @error('revisionNote')
                                <p class="mt-1 text-xs text-[#DC2626] font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex justify-end">
                            <button
                                type="button"
                                wire:click="submitRevision"
                                wire:loading.attr="disabled"
                                class="h-9 rounded-lg bg-[#D97706] px-4 text-xs font-medium text-white hover:bg-[#B45309] active:scale-[0.98] cursor-pointer transition-[background-color,transform] duration-150"
                            >
                                Kembalikan untuk revisi
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal 2: Penerbitan & Pengesahan --}}
    @if ($showIssueModal && $this->selectedLetter)
        @php($letter = $this->selectedLetter)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-[#0B1324]/40 p-4" role="dialog" aria-modal="true">
            <div class="w-full max-w-lg rounded-2xl bg-white border border-[#0B1324]/10 shadow-[0_16px_48px_rgba(11,19,36,0.14)] overflow-hidden">
                <div class="px-6 py-4 bg-[#F8FAFD] border-b border-[#0B1324]/8 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-medium text-[#0B1324]">
                            Penerbitan &amp; pengesahan <span class="font-mono text-[#6B7487]">#{{ $letter->id }}</span>
                        </h3>
                        <p class="mt-1 text-xs text-[#6B7487]">{{ $letter->letterType->name }} &middot; {{ $letter->user->name }}</p>
                    </div>
                    <button type="button" wire:click="closeModals" class="h-8 w-8 inline-flex items-center justify-center rounded-lg text-[#6B7487] hover:bg-white hover:text-[#0B1324] cursor-pointer transition-colors duration-150" aria-label="Tutup">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="submitIssue" class="p-6 space-y-4">
                    <div>
                        <label for="letterNumber" class="block text-xs font-medium text-[#0B1324]">
                            Nomor surat resmi <span class="text-[#DC2626]">*</span>
                        </label>
                        <input
                            id="letterNumber"
                            type="text"
                            wire:model="letterNumber"
                            placeholder="124/UN25.1.2/KM/2026"
                            class="mt-2 h-10 w-full rounded-lg border border-[#0B1324]/12 bg-[#F8FAFD] px-3 font-mono text-sm text-[#0B1324] placeholder-[#6B7487] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/10"
                        >
                        @error('letterNumber')
                            <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="issueTargetStatus" class="block text-xs font-medium text-[#0B1324]">
                            Status penerbitan <span class="text-[#DC2626]">*</span>
                        </label>
                        <select
                            id="issueTargetStatus"
                            wire:model="issueTargetStatus"
                            class="mt-2 h-10 w-full rounded-lg border border-[#0B1324]/12 bg-[#F8FAFD] px-3 text-sm text-[#0B1324] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/10"
                        >
                            <option value="awaiting_signature">Menunggu Pengesahan (Tanda Tangan)</option>
                            <option value="ready_to_send">Siap Dikirim (Sudah Disahkan &amp; PDF Tersedia)</option>
                        </select>
                        @error('issueTargetStatus')
                            <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="issuedPdf" class="block text-xs font-medium text-[#0B1324]">
                            File PDF surat resmi
                            @if ($issueTargetStatus === 'ready_to_send' && ! $letter->issued_file_path)
                                <span class="text-[#DC2626]">*</span>
                            @endif
                        </label>
                        @if ($letter->issued_file_path)
                            <div class="mt-2 mb-2 flex items-center justify-between rounded-lg border border-[#16A34A]/25 bg-[#F0FDF4] px-3 py-2 text-xs text-[#166534]">
                                <span>File PDF resmi sudah terunggah</span>
                                <a href="{{ route('letters.documents.download', [$letter, 'issued']) }}" class="font-medium underline">
                                    Unduh saat ini
                                </a>
                            </div>
                        @endif
                        <input
                            id="issuedPdf"
                            type="file"
                            wire:model="issuedPdf"
                            accept="application/pdf"
                            class="mt-2 block w-full text-xs text-[#4B5565] file:mr-3 file:h-9 file:rounded-lg file:border file:border-[#0B1324]/12 file:bg-[#F8FAFD] file:px-3 file:text-xs file:font-medium file:text-[#0B1324] hover:file:bg-[#F4F7FC]"
                        >
                        <p class="mt-1 text-xs text-[#6B7487]">Format PDF maksimal 5 MB. Wajib diunggah jika status dipilih Siap Dikirim.</p>
                        <div wire:loading wire:target="issuedPdf" class="mt-1 text-xs text-[#3B6AF5]">Mengunggah berkas PDF...</div>
                        @error('issuedPdf')
                            <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="issueNote" class="block text-xs font-medium text-[#0B1324]">Catatan penerbitan (opsional)</label>
                        <textarea
                            id="issueNote"
                            wire:model="issueNote"
                            rows="2"
                            placeholder="Ditandatangani Wakil Dekan I"
                            class="mt-2 w-full rounded-lg border border-[#0B1324]/12 bg-[#F8FAFD] px-3 py-2 text-sm text-[#0B1324] placeholder-[#6B7487] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/10"
                        ></textarea>
                        @error('issueNote')
                            <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-4 border-t border-[#0B1324]/8">
                        <button type="button" wire:click="closeModals" class="h-9 rounded-lg border border-[#0B1324]/12 bg-white px-4 text-xs font-medium text-[#4B5565] hover:bg-[#F4F7FC] cursor-pointer transition-colors duration-150">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled" class="h-9 rounded-lg bg-[#0B1324] px-4 text-xs font-medium text-white hover:bg-[#17284A] active:scale-[0.98] cursor-pointer transition-[background-color,transform] duration-150">
                            Simpan penerbitan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Modal 3: Pencatatan Pengiriman --}}
    @if ($showSendModal && $this->selectedLetter)
        @php($letter = $this->selectedLetter)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-[#0B1324]/40 p-4" role="dialog" aria-modal="true">
            <div class="w-full max-w-lg rounded-2xl bg-white border border-[#0B1324]/10 shadow-[0_16px_48px_rgba(11,19,36,0.14)] overflow-hidden">
                <div class="px-6 py-4 bg-[#F8FAFD] border-b border-[#0B1324]/8 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-medium text-[#0B1324]">
                            Catat pengiriman <span class="font-mono text-[#6B7487]">#{{ $letter->id }}</span>
                        </h3>
                        <p class="mt-1 font-mono text-xs text-[#6B7487] tabular-nums">Nomor surat: {{ $letter->letter_number ?? '-' }}</p>
                    </div>
                    <button type="button" wire:click="closeModals" class="h-8 w-8 inline-flex items-center justify-center rounded-lg text-[#6B7487] hover:bg-white hover:text-[#0B1324] cursor-pointer transition-colors duration-150" aria-label="Tutup">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="submitSend" class="p-6 space-y-4">
                    @if ($letter->custom_agency_name)
                        <div class="rounded-xl border border-[#D97706]/30 bg-[#FFFBEB] p-3 text-xs text-[#92400E] space-y-1">
                            <p class="font-medium">Input manual mahasiswa</p>
                            <p>{{ $letter->custom_agency_name }} &mdash; {{ $letter->custom_agency_address }}</p>
                            <p>Pilih instansi terdaftar atau tambahkan di menu <a href="{{ route('admin.agencies') }}" class="font-medium underline">Instansi</a>.</p>
                        </div>
                    @endif

                    <div>
                        <label for="sendAgencyId" class="block text-xs font-medium text-[#0B1324]">
                            Instansi tujuan terdaftar <span class="text-[#DC2626]">*</span>
                        </label>
                        <select
                            id="sendAgencyId"
                            wire:model="sendAgencyId"
                            class="mt-2 h-10 w-full rounded-lg border border-[#0B1324]/12 bg-[#F8FAFD] px-3 text-sm text-[#0B1324] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/10"
                        >
                            <option value="">Pilih instansi tujuan</option>
                            @foreach ($agencies as $agency)
                                <option value="{{ $agency->id }}">{{ $agency->name }} ({{ $agency->type }})</option>
                            @endforeach
                        </select>
                        @error('sendAgencyId')
                            <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="sendAt" class="block text-xs font-medium text-[#0B1324]">
                            Tanggal &amp; waktu pengiriman <span class="text-[#DC2626]">*</span>
                        </label>
                        <input
                            id="sendAt"
                            type="datetime-local"
                            wire:model="sendAt"
                            class="mt-2 h-10 w-full rounded-lg border border-[#0B1324]/12 bg-[#F8FAFD] px-3 font-mono text-sm text-[#0B1324] tabular-nums focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/10"
                        >
                        @error('sendAt')
                            <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="sendNote" class="block text-xs font-medium text-[#0B1324]">Metode / catatan pengiriman (opsional)</label>
                        <textarea
                            id="sendNote"
                            wire:model="sendNote"
                            rows="2"
                            placeholder="Dikirim melalui portal instansi dan kurir fakultas"
                            class="mt-2 w-full rounded-lg border border-[#0B1324]/12 bg-[#F8FAFD] px-3 py-2 text-sm text-[#0B1324] placeholder-[#6B7487] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/10"
                        ></textarea>
                        @error('sendNote')
                            <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-4 border-t border-[#0B1324]/8">
                        <button type="button" wire:click="closeModals" class="h-9 rounded-lg border border-[#0B1324]/12 bg-white px-4 text-xs font-medium text-[#4B5565] hover:bg-[#F4F7FC] cursor-pointer transition-colors duration-150">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled" class="h-9 rounded-lg bg-[#0B1324] px-4 text-xs font-medium text-white hover:bg-[#17284A] active:scale-[0.98] cursor-pointer transition-[background-color,transform] duration-150">
                            Catat &amp; tandai dikirim
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Modal 4: Selesaikan & Arsipkan --}}
    @if ($showArchiveModal && $this->selectedLetter)
        @php($letter = $this->selectedLetter)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-[#0B1324]/40 p-4" role="dialog" aria-modal="true">
            <div class="w-full max-w-lg rounded-2xl bg-white border border-[#0B1324]/10 shadow-[0_16px_48px_rgba(11,19,36,0.14)] overflow-hidden">
                <div class="px-6 py-4 bg-[#F8FAFD] border-b border-[#0B1324]/8 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-medium text-[#0B1324]">
                            Selesaikan &amp; arsipkan <span class="font-mono text-[#6B7487]">#{{ $letter->id }}</span>
                        </h3>
                        <p class="mt-1 font-mono text-xs text-[#6B7487] tabular-nums">Nomor surat: {{ $letter->letter_number ?? '-' }}</p>
                    </div>
                    <button type="button" wire:click="closeModals" class="h-8 w-8 inline-flex items-center justify-center rounded-lg text-[#6B7487] hover:bg-white hover:text-[#0B1324] cursor-pointer transition-colors duration-150" aria-label="Tutup">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="submitArchive" class="p-6 space-y-4">
                    <div class="rounded-xl bg-[#F8FAFD] border border-[#0B1324]/8 p-4 text-xs space-y-2">
                        <p class="text-[#4B5565]"><span class="font-medium text-[#0B1324]">Jenis surat:</span> {{ $letter->letterType->name }}</p>
                        <p class="text-[#4B5565]"><span class="font-medium text-[#0B1324]">Mahasiswa:</span> {{ $letter->user->name }} ({{ $letter->user->nim ?? '-' }})</p>
                        <p class="text-[#4B5565]"><span class="font-medium text-[#0B1324]">Instansi tujuan:</span> {{ $letter->destinationAgencyName() }}</p>
                        <div class="flex flex-wrap items-center gap-4 pt-1">
                            <span class="inline-flex items-center gap-2 font-medium text-[#0B1324]">
                                <span class="h-1.5 w-1.5 rounded-full {{ $letter->receipt_status->dotColor() }}" aria-hidden="true"></span>
                                {{ $letter->receipt_status->label() }}
                            </span>
                            <span class="inline-flex items-center gap-2 font-medium text-[#0B1324]">
                                <span class="h-1.5 w-1.5 rounded-full {{ $letter->response_status->dotColor() }}" aria-hidden="true"></span>
                                {{ $letter->response_status->label() }}
                            </span>
                        </div>
                    </div>

                    @if ($letter->receipt_status === \App\Enums\ReceiptStatus::PENDING || $letter->response_status === \App\Enums\ResponseStatus::PENDING)
                        <div class="rounded-xl border border-[#D97706]/30 bg-[#FFFBEB] p-3 text-xs text-[#92400E]">
                            Status penerimaan atau respons dari instansi masih menunggu. Pastikan tindak lanjut surat telah selesai sebelum dipindahkan ke arsip digital.
                        </div>
                    @endif

                    <div>
                        <label for="archiveNote" class="block text-xs font-medium text-[#0B1324]">Catatan pengarsipan (opsional)</label>
                        <textarea
                            id="archiveNote"
                            wire:model="archiveNote"
                            rows="2"
                            placeholder="Proses administrasi dan tindak lanjut instansi telah tuntas"
                            class="mt-2 w-full rounded-lg border border-[#0B1324]/12 bg-[#F8FAFD] px-3 py-2 text-sm text-[#0B1324] placeholder-[#6B7487] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/10"
                        ></textarea>
                        @error('archiveNote')
                            <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-4 border-t border-[#0B1324]/8">
                        <button type="button" wire:click="closeModals" class="h-9 rounded-lg border border-[#0B1324]/12 bg-white px-4 text-xs font-medium text-[#4B5565] hover:bg-[#F4F7FC] cursor-pointer transition-colors duration-150">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled" class="h-9 rounded-lg bg-[#0B1324] px-4 text-xs font-medium text-white hover:bg-[#17284A] active:scale-[0.98] cursor-pointer transition-[background-color,transform] duration-150">
                            Selesaikan &amp; arsipkan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
