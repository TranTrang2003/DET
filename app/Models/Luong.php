<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Luong extends Model
{
    use HasFactory;
    protected $fillable = [
        'nhan_vien_id',
        'cham_cong_id',
        'luong_co_ban',
        'so_ngay_cong',
        'so_gio_tang_ca',
        'tien_thuong',
        'tien_tang_ca',
        'tam_ung',
        'thuc_linh',
        'ngan_hang',
        'so_tai_khoan',
        'thang',
        'trang_thai',
        'ghi_chu'
    ];
    public function nhanVien(): BelongsTo
    {
        return $this->belongsTo(NhanVien::class, 'nhan_vien_id');
    }
    public function chamCong(): BelongsTo
    {
        return $this->belongsTo(ChamCong::class, 'cham_cong_id');
    }
}
