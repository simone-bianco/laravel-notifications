<?php

namespace SimoneBianco\LaravelNotifications\Facades;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Facade;
use SimoneBianco\LaravelNotifications\Data\NotificationData;

/**
 * @method static void notifyOne(Model $notifiable, NotificationData $data, ?string $tenantId = null)
 * @method static void notifyMany(Collection|array $notifiables, NotificationData $data, ?string $tenantId = null)
 * @method static void notifyInfoOne(Model $notifiable, string $title, string $message, ?string $actionUrl = null, ?string $actionText = null, ?string $tenantId = null)
 * @method static void notifyInfoMany(Collection|array $notifiables, string $title, string $message, ?string $actionUrl = null, ?string $actionText = null, ?string $tenantId = null)
 * @method static void notifySuccessOne(Model $notifiable, string $title, string $message, ?string $actionUrl = null, ?string $actionText = null, ?string $tenantId = null)
 * @method static void notifySuccessMany(Collection|array $notifiables, string $title, string $message, ?string $actionUrl = null, ?string $actionText = null, ?string $tenantId = null)
 * @method static void notifyWarningOne(Model $notifiable, string $title, string $message, ?string $actionUrl = null, ?string $actionText = null, ?string $tenantId = null)
 * @method static void notifyWarningMany(Collection|array $notifiables, string $title, string $message, ?string $actionUrl = null, ?string $actionText = null, ?string $tenantId = null)
 * @method static void notifyDangerOne(Model $notifiable, string $title, string $message, ?string $actionUrl = null, ?string $actionText = null, ?string $tenantId = null)
 * @method static void notifyDangerMany(Collection|array $notifiables, string $title, string $message, ?string $actionUrl = null, ?string $actionText = null, ?string $tenantId = null)
 *
 * @see \SimoneBianco\LaravelNotifications\Services\NotificationService
 */
class NotificationService extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \SimoneBianco\LaravelNotifications\Services\NotificationService::class;
    }
}

