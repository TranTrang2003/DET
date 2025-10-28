<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;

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
    //     config([
    //     'broadcasting.default' => 'pusher',
    //     'broadcasting.connections.pusher.key' => '0b54b4db6210829f1a42',
    //     'broadcasting.connections.pusher.secret' => '4dc8f4a313b66219a9e5',
    //     'broadcasting.connections.pusher.app_id' => '1751438',
    //     'broadcasting.connections.pusher.options.cluster' => 'ap1',
    //     'broadcasting.connections.pusher.options.useTLS' => true,

    // ]);
        // Share the authenticated user with all views
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $view->with('user', Auth::user());
            }
        });
    }
}
