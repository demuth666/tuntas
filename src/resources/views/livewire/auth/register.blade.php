<div class="min-h-screen bg-[#F8FAFD] text-[#0B1324] flex flex-col justify-between">
    {{-- Header --}}
    <header class="pt-6 px-4 sm:px-6">
        <div class="max-w-4xl mx-auto flex items-center justify-between gap-4">
            <a href="{{ route('home') }}"
               aria-label="Beranda TUNTAS"
               class="inline-flex h-11 items-center rounded-full bg-white border border-[#0B1324]/8 px-4 shadow-[0_1px_2px_rgba(11,19,36,0.05)] hover:bg-[#F8FAFD] active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B1324] focus-visible:ring-offset-2 transition-[background-color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]">
                <img src="{{ asset('images/logo.png') }}"
                     alt="TUNTAS"
                     class="h-7 w-auto shrink-0">
            </a>

            <a href="{{ route('home') }}"
               class="inline-flex h-11 items-center gap-2 rounded-full bg-white border border-[#0B1324]/8 px-5 text-sm font-medium text-[#0B1324] shadow-[0_1px_2px_rgba(11,19,36,0.05)] hover:bg-[#F8FAFD] active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B1324] focus-visible:ring-offset-2 transition-[background-color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]">
                <svg class="h-4 w-4 text-[#4B5565]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke beranda
            </a>
        </div>
    </header>

    {{-- Register Card --}}
    <main class="flex-1 flex items-center justify-center px-4 py-8 sm:px-6">
        <div class="w-full max-w-4xl grid grid-cols-1 lg:grid-cols-12 bg-white rounded-2xl border border-[#0B1324]/8 shadow-[0_8px_24px_rgba(11,19,36,0.06)] overflow-hidden">
            {{-- Left Brand Panel --}}
            <div class="lg:col-span-5 bg-[#D8E4FF] p-6 sm:p-10 flex flex-col justify-between gap-6 lg:gap-8">
                <div class="space-y-3 sm:space-y-4">
                    <p class="text-xs font-medium text-[#4B5565]">
                        Administrasi naskah terpadu
                    </p>

                    <h1 class="text-2xl sm:text-3xl font-medium tracking-[-0.025em] text-[#0B1324] leading-[1.15]">
                        Buat akun mahasiswa Anda
                    </h1>

                    <p class="text-sm text-[#4B5565] leading-relaxed">
                        Daftarkan akun untuk mengajukan permohonan surat resmi, melampirkan dokumen pendukung, dan memantau progresnya secara langsung.
                    </p>
                </div>

                <div class="space-y-2 text-xs text-[#4B5565]">
                    <p>Akun admin fakultas dan instansi mitra dikelola langsung oleh administrator portal.</p>
                    <p class="pt-1">TUNTAS &middot; Administrasi Surat Terpadu</p>
                </div>
            </div>

            {{-- Right Register Form --}}
            <div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-center">
                <div class="space-y-1.5">
                    <h2 class="text-2xl font-medium tracking-[-0.02em] text-[#0B1324] leading-[1.2]">
                        Daftar akun mahasiswa
                    </h2>
                    <p class="text-sm text-[#4B5565]">
                        Lengkapi identitas akademik dan kredensial untuk masuk ke portal
                    </p>
                </div>

                <form wire:submit="register" class="mt-6 space-y-4">
                    <div>
                        <label for="name" class="block text-xs font-medium text-[#0B1324]">
                            Nama lengkap
                        </label>
                        <input
                            wire:model="name"
                            id="name"
                            type="text"
                            autocomplete="name"
                            placeholder="Nama sesuai kartu mahasiswa"
                            class="mt-2 block h-11 w-full rounded-[10px] border border-[#0B1324]/15 bg-[#F8FAFD] px-3.5 text-sm text-[#0B1324] placeholder-[#6B7487] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/12 transition-[border-color,background-color] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]"
                        >
                        @error('name')
                            <p class="mt-1.5 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="nim" class="block text-xs font-medium text-[#0B1324]">
                                NIM
                            </label>
                            <input
                                wire:model="nim"
                                id="nim"
                                type="text"
                                inputmode="text"
                                placeholder="22011001"
                                class="mt-2 block h-11 w-full rounded-[10px] border border-[#0B1324]/15 bg-[#F8FAFD] px-3.5 text-sm text-[#0B1324] placeholder-[#6B7487] tabular-nums focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/12 transition-[border-color,background-color] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]"
                            >
                            @error('nim')
                                <p class="mt-1.5 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-medium text-[#0B1324]">
                                Nomor WA / HP
                            </label>
                            <input
                                wire:model="phone"
                                id="phone"
                                type="tel"
                                autocomplete="tel"
                                placeholder="081234567890"
                                class="mt-2 block h-11 w-full rounded-[10px] border border-[#0B1324]/15 bg-[#F8FAFD] px-3.5 text-sm text-[#0B1324] placeholder-[#6B7487] tabular-nums focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/12 transition-[border-color,background-color] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]"
                            >
                            @error('phone')
                                <p class="mt-1.5 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="prodi" class="block text-xs font-medium text-[#0B1324]">
                            Program studi
                        </label>
                        <input
                            wire:model="prodi"
                            id="prodi"
                            type="text"
                            placeholder="Contoh: Ilmu Komunikasi"
                            class="mt-2 block h-11 w-full rounded-[10px] border border-[#0B1324]/15 bg-[#F8FAFD] px-3.5 text-sm text-[#0B1324] placeholder-[#6B7487] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/12 transition-[border-color,background-color] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]"
                        >
                        @error('prodi')
                            <p class="mt-1.5 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-medium text-[#0B1324]">
                            Email
                        </label>
                        <input
                            wire:model="email"
                            id="email"
                            type="email"
                            autocomplete="email"
                            placeholder="nama@kampus.ac.id"
                            class="mt-2 block h-11 w-full rounded-[10px] border border-[#0B1324]/15 bg-[#F8FAFD] px-3.5 text-sm text-[#0B1324] placeholder-[#6B7487] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/12 transition-[border-color,background-color] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]"
                        >
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div x-data="{ showPassword: false }">
                            <label for="password" class="block text-xs font-medium text-[#0B1324]">
                                Kata sandi
                            </label>
                            <div class="relative mt-2">
                                <input
                                    wire:model="password"
                                    id="password"
                                    :type="showPassword ? 'text' : 'password'"
                                    autocomplete="new-password"
                                    placeholder="Minimal 8 karakter"
                                    class="block h-11 w-full rounded-[10px] border border-[#0B1324]/15 bg-[#F8FAFD] pl-3.5 pr-11 text-sm text-[#0B1324] placeholder-[#6B7487] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/12 transition-[border-color,background-color] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]"
                                >
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute inset-y-0 right-0 flex items-center px-3.5 text-[#6B7487] hover:text-[#0B1324] rounded-r-[10px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B1324] transition-colors duration-150 ease-[cubic-bezier(0.22,1,0.36,1)] cursor-pointer"
                                    aria-label="Tampilkan atau sembunyikan kata sandi"
                                >
                                    <svg x-show="!showPassword" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg x-show="showPassword" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1.5 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div x-data="{ showConfirmPassword: false }">
                            <label for="password_confirmation" class="block text-xs font-medium text-[#0B1324]">
                                Konfirmasi kata sandi
                            </label>
                            <div class="relative mt-2">
                                <input
                                    wire:model="password_confirmation"
                                    id="password_confirmation"
                                    :type="showConfirmPassword ? 'text' : 'password'"
                                    autocomplete="new-password"
                                    placeholder="Ulangi kata sandi"
                                    class="block h-11 w-full rounded-[10px] border border-[#0B1324]/15 bg-[#F8FAFD] pl-3.5 pr-11 text-sm text-[#0B1324] placeholder-[#6B7487] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/12 transition-[border-color,background-color] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]"
                                >
                                <button
                                    type="button"
                                    @click="showConfirmPassword = !showConfirmPassword"
                                    class="absolute inset-y-0 right-0 flex items-center px-3.5 text-[#6B7487] hover:text-[#0B1324] rounded-r-[10px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B1324] transition-colors duration-150 ease-[cubic-bezier(0.22,1,0.36,1)] cursor-pointer"
                                    aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi"
                                >
                                    <svg x-show="!showConfirmPassword" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg x-show="showConfirmPassword" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="w-full inline-flex h-12 items-center justify-center rounded-full bg-[#0B1324] px-6 text-sm font-medium text-white hover:bg-[#0B1324]/90 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B1324] focus-visible:ring-offset-2 disabled:opacity-60 transition-[background-color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)] cursor-pointer"
                        >
                            <span wire:loading.remove wire:target="register">Daftar akun</span>
                            <span wire:loading wire:target="register">Mendaftarkan akun</span>
                        </button>
                    </div>
                </form>

                <p class="mt-6 text-center text-sm text-[#4B5565]">
                    Sudah punya akun?
                    <a href="{{ route('login') }}"
                       class="font-medium text-[#0B1324] underline decoration-[#0B1324]/30 underline-offset-4 hover:decoration-[#0B1324] transition-colors duration-150">
                        Masuk ke portal
                    </a>
                </p>
            </div>
        </div>
    </main>

    <footer class="py-6 px-4 text-center text-xs text-[#6B7487]">
        TUNTAS &mdash; Tindak Lanjut Urusan Naskah Terpadu Administrasi Surat
    </footer>
</div>
