<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $view->with('settings', new class {
                public function get(string $key, mixed $default = null): mixed
                {
                    return Setting::get($key, $default);
                }
            });
        });
    }
}
