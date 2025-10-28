<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckChamCongPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next, $action)
    {
        $chamCong = $request->route('chamCong');
        $user = $request->user();

        switch ($action) {
            case 'update':
                if ($chamCong->trang_thai !== 'draft' && $chamCong->trang_thai !== 'yeu_cau_sua') {
                    return response()->json(['message' => 'Không được phép chỉnh sửa bản chấm công này'], 403);
                }
                break;
                
            case 'submit':
                if ($chamCong->trang_thai !== 'draft') {
                    return response()->json(['message' => 'Chỉ được gửi duyệt khi ở trạng thái nháp'], 403);
                }
                break;
                
            case 'approve':
                if ($chamCong->trang_thai !== 'cho_duyet') {
                    return response()->json(['message' => 'Chỉ được duyệt khi ở trạng thái chờ duyệt'], 403);
                }
                break;
        }

        return $next($request);
    }
}
