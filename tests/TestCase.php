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
        // Setup default database to use sqlite :memory:
        $app['config']->set('database.default', 'testbench');
        $app['config']->set('database.connections.testbench', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);

        // Setup broadcasting
        $app['config']->set('broadcasting.default', 'null');

        // Setup notifications config
        $app['config']->set('laravel-notifications.broadcasting_enabled', false);
        $app['config']->set('laravel-notifications.channels', ['database']);
    }

    protected function defineDatabaseMigrations(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }
}

