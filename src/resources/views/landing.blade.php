@component('layouts.guest', ['title' => 'TUNTAS — Tindak Lanjut Urusan Naskah Terpadu Administrasi Surat'])
    @push('head')
        <script>
            (function () {
                if (window.scrollY <= 120) {
                    document.documentElement.classList.add('hero-intro-pending');
                    window.__tuntasIntroTimer = window.setTimeout(function () {
                        document.documentElement.classList.remove('hero-intro-pending');
                    }, 4000);
                }
            })();
        </script>
    @endpush

    <div x-data="{ mobileNav: false }" class="min-h-screen flex flex-col bg-white text-[#0B1324]">
        {{-- Floating Pill Navigation (Spark-inspired) --}}
        <header data-hero-header class="fixed top-4 sm:top-5 inset-x-0 z-50 px-4 pointer-events-none">
            <div class="max-w-5xl mx-auto flex items-center justify-center">
                <div class="pointer-events-auto flex items-center gap-2">
                    {{-- Main Floating Pill --}}
                    <div class="flex h-12 items-center gap-4 sm:gap-6 rounded-full bg-white/92 backdrop-blur-md border border-[#0B1324]/10 pl-4 pr-4 sm:pr-6 shadow-[0_8px_28px_rgba(11,19,36,0.08)]">
                        <a href="{{ route('home') }}"
                           class="flex items-center gap-2.5 shrink-0 rounded-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B1324] focus-visible:ring-offset-2">
                            <img src="{{ asset('images/logo.png') }}"
                                 alt="Logo TUNTAS"
                                 class="h-8 w-auto shrink-0">
                        </a>

                        <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-6 text-sm font-medium text-[#4B5565]">
                            <a href="#alur" class="hover:text-[#0B1324] transition-colors duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]">Alur surat</a>
                            <a href="#status-terpisah" class="hover:text-[#0B1324] transition-colors duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]">Tiga status</a>
                            <a href="#lacak" class="hover:text-[#0B1324] transition-colors duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]">Lacak surat</a>
                            <a href="#layanan" class="hover:text-[#0B1324] transition-colors duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]">Jenis surat</a>
                        </nav>

                        <button @click="mobileNav = !mobileNav"
                                type="button"
                                aria-label="Buka menu"
                                :aria-expanded="mobileNav.toString()"
                                class="md:hidden inline-flex h-8 w-8 items-center justify-center rounded-full text-[#0B1324] hover:bg-[#F4F7FC] transition-colors duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]">
                            <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path x-show="!mobileNav" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                                <path x-show="mobileNav" x-cloak stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    {{-- Detached Dark Pill CTA --}}
                    <div class="hidden md:flex items-center gap-2 shrink-0">
                        @auth
                            <a href="{{ route(auth()->user()->dashboardRoute()) }}"
                               class="inline-flex h-12 items-center justify-center rounded-full bg-[#0B1324] px-6 text-sm font-medium text-white shadow-[0_8px_28px_rgba(11,19,36,0.16)] hover:bg-[#17284A] active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B1324] focus-visible:ring-offset-2 transition-[background-color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]">
                                Dashboard saya
                            </a>
                        @else
                            <a href="{{ route('register') }}"
                               class="inline-flex h-12 items-center justify-center rounded-full bg-white border border-[#0B1324]/12 px-5 text-sm font-medium text-[#0B1324] shadow-[0_2px_10px_rgba(11,19,36,0.06)] hover:bg-[#F4F7FC] active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B1324] focus-visible:ring-offset-2 transition-[background-color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]">
                                Daftar
                            </a>
                            <a href="{{ route('login') }}"
                               class="inline-flex h-12 items-center justify-center rounded-full bg-[#0B1324] px-6 text-sm font-medium text-white shadow-[0_8px_28px_rgba(11,19,36,0.16)] hover:bg-[#17284A] active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B1324] focus-visible:ring-offset-2 transition-[background-color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]">
                                Masuk portal
                            </a>
                        @endauth
                    </div>
                </div>
            </div>

            {{-- Mobile Dropdown Card --}}
            <div x-show="mobileNav" x-cloak class="pointer-events-auto md:hidden mt-3 max-w-sm mx-auto rounded-2xl bg-white border border-[#0B1324]/10 shadow-[0_16px_40px_rgba(11,19,36,0.14)] p-4 space-y-1">
                <a href="#alur" @click="mobileNav = false" class="block rounded-xl px-4 py-2.5 text-sm font-medium text-[#4B5565] hover:bg-[#F4F7FC] hover:text-[#0B1324]">Alur surat</a>
                <a href="#status-terpisah" @click="mobileNav = false" class="block rounded-xl px-4 py-2.5 text-sm font-medium text-[#4B5565] hover:bg-[#F4F7FC] hover:text-[#0B1324]">Tiga status</a>
                <a href="#lacak" @click="mobileNav = false" class="block rounded-xl px-4 py-2.5 text-sm font-medium text-[#4B5565] hover:bg-[#F4F7FC] hover:text-[#0B1324]">Lacak surat</a>
                <a href="#layanan" @click="mobileNav = false" class="block rounded-xl px-4 py-2.5 text-sm font-medium text-[#4B5565] hover:bg-[#F4F7FC] hover:text-[#0B1324]">Jenis surat</a>
                <div class="pt-3 mt-2 border-t border-[#0B1324]/8 space-y-2">
                    @auth
                        <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="flex h-11 w-full items-center justify-center rounded-full bg-[#0B1324] px-5 text-sm font-medium text-white">
                            Dashboard saya
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="flex h-11 w-full items-center justify-center rounded-full bg-[#0B1324] px-5 text-sm font-medium text-white">
                            Masuk portal
                        </a>
                        <a href="{{ route('register') }}" class="flex h-11 w-full items-center justify-center rounded-full border border-[#0B1324]/15 bg-white px-5 text-sm font-medium text-[#0B1324]">
                            Daftar akun mahasiswa
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        <main id="beranda" class="flex-1">
            {{-- Section 1: Periwinkle Color-Block Hero + Animated Geometric Aperture + Rising App Preview --}}
            <section data-hero-section class="relative overflow-hidden bg-[#D8E4FF] pt-32 sm:pt-40">
                {{-- Spark-Inspired Centered Geometric Aperture (full-section overflow container so bottom curves never clip) --}}
                <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                    <div class="absolute left-1/2 top-[50svh] -translate-x-1/2 -translate-y-1/2 w-[2620px] h-[2620px] flex items-center justify-center">
                        <svg data-hero-aperture
                             class="w-full h-full text-[#B3CAFF]"
                             viewBox="0 0 180 180"
                             fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <g transform="rotate(45 90 90)">
                                <rect data-hero-aperture-bar x="14" y="84" width="42" height="12" rx="4" fill="currentColor" />
                                <rect data-hero-aperture-bar x="124" y="84" width="42" height="12" rx="4" fill="currentColor" />
                                <rect data-hero-aperture-bar x="84" y="14" width="12" height="42" rx="4" fill="currentColor" />
                                <rect data-hero-aperture-bar x="84" y="124" width="12" height="42" rx="4" fill="currentColor" />
                            </g>
                            <path fill="currentColor"
                                  d="M85 0H95C96.6569 0 98 1.34315 98 3V42C98 70 110 82 138 82H177C178.657 82 180 83.3431 180 85V95C180 96.6569 178.657 98 177 98H138C110 98 98 110 98 138V177C98 178.657 96.6569 180 95 180H85C83.3431 180 82 178.657 82 177V138C82 110 70 98 42 98H3C1.34315 98 0 96.6569 0 95V85C0 83.3431 1.34315 82 3 82H42C70 82 82 70 82 42V3C82 1.34315 83.3431 0 85 0Z" />
                        </svg>
                    </div>
                </div>

                {{-- Centered Editorial Hero Copy --}}
                <div class="relative z-10 max-w-4xl mx-auto px-6 sm:px-8 text-center">
                    <h1 data-hero-item class="text-5xl sm:text-6xl lg:text-[72px] font-medium tracking-[-0.03em] leading-[1.04] text-[#0B1324] text-balance">
                        Kelola surat dalam satu alur
                    </h1>

                    <p data-hero-item class="mt-6 text-base sm:text-xl font-normal text-[#1E2B45] leading-relaxed max-w-xl mx-auto text-pretty">
                        Pengajuan daring mahasiswa, verifikasi fakultas, pengiriman ke instansi tujuan, hingga konfirmasi penerimaan dan respons.
                    </p>

                    {{-- Label Slide Primary CTA + Track Anchor --}}
                    @php
                        $heroCtaHref = auth()->check() ? route(auth()->user()->dashboardRoute()) : route('login');
                        $heroCtaLabel = auth()->check() ? 'Buka dashboard' : 'Ajukan surat';
                    @endphp
                    <div data-hero-item class="mt-8 flex items-center justify-center gap-2">
                        <a href="{{ $heroCtaHref }}" class="label-slide-btn">
                            <span class="label-slide-btn__badge" aria-hidden="true">
                                <span class="label-slide-btn__icon label-slide-btn__icon--out">
                                    <svg class="h-4 w-4 block pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M7 17L17 7" />
                                        <path d="M7 7h10v10" />
                                    </svg>
                                </span>
                                <span class="label-slide-btn__icon label-slide-btn__icon--in">
                                    <svg class="h-4 w-4 block pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M7 17L17 7" />
                                        <path d="M7 7h10v10" />
                                    </svg>
                                </span>
                            </span>
                            <span class="label-slide-btn__label-wrap">
                                <span class="invisible" aria-hidden="true">{{ $heroCtaLabel }}</span>
                                <span class="label-slide-btn__label-copy label-slide-btn__label-copy--up">{{ $heroCtaLabel }}</span>
                                <span class="label-slide-btn__label-copy label-slide-btn__label-copy--down" aria-hidden="true">{{ $heroCtaLabel }}</span>
                            </span>
                        </a>
                    </div>
                </div>

                {{-- Rising Framed Product Workspace (bridges #D8E4FF hero into #FFFFFF canvas) --}}
                <div class="relative mt-14 sm:mt-16 pb-12">
                    {{-- Solid white lower shelf behind the bottom half of the product window --}}
                    <div class="absolute inset-x-0 bottom-0 h-1/2 bg-white" aria-hidden="true"></div>

                    @php
                        $heroDossiers = [
                            [
                                'id' => 'TUNTAS-2026-0418',
                                'shortStatus' => 'Disetujui',
                                'tone' => 'positive',
                                'number' => '421/TUNTAS/PNL/XII/2026',
                                'code' => 'PNL',
                                'title' => 'Surat Izin Penelitian',
                                'agency' => 'Dinas Pendidikan Kota',
                                'student' => 'Raka Pratama · 22011001',
                                'attachment' => 'Surat_Pengesahan_421.pdf',
                                'internalLabel' => 'Sudah dikirim',
                                'internalTime' => '03 Des 2026, 14:20 WIB',
                                'receiptLabel' => 'Sudah diterima',
                                'receiptTime' => '04 Des 2026, 09:05 WIB',
                                'responseLabel' => 'Disetujui',
                                'responseTime' => '04 Des 2026, 10:12 WIB',
                                'auditStatus' => 'sent',
                                'auditReceipt' => 'received',
                                'auditResponse' => 'approved',
                            ],
                            [
                                'id' => 'TUNTAS-2026-0415',
                                'shortStatus' => 'Sudah dikirim',
                                'tone' => 'neutral',
                                'number' => '418/TUNTAS/PKL/XII/2026',
                                'code' => 'PKL',
                                'title' => 'Surat Pengantar PKL',
                                'agency' => 'Bappeda Provinsi',
                                'student' => 'Nadia Putri · 22011044',
                                'attachment' => 'Pengantar_PKL_418.pdf',
                                'internalLabel' => 'Sudah dikirim',
                                'internalTime' => '04 Des 2026, 11:15 WIB',
                                'receiptLabel' => 'Menunggu konfirmasi',
                                'receiptTime' => 'Belum dikonfirmasi instansi',
                                'responseLabel' => 'Menunggu respons',
                                'responseTime' => 'Menunggu penerimaan',
                                'auditStatus' => 'sent',
                                'auditReceipt' => 'pending',
                                'auditResponse' => 'pending',
                            ],
                            [
                                'id' => 'TUNTAS-2026-0392',
                                'shortStatus' => 'Perlu revisi',
                                'tone' => 'warning',
                                'number' => 'Menunggu nomor surat',
                                'code' => 'OBS',
                                'title' => 'Surat Izin Observasi',
                                'agency' => 'Kecamatan Sukolilo',
                                'student' => 'Dimas Wijaya · 23011019',
                                'attachment' => 'Daftar_Kelompok_Obs.pdf',
                                'internalLabel' => 'Perlu perbaikan data',
                                'internalTime' => '02 Des 2026, 16:40 WIB',
                                'receiptLabel' => 'Menunggu pengiriman',
                                'receiptTime' => 'Menunggu revisi mahasiswa',
                                'responseLabel' => 'Menunggu pengiriman',
                                'responseTime' => 'Menunggu verifikasi ulang',
                                'auditStatus' => 'revision_needed',
                                'auditReceipt' => 'pending',
                                'auditResponse' => 'pending',
                            ],
                        ];
                    @endphp

                    <div data-hero-preview
                         x-data="{
                             dossiers: @js($heroDossiers),
                             activeIndex: 0,
                             paused: false,
                             timer: null,
                             init() {
                                 this.timer = window.setInterval(() => {
                                     if (!this.paused) {
                                         this.activeIndex = (this.activeIndex + 1) % this.dossiers.length;
                                     }
                                 }, 3200);
                             },
                             select(index) {
                                 this.activeIndex = index;
                                 this.paused = true;
                             },
                             get current() {
                                 return this.dossiers[this.activeIndex];
                             }
                         }"
                         @mouseenter="paused = true"
                         @mouseleave="paused = false"
                         class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="relative rounded-2xl bg-white border border-[#0B1324]/10 shadow-[0_24px_64px_rgba(11,19,36,0.12)] overflow-visible">
                            {{-- Window Top Chrome --}}
                            <div class="px-5 sm:px-6 py-3 bg-[#F8FAFD] border-b border-[#0B1324]/8 rounded-t-2xl flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3 min-w-0">
                                    <img src="{{ asset('images/logo.png') }}"
                                         alt="Logo TUNTAS"
                                         class="h-6 w-auto shrink-0">
                                    <span class="text-xs font-medium text-[#0B1324] truncate">Portal TUNTAS &middot; Administrasi Surat Terpadu</span>
                                </div>
                                <span class="font-mono text-xs text-[#6B7487] tabular-nums shrink-0" x-text="current.id">TUNTAS-2026-0418</span>
                            </div>

                            {{-- Inside Product Preview --}}
                            <div class="grid grid-cols-1 lg:grid-cols-12 rounded-b-2xl overflow-hidden">
                                {{-- Sidebar Queue --}}
                                <div class="lg:col-span-4 bg-[#F8FAFD] border-b lg:border-b-0 lg:border-r border-[#0B1324]/8 p-4 sm:p-5 space-y-2">
                                    <p class="px-2 pb-1 text-xs font-medium text-[#6B7487]">Daftar naskah keluar</p>

                                    <template x-for="(item, idx) in dossiers" :key="item.id">
                                        <button type="button"
                                                @click="select(idx)"
                                                :class="activeIndex === idx
                                                    ? 'bg-white border-[#0B1324]/12 shadow-[0_1px_2px_rgba(11,19,36,0.04)]'
                                                    : 'border-transparent hover:bg-white/70'"
                                                class="w-full rounded-xl border px-4 py-3 text-left transition-[background-color,border-color,box-shadow] duration-200 ease-[cubic-bezier(0.22,1,0.36,1)] cursor-pointer">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="font-mono text-xs tabular-nums"
                                                      :class="activeIndex === idx ? 'font-medium text-[#0B1324]' : 'text-[#6B7487]'"
                                                      x-text="item.id"></span>
                                                <span class="inline-flex items-center gap-1.5 text-xs font-medium"
                                                      :class="{
                                                          'text-[#065F46]': item.tone === 'positive',
                                                          'text-[#92400E]': item.tone === 'warning',
                                                          'text-[#4B5565]': item.tone === 'neutral',
                                                      }">
                                                    <span class="h-1.5 w-1.5 rounded-full"
                                                          :class="{
                                                              'bg-[#16A34A]': item.tone === 'positive',
                                                              'bg-[#D97706]': item.tone === 'warning',
                                                              'bg-[#3B6AF5]': item.tone === 'neutral',
                                                          }"
                                                          aria-hidden="true"></span>
                                                    <span x-text="item.shortStatus"></span>
                                                </span>
                                            </div>
                                            <p class="mt-1 text-sm font-medium"
                                               :class="activeIndex === idx ? 'text-[#0B1324]' : 'text-[#4B5565]'"
                                               x-text="item.title"></p>
                                            <p class="mt-0.5 text-xs text-[#6B7487]" x-text="item.agency"></p>
                                        </button>
                                    </template>
                                </div>

                                {{-- Active Dossier Canvas --}}
                                <div class="lg:col-span-8 bg-white p-6 sm:p-8 lg:pr-56 space-y-6">
                                    <div class="flex flex-wrap items-start justify-between gap-4">
                                        <div>
                                            <p class="font-mono text-xs text-[#6B7487] tabular-nums" x-text="current.number">421/TUNTAS/PNL/XII/2026</p>
                                            <h2 class="mt-1 text-xl font-medium tracking-[-0.02em] text-[#0B1324]" x-text="current.title">Surat Izin Penelitian</h2>
                                            <p class="mt-1 text-sm text-[#4B5565]">Tujuan: <span x-text="current.agency">Dinas Pendidikan Kota</span></p>
                                        </div>
                                        <span class="rounded-lg bg-[#F4F7FC] border border-[#0B1324]/10 px-3 py-1.5 font-mono text-xs font-medium text-[#0B1324] tabular-nums"
                                              x-text="current.code">
                                            PNL
                                        </span>
                                    </div>

                                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 rounded-xl bg-[#F8FAFD] border border-[#0B1324]/8 p-4 text-xs">
                                        <div>
                                            <dt class="text-[#6B7487]">Pemohon</dt>
                                            <dd class="mt-1 font-medium text-[#0B1324] tabular-nums" x-text="current.student">Raka Pratama &middot; 22011001</dd>
                                        </div>
                                        <div>
                                            <dt class="text-[#6B7487]">Lampiran resmi</dt>
                                            <dd class="mt-1 font-mono text-[#0B1324] truncate" x-text="current.attachment">Surat_Pengesahan_421.pdf</dd>
                                        </div>
                                    </dl>

                                    <div class="divide-y divide-[#0B1324]/8 border-t border-[#0B1324]/8 text-xs">
                                        <div class="py-3 flex items-center justify-between gap-4">
                                            <span class="text-[#4B5565]">01 &middot; Alur internal</span>
                                            <div class="text-right">
                                                <span class="font-medium text-[#0B1324]" x-text="current.internalLabel">Sudah dikirim</span>
                                                <span class="block font-mono text-[#6B7487] tabular-nums mt-0.5" x-text="current.internalTime">03 Des 2026, 14:20 WIB</span>
                                            </div>
                                        </div>
                                        <div class="py-3 flex items-center justify-between gap-4">
                                            <span class="text-[#4B5565]">02 &middot; Penerimaan instansi</span>
                                            <div class="text-right">
                                                <span class="font-medium text-[#0B1324]" x-text="current.receiptLabel">Sudah diterima</span>
                                                <span class="block font-mono text-[#6B7487] tabular-nums mt-0.5" x-text="current.receiptTime">04 Des 2026, 09:05 WIB</span>
                                            </div>
                                        </div>
                                        <div class="pt-3 flex items-center justify-between gap-4">
                                            <span class="text-[#4B5565]">03 &middot; Respons instansi</span>
                                            <div class="text-right">
                                                <span class="font-medium"
                                                      :class="current.tone === 'positive' ? 'text-[#065F46]' : (current.tone === 'warning' ? 'text-[#92400E]' : 'text-[#0B1324]')"
                                                      x-text="current.responseLabel">Disetujui</span>
                                                <span class="block font-mono text-[#6B7487] tabular-nums mt-0.5" x-text="current.responseTime">04 Des 2026, 10:12 WIB</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Floating Right Inspector Panel (Spark-inspired overlapping card) --}}
                            <div class="hidden lg:block lg:absolute lg:-right-8 lg:top-20 w-60 rounded-2xl bg-white border border-[#0B1324]/10 shadow-[0_20px_48px_rgba(11,19,36,0.14)] p-4 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-medium text-[#0B1324]">Jejak audit terpisah</span>
                                    <span class="h-2 w-2 rounded-full bg-[#3B6AF5]" aria-hidden="true"></span>
                                </div>
                                <div class="space-y-2 text-xs">
                                    <div class="rounded-lg bg-[#F8FAFD] px-3 py-2 flex items-center justify-between transition-colors duration-200">
                                        <span class="text-[#4B5565]">status</span>
                                        <span class="font-mono text-[#0B1324]" x-text="current.auditStatus">sent</span>
                                    </div>
                                    <div class="rounded-lg bg-[#F8FAFD] px-3 py-2 flex items-center justify-between transition-colors duration-200">
                                        <span class="text-[#4B5565]">receipt_status</span>
                                        <span class="font-mono text-[#0B1324]" x-text="current.auditReceipt">received</span>
                                    </div>
                                    <div class="rounded-lg px-3 py-2 flex items-center justify-between transition-colors duration-200"
                                         :class="current.auditResponse === 'approved' ? 'bg-[#ECFDF5]' : 'bg-[#F8FAFD]'">
                                        <span :class="current.auditResponse === 'approved' ? 'text-[#065F46]' : 'text-[#4B5565]'">response_status</span>
                                        <span class="font-mono font-medium"
                                              :class="current.auditResponse === 'approved' ? 'text-[#065F46]' : 'text-[#0B1324]'"
                                              x-text="current.auditResponse">approved</span>
                                    </div>
                                </div>
                                <p class="text-xs text-[#6B7487] leading-normal">
                                    Setiap perubahan status tersimpan otomatis pada log audit surat.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Section 2: Interactive 6-Stage Workflow --}}
            @php
                $stages = [
                    [
                        'id' => 1,
                        'num' => '01',
                        'short' => 'Pengajuan daring',
                        'summary' => 'Mahasiswa mengisi formulir dan lampiran',
                        'actor' => 'Mahasiswa',
                        'title' => 'Pengajuan surat dengan validasi data dan lampiran',
                        'desc' => 'Mahasiswa melengkapi identitas (Nama, NIM, Program Studi), detail kegiatan dan anggota kelompok, memilih jenis surat, menentukan instansi tujuan, serta mengunggah dokumen pendukung.',
                        'output' => 'Permohonan tercatat di sistem',
                        'status' => 'submitted · Pengajuan masuk',
                    ],
                    [
                        'id' => 2,
                        'num' => '02',
                        'short' => 'Verifikasi dan penerbitan',
                        'summary' => 'Admin memeriksa berkas atau meminta revisi',
                        'actor' => 'Admin Fakultas',
                        'title' => 'Verifikasi berkas dan penerbitan nomor surat resmi',
                        'desc' => 'Admin memeriksa kelengkapan data. Jika perlu perbaikan, pengajuan dikembalikan dengan catatan revisi wajib; jika lengkap, admin menetapkan nomor surat dan mengunggah PDF yang telah disahkan.',
                        'output' => 'PDF surat bernomor dan disahkan',
                        'status' => 'verifying / awaiting_signature',
                    ],
                    [
                        'id' => 3,
                        'num' => '03',
                        'short' => 'Pengiriman surat keluar',
                        'summary' => 'Admin mencatat pengiriman ke instansi tujuan',
                        'actor' => 'Admin Fakultas',
                        'title' => 'Pencatatan pengiriman surat ke instansi eksternal',
                        'desc' => 'Admin mencatat pengiriman surat ke dinas, kecamatan, desa, atau lembaga mitra beserta nomor surat, tanggal kirim, dan dokumen surat resmi yang diterbitkan.',
                        'output' => 'Surat tampil di portal instansi',
                        'status' => 'sent · Sudah dikirim',
                    ],
                    [
                        'id' => 4,
                        'num' => '04',
                        'short' => 'Konfirmasi penerimaan',
                        'summary' => 'Instansi menandai surat masuk telah diterima',
                        'actor' => 'Instansi Eksternal',
                        'title' => 'Konfirmasi penerimaan surat oleh operator instansi',
                        'desc' => 'Instansi membuka surat yang ditujukan kepadanya, meninjau berkas PDF resmi, lalu mengonfirmasi status penerimaan (Sudah diterima atau Belum diterima) dengan cap waktu otomatis.',
                        'output' => 'Cap waktu penerimaan tersimpan',
                        'status' => 'receipt_status: received',
                    ],
                    [
                        'id' => 5,
                        'num' => '05',
                        'short' => 'Respons dan tindak lanjut',
                        'summary' => 'Instansi mengirim keputusan dan surat balasan',
                        'actor' => 'Instansi Eksternal',
                        'title' => 'Pemberian respons tindak lanjut dari instansi tujuan',
                        'desc' => 'Instansi memilih hasil respons (Disetujui, Ditolak, Masih dalam proses, atau Perlu informasi tambahan), menyertakan catatan tindak lanjut, dan mengunggah surat balasan bila tersedia.',
                        'output' => 'Catatan dan berkas balasan',
                        'status' => 'response_status: approved',
                    ],
                    [
                        'id' => 6,
                        'num' => '06',
                        'short' => 'Dokumentasi dan arsip',
                        'summary' => 'Surat selesai diarsipkan dengan audit log',
                        'actor' => 'Admin Fakultas',
                        'title' => 'Pengarsipan digital dan riwayat audit terstruktur',
                        'desc' => 'Setelah seluruh proses tuntas, admin menandai surat selesai dan menyimpannya ke arsip digital. Setiap perubahan status tercatat pada tabel riwayat audit.',
                        'output' => 'Arsip digital terverifikasi',
                        'status' => 'archived · Selesai diarsipkan',
                    ],
                ];
            @endphp

            <section id="alur" class="scroll-mt-24 bg-white py-20 lg:py-28" x-data="{ activeStep: 1 }">
                <div class="max-w-6xl mx-auto px-6 sm:px-8 space-y-14">
                    <div class="max-w-3xl mx-auto text-center space-y-4">
                        <h2 class="text-4xl sm:text-5xl lg:text-[52px] font-medium tracking-[-0.035em] text-[#0B1324] leading-[1.04]">
                            Enam tahap dari pengajuan hingga arsip digital
                        </h2>
                        <p class="text-base sm:text-lg text-[#4B5565] leading-relaxed max-w-xl mx-auto">
                            Pilih setiap tahap untuk melihat pelaksana, tindakan yang dilakukan, dan status yang tercatat
                        </p>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                        {{-- 6 Stage Tabs --}}
                        <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-3" role="tablist" aria-label="Enam tahapan alur surat TUNTAS">
                            @foreach ($stages as $stage)
                                <button type="button"
                                        role="tab"
                                        :aria-selected="(activeStep === {{ $stage['id'] }}).toString()"
                                        @click="activeStep = {{ $stage['id'] }}"
                                        :class="activeStep === {{ $stage['id'] }}
                                            ? 'bg-[#0B1324] text-white border-[#0B1324]'
                                            : 'bg-[#F8FAFD] text-[#0B1324] border-[#0B1324]/8 hover:bg-[#EFF4FC] hover:border-[#0B1324]/18'"
                                        class="w-full text-left p-4 rounded-xl border flex items-start gap-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B1324] transition-[background-color,border-color,color] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)] cursor-pointer">
                                    <span :class="activeStep === {{ $stage['id'] }} ? 'bg-white/15 text-white' : 'bg-white border border-[#0B1324]/10 text-[#4B5565]'"
                                          class="inline-flex h-8 w-8 items-center justify-center rounded-lg font-mono text-xs font-medium tabular-nums shrink-0 transition-colors duration-150">
                                        {{ $stage['num'] }}
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block text-sm font-medium">{{ $stage['short'] }}</span>
                                        <span :class="activeStep === {{ $stage['id'] }} ? 'text-white/75' : 'text-[#6B7487]'"
                                              class="mt-1 block text-xs">{{ $stage['summary'] }}</span>
                                    </span>
                                </button>
                            @endforeach
                        </div>

                        {{-- Stage Detail Preview Panel --}}
                        <div class="lg:col-span-7 rounded-2xl bg-[#F4F7FC] border border-[#0B1324]/10 p-6 sm:p-10 flex flex-col justify-between gap-8">
                            @foreach ($stages as $stage)
                                <div x-show="activeStep === {{ $stage['id'] }}" @if($stage['id'] !== 1) x-cloak @endif class="flex-1 flex flex-col justify-between gap-8">
                                    <div class="space-y-5">
                                        <div class="flex items-center justify-between gap-4">
                                            <span class="inline-flex items-center rounded-lg bg-white border border-[#0B1324]/10 px-3 py-1 text-xs font-medium text-[#0B1324]">
                                                Pelaksana: {{ $stage['actor'] }}
                                            </span>
                                            <span class="font-mono text-xs text-[#4B5565] tabular-nums">
                                                Tahap {{ $stage['num'] }} / 06
                                            </span>
                                        </div>

                                        <h3 class="text-2xl sm:text-3xl font-medium tracking-[-0.025em] text-[#0B1324] leading-snug">
                                            {{ $stage['title'] }}
                                        </h3>

                                        <p class="text-base text-[#4B5565] leading-relaxed max-w-prose">
                                            {{ $stage['desc'] }}
                                        </p>
                                    </div>

                                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-6 border-t border-[#0B1324]/10">
                                        <div class="rounded-xl bg-white border border-[#0B1324]/8 p-4">
                                            <dt class="text-xs text-[#6B7487]">Keluaran sistem</dt>
                                            <dd class="mt-1 text-sm font-medium text-[#0B1324]">{{ $stage['output'] }}</dd>
                                        </div>
                                        <div class="rounded-xl bg-[#0B1324] text-white p-4">
                                            <dt class="text-xs text-white/65">Status tercatat</dt>
                                            <dd class="mt-1 font-mono text-xs text-[#D8E4FF] tabular-nums">{{ $stage['status'] }}</dd>
                                        </div>
                                    </dl>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            {{-- Section 3: 3-Status Separation Horizontal Ledger --}}
            <section id="status-terpisah" class="scroll-mt-24 bg-white border-t border-[#0B1324]/8 py-20 lg:py-28">
                <div class="max-w-6xl mx-auto px-6 sm:px-8 space-y-12">
                    <div class="max-w-3xl space-y-4">
                        <h2 class="text-4xl sm:text-5xl lg:text-[52px] font-medium tracking-[-0.035em] text-[#0B1324] leading-[1.04]">
                            Tiga jalur status yang dipisahkan secara tegas
                        </h2>
                        <p class="text-base sm:text-lg text-[#4B5565] leading-relaxed max-w-2xl">
                            Sistem memisahkan proses internal fakultas, konfirmasi penerimaan instansi, dan respons tindak lanjut agar setiap perubahan tercatat akurat di audit log.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-[#0B1324]/10 bg-white divide-y divide-[#0B1324]/10 overflow-hidden">
                        <article class="p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                            <div class="lg:col-span-4 flex items-center gap-4">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#F4F7FC] border border-[#0B1324]/10 font-mono text-xs font-medium text-[#4B5565] tabular-nums shrink-0">01</span>
                                <h3 class="text-lg font-medium text-[#0B1324]">Status alur internal</h3>
                            </div>
                            <p class="lg:col-span-4 text-sm text-[#4B5565] leading-relaxed">
                                Menunjukkan posisi pemrosesan naskah di fakultas, mulai dari pengajuan masuk, revisi mahasiswa, penerbitan, hingga arsip.
                            </p>
                            <div class="lg:col-span-4 flex flex-wrap lg:justify-end gap-2">
                                <span class="rounded-md bg-[#F4F7FC] border border-[#0B1324]/10 px-3 py-1 text-xs font-medium text-[#0B1324]">Pengajuan masuk</span>
                                <span class="rounded-md bg-[#FFFBEB] border border-[#FDE68A] px-3 py-1 text-xs font-medium text-[#92400E]">Perlu perbaikan data</span>
                                <span class="rounded-md bg-[#F4F7FC] border border-[#0B1324]/10 px-3 py-1 text-xs font-medium text-[#0B1324]">Sudah dikirim</span>
                            </div>
                        </article>

                        <article class="p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                            <div class="lg:col-span-4 flex items-center gap-4">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#F4F7FC] border border-[#0B1324]/10 font-mono text-xs font-medium text-[#4B5565] tabular-nums shrink-0">02</span>
                                <h3 class="text-lg font-medium text-[#0B1324]">Status penerimaan instansi</h3>
                            </div>
                            <p class="lg:col-span-4 text-sm text-[#4B5565] leading-relaxed">
                                Menunjukkan apakah surat resmi sudah dikonfirmasi diterima oleh instansi tujuan beserta cap waktu penerimaan.
                            </p>
                            <div class="lg:col-span-4 flex flex-wrap lg:justify-end gap-2">
                                <span class="rounded-md bg-[#F4F7FC] border border-[#0B1324]/10 px-3 py-1 text-xs font-medium text-[#4B5565]">Menunggu konfirmasi</span>
                                <span class="rounded-md bg-[#ECFDF5] border border-[#A7F3D0] px-3 py-1 text-xs font-medium text-[#065F46]">Sudah diterima</span>
                                <span class="rounded-md bg-[#FEF2F2] border border-[#FECACA] px-3 py-1 text-xs font-medium text-[#991B1B]">Belum diterima</span>
                            </div>
                        </article>

                        <article class="p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                            <div class="lg:col-span-4 flex items-center gap-4">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#F4F7FC] border border-[#0B1324]/10 font-mono text-xs font-medium text-[#4B5565] tabular-nums shrink-0">03</span>
                                <h3 class="text-lg font-medium text-[#0B1324]">Status respons instansi</h3>
                            </div>
                            <p class="lg:col-span-4 text-sm text-[#4B5565] leading-relaxed">
                                Menampilkan keputusan atau tindak lanjut dari dinas, desa, atau lembaga mitra beserta catatan dan surat balasan.
                            </p>
                            <div class="lg:col-span-4 flex flex-wrap lg:justify-end gap-2">
                                <span class="rounded-md bg-[#ECFDF5] border border-[#A7F3D0] px-3 py-1 text-xs font-medium text-[#065F46]">Disetujui</span>
                                <span class="rounded-md bg-[#FFFBEB] border border-[#FDE68A] px-3 py-1 text-xs font-medium text-[#92400E]">Diproses instansi</span>
                                <span class="rounded-md bg-[#FEF2F2] border border-[#FECACA] px-3 py-1 text-xs font-medium text-[#991B1B]">Ditolak</span>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            {{-- Section 5: Balanced Sticky Lookup Simulator + Live Letter Types Ledger --}}
            @php
                $sampleRecords = [
                    'TUNTAS-2026-0418' => [
                        'id' => 'TUNTAS-2026-0418',
                        'badge' => 'Disetujui instansi',
                        'tone' => 'positive',
                        'title' => 'Surat Izin Penelitian — Dinas Pendidikan Kota',
                        'note' => 'Diterima oleh Bagian Umum Dinas Pendidikan pada 04 Des 2026 pukul 10:12 WIB.',
                    ],
                    'TUNTAS-2026-0392' => [
                        'id' => 'TUNTAS-2026-0392',
                        'badge' => 'Perlu perbaikan data',
                        'tone' => 'warning',
                        'title' => 'Surat Izin Observasi — Kecamatan Sukolilo',
                        'note' => 'Catatan admin: Mohon unggah ulang daftar anggota kelompok dan rencana tanggal kegiatan.',
                    ],
                ];
            @endphp

            <section id="lacak" class="scroll-mt-24 bg-[#F8FAFD] border-t border-[#0B1324]/8 py-20 lg:py-28">
                <div class="max-w-6xl mx-auto px-6 sm:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                    {{-- Left: Sticky Simulated Lookup Preview --}}
                    <div class="lg:col-span-5 lg:sticky lg:top-24 rounded-2xl bg-white border border-[#0B1324]/10 p-6 sm:p-8 shadow-[0_12px_32px_rgba(11,19,36,0.05)] space-y-5"
                         x-data="{
                             query: 'TUNTAS-2026-0418',
                             activeKey: 'TUNTAS-2026-0418',
                             samples: @js($sampleRecords),
                             submitLookup() {
                                 const key = (this.query || '').trim().toUpperCase();
                                 this.activeKey = key || 'KODE KOSONG';
                             },
                             pickSample(code) {
                                 this.query = code;
                                 this.activeKey = code;
                             },
                             get currentRecord() {
                                 return this.samples[this.activeKey] || {
                                     id: this.activeKey,
                                     badge: 'Tidak ditemukan',
                                     tone: 'negative',
                                     title: 'Kode simulasi belum terdaftar',
                                     note: 'Gunakan contoh kode TUNTAS-2026-0418 atau TUNTAS-2026-0392, atau masuk ke portal untuk melihat surat Anda.',
                                 };
                             }
                         }">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between gap-3">
                                <h2 class="text-xl font-medium tracking-[-0.02em] text-[#0B1324]">Simulasi pelacakan surat</h2>
                                <span class="text-xs font-mono text-[#6B7487] shrink-0 whitespace-nowrap">Contoh data</span>
                            </div>
                            <p class="text-sm text-[#4B5565]">
                                Uji tampilan pemeriksaan status dengan kode contoh sebelum masuk ke portal akun Anda.
                            </p>
                        </div>

                        <form @submit.prevent="submitLookup" class="space-y-3">
                            <div>
                                <label for="track-input" class="block text-xs font-medium text-[#0B1324] mb-2">
                                    Kode pelacakan
                                </label>
                                <div class="relative flex items-center">
                                    <svg class="h-[18px] w-[18px] text-[#6B7487] absolute left-3.5 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                                    </svg>
                                    <input id="track-input"
                                           type="search"
                                           x-model="query"
                                           placeholder="TUNTAS-2026-0418"
                                           class="h-11 w-full rounded-xl border border-[#0B1324]/15 bg-[#F8FAFD] pl-10 pr-3 font-mono text-sm text-[#0B1324] tabular-nums placeholder:text-[#6B7487] focus:border-[#0B1324] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1324]/15 transition-colors duration-150">
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="text-[#6B7487]">Contoh kode:</span>
                                <button type="button"
                                        @click="pickSample('TUNTAS-2026-0418')"
                                        :class="activeKey === 'TUNTAS-2026-0418' ? 'bg-[#0B1324] text-white border-[#0B1324]' : 'bg-white text-[#0B1324] border-[#0B1324]/15 hover:border-[#0B1324]/35'"
                                        class="rounded-md border px-3 py-1 font-mono tabular-nums transition-colors duration-150 cursor-pointer">
                                    TUNTAS-2026-0418
                                </button>
                                <button type="button"
                                        @click="pickSample('TUNTAS-2026-0392')"
                                        :class="activeKey === 'TUNTAS-2026-0392' ? 'bg-[#0B1324] text-white border-[#0B1324]' : 'bg-white text-[#0B1324] border-[#0B1324]/15 hover:border-[#0B1324]/35'"
                                        class="rounded-md border px-3 py-1 font-mono tabular-nums transition-colors duration-150 cursor-pointer">
                                    TUNTAS-2026-0392
                                </button>
                            </div>

                            <button type="submit"
                                    class="inline-flex h-11 w-full items-center justify-center rounded-full bg-[#0B1324] px-5 text-sm font-medium text-white hover:bg-[#17284A] active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B1324] focus-visible:ring-offset-2 transition-[background-color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)] cursor-pointer">
                                Periksa status contoh
                            </button>
                        </form>

                        <div class="rounded-xl bg-[#F8FAFD] border border-[#0B1324]/10 p-4 space-y-2">
                            <div class="flex items-center justify-between gap-3">
                                <span class="font-mono text-xs text-[#0B1324] tabular-nums" x-text="currentRecord.id"></span>
                                <span class="inline-flex items-center gap-2 rounded-md border px-3 py-1 text-xs font-medium shrink-0 whitespace-nowrap"
                                      :class="{
                                          'bg-[#ECFDF5] border-[#A7F3D0] text-[#065F46]': currentRecord.tone === 'positive',
                                          'bg-[#FFFBEB] border-[#FDE68A] text-[#92400E]': currentRecord.tone === 'warning',
                                          'bg-[#FEF2F2] border-[#FECACA] text-[#991B1B]': currentRecord.tone === 'negative',
                                      }">
                                    <span class="h-1.5 w-1.5 rounded-full"
                                          :class="{
                                              'bg-[#16A34A]': currentRecord.tone === 'positive',
                                              'bg-[#D97706]': currentRecord.tone === 'warning',
                                              'bg-[#DC2626]': currentRecord.tone === 'negative',
                                          }"
                                          aria-hidden="true"></span>
                                    <span x-text="currentRecord.badge"></span>
                                </span>
                            </div>
                            <p class="text-sm font-medium text-[#0B1324]" x-text="currentRecord.title"></p>
                            <p class="text-xs text-[#4B5565] leading-relaxed" x-text="currentRecord.note"></p>
                        </div>
                    </div>

                    {{-- Right: Live Active Letter Types Ledger (scales cleanly for any item count) --}}
                    <div id="layanan" class="scroll-mt-24 lg:col-span-7 space-y-6">
                        <div class="space-y-2">
                            <h2 class="text-3xl sm:text-4xl font-medium tracking-[-0.03em] text-[#0B1324] leading-tight">
                                Jenis layanan surat
                            </h2>
                            <p class="text-base text-[#4B5565] leading-relaxed">
                                Daftar jenis surat mahasiswa yang aktif diajukan secara individu maupun berkelompok
                            </p>
                        </div>

                        <div class="rounded-2xl border border-[#0B1324]/10 bg-white divide-y divide-[#0B1324]/8 overflow-hidden">
                            @forelse ($letterTypes as $type)
                                <article class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-[#F8FAFD] transition-colors duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]">
                                    <div class="space-y-1 min-w-0">
                                        <div class="flex items-center gap-3">
                                            <span class="rounded-md bg-[#E5EDFF] px-2.5 py-1 font-mono text-xs font-medium text-[#0F2347] tabular-nums shrink-0">
                                                {{ $type->code }}
                                            </span>
                                            <h3 class="text-base font-medium text-[#0B1324]">{{ $type->name }}</h3>
                                        </div>
                                        <p class="text-sm text-[#4B5565] leading-relaxed">{{ $type->description }}</p>
                                    </div>

                                    <a href="{{ auth()->check() ? route(auth()->user()->dashboardRoute()) : route('login') }}"
                                       class="inline-flex h-9 items-center justify-center gap-1.5 rounded-full border border-[#0B1324]/15 bg-white px-4 text-xs font-medium text-[#0B1324] hover:bg-[#0B1324] hover:text-white hover:border-[#0B1324] shrink-0 transition-colors duration-150 ease-[cubic-bezier(0.22,1,0.36,1)] self-start sm:self-center">
                                        Ajukan surat
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7V16" />
                                        </svg>
                                    </a>
                                </article>
                            @empty
                                <div class="p-8 text-center text-sm text-[#6B7487]">
                                    Belum ada jenis surat yang dikonfigurasi.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </section>

            {{-- Section 6: Spark-Style Periwinkle Closing CTA Band + White Circle Transition --}}
            <section class="relative overflow-hidden bg-[#D8E4FF] pt-20 lg:pt-28 pb-24 sm:pb-32">
                <div class="relative z-10 max-w-4xl mx-auto px-6 sm:px-8 text-center space-y-6">
                    <h2 class="text-4xl sm:text-6xl lg:text-[64px] font-medium tracking-[-0.03em] leading-[1.04] text-[#0B1324] text-balance">
                        Kelola surat lebih terpantau
                    </h2>
                    <p class="text-base sm:text-lg text-[#1E2B45] max-w-xl mx-auto leading-relaxed">
                        Masuk menggunakan akun Mahasiswa (Email atau NIM), Admin Fakultas, atau Instansi Eksternal.
                    </p>

                    <div class="pt-2 flex items-center justify-center gap-2">
                        @auth
                            <a href="{{ route(auth()->user()->dashboardRoute()) }}"
                               class="inline-flex h-12 items-center justify-center rounded-full bg-white px-7 text-sm font-medium text-[#0B1324] shadow-[0_2px_10px_rgba(11,19,36,0.06)] hover:bg-[#F4F7FC] active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B1324] focus-visible:ring-offset-2 focus-visible:ring-offset-[#D8E4FF] transition-[background-color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]">
                                Masuk ke dashboard
                            </a>
                            <a href="{{ route(auth()->user()->dashboardRoute()) }}"
                               aria-label="Masuk ke dashboard"
                               class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-white text-[#0B1324] shadow-[0_2px_10px_rgba(11,19,36,0.06)] hover:bg-[#F4F7FC] active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B1324] focus-visible:ring-offset-2 focus-visible:ring-offset-[#D8E4FF] transition-[background-color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7V16" />
                                </svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="inline-flex h-12 items-center justify-center rounded-full bg-white px-7 text-sm font-medium text-[#0B1324] shadow-[0_2px_10px_rgba(11,19,36,0.06)] hover:bg-[#F4F7FC] active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B1324] focus-visible:ring-offset-2 focus-visible:ring-offset-[#D8E4FF] transition-[background-color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]">
                                Masuk ke portal
                            </a>
                            <a href="{{ route('login') }}"
                               aria-label="Masuk ke portal"
                               class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-white text-[#0B1324] shadow-[0_2px_10px_rgba(11,19,36,0.06)] hover:bg-[#F4F7FC] active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B1324] focus-visible:ring-offset-2 focus-visible:ring-offset-[#D8E4FF] transition-[background-color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7V16" />
                                </svg>
                            </a>
                            <a href="{{ route('register') }}"
                               class="inline-flex h-12 items-center justify-center rounded-full bg-[#0B1324] px-6 text-sm font-medium text-white shadow-[0_8px_24px_rgba(11,19,36,0.16)] hover:bg-[#17284A] active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B1324] focus-visible:ring-offset-2 focus-visible:ring-offset-[#D8E4FF] transition-[background-color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]">
                                Daftar mahasiswa
                            </a>
                        @endauth
                    </div>
                </div>

                {{-- Spark-Inspired Geometric White Scalloped Circle Row at Bottom Edge --}}
                <div class="pointer-events-none absolute inset-x-0 bottom-0 overflow-hidden" aria-hidden="true">
                    <div class="flex justify-center translate-y-1/2">
                        @for ($i = 0; $i < 18; $i++)
                            <span class="h-24 w-24 sm:h-28 sm:w-28 rounded-full bg-white shrink-0 -mx-1"></span>
                        @endfor
                    </div>
                </div>
            </section>
        </main>

        {{-- Multi-Column Editorial Footer --}}
        <footer class="bg-white py-14 sm:py-16">
            <div class="max-w-6xl mx-auto px-6 sm:px-8 grid grid-cols-1 md:grid-cols-12 gap-10">
                <div class="md:col-span-5 space-y-3">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo.png') }}"
                             alt="Logo TUNTAS"
                             class="h-10 w-auto shrink-0">
                        <span class="text-base font-semibold tracking-tight text-[#0B1324]">TUNTAS</span>
                    </div>
                    <p class="text-sm text-[#4B5565] max-w-sm leading-relaxed">
                        Tindak Lanjut Urusan Naskah Terpadu Administrasi Surat.
                    </p>
                </div>

                <div class="md:col-span-7 grid grid-cols-2 sm:grid-cols-3 gap-8 text-sm">
                    <div class="space-y-3">
                        <p class="text-xs font-medium text-[#6B7487]">Layanan</p>
                        <ul class="space-y-2 text-[#0B1324]">
                            <li><a href="#alur" class="hover:text-[#1E4287] transition-colors duration-150">Alur surat</a></li>
                            <li><a href="#status-terpisah" class="hover:text-[#1E4287] transition-colors duration-150">Tiga status</a></li>
                            <li><a href="#lacak" class="hover:text-[#1E4287] transition-colors duration-150">Lacak surat</a></li>
                            <li><a href="#layanan" class="hover:text-[#1E4287] transition-colors duration-150">Jenis surat</a></li>
                        </ul>
                    </div>

                    <div class="space-y-3">
                        <p class="text-xs font-medium text-[#6B7487]">Portal</p>
                        <ul class="space-y-2 text-[#0B1324]">
                            <li><a href="{{ auth()->check() ? route(auth()->user()->dashboardRoute()) : route('login') }}" class="hover:text-[#1E4287] transition-colors duration-150">Mahasiswa</a></li>
                            <li><a href="{{ auth()->check() ? route(auth()->user()->dashboardRoute()) : route('login') }}" class="hover:text-[#1E4287] transition-colors duration-150">Admin Fakultas</a></li>
                            <li><a href="{{ auth()->check() ? route(auth()->user()->dashboardRoute()) : route('login') }}" class="hover:text-[#1E4287] transition-colors duration-150">Instansi Eksternal</a></li>
                            <li><a href="{{ auth()->check() ? route(auth()->user()->dashboardRoute()) : route('login') }}" class="hover:text-[#1E4287] transition-colors duration-150">{{ auth()->check() ? 'Dashboard saya' : 'Masuk portal' }}</a></li>
                        </ul>
                    </div>

                    <div class="space-y-3">
                        <p class="text-xs font-medium text-[#6B7487]">Keterangan</p>
                        <ul class="space-y-2 text-[#4B5565]">
                            <li>Arsip PDF resmi</li>
                            <li>Log audit status</li>
                            <li>Hak akses per peran</li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>
    </div>
@endcomponent
