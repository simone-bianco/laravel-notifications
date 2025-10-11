<?php

namespace SimoneBianco\LaravelNotifications;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Spatie\LaravelPackageTools\Commands\InstallCommand;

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
            ])
            ->hasInstallCommand(function(InstallCommand $command) {
                $command
                    ->publishConfigFile()
                    ->askToStarRepoOnGitHub('simone-bianco/laravel-notifications');
            });
    }

    /**
     * Register package services.
     *
     * @return void
     */
    public function packageRegistered(): void
    {
    }
}
