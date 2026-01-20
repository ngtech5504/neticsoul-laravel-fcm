<?php

namespace NeticSoul\LaravelFcm\Providers;

use Illuminate\Support\ServiceProvider;
use NeticSoul\LaravelFcm\Contracts\FcmRepositoryInterface;
use NeticSoul\LaravelFcm\Repositories\FcmRepository;

class FcmServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/fcm.php',
            'fcm'
        );

        $this->app->bind(
            FcmRepositoryInterface::class,
            FcmRepository::class
        );
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../../config/fcm.php' => config_path('fcm.php'),
        ], 'fcm-config');
    }
}
