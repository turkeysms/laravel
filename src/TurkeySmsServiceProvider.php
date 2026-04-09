<?php

namespace TurkeySms\Laravel;

use Illuminate\Support\ServiceProvider;

class TurkeySmsServiceProvider extends ServiceProvider
{
    /**
     * Register bindings in the container.
     */
    public function register()
    {
        // Bind the TurkeySms class as a singleton
        $this->app->singleton('turkeysms', function ($app) {
            return new TurkeySms(config('turkeysms.api_key'));
        });

        // Merge default configuration
        $this->mergeConfigFrom(__DIR__.'/../config/turkeysms.php', 'turkeysms');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        // Allow publishing the config file
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/turkeysms.php' => config_path('turkeysms.php'),
            ], 'config');
        }
    }
}
