<div class="min-h-screen bg-[#F8FAFD] text-[#0B1324] flex flex-col justify-between">
    {{-- Floating Pill Header --}}
    <header class="pt-5 px-4 sm:px-6">
        <div class="max-w-5xl mx-auto flex items-center justify-between gap-4">
            <a href="{{ route('home') }}"
               class="inline-flex h-11 items-center gap-2.5 rounded-full bg-white border border-[#0B1324]/10 pl-3.5 pr-5 shadow-[0_4px_16px_rgba(11,19,36,0.05)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B1324] focus-visible:ring-offset-2">
                <img src="{{ asset('images/logo.png') }}"
                     alt="Logo TUNTAS"
                     class="h-8 w-auto shrink-0">
                <span class="text-sm font-semibold tracking-tight text-[#0B1324]">TUNTAS</span>
            </a>

            <a href="{{ route('home') }}"
               class="inline-flex h-11 items-center gap-2 rounded-full bg-white border border-[#0B1324]/10 px-5 text-sm font-medium text-[#0B1324] shadow-[0_4px_16px_rgba(11,19,36,0.05)] hover:bg-[#F4F7FC] active:scale-[0.98] transition-[background-color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke beranda
            </a>
        </div>
    </header>

    {{-- Login Card Section --}}
    <main class="flex-1 flex items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
        <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-12 bg-white rounded-2xl border border-[#0B1324]/10 shadow-[0_24px_64px_rgba(11,19,36,0.08)] overflow-hidden">
            {{-- Left Periwinkle Editorial & Live Role Dossier Panel --}}
            <div class="lg:col-span-5 relative overflow-hidden bg-[#D8E4FF] p-8 sm:p-10 flex flex-col justify-between gap-8">
                <div class="pointer-events-none absolute -top-24 -right-24 h-56 w-56 rounded-full bg-white/55" aria-hidden="true"></div>

                <div class="relative z-10 space-y-4">
                    <img src="{{ asset('images/logo.png') }}"
                         alt="Logo TUNTAS"
                         class="h-14 w-auto">

                    <h1 class="text-3xl sm:text-4xl font-medium tracking-[-0.03em] text-[#0B1324] leading-[1.06]">
                        Satu portal untuk urusan surat FISIP
                    </h1>

                    <p class="text-sm text-[#1E2B45] leading-relaxed">
                        Masuk menggunakan akun Mahasiswa (Email atau NIM), Admin Fakultas, atau Instansi Eksternal untuk mengelola dan memantau tindak lanjut surat.
                    </p>
                </div>

                {{-- Framed Coded Preview Card --}}
                <div class="relative z-10 rounded-xl bg-white border border-[#0B1324]/10 p-5 shadow-[0_12px_32px_rgba(11,19,36,0.08)] space-y-3">
                    <div class="flex items-center justify-between gap-2 text-xs">
                        <span class="font-medium text-[#0B1324]">Akses berbasis peran</span>
                        <span class="font-mono text-[#6B7487]">3 portal</span>
                    </div>
                    <div class="divide-y divide-[#0B1324]/8 text-xs">
                        <div class="py-2 flex items-center justify-between gap-3">
                            <span class="font-medium text-[#0B1324]">Mahasiswa</span>
                            <span class="text-[#6B7487]">Pengajuan &amp; revisi</span>
                        </div>
                        <div class="py-2 flex items-center justify-between gap-3">
                            <span class="font-medium text-[#0B1324]">Admin Fakultas</span>
                            <span class="text-[#6B7487]">Verifikasi &amp; PDF resmi</span>
                        </div>
                        <div class="pt-2 flex items-center justify-between gap-3">
                            <span class="font-medium text-[#0B1324]">Instansi</span>
                            <span class="text-[#6B7487]">Tanda terima &amp; respons</span>
                        </div>
                    </div>
                </div>

                <div class="relative z-10 pt-2 text-xs font-medium text-[#2F3E5C] flex items-center justify-between gap-4">
                    <span>Otentikasi terisolasi</span>
                    <span>Riwayat audit tercatat</span>
                </div>
            </div>

            {{-- Right Login Form --}}
            <div class="lg:col-span-7 p-8 sm:p-10 lg:p-12 flex flex-col justify-center">
                <div class="space-y-2">
                    <h2 class="text-3xl font-medium tracking-[-0.03em] text-[#0B1324]">Masuk ke akun Anda</h2>
                    <p class="text-sm text-[#4B5565]">
                        Masukkan Email atau NIM beserta kata sandi untuk menuju dashboard peran Anda.
                    </p>
                </div>

                <form wire:submit="authenticate" class="mt-8 space-y-5">
                    <div>
                        <label for="identifier" class="block text-xs font-medium text-[#0B1324]">
                            Email atau NIM
                        </label>
                        <input
                            wire:model="identifier"
                            id="identifier"
                            type="text"
                            autocomplete="username"
                            placeholder="22011001 atau admin@fisip.ac.id"
                            class="mt-2 block h-11 w-full rounded-xl border border-[#0B1324]/15 bg-[#F8FAFD] px-4 text-sm text-[#0B1324] placeholder-[#6B7487] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/15 transition-colors duration-150"
                        >
                        @error('identifier')
                            <p class="mt-1.5 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div x-data="{ showPassword: false }">
                        <label for="password" class="block text-xs font-medium text-[#0B1324]">
                            Kata sandi
                        </label>
                        <div class="relative mt-2">
                            <input
                                wire:model="password"
                                id="password"
                                :type="showPassword ? 'text' : 'password'"
                                autocomplete="current-password"
                                placeholder="Kata sandi akun"
                                class="block h-11 w-full rounded-xl border border-[#0B1324]/15 bg-[#F8FAFD] px-4 pr-11 text-sm text-[#0B1324] placeholder-[#6B7487] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/15 transition-colors duration-150"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 flex items-center px-3.5 text-[#6B7487] hover:text-[#0B1324] cursor-pointer"
                                aria-label="Tampilkan atau sembunyikan kata sandi"
                            >
                                <svg x-show="!showPassword" class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="showPassword" x-cloak class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="inline-flex items-center gap-2 text-sm text-[#4B5565] cursor-pointer">
                            <input wire:model="remember" type="checkbox" class="rounded border-[#0B1324]/25 text-[#0B1324] focus:ring-[#0B1324]">
                            <span>Ingat sesi saya</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        class="w-full inline-flex h-12 items-center justify-center gap-2 rounded-full bg-[#0B1324] px-6 text-sm font-medium text-white hover:bg-[#17284A] active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B1324] focus-visible:ring-offset-2 disabled:opacity-60 transition-[background-color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)] cursor-pointer"
                    >
                        <span wire:loading.remove wire:target="authenticate">Masuk ke portal</span>
                        <span wire:loading wire:target="authenticate">Memverifikasi</span>
                    </button>
                </form>

                {{-- Demo Credentials Helper --}}
                <div class="mt-8 rounded-2xl border border-[#0B1324]/10 bg-[#F8FAFD] p-4">
                    <p class="text-xs font-medium text-[#4B5565]">
                        Akun demo (kata sandi: <code class="font-mono bg-white px-1.5 py-0.5 rounded border border-[#0B1324]/10 text-[#0B1324]">password</code>)
                    </p>
                    <div class="mt-3 grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <button type="button" wire:click="fillDemo('admin@fisip.ac.id')"
                                class="text-left rounded-xl bg-white border border-[#0B1324]/10 px-3 py-2.5 hover:border-[#0B1324]/35 transition-colors duration-150 cursor-pointer">
                            <span class="block text-xs font-medium text-[#0B1324]">Admin Fakultas</span>
                            <span class="block text-xs font-mono text-[#6B7487] truncate mt-0.5">admin@fisip.ac.id</span>
                        </button>
                        <button type="button" wire:click="fillDemo('22011001')"
                                class="text-left rounded-xl bg-white border border-[#0B1324]/10 px-3 py-2.5 hover:border-[#0B1324]/35 transition-colors duration-150 cursor-pointer">
                            <span class="block text-xs font-medium text-[#0B1324]">Mahasiswa</span>
                            <span class="block text-xs font-mono text-[#6B7487] truncate tabular-nums mt-0.5">NIM 22011001</span>
                        </button>
                        <button type="button" wire:click="fillDemo('instansi@dinsos.go.id')"
                                class="text-left rounded-xl bg-white border border-[#0B1324]/10 px-3 py-2.5 hover:border-[#0B1324]/35 transition-colors duration-150 cursor-pointer">
                            <span class="block text-xs font-medium text-[#0B1324]">Instansi Eksternal</span>
                            <span class="block text-xs font-mono text-[#6B7487] truncate mt-0.5">instansi@dinsos.go.id</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="py-5 text-center text-xs text-[#6B7487]">
        TUNTAS &mdash; Tindak Lanjut Urusan Naskah Terpadu Administrasi Surat
    </footer>
</div>
