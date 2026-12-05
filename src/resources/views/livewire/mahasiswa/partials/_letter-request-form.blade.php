<form wire:submit="submit" class="space-y-6">
    {{-- Section 1: Identitas Mahasiswa --}}
    <div class="bg-white rounded-xl border border-[#0F2347]/10 p-6 shadow-xs space-y-5">
        <div class="border-b border-[#0F2347]/8 pb-4">
            <h2 class="text-base font-semibold text-[#0F2347]">1. Identitas Pemohon</h2>
            <p class="mt-0.5 text-xs text-[#6B7487]">Data akademik diambil dari akun Anda. Pastikan nomor WA/HP aktif agar mudah dihubungi admin fakultas.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <span class="block text-xs font-medium text-[#6B7487]">Nama lengkap</span>
                <p class="mt-1 text-sm font-medium text-[#0F2347]">{{ auth()->user()->name }}</p>
            </div>
            <div>
                <span class="block text-xs font-medium text-[#6B7487]">NIM</span>
                <p class="mt-1 text-sm font-medium text-[#0F2347] tabular-nums">{{ auth()->user()->nim ?? '-' }}</p>
            </div>
            <div>
                <span class="block text-xs font-medium text-[#6B7487]">Program studi</span>
                <p class="mt-1 text-sm font-medium text-[#0F2347]">{{ auth()->user()->prodi ?? '-' }}</p>
            </div>
            <div>
                <label for="phone" class="block text-xs font-medium text-[#0F2347]">
                    Nomor kontak (WA/HP) <span class="text-rose-600">*</span>
                </label>
                <input
                    wire:model.blur="form.phone"
                    id="phone"
                    type="text"
                    placeholder="081234567890"
                    class="mt-1 block w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2 text-sm text-[#111827] placeholder-[#6B7487] tabular-nums focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15 transition-colors duration-150"
                >
                @error('form.phone')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    {{-- Section 2: Detail Surat & Kegiatan --}}
    <div class="bg-white rounded-xl border border-[#0F2347]/10 p-6 shadow-xs space-y-5">
        <div class="border-b border-[#0F2347]/8 pb-4">
            <h2 class="text-base font-semibold text-[#0F2347]">2. Detail Surat &amp; Kegiatan</h2>
            <p class="mt-0.5 text-xs text-[#6B7487]">Lengkapi jenis surat, kegiatan atau mata kuliah terkait, serta tujuan pengajuan secara jelas.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="letter_type_id" class="block text-sm font-medium text-[#0F2347]">
                    Jenis surat <span class="text-rose-600">*</span>
                </label>
                <select
                    wire:model.change="form.letter_type_id"
                    id="letter_type_id"
                    class="mt-1.5 block w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2.5 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15 transition-colors duration-150"
                >
                    <option value="">-- Pilih jenis surat --</option>
                    @foreach ($letterTypes as $type)
                        <option value="{{ $type->id }}">{{ $type->name }} ({{ $type->code }})</option>
                    @endforeach
                </select>
                @error('form.letter_type_id')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="planned_date" class="block text-sm font-medium text-[#0F2347]">
                    Rencana tanggal kegiatan <span class="text-rose-600">*</span>
                </label>
                <input
                    wire:model.blur="form.planned_date"
                    id="planned_date"
                    type="date"
                    class="mt-1.5 block w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2.5 text-sm text-[#111827] tabular-nums focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15 transition-colors duration-150"
                >
                @error('form.planned_date')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="course_or_activity" class="block text-sm font-medium text-[#0F2347]">
                Mata kuliah / nama kegiatan <span class="text-rose-600">*</span>
            </label>
            <input
                wire:model.blur="form.course_or_activity"
                id="course_or_activity"
                type="text"
                placeholder="Contoh: Metode Penelitian Sosial / Penelitian Skripsi"
                class="mt-1.5 block w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2.5 text-sm text-[#111827] placeholder-[#6B7487] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15 transition-colors duration-150"
            >
            @error('form.course_or_activity')
                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="purpose" class="block text-sm font-medium text-[#0F2347]">
                Tujuan pengajuan &amp; keterangan kegiatan <span class="text-rose-600">*</span>
            </label>
            <textarea
                wire:model.blur="form.purpose"
                id="purpose"
                rows="3"
                placeholder="Jelaskan maksud surat, topik penelitian/observasi, atau data yang dibutuhkan dari instansi tujuan."
                class="mt-1.5 block w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2.5 text-sm text-[#111827] placeholder-[#6B7487] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15 transition-colors duration-150"
            ></textarea>
            @error('form.purpose')
                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Group Members Repeater --}}
        <div class="pt-2 border-t border-[#0F2347]/8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="text-sm font-medium text-[#0F2347]">Anggota kelompok (opsional)</h3>
                    <p class="text-xs text-[#6B7487]">Tambahkan anggota lain jika surat diajukan untuk kegiatan berkelompok.</p>
                </div>
                <button
                    type="button"
                    wire:click="addGroupMember"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-[#0F2347]/20 bg-white px-3 py-1.5 text-xs font-medium text-[#0F2347] hover:bg-[#EFF6FF] transition-colors duration-150 cursor-pointer self-start sm:self-auto"
                >
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah anggota
                </button>
            </div>

            @if (count($form->group_members) > 0)
                <div class="mt-4 space-y-3">
                    @foreach ($form->group_members as $index => $member)
                        <div wire:key="group-member-{{ $index }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-start rounded-lg border border-[#0F2347]/10 bg-[#F5F7FA] p-3">
                            <div class="sm:col-span-6">
                                <label for="member-name-{{ $index }}" class="block text-xs font-medium text-[#0F2347]">
                                    Nama anggota {{ $index + 1 }} <span class="text-rose-600">*</span>
                                </label>
                                <input
                                    wire:model.blur="form.group_members.{{ $index }}.name"
                                    id="member-name-{{ $index }}"
                                    type="text"
                                    placeholder="Nama lengkap mahasiswa"
                                    class="mt-1 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-[#111827] placeholder-[#6B7487] focus:border-[#0F2347] focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                                >
                                @error("form.group_members.{$index}.name")
                                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-4">
                                <label for="member-nim-{{ $index }}" class="block text-xs font-medium text-[#0F2347]">
                                    NIM <span class="text-rose-600">*</span>
                                </label>
                                <input
                                    wire:model.blur="form.group_members.{{ $index }}.nim"
                                    id="member-nim-{{ $index }}"
                                    type="text"
                                    placeholder="22011002"
                                    class="mt-1 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-[#111827] placeholder-[#6B7487] tabular-nums focus:border-[#0F2347] focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15"
                                >
                                @error("form.group_members.{$index}.nim")
                                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-2 sm:pt-5 flex justify-end">
                                <button
                                    type="button"
                                    wire:click="removeGroupMember({{ $index }})"
                                    class="inline-flex items-center gap-1 rounded-lg border border-rose-200 bg-white px-2.5 py-2 text-xs font-medium text-rose-700 hover:bg-rose-50 transition-colors duration-150 cursor-pointer"
                                >
                                    Hapus
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="mt-3 text-xs text-[#6B7487] italic">Pengajuan individu (belum ada anggota kelompok ditambahkan).</p>
            @endif
        </div>
    </div>

    {{-- Section 3: Instansi Tujuan --}}
    <div class="bg-white rounded-xl border border-[#0F2347]/10 p-6 shadow-xs space-y-5">
        <div class="border-b border-[#0F2347]/8 pb-4">
            <h2 class="text-base font-semibold text-[#0F2347]">3. Instansi Tujuan</h2>
            <p class="mt-0.5 text-xs text-[#6B7487]">Pilih instansi mitra terdaftar atau masukkan data instansi baru secara manual.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <button
                type="button"
                wire:click="setAgencyMode('registered')"
                class="text-left rounded-xl border p-4 transition-colors duration-150 cursor-pointer {{ $form->agency_mode === 'registered' ? 'border-[#0F2347] bg-[#EFF6FF]/60 ring-1 ring-[#0F2347]' : 'border-slate-200 bg-white hover:border-[#0F2347]/30' }}"
            >
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-[#0F2347]">Pilih instansi terdaftar</span>
                    <span class="h-4 w-4 rounded-full border flex items-center justify-center {{ $form->agency_mode === 'registered' ? 'border-[#0F2347]' : 'border-slate-300' }}">
                        @if ($form->agency_mode === 'registered')
                            <span class="h-2 w-2 rounded-full bg-[#0F2347]"></span>
                        @endif
                    </span>
                </div>
                <p class="mt-1 text-xs text-[#4B5565]">Instansi mitra yang telah terhubung dengan portal penerimaan surat.</p>
            </button>

            <button
                type="button"
                wire:click="setAgencyMode('manual')"
                class="text-left rounded-xl border p-4 transition-colors duration-150 cursor-pointer {{ $form->agency_mode === 'manual' ? 'border-[#0F2347] bg-[#EFF6FF]/60 ring-1 ring-[#0F2347]' : 'border-slate-200 bg-white hover:border-[#0F2347]/30' }}"
            >
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-[#0F2347]">Input manual instansi baru</span>
                    <span class="h-4 w-4 rounded-full border flex items-center justify-center {{ $form->agency_mode === 'manual' ? 'border-[#0F2347]' : 'border-slate-300' }}">
                        @if ($form->agency_mode === 'manual')
                            <span class="h-2 w-2 rounded-full bg-[#0F2347]"></span>
                        @endif
                    </span>
                </div>
                <p class="mt-1 text-xs text-[#4B5565]">Gunakan jika instansi tujuan belum tercantum pada daftar mitra.</p>
            </button>
        </div>

        @if ($form->agency_mode === 'registered')
            <div>
                <label for="agency_id" class="block text-sm font-medium text-[#0F2347]">
                    Instansi tujuan terdaftar <span class="text-rose-600">*</span>
                </label>
                <select
                    wire:model.change="form.agency_id"
                    id="agency_id"
                    class="mt-1.5 block w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2.5 text-sm text-[#111827] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15 transition-colors duration-150"
                >
                    <option value="">-- Pilih instansi tujuan --</option>
                    @foreach ($agencies as $agency)
                        <option value="{{ $agency->id }}">
                            {{ $agency->name }} ({{ $agency->type }})
                        </option>
                    @endforeach
                </select>
                @error('form.agency_id')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        @else
            <div class="space-y-4">
                <div>
                    <label for="custom_agency_name" class="block text-sm font-medium text-[#0F2347]">
                        Nama instansi tujuan <span class="text-rose-600">*</span>
                    </label>
                    <input
                        wire:model.blur="form.custom_agency_name"
                        id="custom_agency_name"
                        type="text"
                        placeholder="Contoh: Dinas Pendidikan dan Kebudayaan Kota"
                        class="mt-1.5 block w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2.5 text-sm text-[#111827] placeholder-[#6B7487] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15 transition-colors duration-150"
                    >
                    @error('form.custom_agency_name')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="custom_agency_address" class="block text-sm font-medium text-[#0F2347]">
                        Alamat lengkap instansi <span class="text-rose-600">*</span>
                    </label>
                    <textarea
                        wire:model.blur="form.custom_agency_address"
                        id="custom_agency_address"
                        rows="2"
                        placeholder="Tuliskan jalan, kelurahan/kecamatan, dan kota/kabupaten instansi tujuan."
                        class="mt-1.5 block w-full rounded-lg border border-slate-200 bg-[#F5F7FA] px-3.5 py-2.5 text-sm text-[#111827] placeholder-[#6B7487] focus:border-[#0F2347] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F2347]/15 transition-colors duration-150"
                    ></textarea>
                    @error('form.custom_agency_address')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        @endif
    </div>

    {{-- Section 4: Dokumen Lampiran Pendukung --}}
    <div class="bg-white rounded-xl border border-[#0F2347]/10 p-6 shadow-xs space-y-5">
        <div class="border-b border-[#0F2347]/8 pb-4">
            <h2 class="text-base font-semibold text-[#0F2347]">4. Dokumen Pendukung (Opsional)</h2>
            <p class="mt-0.5 text-xs text-[#6B7487]">Unggah proposal, surat tugas, KTM, atau dokumen pendukung lain (PDF, JPG, PNG; maksimal 5 MB per file).</p>
        </div>

        @isset($existingAttachments)
            @if ($existingAttachments->isNotEmpty())
                <div class="space-y-2">
                    <p class="text-xs font-medium text-[#0F2347]">Lampiran tersimpan saat ini:</p>
                    <ul class="divide-y divide-slate-200 rounded-lg border border-slate-200 bg-[#F5F7FA]">
                        @foreach ($existingAttachments as $existing)
                            @php
                                $markedForRemoval = in_array($existing->id, $removeAttachmentIds ?? [], true);
                            @endphp
                            <li wire:key="existing-attachment-{{ $existing->id }}" class="flex items-center justify-between gap-3 px-4 py-2.5 text-sm">
                                <div class="min-w-0">
                                    <p class="font-medium truncate {{ $markedForRemoval ? 'line-through text-rose-600' : 'text-[#0F2347]' }}">
                                        {{ $existing->file_name }}
                                    </p>
                                    @if ($existing->file_size)
                                        <p class="text-xs text-[#6B7487] tabular-nums">
                                            {{ number_format($existing->file_size / 1024, 1) }} KB
                                        </p>
                                    @endif
                                </div>
                                <button
                                    type="button"
                                    wire:click="toggleRemoveAttachment({{ $existing->id }})"
                                    class="shrink-0 rounded-lg border px-2.5 py-1 text-xs font-medium transition-colors duration-150 cursor-pointer {{ $markedForRemoval ? 'border-slate-300 bg-white text-[#0F2347] hover:bg-slate-50' : 'border-rose-200 bg-white text-rose-700 hover:bg-rose-50' }}"
                                >
                                    {{ $markedForRemoval ? 'Batalkan hapus' : 'Hapus lampiran' }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        @endisset

        <div>
            <label for="attachments" class="block text-sm font-medium text-[#0F2347]">
                Unggah dokumen baru (multi-file)
            </label>
            <input
                wire:model="attachments"
                id="attachments"
                type="file"
                multiple
                accept=".pdf,.jpg,.jpeg,.png"
                class="mt-1.5 block w-full text-sm text-[#4B5565] file:mr-4 file:rounded-lg file:border-0 file:bg-[#0F2347] file:px-4 file:py-2 file:text-xs file:font-medium file:text-white hover:file:bg-[#163264] cursor-pointer"
            >
            <div wire:loading wire:target="attachments" class="mt-2 text-xs font-medium text-[#1E4287]">
                Mengunggah pratinjau file...
            </div>
            @error('attachments')
                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
            @enderror
            @error('attachments.*')
                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        @if (count($attachments) > 0)
            <div class="space-y-2">
                <p class="text-xs font-medium text-[#0F2347]">File siap dikirim ({{ count($attachments) }}):</p>
                <ul class="divide-y divide-slate-200 rounded-lg border border-slate-200 bg-[#F5F7FA]">
                    @foreach ($attachments as $index => $file)
                        <li wire:key="new-attachment-{{ $index }}" class="flex items-center justify-between gap-3 px-4 py-2.5 text-sm">
                            <div class="min-w-0">
                                <p class="font-medium text-[#0F2347] truncate">
                                    {{ method_exists($file, 'getClientOriginalName') ? $file->getClientOriginalName() : 'Berkas terlampir' }}
                                </p>
                                @if (method_exists($file, 'getSize'))
                                    <p class="text-xs text-[#6B7487] tabular-nums">
                                        {{ number_format($file->getSize() / 1024, 1) }} KB
                                    </p>
                                @endif
                            </div>
                            <button
                                type="button"
                                wire:click="removeNewAttachment({{ $index }})"
                                class="shrink-0 rounded-lg border border-rose-200 bg-white px-2.5 py-1 text-xs font-medium text-rose-700 hover:bg-rose-50 transition-colors duration-150 cursor-pointer"
                            >
                                Hapus
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    {{-- Form Actions --}}
    <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 pt-2">
        <a href="{{ route('mahasiswa.dashboard') }}"
           class="inline-flex items-center justify-center rounded-lg border border-[#0F2347]/15 bg-white px-4 py-2.5 text-sm font-medium text-[#0F2347] hover:bg-slate-50 transition-colors duration-150">
            Batal &amp; kembali
        </a>

        <button
            type="submit"
            wire:loading.attr="disabled"
            wire:target="submit,attachments"
            class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#0F2347] px-6 py-2.5 text-sm font-medium text-white hover:bg-[#163264] active:scale-[0.98] disabled:opacity-60 transition-[background-color,transform] duration-150 cursor-pointer"
        >
            <span wire:loading.remove wire:target="submit">{{ $submitLabel ?? 'Kirim pengajuan surat' }}</span>
            <span wire:loading wire:target="submit">Menyimpan pengajuan...</span>
        </button>
    </div>
</form>
