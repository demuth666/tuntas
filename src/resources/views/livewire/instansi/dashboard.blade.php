@php
    $totalIncoming = max(1, $stats['total_incoming']);
    $approvedPct = round(($stats['approved_response'] / $totalIncoming) * 100, 2);
    $inProgressPct = round(($stats['in_progress_response'] / $totalIncoming) * 100, 2);
    $rejectedPct = round(($stats['rejected_response'] / $totalIncoming) * 100, 2);
    $pendingPct = max(0, round(100 - $approvedPct - $inProgressPct - $rejectedPct, 2));
@endphp

<div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-medium tracking-tight text-[#0B1324]">
                Surat Masuk FISIP
            </h1>
            <p class="mt-1 text-sm text-[#4B5565]">
                {{ auth()->user()->name }}
                @if ($agency)
                    &middot; {{ $agency->name }} ({{ $agency->type }})
                @endif
            </p>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="rounded-xl border border-[#16A34A]/25 bg-[#F0FDF4] px-4 py-3 text-sm font-medium text-[#166534]">
            {{ session('success') }}
        </div>
    @endif

    @if (! $agency)
        <div class="rounded-xl border border-[#D97706]/30 bg-[#FFFBEB] px-4 py-3 text-sm text-[#92400E]">
            Akun Anda belum terhubung ke data instansi mana pun. Hubungi Admin Fakultas FISIP untuk menautkan akun ke instansi tujuan.
        </div>
    @endif

    {{-- Overview Band: Compact Stats + Proportional Response Bar --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <div class="lg:col-span-7 bg-white rounded-xl border border-[#0B1324]/8 grid grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-[#0B1324]/8">
            <div class="p-5">
                <p class="text-xs text-[#6B7487]">Surat masuk</p>
                <p class="mt-3 text-3xl leading-none font-medium tabular-nums text-[#0B1324]">{{ $stats['total_incoming'] }}</p>
                <p class="mt-2 text-xs text-[#6B7487]">Untuk instansi Anda</p>
            </div>
            <div class="p-5">
                <p class="inline-flex items-center gap-2 text-xs text-[#6B7487]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#D97706]" aria-hidden="true"></span>
                    Belum dikonfirmasi
                </p>
                <p class="mt-3 text-3xl leading-none font-medium tabular-nums text-[#0B1324]">{{ $stats['pending_receipt'] }}</p>
                <p class="mt-2 text-xs text-[#6B7487]">Menunggu tanda terima</p>
            </div>
            <div class="p-5">
                <p class="inline-flex items-center gap-2 text-xs text-[#6B7487]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#3B6AF5]" aria-hidden="true"></span>
                    Menunggu respons
                </p>
                <p class="mt-3 text-3xl leading-none font-medium tabular-nums text-[#0B1324]">{{ $stats['pending_response'] }}</p>
                <p class="mt-2 text-xs text-[#6B7487]">Belum ditindaklanjuti</p>
            </div>
            <div class="p-5">
                <p class="inline-flex items-center gap-2 text-xs text-[#6B7487]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#16A34A]" aria-hidden="true"></span>
                    Sudah direspons
                </p>
                <p class="mt-3 text-3xl leading-none font-medium tabular-nums text-[#0B1324]">{{ $stats['responded'] }}</p>
                <p class="mt-2 text-xs text-[#6B7487]">Tindak lanjut tercatat</p>
            </div>
        </div>

        <div class="lg:col-span-5 bg-white rounded-xl border border-[#0B1324]/8 p-5 flex flex-col justify-between gap-4">
            <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-medium text-[#0B1324]">Ringkasan respons tindak lanjut</p>
                <span class="font-mono text-xs text-[#6B7487] tabular-nums">{{ $stats['total_incoming'] }} surat</span>
            </div>

            <div class="h-2 w-full rounded-full bg-[#F4F7FC] overflow-hidden flex gap-0.5" role="img" aria-label="Proporsi status respons instansi">
                @if ($stats['total_incoming'] > 0)
                    @if ($stats['approved_response'] > 0)
                        <div class="h-full bg-[#16A34A]" style="width: {{ $approvedPct }}%"></div>
                    @endif
                    @if ($stats['in_progress_response'] > 0)
                        <div class="h-full bg-[#3B6AF5]" style="width: {{ $inProgressPct }}%"></div>
                    @endif
                    @if ($stats['rejected_response'] > 0)
                        <div class="h-full bg-[#DC2626]" style="width: {{ $rejectedPct }}%"></div>
                    @endif
                    @if ($stats['pending_response'] > 0)
                        <div class="h-full bg-[#94A3B8]" style="width: {{ $pendingPct }}%"></div>
                    @endif
                @endif
            </div>

            <div class="grid grid-cols-2 gap-x-4 gap-y-2 text-xs">
                <div class="flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-2 text-[#4B5565]">
                        <span class="h-2 w-2 rounded-full bg-[#16A34A] shrink-0" aria-hidden="true"></span>
                        Disetujui
                    </span>
                    <span class="font-mono tabular-nums text-[#0B1324]">{{ $stats['approved_response'] }}</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-2 text-[#4B5565]">
                        <span class="h-2 w-2 rounded-full bg-[#3B6AF5] shrink-0" aria-hidden="true"></span>
                        Proses / info
                    </span>
                    <span class="font-mono tabular-nums text-[#0B1324]">{{ $stats['in_progress_response'] }}</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-2 text-[#4B5565]">
                        <span class="h-2 w-2 rounded-full bg-[#DC2626] shrink-0" aria-hidden="true"></span>
                        Ditolak
                    </span>
                    <span class="font-mono tabular-nums text-[#0B1324]">{{ $stats['rejected_response'] }}</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-2 text-[#4B5565]">
                        <span class="h-2 w-2 rounded-full bg-[#94A3B8] shrink-0" aria-hidden="true"></span>
                        Menunggu
                    </span>
                    <span class="font-mono tabular-nums text-[#0B1324]">{{ $stats['pending_response'] }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Incoming Letters Table & Filters --}}
    <div class="bg-white rounded-xl border border-[#0B1324]/8 overflow-hidden">
        <div class="p-5 border-b border-[#0B1324]/8 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h2 class="text-base font-medium text-[#0B1324]">Daftar surat masuk</h2>
                    <p class="mt-1 text-xs text-[#6B7487]">Tinjau dokumen resmi, konfirmasi penerimaan berkas, dan berikan respons tindak lanjut</p>
                </div>

                @if ($search !== '' || $receiptFilter !== '' || $responseFilter !== '')
                    <button
                        type="button"
                        wire:click="resetFilters"
                        class="self-start sm:self-auto h-8 rounded-lg border border-[#0B1324]/12 bg-white px-3 text-xs font-medium text-[#4B5565] hover:bg-[#F4F7FC] hover:text-[#0B1324] transition-colors duration-150 cursor-pointer"
                    >
                        Reset filter
                    </button>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <input
                    wire:model.live.debounce.300ms="search"
                    type="search"
                    placeholder="Cari nomor surat, mahasiswa, atau NIM"
                    class="h-9 w-full rounded-lg border border-[#0B1324]/12 bg-[#F8FAFD] px-3 text-sm text-[#0B1324] placeholder-[#6B7487] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/10 transition-colors duration-150"
                >

                <select
                    wire:model.live="receiptFilter"
                    aria-label="Filter status penerimaan"
                    class="h-9 w-full rounded-lg border border-[#0B1324]/12 bg-[#F8FAFD] px-3 text-sm text-[#0B1324] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/10 transition-colors duration-150"
                >
                    <option value="">Semua status penerimaan</option>
                    @foreach ($receiptFilters as $status)
                        <option value="{{ $status->value }}">{{ $status->label() }}</option>
                    @endforeach
                </select>

                <select
                    wire:model.live="responseFilter"
                    aria-label="Filter status respons"
                    class="h-9 w-full rounded-lg border border-[#0B1324]/12 bg-[#F8FAFD] px-3 text-sm text-[#0B1324] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/10 transition-colors duration-150"
                >
                    <option value="">Semua status respons</option>
                    @foreach ($responseFilters as $status)
                        <option value="{{ $status->value }}">{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        @if ($letters->isEmpty())
            <div class="p-12 text-center">
                <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-lg bg-[#F4F7FC] text-[#6B7487]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-sm font-medium text-[#0B1324]">Tidak ada surat masuk ditemukan</h3>
                <p class="mt-1 text-xs text-[#6B7487]">
                    @if ($search !== '' || $receiptFilter !== '' || $responseFilter !== '')
                        Ubah kata kunci pencarian atau sesuaikan filter status
                    @else
                        Belum ada surat resmi dari FISIP yang dikirim ke instansi Anda
                    @endif
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#0B1324]/8">
                    <thead class="bg-[#F8FAFD]">
                        <tr>
                            <th scope="col" class="px-5 py-3 text-left text-xs font-medium text-[#4B5565]">Surat &amp; nomor</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-[#4B5565]">Mahasiswa &amp; kegiatan</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-[#4B5565]">Penerimaan</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-[#4B5565]">Respons tindak lanjut</th>
                            <th scope="col" class="px-5 py-3 text-right text-xs font-medium text-[#4B5565]">Dokumen &amp; aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#0B1324]/8 bg-white">
                        @foreach ($letters as $item)
                            <tr wire:key="instansi-letter-row-{{ $item->id }}" class="hover:bg-[#F8FAFD] transition-colors duration-150">
                                <td class="px-5 py-4 align-top">
                                    <div class="text-sm font-medium text-[#0B1324]">
                                        {{ $item->letterType->name }}
                                    </div>
                                    <div class="mt-1 font-mono text-xs text-[#0B1324] tabular-nums">
                                        {{ $item->letter_number ?? '-' }}
                                    </div>
                                    <div class="mt-2 flex flex-wrap items-center gap-2 font-mono text-xs text-[#6B7487] tabular-nums">
                                        @if ($item->sent_at)
                                            <span>{{ $item->sent_at->translatedFormat('d M Y, H:i') }}</span>
                                        @endif
                                        @if ($item->status === \App\Enums\LetterStatus::ARCHIVED)
                                            <span class="inline-flex items-center gap-2 font-sans text-xs text-[#4B5565]">
                                                <span class="h-1.5 w-1.5 rounded-full bg-[#0B1324]" aria-hidden="true"></span>
                                                {{ $item->status->label() }}
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <td class="px-4 py-4 align-top">
                                    <div class="text-sm font-medium text-[#0B1324]">{{ $item->user->name }}</div>
                                    <div class="mt-1 text-xs text-[#4B5565] tabular-nums">
                                        <span class="font-mono">{{ $item->user->nim ?? '-' }}</span>
                                        @if ($item->user->prodi)
                                            &middot; {{ $item->user->prodi }}
                                        @endif
                                    </div>
                                    <div class="mt-1 text-xs text-[#4B5565] line-clamp-1">{{ $item->course_or_activity }}</div>
                                    <div class="mt-1 font-mono text-xs text-[#6B7487] tabular-nums">
                                        Rencana: {{ $item->planned_date->translatedFormat('d M Y') }}
                                    </div>
                                </td>

                                <td class="px-4 py-4 align-top whitespace-nowrap">
                                    <span class="inline-flex items-center gap-2 text-xs {{ $item->receipt_status === \App\Enums\ReceiptStatus::PENDING ? 'text-[#6B7487]' : 'font-medium text-[#0B1324]' }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $item->receipt_status->dotColor() }} shrink-0" aria-hidden="true"></span>
                                        {{ $item->receipt_status->label() }}
                                    </span>
                                    @if ($item->received_at)
                                        <p class="mt-1 font-mono text-xs text-[#6B7487] tabular-nums">
                                            {{ $item->received_at->translatedFormat('d M Y, H:i') }}
                                        </p>
                                    @endif
                                </td>

                                <td class="px-4 py-4 align-top">
                                    <span class="inline-flex items-center gap-2 text-xs {{ $item->response_status === \App\Enums\ResponseStatus::PENDING ? 'text-[#6B7487]' : 'font-medium text-[#0B1324]' }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $item->response_status->dotColor() }} shrink-0" aria-hidden="true"></span>
                                        {{ $item->response_status->label() }}
                                    </span>
                                    @if ($item->responded_at)
                                        <p class="mt-1 font-mono text-xs text-[#6B7487] tabular-nums">
                                            {{ $item->responded_at->translatedFormat('d M Y, H:i') }}
                                        </p>
                                    @endif
                                    @if ($item->response_note)
                                        <p class="mt-1 max-w-xs text-xs text-[#4B5565] line-clamp-2">
                                            {{ $item->response_note }}
                                        </p>
                                    @endif
                                    @if ($item->response_file_path)
                                        <a href="{{ route('letters.documents.download', [$item, 'response']) }}"
                                           class="mt-1 inline-flex items-center text-xs font-medium text-[#3B6AF5] hover:text-[#2952CC]">
                                            Unduh surat balasan
                                        </a>
                                    @endif
                                </td>

                                <td class="px-5 py-4 align-top whitespace-nowrap text-right">
                                    @php($receiptPending = $item->receipt_status === \App\Enums\ReceiptStatus::PENDING)
                                    <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                        @if ($item->issued_file_path)
                                            <a href="{{ route('letters.documents.preview', [$item, 'issued']) }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="inline-flex h-8 items-center rounded-lg border border-[#0B1324]/12 bg-white px-3 text-xs font-medium text-[#0B1324] hover:bg-[#F4F7FC] transition-colors duration-150">
                                                Preview PDF
                                            </a>
                                            <a href="{{ route('letters.documents.download', [$item, 'issued']) }}"
                                               class="inline-flex h-8 items-center rounded-lg border border-[#0B1324]/12 bg-white px-3 text-xs font-medium text-[#0B1324] hover:bg-[#F4F7FC] transition-colors duration-150">
                                                Unduh PDF
                                            </a>
                                        @endif

                                        <button
                                            type="button"
                                            wire:click="openReceiptModal({{ $item->id }})"
                                            class="inline-flex h-8 items-center rounded-lg px-3 text-xs font-medium cursor-pointer transition-[background-color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)] {{ $receiptPending ? 'bg-[#0B1324] text-white hover:bg-[#17284A] active:scale-[0.98]' : 'border border-[#0B1324]/12 bg-white text-[#0B1324] hover:bg-[#F4F7FC]' }}"
                                        >
                                            Konfirmasi terima
                                        </button>

                                        <button
                                            type="button"
                                            wire:click="openResponseModal({{ $item->id }})"
                                            class="inline-flex h-8 items-center rounded-lg px-3 text-xs font-medium cursor-pointer transition-[background-color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)] {{ ! $receiptPending && $item->response_status === \App\Enums\ResponseStatus::PENDING ? 'bg-[#0B1324] text-white hover:bg-[#17284A] active:scale-[0.98]' : 'border border-[#0B1324]/12 bg-white text-[#0B1324] hover:bg-[#F4F7FC]' }}"
                                        >
                                            Beri respons
                                        </button>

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

            @if ($letters->hasPages())
                <div class="px-5 py-4 border-t border-[#0B1324]/8 bg-white">
                    {{ $letters->links() }}
                </div>
            @endif
        @endif
    </div>

    {{-- Modal 1: Konfirmasi Penerimaan --}}
    @if ($showReceiptModal && $this->selectedLetter)
        @php($letter = $this->selectedLetter)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-[#0B1324]/40 p-4" role="dialog" aria-modal="true">
            <div class="w-full max-w-lg rounded-2xl bg-white border border-[#0B1324]/10 shadow-[0_16px_48px_rgba(11,19,36,0.14)] overflow-hidden">
                <div class="px-6 py-4 bg-[#F8FAFD] border-b border-[#0B1324]/8 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-medium text-[#0B1324]">
                            Konfirmasi penerimaan <span class="font-mono text-[#6B7487]">#{{ $letter->id }}</span>
                        </h3>
                        <p class="mt-1 font-mono text-xs text-[#6B7487] tabular-nums">Nomor surat: {{ $letter->letter_number ?? '-' }}</p>
                    </div>
                    <button type="button" wire:click="closeModals" class="h-8 w-8 inline-flex items-center justify-center rounded-lg text-[#6B7487] hover:bg-white hover:text-[#0B1324] cursor-pointer transition-colors duration-150" aria-label="Tutup">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="submitReceipt" class="p-6 space-y-4">
                    <div class="rounded-xl bg-[#F8FAFD] border border-[#0B1324]/8 p-4 text-xs space-y-2">
                        <p class="text-[#4B5565]"><span class="font-medium text-[#0B1324]">Jenis surat:</span> {{ $letter->letterType->name }}</p>
                        <p class="text-[#4B5565]"><span class="font-medium text-[#0B1324]">Mahasiswa:</span> {{ $letter->user->name }} ({{ $letter->user->nim ?? '-' }})</p>
                        <p class="text-[#4B5565]"><span class="font-medium text-[#0B1324]">Kegiatan:</span> {{ $letter->course_or_activity }}</p>
                    </div>

                    <div>
                        <span class="block text-xs font-medium text-[#0B1324] mb-2">
                            Status penerimaan berkas <span class="text-[#DC2626]">*</span>
                        </span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="flex items-start gap-2 rounded-xl border p-3 cursor-pointer transition-colors duration-150 {{ $receiptStatus === 'received' ? 'border-[#0B1324] bg-[#F8FAFD]' : 'border-[#0B1324]/12 bg-white hover:bg-[#F8FAFD]' }}">
                                <input
                                    type="radio"
                                    wire:model.live="receiptStatus"
                                    value="received"
                                    class="mt-1 text-[#0B1324] focus:ring-[#0B1324]"
                                >
                                <div>
                                    <span class="block text-xs font-medium text-[#0B1324]">Sudah diterima</span>
                                    <span class="mt-1 block text-xs text-[#6B7487]">Surat resmi telah diterima instansi</span>
                                </div>
                            </label>
                            <label class="flex items-start gap-2 rounded-xl border p-3 cursor-pointer transition-colors duration-150 {{ $receiptStatus === 'not_received' ? 'border-[#DC2626] bg-[#FEF2F2]' : 'border-[#0B1324]/12 bg-white hover:bg-[#F8FAFD]' }}">
                                <input
                                    type="radio"
                                    wire:model.live="receiptStatus"
                                    value="not_received"
                                    class="mt-1 text-[#DC2626] focus:ring-[#DC2626]"
                                >
                                <div>
                                    <span class="block text-xs font-medium text-[#991B1B]">Belum diterima</span>
                                    <span class="mt-1 block text-xs text-[#B91C1C]">Berkas fisik atau digital belum masuk</span>
                                </div>
                            </label>
                        </div>
                        @error('receiptStatus')
                            <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="receiptNote" class="block text-xs font-medium text-[#0B1324]">Catatan penerimaan (opsional)</label>
                        <textarea
                            id="receiptNote"
                            wire:model="receiptNote"
                            rows="2"
                            placeholder="Diterima oleh bagian persuratan atau sekretariat instansi"
                            class="mt-2 w-full rounded-lg border border-[#0B1324]/12 bg-[#F8FAFD] px-3 py-2 text-sm text-[#0B1324] placeholder-[#6B7487] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/10"
                        ></textarea>
                        @error('receiptNote')
                            <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-4 border-t border-[#0B1324]/8">
                        <button type="button" wire:click="closeModals" class="h-9 rounded-lg border border-[#0B1324]/12 bg-white px-4 text-xs font-medium text-[#4B5565] hover:bg-[#F4F7FC] cursor-pointer transition-colors duration-150">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled" class="h-9 rounded-lg bg-[#0B1324] px-4 text-xs font-medium text-white hover:bg-[#17284A] active:scale-[0.98] cursor-pointer transition-[background-color,transform] duration-150">
                            Simpan konfirmasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Modal 2: Pemberian Respons --}}
    @if ($showResponseModal && $this->selectedLetter)
        @php($letter = $this->selectedLetter)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-[#0B1324]/40 p-4" role="dialog" aria-modal="true">
            <div class="w-full max-w-lg rounded-2xl bg-white border border-[#0B1324]/10 shadow-[0_16px_48px_rgba(11,19,36,0.14)] overflow-hidden">
                <div class="px-6 py-4 bg-[#F8FAFD] border-b border-[#0B1324]/8 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-medium text-[#0B1324]">
                            Respons tindak lanjut <span class="font-mono text-[#6B7487]">#{{ $letter->id }}</span>
                        </h3>
                        <p class="mt-1 text-xs text-[#6B7487]">{{ $letter->letterType->name }} &middot; {{ $letter->user->name }}</p>
                    </div>
                    <button type="button" wire:click="closeModals" class="h-8 w-8 inline-flex items-center justify-center rounded-lg text-[#6B7487] hover:bg-white hover:text-[#0B1324] cursor-pointer transition-colors duration-150" aria-label="Tutup">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="submitResponse" class="p-6 space-y-4 max-h-[85vh] overflow-y-auto">
                    <div class="rounded-xl bg-[#F8FAFD] border border-[#0B1324]/8 p-4 text-xs space-y-2">
                        <p class="text-[#4B5565]"><span class="font-medium text-[#0B1324]">Nomor surat:</span> <span class="font-mono">{{ $letter->letter_number ?? '-' }}</span></p>
                        <p class="text-[#4B5565]"><span class="font-medium text-[#0B1324]">Kegiatan:</span> {{ $letter->course_or_activity }}</p>
                        <p class="text-[#4B5565]"><span class="font-medium text-[#0B1324]">Tujuan:</span> {{ $letter->purpose }}</p>
                    </div>

                    <div>
                        <label for="responseStatus" class="block text-xs font-medium text-[#0B1324]">
                            Hasil respons instansi <span class="text-[#DC2626]">*</span>
                        </label>
                        <select
                            id="responseStatus"
                            wire:model="responseStatus"
                            class="mt-2 h-10 w-full rounded-lg border border-[#0B1324]/12 bg-[#F8FAFD] px-3 text-sm text-[#0B1324] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/10"
                        >
                            <option value="">Pilih status respons</option>
                            @foreach ($responseActionOptions as $option)
                                <option value="{{ $option->value }}">{{ $option->label() }}</option>
                            @endforeach
                        </select>
                        @error('responseStatus')
                            <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="responseNote" class="block text-xs font-medium text-[#0B1324]">
                            Catatan / pesan tindak lanjut <span class="text-[#DC2626]">*</span>
                        </label>
                        <textarea
                            id="responseNote"
                            wire:model="responseNote"
                            rows="3"
                            placeholder="Tuliskan keputusan, jadwal pelaksanaan, PIC, atau kekurangan berkas"
                            class="mt-2 w-full rounded-lg border border-[#0B1324]/12 bg-[#F8FAFD] px-3 py-2 text-sm text-[#0B1324] placeholder-[#6B7487] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/10"
                        ></textarea>
                        @error('responseNote')
                            <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="responseFile" class="block text-xs font-medium text-[#0B1324]">
                            Unggah surat balasan (opsional)
                        </label>
                        @if ($letter->response_file_path)
                            <div class="mt-2 mb-2 flex items-center justify-between rounded-lg border border-[#3B6AF5]/25 bg-[#F8FAFD] px-3 py-2 text-xs text-[#0B1324]">
                                <span>Surat balasan sudah terunggah</span>
                                <a href="{{ route('letters.documents.download', [$letter, 'response']) }}" class="font-medium text-[#3B6AF5] underline">
                                    Unduh saat ini
                                </a>
                            </div>
                        @endif
                        <input
                            id="responseFile"
                            type="file"
                            wire:model="responseFile"
                            accept=".pdf,.jpg,.jpeg,.png"
                            class="mt-2 block w-full text-xs text-[#4B5565] file:mr-3 file:h-9 file:rounded-lg file:border file:border-[#0B1324]/12 file:bg-[#F8FAFD] file:px-3 file:text-xs file:font-medium file:text-[#0B1324] hover:file:bg-[#F4F7FC]"
                        >
                        <p class="mt-1 text-xs text-[#6B7487]">Format PDF, JPG, JPEG, atau PNG (maksimal 5 MB)</p>
                        <div wire:loading wire:target="responseFile" class="mt-1 text-xs text-[#3B6AF5]">Mengunggah surat balasan...</div>
                        @error('responseFile')
                            <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-4 border-t border-[#0B1324]/8">
                        <button type="button" wire:click="closeModals" class="h-9 rounded-lg border border-[#0B1324]/12 bg-white px-4 text-xs font-medium text-[#4B5565] hover:bg-[#F4F7FC] cursor-pointer transition-colors duration-150">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled" class="h-9 rounded-lg bg-[#0B1324] px-4 text-xs font-medium text-white hover:bg-[#17284A] active:scale-[0.98] cursor-pointer transition-[background-color,transform] duration-150">
                            Kirim respons
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
