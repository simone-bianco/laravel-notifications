<?php

namespace SimoneBianco\LaravelNotifications\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use SimoneBianco\LaravelNotifications\Data\NotificationData;

class SystemNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public NotificationData $data,
        string $locale = 'en'
    ) {
        $this->locale = $locale;
    }

    public function via(object $notifiable): array
    {
        return config('laravel-notifications.channels', ['database']);
    }

    public function toDatabase(object $notifiable): array
    {
        return $this->data->toArray();
    }
}

