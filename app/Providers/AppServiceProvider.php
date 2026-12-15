<?php

namespace App\Providers;

use App\Models\Balita;
use App\Models\Informasi;
use App\Models\Mpasi;
use App\Models\Pengukuran;
use App\Models\User;
use App\Observers\AdminActivityObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Balita::observe(AdminActivityObserver::class);
        Mpasi::observe(AdminActivityObserver::class);
        Informasi::observe(AdminActivityObserver::class);
        Pengukuran::observe(AdminActivityObserver::class);
        User::observe(AdminActivityObserver::class);
    }
}