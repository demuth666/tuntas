<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('mahasiswa.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-[#1E4287] hover:text-[#0F2347]">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Dashboard
            </a>
            <h1 class="mt-2 text-2xl sm:text-3xl font-semibold tracking-tight text-[#0F2347]">
                Ajukan Surat Baru
            </h1>
            <p class="mt-1 text-sm text-[#4B5565]">
                Lengkapi formulir pengajuan surat kegiatan akademik untuk diverifikasi oleh Admin Fakultas.
            </p>
        </div>
    </div>

    @include('livewire.mahasiswa.partials._letter-request-form', [
        'submitLabel' => 'Kirim pengajuan surat',
    ])
</div>
