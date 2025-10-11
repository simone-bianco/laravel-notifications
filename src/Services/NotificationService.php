<?php

namespace SimoneBianco\LaravelNotifications\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use SimoneBianco\LaravelNotifications\Data\NotificationData;
use SimoneBianco\LaravelNotifications\Events\NotificationSent;
use SimoneBianco\LaravelNotifications\Notifications\SystemNotification;

class NotificationService
{
    /**
     * Send a notification to a single notifiable entity
     */
    public function notifyOne(Model $notifiable, NotificationData $data, ?string $tenantId = null): void
    {
        $locale = $this->getNotifiableLocale($notifiable);
        $notification = new SystemNotification($data, $locale);
        $notifiable->notify($notification);

        // Broadcast real-time event if enabled
        if (config('laravel-notifications.broadcasting_enabled', true)) {
            // Get the last notification ID from the database
            $lastNotification = $notifiable->notifications()->latest()->first();
            if ($lastNotification) {
                broadcast(new NotificationSent($notifiable, $data, $lastNotification->id, $tenantId));
            }
        }
    }

    /**
     * Send a notification to multiple notifiable entities
     *
     * @param  Collection<int, Model>|array<Model>  $notifiables
     */
    public function notifyMany(Collection|array $notifiables, NotificationData $data, ?string $tenantId = null): void
    {
        $notifiables = $notifiables instanceof Collection ? $notifiables : collect($notifiables);

        foreach ($notifiables as $notifiable) {
            $this->notifyOne($notifiable, $data, $tenantId);
        }
    }

    /**
     * Send an info notification to a single notifiable
     */
    public function notifyInfoOne(Model $notifiable, string $title, string $message, ?string $actionUrl = null, ?string $actionText = null, ?string $tenantId = null): void
    {
        $this->notifyOne($notifiable, NotificationData::info($title, $message, $actionUrl, $actionText), $tenantId);
    }

    /**
     * Send an info notification to multiple notifiables
     *
     * @param  Collection<int, Model>|array<Model>  $notifiables
     */
    public function notifyInfoMany(Collection|array $notifiables, string $title, string $message, ?string $actionUrl = null, ?string $actionText = null, ?string $tenantId = null): void
    {
        $this->notifyMany($notifiables, NotificationData::info($title, $message, $actionUrl, $actionText), $tenantId);
    }

    /**
     * Send a success notification to a single notifiable
     */
    public function notifySuccessOne(Model $notifiable, string $title, string $message, ?string $actionUrl = null, ?string $actionText = null, ?string $tenantId = null): void
    {
        $this->notifyOne($notifiable, NotificationData::success($title, $message, $actionUrl, $actionText), $tenantId);
    }

    /**
     * Send a success notification to multiple notifiables
     *
     * @param  Collection<int, Model>|array<Model>  $notifiables
     */
    public function notifySuccessMany(Collection|array $notifiables, string $title, string $message, ?string $actionUrl = null, ?string $actionText = null, ?string $tenantId = null): void
    {
        $this->notifyMany($notifiables, NotificationData::success($title, $message, $actionUrl, $actionText), $tenantId);
    }

    /**
     * Send a warning notification to a single notifiable
     */
    public function notifyWarningOne(Model $notifiable, string $title, string $message, ?string $actionUrl = null, ?string $actionText = null, ?string $tenantId = null): void
    {
        $this->notifyOne($notifiable, NotificationData::warning($title, $message, $actionUrl, $actionText), $tenantId);
    }

    /**
     * Send a warning notification to multiple notifiables
     *
     * @param  Collection<int, Model>|array<Model>  $notifiables
     */
    public function notifyWarningMany(Collection|array $notifiables, string $title, string $message, ?string $actionUrl = null, ?string $actionText = null, ?string $tenantId = null): void
    {
        $this->notifyMany($notifiables, NotificationData::warning($title, $message, $actionUrl, $actionText), $tenantId);
    }

    /**
     * Send a danger notification to a single notifiable
     */
    public function notifyDangerOne(Model $notifiable, string $title, string $message, ?string $actionUrl = null, ?string $actionText = null, ?string $tenantId = null): void
    {
        $this->notifyOne($notifiable, NotificationData::danger($title, $message, $actionUrl, $actionText), $tenantId);
    }

    /**
     * Send a danger notification to multiple notifiables
     *
     * @param  Collection<int, Model>|array<Model>  $notifiables
     */
    public function notifyDangerMany(Collection|array $notifiables, string $title, string $message, ?string $actionUrl = null, ?string $actionText = null, ?string $tenantId = null): void
    {
        $this->notifyMany($notifiables, NotificationData::danger($title, $message, $actionUrl, $actionText), $tenantId);
    }

    /**
     * Get the locale for a notifiable entity
     */
    protected function getNotifiableLocale(Model $notifiable): string
    {
        // Try to get locale from settings relationship
        if (method_exists($notifiable, 'settings') && $notifiable->settings?->locale) {
            return $notifiable->settings->locale;
        }

        // Try to get locale from locale attribute
        if (isset($notifiable->locale)) {
            return $notifiable->locale;
        }

        // Fallback to app locale
        return App::getLocale();
    }
}

