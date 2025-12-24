<?php 

// src/MyPackageServiceProvider.php
namespace Adiarhmn\Adiui;

use Illuminate\Support\ServiceProvider;

class AdiuiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // binding service
    }

    public function boot(): void
    {
        // publish config
        $this->publishes([
            __DIR__.'/../config/adiui.php' => config_path('adiui.php'),
        ], 'adiui-config');
    }
}
