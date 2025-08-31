<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;  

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
        // Passport::enablePasswordGrant(); 
        Passport::tokensExpireIn(now()->addMinutes(60));          // short access token life
        Passport::refreshTokensExpireIn(now()->addDays(30));     // refresh token life
        Passport::personalAccessTokensExpireIn(now()->addMonths(6));
    }
}
