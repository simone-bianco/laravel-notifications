<?php

namespace SimoneBianco\LaravelNotifications\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use SimoneBianco\LaravelNotifications\LaravelNotificationsServiceProvider;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            LaravelNotificationsServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        // Setup default configuration
        $app['config']->set('laravel-notifications.notifications_path', 'tests/fixtures/notifications');
        $app['config']->set('laravel-notifications.cache_enabled', true);
        $app['config']->set('laravel-notifications.cache_ttl', 3600);
    }
}

