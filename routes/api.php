<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\NhanVien;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/kiem-tra-vi-tri', function (Request $request) {
    $valid = NhanVien::kiemTraViTri(
        $request->phong_ban_id,
        $request->chuc_vu_id,
        $request->tru_nhan_vien_id
    );
    
    $chucVu = \App\Models\ChucVu::find($request->chuc_vu_id);
    $message = $valid ? '' : "Phòng ban này đã có {$chucVu->ten_chuc_vu}.";
    
    return response()->json([
        'valid' => $valid,
        'message' => $message
    ]);
})->middleware('auth:api');