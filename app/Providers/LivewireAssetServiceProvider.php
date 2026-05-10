<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Livewire\Mechanisms\FrontendAssets\FrontendAssets;

class LivewireAssetServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Solusi untuk Nginx Proxy Manager (NPM) yang memblokir parameter ?id= (2 huruf)
        // Kita ubah menjadi ?version= (7 huruf) agar lolos dari filter keamanan NPM.
        app(FrontendAssets::class)->setAssetUrl(
            url('/vendor/livewire/livewire.js?version=' . md5('livewire-v3-fix'))
        );
    }
}
