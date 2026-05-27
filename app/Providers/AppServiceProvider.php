<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Page;
use App\Models\Setting;
use App\Observers\BookingObserver;
use App\Observers\PageObserver;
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
        Booking::observe(BookingObserver::class);
        Page::observe(PageObserver::class);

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
