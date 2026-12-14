<?php

namespace App\Providers;

use App\Services\LandingPageData;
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
        View::composer(
            ['landing', 'admin.dashboard'],
            static function ($view) use ($landingPageData): void {
                $view->with($landingPageData->sharedComponents());
            },
        );
    }
}
