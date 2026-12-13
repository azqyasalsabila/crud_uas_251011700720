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
        // Otomatis migrasi di server online (hanya saat diakses via web)
        if (! $this->app->runningInConsole()) {
            try {
                if (! Schema::hasTable('hewans')) {
                    Artisan::call('migrate', ['--force' => true, '--seed' => true]);
                } elseif (in_array(strtolower((string) Schema::getColumnType('hewans', 'gambar')), ['varchar', 'char'])) {
                    Artisan::call('migrate', ['--force' => true]);
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }
    }
}
