<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if ($this->app->environment('production')) {
        \URL::forceScheme('https');
        }

        // Ensure maatwebsite/excel uses a writable temp path on serverless (e.g., Vercel)
        $tmp = sys_get_temp_dir();
        config(['excel.temporary_files.local_path' => env('EXCEL_TEMP_PATH', $tmp)]);
    }
}
