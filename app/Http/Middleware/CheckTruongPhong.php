<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckTruongPhong
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'truong_phong') {
            return $next($request);
        }
        return redirect('/dang-nhap')->with('error', 'Bạn không có quyền truy cập vào khu vực này');
    }
}