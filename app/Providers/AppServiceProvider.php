<?php

namespace App\Providers;

use App\Services\LandingPageData;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(LandingPageData $landingPageData): void
    {
        RateLimiter::for('contact', static function (Request $request): array {
            return [
                Limit::perMinute(5)->by($request->ip()),
                Limit::perHour(20)->by($request->ip()),
            ];
        });

        View::composer(
            ['landing', 'admin.dashboard'],
            static function ($view) use ($landingPageData): void {
                $view->with($landingPageData->sharedComponents());
            },
        );
    }
}
