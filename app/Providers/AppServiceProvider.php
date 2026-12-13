<?php

namespace App\Providers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Otomatis buat tabel + isi data awal di server online (hanya saat diakses via web)
        if (! $this->app->runningInConsole()) {
            try {
                if (! Schema::hasTable('hewans')) {
                    Artisan::call('migrate', ['--force' => true, '--seed' => true]);
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }
    }
}