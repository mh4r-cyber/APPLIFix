<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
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
        if (! $this->app->environment('local') || request()->isSecure()) {
            URL::forceScheme('https');
        }

        // The Blade layouts read $authUser (customer) and $adminUser (admin).
        // Both are simply the signed-in user.
        View::composer('*', function ($view) {
            $user = Auth::user();
            $view->with('authUser', $user)->with('adminUser', $user);
        });
    }
}