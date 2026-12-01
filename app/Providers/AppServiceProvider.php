<?php

namespace App\Providers;

use App\Auth\AdminUserProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Auth::provider('archivo', fn ($app, array $config) => new AdminUserProvider());
    }
}
