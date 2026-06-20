<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Services\NotificationServiceInterface::class,
            function ($app) {
                if (env('NOTIFICATION_DRIVER') === 'kafka') {
                    return new \App\Services\KafkaNotificationService();
                }
                return new \App\Services\DbNotificationService();
            }
        );

        $this->app->bind(
            \App\Services\Memory\MemoryIndexInterface::class,
            \App\Services\Memory\DatabaseMemoryIndex::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
