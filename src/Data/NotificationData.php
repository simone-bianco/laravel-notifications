<?php

namespace SimoneBianco\LaravelNotifications\Data;

use Spatie\LaravelData\Data;

class NotificationData extends Data
{
    public function __construct(
        public string $title,
        public string $message,
        public string $type = 'info', // info, success, warning, danger
        public ?string $action_url = null,
        public ?string $action_text = null,
        public ?string $icon = null,
        public array $metadata = [],
    ) {
    }

    public static function info(string $title, string $message, ?string $actionUrl = null, ?string $actionText = null): self
    {
        return new self(
            title: $title,
            message: $message,
            type: 'info',
            action_url: $actionUrl,
            action_text: $actionText,
            icon: 'pi pi-info-circle',
        );
    }

    public static function success(string $title, string $message, ?string $actionUrl = null, ?string $actionText = null): self
    {
        return new self(
            title: $title,
            message: $message,
            type: 'success',
            action_url: $actionUrl,
            action_text: $actionText,
            icon: 'pi pi-check-circle',
        );
    }

    public static function warning(string $title, string $message, ?string $actionUrl = null, ?string $actionText = null): self
    {
        return new self(
            title: $title,
            message: $message,
            type: 'warning',
            action_url: $actionUrl,
            action_text: $actionText,
            icon: 'pi pi-exclamation-triangle',
        );
    }

    public static function danger(string $title, string $message, ?string $actionUrl = null, ?string $actionText = null): self
    {
        return new self(
            title: $title,
            message: $message,
            type: 'danger',
            action_url: $actionUrl,
            action_text: $actionText,
            icon: 'pi pi-times-circle',
        );
    }
}

