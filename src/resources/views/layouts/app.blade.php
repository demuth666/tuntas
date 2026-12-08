<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard — TUNTAS' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <link rel="preconnect" href="https://api.fontshare.com" crossorigin>
    <link rel="stylesheet" href="https://api.fontshare.com/v2/css?f[]=satoshi@1&display=swap">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-[#F4F7FC] text-[#0B1324] antialiased selection:bg-[#0B1324] selection:text-white">
    <div x-data="{ mobileMenuOpen: false }"
         @keydown.escape.window="mobileMenuOpen = false"
         class="min-h-screen flex">
        @auth
            {{-- Desktop Sidebar --}}
            <aside class="hidden lg:flex lg:w-64 lg:shrink-0 lg:flex-col bg-[#F8FAFD] border-r border-[#0B1324]/8 sticky top-0 h-screen">
                <div class="h-16 px-4 flex items-center gap-3 border-b border-[#0B1324]/8 shrink-0">
                    <a href="{{ route('home') }}"
                       class="flex items-center gap-3 min-w-0 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B1324]">
                        <img src="{{ asset('images/logo.png') }}"
                             alt="Logo TUNTAS"
                             class="h-10 w-auto shrink-0">
                        <span class="min-w-0">
                            <span class="block text-sm font-semibold tracking-tight text-[#0B1324] truncate">TUNTAS</span>
                            <span class="block text-xs text-[#6B7487] truncate">Administrasi surat</span>
                        </span>
                    </a>
                </div>

                <nav aria-label="Navigasi ruang kerja" class="flex-1 overflow-y-auto p-4">
                    <p class="mt-6 mb-2 px-2 text-xs font-medium text-[#6B7487]">Navigasi</p>
                    <div class="space-y-1">
                        @php($isDashboard = request()->routeIs('*.dashboard'))
                        <a href="{{ route(auth()->user()->dashboardRoute()) }}"
                           class="h-9 px-2 flex items-center gap-2 rounded-lg text-sm font-medium transition-colors duration-150 ease-[cubic-bezier(0.22,1,0.36,1)] {{ $isDashboard ? 'bg-white text-[#0B1324] border border-[#0B1324]/10 shadow-[0_1px_2px_rgba(11,19,36,0.04)]' : 'text-[#4B5565] border border-transparent hover:bg-white/70 hover:text-[#0B1324]' }}">
                            <svg class="h-4 w-4 shrink-0 {{ $isDashboard ? 'text-[#0B1324]' : 'text-[#6B7487]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span class="truncate">Dashboard</span>
                            @if ($isDashboard)
                                <span class="ml-auto h-1.5 w-1.5 rounded-full bg-[#3B6AF5] shrink-0" aria-hidden="true"></span>
                            @endif
                        </a>

                        @if (auth()->user()->isMahasiswa())
                            @php($isCreate = request()->routeIs('mahasiswa.requests.*'))
                            <a href="{{ route('mahasiswa.requests.create') }}"
                               class="h-9 px-2 flex items-center gap-2 rounded-lg text-sm font-medium transition-colors duration-150 ease-[cubic-bezier(0.22,1,0.36,1)] {{ $isCreate ? 'bg-white text-[#0B1324] border border-[#0B1324]/10 shadow-[0_1px_2px_rgba(11,19,36,0.04)]' : 'text-[#4B5565] border border-transparent hover:bg-white/70 hover:text-[#0B1324]' }}">
                                <svg class="h-4 w-4 shrink-0 {{ $isCreate ? 'text-[#0B1324]' : 'text-[#6B7487]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                </svg>
                                <span class="truncate">Ajukan surat</span>
                                @if ($isCreate)
                                    <span class="ml-auto h-1.5 w-1.5 rounded-full bg-[#3B6AF5] shrink-0" aria-hidden="true"></span>
                                @endif
                            </a>
                        @endif

                        @if (auth()->user()->isAdmin())
                            @php($isUsers = request()->routeIs('admin.users'))
                            <a href="{{ route('admin.users') }}"
                               class="h-9 px-2 flex items-center gap-2 rounded-lg text-sm font-medium transition-colors duration-150 ease-[cubic-bezier(0.22,1,0.36,1)] {{ $isUsers ? 'bg-white text-[#0B1324] border border-[#0B1324]/10 shadow-[0_1px_2px_rgba(11,19,36,0.04)]' : 'text-[#4B5565] border border-transparent hover:bg-white/70 hover:text-[#0B1324]' }}">
                                <svg class="h-4 w-4 shrink-0 {{ $isUsers ? 'text-[#0B1324]' : 'text-[#6B7487]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="truncate">Pengguna</span>
                                @if ($isUsers)
                                    <span class="ml-auto h-1.5 w-1.5 rounded-full bg-[#3B6AF5] shrink-0" aria-hidden="true"></span>
                                @endif
                            </a>

                            @php($isAgencies = request()->routeIs('admin.agencies'))
                            <a href="{{ route('admin.agencies') }}"
                               class="h-9 px-2 flex items-center gap-2 rounded-lg text-sm font-medium transition-colors duration-150 ease-[cubic-bezier(0.22,1,0.36,1)] {{ $isAgencies ? 'bg-white text-[#0B1324] border border-[#0B1324]/10 shadow-[0_1px_2px_rgba(11,19,36,0.04)]' : 'text-[#4B5565] border border-transparent hover:bg-white/70 hover:text-[#0B1324]' }}">
                                <svg class="h-4 w-4 shrink-0 {{ $isAgencies ? 'text-[#0B1324]' : 'text-[#6B7487]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                <span class="truncate">Instansi</span>
                                @if ($isAgencies)
                                    <span class="ml-auto h-1.5 w-1.5 rounded-full bg-[#3B6AF5] shrink-0" aria-hidden="true"></span>
                                @endif
                            </a>

                            @php($isLetterTypes = request()->routeIs('admin.letter-types'))
                            <a href="{{ route('admin.letter-types') }}"
                               class="h-9 px-2 flex items-center gap-2 rounded-lg text-sm font-medium transition-colors duration-150 ease-[cubic-bezier(0.22,1,0.36,1)] {{ $isLetterTypes ? 'bg-white text-[#0B1324] border border-[#0B1324]/10 shadow-[0_1px_2px_rgba(11,19,36,0.04)]' : 'text-[#4B5565] border border-transparent hover:bg-white/70 hover:text-[#0B1324]' }}">
                                <svg class="h-4 w-4 shrink-0 {{ $isLetterTypes ? 'text-[#0B1324]' : 'text-[#6B7487]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                                <span class="truncate">Jenis surat</span>
                                @if ($isLetterTypes)
                                    <span class="ml-auto h-1.5 w-1.5 rounded-full bg-[#3B6AF5] shrink-0" aria-hidden="true"></span>
                                @endif
                            </a>

                            @php($isArchives = request()->routeIs('admin.archives'))
                            <a href="{{ route('admin.archives') }}"
                               class="h-9 px-2 flex items-center gap-2 rounded-lg text-sm font-medium transition-colors duration-150 ease-[cubic-bezier(0.22,1,0.36,1)] {{ $isArchives ? 'bg-white text-[#0B1324] border border-[#0B1324]/10 shadow-[0_1px_2px_rgba(11,19,36,0.04)]' : 'text-[#4B5565] border border-transparent hover:bg-white/70 hover:text-[#0B1324]' }}">
                                <svg class="h-4 w-4 shrink-0 {{ $isArchives ? 'text-[#0B1324]' : 'text-[#6B7487]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                </svg>
                                <span class="truncate">Arsip digital</span>
                                @if ($isArchives)
                                    <span class="ml-auto h-1.5 w-1.5 rounded-full bg-[#3B6AF5] shrink-0" aria-hidden="true"></span>
                                @endif
                            </a>
                        @endif
                    </div>
                </nav>

                {{-- Account Footer --}}
                <div class="p-4 border-t border-[#0B1324]/8 bg-[#F8FAFD] shrink-0 space-y-3">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-[#0B1324] truncate">{{ auth()->user()->name }}</p>
                        <p class="mt-1 text-xs text-[#6B7487] font-mono tabular-nums truncate">
                            {{ auth()->user()->role->label() }}
                            @if (auth()->user()->nim)
                                &middot; {{ auth()->user()->nim }}
                            @elseif (auth()->user()->agency)
                                &middot; {{ auth()->user()->agency->name }}
                            @endif
                        </p>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full h-9 inline-flex items-center justify-center gap-2 rounded-lg border border-[#0B1324]/12 bg-white px-3 text-xs font-medium text-[#0B1324] hover:bg-[#F4F7FC] active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B1324] transition-[background-color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)] cursor-pointer">
                            <svg class="h-4 w-4 text-[#6B7487]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </aside>

            {{-- Mobile Sidebar Drawer --}}
            <div x-show="mobileMenuOpen"
                 x-cloak
                 class="fixed inset-0 z-50 lg:hidden flex"
                 role="dialog"
                 aria-modal="true">
                <div @click="mobileMenuOpen = false"
                     x-show="mobileMenuOpen"
                     x-transition:enter="transition-opacity duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition-opacity duration-150"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-[#0B1324]/30"></div>

                <aside x-show="mobileMenuOpen"
                       x-transition:enter="transition-transform duration-200 ease-[cubic-bezier(0.22,1,0.36,1)]"
                       x-transition:enter-start="-translate-x-full"
                       x-transition:enter-end="translate-x-0"
                       x-transition:leave="transition-transform duration-150"
                       x-transition:leave-start="translate-x-0"
                       x-transition:leave-end="-translate-x-full"
                       class="relative w-64 max-w-[80vw] bg-[#F8FAFD] border-r border-[#0B1324]/10 flex flex-col h-full">
                    <div class="h-16 px-4 flex items-center justify-between border-b border-[#0B1324]/8">
                        <a href="{{ route('home') }}" class="flex items-center gap-2.5 min-w-0">
                            <img src="{{ asset('images/logo.png') }}"
                                 alt="Logo TUNTAS"
                                 class="h-9 w-auto shrink-0">
                            <span class="text-sm font-semibold tracking-tight text-[#0B1324] truncate">TUNTAS</span>
                        </a>
                        <button @click="mobileMenuOpen = false"
                                type="button"
                                aria-label="Tutup menu navigasi"
                                class="h-8 w-8 inline-flex items-center justify-center rounded-lg text-[#4B5565] hover:bg-white">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <nav class="flex-1 overflow-y-auto p-4 space-y-1">
                        <p class="px-2 mb-2 text-xs font-medium text-[#6B7487]">Navigasi</p>
                        <a href="{{ route(auth()->user()->dashboardRoute()) }}"
                           @click="mobileMenuOpen = false"
                           class="h-9 px-2 flex items-center gap-2 rounded-lg text-sm font-medium {{ request()->routeIs('*.dashboard') ? 'bg-white text-[#0B1324] border border-[#0B1324]/10' : 'text-[#4B5565] hover:bg-white/70' }}">
                            Dashboard
                        </a>
                        @if (auth()->user()->isMahasiswa())
                            <a href="{{ route('mahasiswa.requests.create') }}"
                               @click="mobileMenuOpen = false"
                               class="h-9 px-2 flex items-center gap-2 rounded-lg text-sm font-medium {{ request()->routeIs('mahasiswa.requests.*') ? 'bg-white text-[#0B1324] border border-[#0B1324]/10' : 'text-[#4B5565] hover:bg-white/70' }}">
                                Ajukan surat
                            </a>
                        @endif
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.users') }}"
                               @click="mobileMenuOpen = false"
                               class="h-9 px-2 flex items-center gap-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.users') ? 'bg-white text-[#0B1324] border border-[#0B1324]/10' : 'text-[#4B5565] hover:bg-white/70' }}">
                                Pengguna
                            </a>
                            <a href="{{ route('admin.agencies') }}"
                               @click="mobileMenuOpen = false"
                               class="h-9 px-2 flex items-center gap-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.agencies') ? 'bg-white text-[#0B1324] border border-[#0B1324]/10' : 'text-[#4B5565] hover:bg-white/70' }}">
                                Instansi
                            </a>
                            <a href="{{ route('admin.letter-types') }}"
                               @click="mobileMenuOpen = false"
                               class="h-9 px-2 flex items-center gap-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.letter-types') ? 'bg-white text-[#0B1324] border border-[#0B1324]/10' : 'text-[#4B5565] hover:bg-white/70' }}">
                                Jenis surat
                            </a>
                            <a href="{{ route('admin.archives') }}"
                               @click="mobileMenuOpen = false"
                               class="h-9 px-2 flex items-center gap-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.archives') ? 'bg-white text-[#0B1324] border border-[#0B1324]/10' : 'text-[#4B5565] hover:bg-white/70' }}">
                                Arsip digital
                            </a>
                        @endif
                    </nav>

                    <div class="p-4 border-t border-[#0B1324]/8 space-y-3">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-[#0B1324] truncate">{{ auth()->user()->name }}</p>
                            <p class="mt-1 text-xs text-[#6B7487] truncate">{{ auth()->user()->role->label() }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full h-9 rounded-lg border border-[#0B1324]/12 bg-white px-3 text-xs font-medium text-[#0B1324]">
                                Keluar
                            </button>
                        </form>
                    </div>
                </aside>
            </div>
        @endauth

        {{-- Workspace Column --}}
        <div class="flex-1 min-w-0 flex flex-col">
            <header class="sticky top-0 z-30 h-16 bg-white border-b border-[#0B1324]/8 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    @auth
                        <button @click="mobileMenuOpen = true"
                                type="button"
                                aria-label="Buka menu navigasi"
                                class="lg:hidden h-9 w-9 inline-flex items-center justify-center rounded-lg border border-[#0B1324]/12 bg-white text-[#0B1324] hover:bg-[#F4F7FC] transition-colors duration-150">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>

                        <div class="flex items-center gap-3 min-w-0">
                            <span class="text-sm font-medium text-[#0B1324] truncate">
                                Portal {{ auth()->user()->role->label() }}
                            </span>
                            @if (auth()->user()->agency)
                                <span class="hidden sm:inline text-xs text-[#6B7487] truncate">
                                    {{ auth()->user()->agency->name }}
                                </span>
                            @endif
                        </div>
                    @else
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-sm font-semibold tracking-tight text-[#0B1324]">
                            <img src="{{ asset('images/logo.png') }}"
                                 alt="Logo TUNTAS"
                                 class="h-8 w-auto shrink-0">
                            <span>TUNTAS</span>
                        </a>
                    @endauth
                </div>

                @auth
                    <div class="flex items-center gap-3 shrink-0">
                        <livewire:shared.notification-bell />
                    </div>
                @endauth
            </header>

            <main class="flex-1">
                {{ $slot }}
            </main>

            <footer class="bg-white border-t border-[#0B1324]/8 py-4 px-4 sm:px-6 lg:px-8">
                <div class="max-w-[1440px] mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#6B7487]">
                    <p>&copy; {{ date('Y') }} TUNTAS</p>
                    <p>Administrasi surat mahasiswa terpadu</p>
                </div>
            </footer>
        </div>
    </div>

    @livewireScripts
</body>
</html>
