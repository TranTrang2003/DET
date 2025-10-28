<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UngVien extends Model
{
    use HasFactory;

    protected $table = 'ung_viens';
    protected $primaryKey = 'id';

    protected $fillable = [
        'ho_ten',
        'ngay_sinh',
        'gioi_tinh',
        'sdt',
        'email',
        'dia_chi',
        'cccd',
        'kinh_nghiem',
        'vi_tri_ung_tuyen',
        'trang_thai',
        'ghi_chu',
        'cv_path',
        'phong_ban_id',
        'ngay_ung_tuyen',
        'ngay_phong_van',
    ];

    protected $casts = [
        'ngay_sinh' => 'date',
        'ngay_ung_tuyen' => 'date',
        'ngay_phong_van' => 'datetime',
    ];

    // ===== Quan hệ =====
    public function phongBan()
    {
        return $this->belongsTo(PhongBan::class, 'phong_ban_id');
    }

    // ===== Scopes =====
    public function scopeDangXuLy($query)
    {
        return $query->where('trang_thai', 'dang_xu_ly');
    }

    public function scopeHenPhongVan($query)
    {
        return $query->where('trang_thai', 'hen_phong_van');
    }

    public function scopeDaPhongVan($query)
    {
        return $query->where('trang_thai', 'da_phong_van');
    }

    public function scopeTrungTuyen($query)
    {
        return $query->where('trang_thai', 'trung_tuyen');
    }

    public function scopeLoai($query)
    {
        return $query->where('trang_thai', 'loai');
    }
    // Trong app/Models/UngVien.php
    public function scopeCoTheChuyenThanhNhanVien($query)
    {
        return $query->where('trang_thai', 'trung_tuyen');
    }

    // ===== Accessors =====
    public function getTenTrangThaiAttribute(): string
    {
        return match ($this->trang_thai) {
            'dang_xu_ly' => 'Đang xử lý',
            'hen_phong_van' => 'Đã hẹn phỏng vấn',
            'da_phong_van' => 'Đã phỏng vấn',
            'trung_tuyen' => 'Trúng tuyển',
            'loai' => 'Loại',
            default => 'Không xác định',
        };
    }

    public function getTenGioiTinhAttribute(): string
    {
        return match ($this->gioi_tinh) {
            'nam' => 'Nam',
            'nu' => 'Nữ',
            default => 'Khác',
        };
    }

    protected $appends = ['ten_trang_thai', 'ten_gioi_tinh'];
}
