<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Service;
use App\Models\Phone;
use App\Models\Email;
use App\Models\Location;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        // Paginator::defaultView('vendor.pagination.bootstrap-5');
        View::composer('components.header', function ($view) {
            $view->with([
                'services'=>Service::all(),
                'phoneNumber' => Phone::first(),
                'emailAddress' => Email::first(),
                'locationAddress' => Location::first(),
            ]);
        });

        View::composer('components.footer', function ($view) {
            $view->with([
                'phoneNumber' => Phone::first(),
                'emailAddress' => Email::first(),
                'locationAddress' => Location::first(),
            ]);
        });
    }
}
