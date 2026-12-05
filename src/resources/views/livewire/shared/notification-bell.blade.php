<div
    wire:poll.15s
    x-data="{ open: false }"
    @keydown.escape.window="open = false"
    @click.outside="open = false"
    class="relative"
>
    <button
        type="button"
        @click="open = !open"
        aria-label="Notifikasi"
        :aria-expanded="open"
        class="relative inline-flex h-9 items-center justify-center gap-2 rounded-lg border border-[#0B1324]/12 bg-white px-3 text-[#4B5565] hover:bg-[#F4F7FC] hover:text-[#0B1324] active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B1324] transition-[background-color,color,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)] cursor-pointer"
    >
        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>

        @if ($unreadCount > 0)
            <span class="inline-flex items-center gap-2 font-mono text-xs font-medium text-[#0B1324] tabular-nums">
                <span class="h-1.5 w-1.5 rounded-full bg-[#3B6AF5]" aria-hidden="true"></span>
                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
            </span>
        @endif
    </button>

    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition-[opacity,transform] duration-200 ease-[cubic-bezier(0.22,1,0.36,1)]"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition-[opacity,transform] duration-150 ease-[cubic-bezier(0.22,1,0.36,1)]"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="absolute right-0 mt-2 w-80 sm:w-96 rounded-xl bg-white text-[#0B1324] border border-[#0B1324]/10 shadow-[0_8px_24px_rgba(11,19,36,0.08)] overflow-hidden z-50"
    >
        <div class="flex items-center justify-between gap-2 px-4 py-3 bg-[#F8FAFD] border-b border-[#0B1324]/8">
            <div class="flex items-center gap-2">
                <h3 class="text-sm font-medium text-[#0B1324]">Notifikasi</h3>
                @if ($unreadCount > 0)
                    <span class="font-mono text-xs text-[#6B7487] tabular-nums">
                        {{ $unreadCount }} baru
                    </span>
                @endif
            </div>

            @if ($unreadCount > 0)
                <button
                    type="button"
                    wire:click="markAllAsRead"
                    class="text-xs font-medium text-[#3B6AF5] hover:text-[#2952CC] cursor-pointer transition-colors duration-150"
                >
                    Tandai semua dibaca
                </button>
            @endif
        </div>

        @if ($notifications->isEmpty())
            <div class="px-4 py-8 text-center">
                <p class="text-xs font-medium text-[#4B5565]">Belum ada notifikasi</p>
                <p class="mt-1 text-xs text-[#6B7487]">Pembaruan status surat akan muncul di sini</p>
            </div>
        @else
            <ul class="max-h-96 overflow-y-auto divide-y divide-[#0B1324]/8">
                @foreach ($notifications as $notification)
                    @php($isUnread = $notification->read_at === null)
                    <li wire:key="notification-item-{{ $notification->id }}" class="{{ $isUnread ? 'bg-[#F8FAFD]' : 'bg-white' }}">
                        <div class="flex items-start gap-2 px-4 py-3 hover:bg-[#F4F7FC] transition-colors duration-150">
                            <button
                                type="button"
                                wire:click="openNotification('{{ $notification->id }}')"
                                class="flex-1 text-left min-w-0 cursor-pointer"
                            >
                                <div class="flex items-center gap-2">
                                    @if ($isUnread)
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#3B6AF5] shrink-0" aria-hidden="true"></span>
                                    @endif
                                    <p class="text-xs font-medium text-[#0B1324] truncate">
                                        {{ $notification->data['title'] ?? 'Pembaruan Surat' }}
                                    </p>
                                </div>
                                <p class="mt-1 text-xs text-[#4B5565] line-clamp-2">
                                    {{ $notification->data['message'] ?? '' }}
                                </p>
                                <p class="mt-1 font-mono text-xs text-[#6B7487] tabular-nums">
                                    {{ $notification->created_at?->diffForHumans() }}
                                </p>
                            </button>

                            @if ($isUnread)
                                <button
                                    type="button"
                                    wire:click.stop="markAsRead('{{ $notification->id }}')"
                                    title="Tandai dibaca"
                                    aria-label="Tandai dibaca"
                                    class="shrink-0 h-7 w-7 inline-flex items-center justify-center rounded-md text-[#6B7487] hover:bg-white hover:text-[#0B1324] cursor-pointer transition-colors duration-150"
                                >
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </button>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
