<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\Paginator;
use App\Models\UngVien;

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
        // Sử dụng template Bootstrap 5 cho phân trang mặc định
        Paginator::useBootstrapFive();

        // Share the authenticated user and applicant count with all views
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $view->with('user', Auth::user());
            }

            $ungVienDangXuLyCount = UngVien::where('trang_thai', 'dang_xu_ly')->count();
            $view->with('ungVienDangXuLyCount', $ungVienDangXuLyCount);
        });
    }
}