<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route($backRoute) }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-[#1E4287] hover:text-[#0F2347]">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Dashboard
            </a>
            <div class="mt-2 flex flex-wrap items-center gap-3">
                <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-[#0F2347]">
                    {{ $letterRequest->letterType->name }}
                </h1>
                <span class="inline-flex items-center rounded-md border border-[#0F2347]/15 bg-white px-2.5 py-0.5 text-xs font-medium text-[#0F2347] tabular-nums">
                    #{{ $letterRequest->id }}
                </span>
            </div>
            <p class="mt-1 text-sm text-[#4B5565] tabular-nums">
                Diajukan pada {{ $letterRequest->created_at->translatedFormat('d M Y, H:i') }}
                @if ($letterRequest->letter_number)
                    &middot; Nomor Surat: <span class="font-medium text-[#0F2347]">{{ $letterRequest->letter_number }}</span>
                @endif
            </p>
        </div>

        @if (auth()->user()->isMahasiswa() && auth()->user()->can('update', $letterRequest))
            <a href="{{ route('mahasiswa.requests.edit', $letterRequest) }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-amber-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-amber-700 transition-colors duration-150 shrink-0">
                Perbaiki data pengajuan
            </a>
        @endif
    </div>

    {{-- Flash Message --}}
    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- Revision Alert --}}
    @if ($letterRequest->status === \App\Enums\LetterStatus::REVISION_NEEDED && $letterRequest->revision_note)
        <div class="rounded-xl border border-amber-300 bg-amber-50 p-5">
            <h2 class="text-sm font-semibold text-amber-900">Catatan Revisi dari Admin Fakultas</h2>
            <p class="mt-1 text-sm text-amber-800 whitespace-pre-line">{{ $letterRequest->revision_note }}</p>
        </div>
    @endif

    {{-- Three Separated Status Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white rounded-xl border border-[#0F2347]/10 p-5 shadow-xs">
            <p class="text-xs font-medium text-[#6B7487]">1. Status Alur Internal</p>
            <div class="mt-2.5">
                <span class="inline-flex items-center rounded-md border px-2.5 py-1 text-xs font-medium {{ $letterRequest->status->color() }}">
                    {{ $letterRequest->status->label() }}
                </span>
            </div>
            <p class="mt-2.5 text-xs text-[#6B7487] tabular-nums">
                @if ($letterRequest->sent_at)
                    Dikirim: {{ $letterRequest->sent_at->translatedFormat('d M Y, H:i') }}
                @elseif ($letterRequest->archived_at)
                    Diarsipkan: {{ $letterRequest->archived_at->translatedFormat('d M Y, H:i') }}
                @else
                    Diperbarui: {{ $letterRequest->updated_at->translatedFormat('d M Y, H:i') }}
                @endif
            </p>
        </div>

        <div class="bg-white rounded-xl border border-[#0F2347]/10 p-5 shadow-xs">
            <p class="text-xs font-medium text-[#6B7487]">2. Status Penerimaan Instansi</p>
            <div class="mt-2.5">
                <span class="inline-flex items-center rounded-md border px-2.5 py-1 text-xs font-medium {{ $letterRequest->receipt_status->color() }}">
                    {{ $letterRequest->receipt_status->label() }}
                </span>
            </div>
            <p class="mt-2.5 text-xs text-[#6B7487] tabular-nums">
                @if ($letterRequest->received_at)
                    Dikonfirmasi: {{ $letterRequest->received_at->translatedFormat('d M Y, H:i') }}
                @else
                    Belum ada konfirmasi penerimaan
                @endif
            </p>
        </div>

        <div class="bg-white rounded-xl border border-[#0F2347]/10 p-5 shadow-xs">
            <p class="text-xs font-medium text-[#6B7487]">3. Status Respons Instansi</p>
            <div class="mt-2.5">
                <span class="inline-flex items-center rounded-md border px-2.5 py-1 text-xs font-medium {{ $letterRequest->response_status->color() }}">
                    {{ $letterRequest->response_status->label() }}
                </span>
            </div>
            <p class="mt-2.5 text-xs text-[#6B7487] tabular-nums">
                @if ($letterRequest->responded_at)
                    Direspons: {{ $letterRequest->responded_at->translatedFormat('d M Y, H:i') }}
                @else
                    Belum ada respons instansi
                @endif
            </p>
            @if ($letterRequest->response_note)
                <p class="mt-2 text-xs text-[#4B5565] border-t border-slate-100 pt-2">
                    {{ $letterRequest->response_note }}
                </p>
            @endif
        </div>
    </div>

    {{-- Detail & Attachments Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left 2/3: Applicant, Activity & Agency --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-[#0F2347]/10 p-6 shadow-xs space-y-5">
                <h2 class="text-base font-semibold text-[#0F2347] border-b border-[#0F2347]/8 pb-3">
                    Informasi Pemohon &amp; Kegiatan
                </h2>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                    <div>
                        <dt class="text-xs font-medium text-[#6B7487]">Nama Mahasiswa</dt>
                        <dd class="mt-1 font-medium text-[#0F2347]">{{ $letterRequest->user->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#6B7487]">NIM / Program Studi</dt>
                        <dd class="mt-1 font-medium text-[#0F2347] tabular-nums">
                            {{ $letterRequest->user->nim ?? '-' }}
                            @if ($letterRequest->user->prodi)
                                &middot; {{ $letterRequest->user->prodi }}
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#6B7487]">Nomor Kontak (WA/HP)</dt>
                        <dd class="mt-1 font-medium text-[#0F2347] tabular-nums">{{ $letterRequest->user->phone ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#6B7487]">Rencana Tanggal Kegiatan</dt>
                        <dd class="mt-1 font-medium text-[#0F2347] tabular-nums">{{ $letterRequest->planned_date->translatedFormat('d F Y') }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-medium text-[#6B7487]">Mata Kuliah / Nama Kegiatan</dt>
                        <dd class="mt-1 font-medium text-[#0F2347]">{{ $letterRequest->course_or_activity }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-medium text-[#6B7487]">Tujuan Pengajuan</dt>
                        <dd class="mt-1 text-[#4B5565] whitespace-pre-line">{{ $letterRequest->purpose }}</dd>
                    </div>
                </dl>

                @if (! empty($letterRequest->group_members))
                    <div class="pt-4 border-t border-[#0F2347]/8">
                        <h3 class="text-xs font-semibold text-[#0F2347] mb-2.5">
                            Anggota Kelompok ({{ count($letterRequest->group_members) }})
                        </h3>
                        <div class="overflow-x-auto rounded-lg border border-slate-200">
                            <table class="min-w-full divide-y divide-slate-200 text-sm">
                                <thead class="bg-[#F5F7FA]">
                                    <tr>
                                        <th class="px-3.5 py-2 text-left text-xs font-medium text-[#4B5565]">No</th>
                                        <th class="px-3.5 py-2 text-left text-xs font-medium text-[#4B5565]">Nama Lengkap</th>
                                        <th class="px-3.5 py-2 text-left text-xs font-medium text-[#4B5565]">NIM</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 bg-white">
                                    @foreach ($letterRequest->group_members as $idx => $member)
                                        <tr>
                                            <td class="px-3.5 py-2 text-xs text-[#6B7487] tabular-nums">{{ $idx + 1 }}</td>
                                            <td class="px-3.5 py-2 font-medium text-[#0F2347]">{{ $member['name'] ?? '-' }}</td>
                                            <td class="px-3.5 py-2 text-[#4B5565] tabular-nums">{{ $member['nim'] ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-xl border border-[#0F2347]/10 p-6 shadow-xs space-y-3">
                <h2 class="text-base font-semibold text-[#0F2347] border-b border-[#0F2347]/8 pb-3">
                    Instansi Tujuan
                </h2>
                <div class="flex flex-wrap items-center gap-2">
                    <p class="text-sm font-semibold text-[#0F2347]">{{ $letterRequest->destinationAgencyName() }}</p>
                    @if ($letterRequest->agency)
                        <span class="inline-flex items-center rounded-md border border-slate-200 bg-[#F5F7FA] px-2 py-0.5 text-xs font-medium text-[#4B5565]">
                            {{ $letterRequest->agency->type }}
                        </span>
                    @else
                        <span class="inline-flex items-center rounded-md border border-slate-200 bg-[#F5F7FA] px-2 py-0.5 text-xs font-medium text-[#4B5565]">
                            Input manual
                        </span>
                    @endif
                </div>
                <p class="text-sm text-[#4B5565]">
                    {{ $letterRequest->destinationAgencyAddress() ?: 'Alamat belum dicantumkan' }}
                </p>
            </div>
        </div>

        {{-- Right 1/3: Documents & Attachments --}}
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-[#0F2347]/10 p-6 shadow-xs space-y-4">
                <h2 class="text-base font-semibold text-[#0F2347] border-b border-[#0F2347]/8 pb-3">
                    Dokumen &amp; Lampiran
                </h2>

                @if ($letterRequest->issued_file_path)
                    <div class="rounded-lg border border-emerald-200 bg-emerald-50/70 p-3.5">
                        <p class="text-xs font-semibold text-emerald-900">Surat Resmi Diterbitkan</p>
                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <a href="{{ route('letters.documents.preview', [$letterRequest, 'issued']) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center gap-1.5 rounded-lg border border-[#0F2347]/20 bg-white px-3 py-1.5 text-xs font-medium text-[#0F2347] hover:bg-[#EFF6FF]">
                                Preview PDF
                            </a>
                            <a href="{{ route('letters.documents.download', [$letterRequest, 'issued']) }}"
                               class="inline-flex items-center gap-1.5 rounded-lg bg-[#0F2347] px-3 py-1.5 text-xs font-medium text-white hover:bg-[#163264]">
                                Unduh PDF Surat Resmi
                            </a>
                        </div>
                    </div>
                @endif

                @if ($letterRequest->response_file_path)
                    <div class="rounded-lg border border-sky-200 bg-sky-50/70 p-3.5">
                        <p class="text-xs font-semibold text-sky-900">Surat Balasan Instansi</p>
                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <a href="{{ route('letters.documents.preview', [$letterRequest, 'response']) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center gap-1.5 rounded-lg border border-[#0F2347]/20 bg-white px-3 py-1.5 text-xs font-medium text-[#0F2347] hover:bg-[#EFF6FF]">
                                Preview
                            </a>
                            <a href="{{ route('letters.documents.download', [$letterRequest, 'response']) }}"
                               class="inline-flex items-center gap-1.5 rounded-lg border border-[#0F2347]/20 bg-white px-3 py-1.5 text-xs font-medium text-[#0F2347] hover:bg-[#EFF6FF]">
                                Unduh Surat Balasan
                            </a>
                        </div>
                    </div>
                @endif

                <div>
                    <p class="text-xs font-medium text-[#6B7487] mb-2">
                        Lampiran Pendukung Mahasiswa ({{ $letterRequest->attachments->count() }})
                    </p>
                    @if ($letterRequest->attachments->isEmpty())
                        <p class="text-xs text-[#6B7487] italic">Tidak ada lampiran pendukung yang diunggah.</p>
                    @else
                        <ul class="divide-y divide-slate-200 rounded-lg border border-slate-200 bg-[#F5F7FA]">
                            @foreach ($letterRequest->attachments as $attachment)
                                <li class="flex items-center justify-between gap-3 px-3.5 py-2.5">
                                    <div class="min-w-0">
                                        <p class="text-xs font-medium text-[#0F2347] truncate">{{ $attachment->file_name }}</p>
                                        @if ($attachment->file_size)
                                            <p class="text-[11px] text-[#6B7487] tabular-nums">
                                                {{ number_format($attachment->file_size / 1024, 1) }} KB
                                            </p>
                                        @endif
                                    </div>
                                    <a href="{{ route('letters.attachments.download', [$letterRequest, $attachment]) }}"
                                       class="shrink-0 rounded-md border border-[#0F2347]/15 bg-white px-2.5 py-1 text-xs font-medium text-[#0F2347] hover:bg-[#EFF6FF]">
                                        Unduh
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Audit Trail Timeline --}}
    <div class="bg-white rounded-xl border border-[#0F2347]/10 p-6 shadow-xs space-y-5">
        <div class="border-b border-[#0F2347]/8 pb-3">
            <h2 class="text-base font-semibold text-[#0F2347]">Timeline Riwayat Status (Audit Trail)</h2>
            <p class="mt-0.5 text-xs text-[#6B7487]">Setiap perubahan status internal, penerimaan, maupun respons instansi tercatat otomatis beserta pelaku dan waktunya.</p>
        </div>

        @if ($letterRequest->logs->isEmpty())
            <p class="text-sm text-[#6B7487] italic">Belum ada riwayat perubahan status tercatat.</p>
        @else
            <ol class="relative border-s border-[#0F2347]/15 ml-3 space-y-6">
                @foreach ($letterRequest->logs as $log)
                    <li wire:key="status-log-{{ $log->id }}" class="ms-6">
                        <span class="absolute -start-2 mt-1.5 h-3.5 w-3.5 rounded-full border-2 border-white bg-[#0F2347] ring-2 ring-[#0F2347]/15"></span>
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-semibold text-[#0F2347]">
                                    {{ $this->statusTypeLabel($log->status_type) }}
                                </span>
                                @if ($log->old_status)
                                    <span class="inline-flex items-center rounded-md border px-2 py-0.5 text-xs font-medium {{ $this->statusBadgeColor($log->status_type, $log->old_status) }}">
                                        {{ $this->statusBadgeLabel($log->status_type, $log->old_status) }}
                                    </span>
                                    <span class="text-xs text-[#6B7487]">&rarr;</span>
                                @endif
                                <span class="inline-flex items-center rounded-md border px-2 py-0.5 text-xs font-medium {{ $this->statusBadgeColor($log->status_type, $log->new_status) }}">
                                    {{ $this->statusBadgeLabel($log->status_type, $log->new_status) }}
                                </span>
                            </div>
                            <time class="text-xs text-[#6B7487] tabular-nums">
                                {{ $log->created_at?->translatedFormat('d M Y, H:i') }}
                            </time>
                        </div>
                        @if ($log->note)
                            <p class="mt-1.5 text-sm text-[#4B5565]">{{ $log->note }}</p>
                        @endif
                        <p class="mt-1 text-xs text-[#6B7487]">
                            Oleh: {{ $log->user?->name ?? 'Sistem' }}
                            @if ($log->user?->role)
                                ({{ $log->user->role->label() }})
                            @endif
                        </p>
                    </li>
                @endforeach
            </ol>
        @endif
    </div>
</div>
