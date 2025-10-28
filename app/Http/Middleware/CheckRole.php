<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Traits\HasRoles;


class CheckRole
{
    use HasRoles;
public function handle(Request $request, Closure $next, ...$roles)
{
    if (!Auth::check()) {
        return redirect()->route('dang_nhap');
    }

    $user = Auth::user();
    
    // Log thông tin để debug
    Log::info('Kiểm tra quyền truy cập', [
        'user_id' => $user->id,
        'user_role' => $user->role,
        'required_roles' => $roles
    ]);

    // Nếu không yêu cầu role cụ thể, cho phép truy cập
    if (empty($roles)) {
        return $next($request);
    }

    // Kiểm tra role đơn giản
    if (in_array($user->role, $roles)) {
        return $next($request);
    }

    return redirect()->route('trang-chu')
        ->with('error', 'Bạn không có quyền truy cập chức năng này');
}
}