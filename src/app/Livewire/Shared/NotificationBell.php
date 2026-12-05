<?php

namespace App\Livewire\Shared;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class NotificationBell extends Component
{
    #[On('notifications-updated')]
    public function refreshNotifications(): void
    {
        // Trigger Livewire re-render when workflow events fire on the same page.
    }

    public function openNotification(string $notificationId): void
    {
        $user = Auth::user();

        if (! $user) {
            return;
        }

        $notification = $user->notifications()->whereKey($notificationId)->firstOrFail();

        if ($notification->read_at === null) {
            $notification->markAsRead();
        }

        $targetUrl = $notification->data['url'] ?? route($user->dashboardRoute());

        $this->redirect($targetUrl, navigate: false);
    }

    public function markAsRead(string $notificationId): void
    {
        $user = Auth::user();

        if (! $user) {
            return;
        }

        $notification = $user->notifications()->whereKey($notificationId)->firstOrFail();
        $notification->markAsRead();
    }

    public function markAllAsRead(): void
    {
        $user = Auth::user();

        if (! $user) {
            return;
        }

        $user->unreadNotifications()->update(['read_at' => now()]);
    }

    public function render()
    {
        $user = Auth::user();

        return view('livewire.shared.notification-bell', [
            'unreadCount' => $user ? $user->unreadNotifications()->count() : 0,
            'notifications' => $user ? $user->notifications()->latest()->limit(10)->get() : collect(),
        ]);
    }
}
