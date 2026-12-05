<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('letters.show', $letterRequest) }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-[#1E4287] hover:text-[#0F2347]">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Detail Surat
            </a>
            <h1 class="mt-2 text-2xl sm:text-3xl font-semibold tracking-tight text-[#0F2347]">
                Perbaiki Pengajuan Surat
            </h1>
            <p class="mt-1 text-sm text-[#4B5565]">
                Pengajuan #{{ $letterRequest->id }} &middot; {{ $letterRequest->letterType->name }}
            </p>
        </div>
    </div>

    {{-- Catatan Revisi dari Admin --}}
    <div class="rounded-xl border border-amber-300 bg-amber-50 p-5">
        <div class="flex items-start gap-3">
            <svg class="h-5 w-5 text-amber-700 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
            </svg>
            <div>
                <h2 class="text-sm font-semibold text-amber-900">Catatan Revisi dari Admin Fakultas</h2>
                <p class="mt-1 text-sm text-amber-800 whitespace-pre-line">
                    {{ $letterRequest->revision_note ?: 'Mohon periksa dan lengkapi kembali data pengajuan serta lampiran pendukung Anda.' }}
                </p>
            </div>
        </div>
    </div>

    @include('livewire.mahasiswa.partials._letter-request-form', [
        'submitLabel' => 'Kirim ulang perbaikan',
        'existingAttachments' => $letterRequest->attachments,
    ])
</div>
