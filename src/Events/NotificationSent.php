<?php

namespace SimoneBianco\LaravelNotifications\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use SimoneBianco\LaravelNotifications\Data\NotificationData;

class NotificationSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Model $notifiable,
        public NotificationData $notificationData,
        public string $notificationId,
        public ?string $tenantId = null
    ) {
    }

    public function broadcastOn(): array
    {
        $tenantId = $this->tenantId ?? tenant('id');
        $userId = $this->notifiable->getKey();

        $channelPattern = config('laravel-notifications.broadcast_channel_pattern', 'tenant.{tenantId}.user.{userId}');
        $channelName = str_replace(
            ['{tenantId}', '{userId}'],
            [$tenantId, $userId],
            $channelPattern
        );

        return [
            new PrivateChannel($channelName),
        ];
    }

    public function broadcastAs(): string
    {
        return config('laravel-notifications.broadcast_event_name', 'notification.sent');
    }

    public function broadcastWith(): array
    {
        return [
            'notification_id' => $this->notificationId,
            'data' => $this->notificationData->toArray(),
            'created_at' => now()->toISOString(),
        ];
    }
}

