<?php

namespace SimoneBianco\LaravelNotifications\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use SimoneBianco\LaravelNotifications\Facades\NotificationService;

class SendTestNotification extends Command
{
    protected $signature = 'notifications:test 
                            {model : The fully qualified class name of the notifiable model}
                            {id : The ID of the notifiable entity}
                            {--type=info : The type of notification (info, success, warning, danger)}
                            {--tenant= : The tenant ID (optional)}';

    protected $description = 'Send a test notification to a specific notifiable entity';

    public function handle(): int
    {
        $modelClass = $this->argument('model');
        $id = $this->argument('id');
        $type = $this->option('type');
        $tenantId = $this->option('tenant');

        // Validate model class
        if (! class_exists($modelClass)) {
            $this->error("Model class {$modelClass} does not exist.");

            return self::FAILURE;
        }

        if (! is_subclass_of($modelClass, Model::class)) {
            $this->error("Class {$modelClass} is not an Eloquent model.");

            return self::FAILURE;
        }

        // Find the notifiable
        $notifiable = $modelClass::find($id);

        if (! $notifiable) {
            $this->error("Notifiable with ID {$id} not found.");

            return self::FAILURE;
        }

        $this->info("Sending test notification to {$modelClass}#{$id}");

        $title = 'Test Notification';
        $message = 'This is a test notification sent from the command line.';
        $actionUrl = null;
        $actionText = null;

        match ($type) {
            'info' => NotificationService::notifyInfoOne($notifiable, $title, $message, $actionUrl, $actionText, $tenantId),
            'success' => NotificationService::notifySuccessOne($notifiable, $title, $message, $actionUrl, $actionText, $tenantId),
            'warning' => NotificationService::notifyWarningOne($notifiable, $title, $message, $actionUrl, $actionText, $tenantId),
            'danger' => NotificationService::notifyDangerOne($notifiable, $title, $message, $actionUrl, $actionText, $tenantId),
            default => NotificationService::notifyInfoOne($notifiable, $title, $message, $actionUrl, $actionText, $tenantId),
        };

        $this->info("Test notification of type '{$type}' sent successfully!");

        return self::SUCCESS;
    }
}

