<?php

namespace SimoneBianco\LaravelNotifications;

use SimoneBianco\LaravelNotifications\Console\Commands\SendTestNotification;
use SimoneBianco\LaravelNotifications\Services\NotificationService;
use Spatie\LaravelPackageTools\Commands\InstallCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class LaravelNotificationsServiceProvider extends PackageServiceProvider
{
    /**
     * Configure the package.
     *
     * @param Package $package
     * @return void
     */
    public function configurePackage(Package $package): void
    {
        $package
            ->name('laravel-notifications')
            ->hasConfigFile('laravel-notifications')
            ->hasCommands([
                SendTestNotification::class,
            ])
            ->hasInstallCommand(function (InstallCommand $command) {
                $command
                    ->publishConfigFile()
                    ->askToStarRepoOnGitHub('simone-bianco/laravel-notifications');
            });
    }

    public function boot(): void
    {
        parent::boot();

        // Publish migrations (but don't load them automatically)
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../database/migrations' => database_path('migrations'),
            ], 'laravel-notifications-migrations');
        }
    }

    /**
     * Register package services.
     *
     * @return void
     */
    public function packageRegistered(): void
    {
        // Register the notification service
        $this->app->singleton(NotificationService::class, function ($app) {
            return new NotificationService;
        });
    }
}
