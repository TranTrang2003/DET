<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phong_ban_id',
        'is_phong_ban',
        'is_active',
        'chuc_vu_id',
        'nhan_vien_id',
        'trang_thai',
        'vai_tro',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'trang_thai' => 'string',
        'is_active' => 'boolean',
        'is_phong_ban' => 'boolean',
    ];

    /**
     * Quan hệ với nhân viên
     */
    public function nhanVien()
    {
        return $this->belongsTo(NhanVien::class, 'nhan_vien_id', 'id');
    }

    // Quan hệ với phòng ban
    public function phongBan() {
        return $this->belongsTo(PhongBan::class, 'phong_ban_id');
    }
    
    /**
     * Quan hệ với chức vụ
     */
    public function chucVu()
    {
        return $this->belongsTo(ChucVu::class, 'chuc_vu_id');
    }
    
    public function laTruongPhong()
    {
        return $this->chucVu && $this->chucVu->ten_chuc_vu === 'Trưởng phòng';
    }

    /**
     * Tạo email tự động từ mã nhân viên
     */
    public static function taoEmailTuMaNhanVien($maNhanVien)
    {
        $soNhanVien = str_replace('NV', '', $maNhanVien);
        return 'nhanvien' . str_pad($soNhanVien, 4, '0', STR_PAD_LEFT) . '@gmail.com';
    }

    /**
     * Kiểm tra người dùng có vai trò cụ thể không
     * Sử dụng hasRole() từ Spatie Permission
     */
    public function coVaiTro($tenVaiTro)
    {
        return $this->hasRole($tenVaiTro);
    }

    /**
     * Lấy danh sách vai trò của người dùng
     */
    public function layVaiTro()
    {
        return $this->getRoleNames()->toArray();
    }
    // Add this to your User model
    public function scopePhongBan($query)
    {
        return $query->where('is_phong_ban', true);
    }

    public function scopeNhanVien($query)
    {
        return $query->where('is_phong_ban', false);
    }
    public function isPhongBan()
    {
        return $this->is_phong_ban === true;
    }
    
    public function chamCongs()
    {
        return $this->hasManyThrough(
            ChamCong::class,
            NhanVien::class,
            'id', // Khóa ngoại của bảng users
            'nhan_vien_id', // Khóa ngoại của bảng cham_congs
            'nhan_vien_id', // Khóa cục bộ của bảng users
            'id' // Khóa cục bộ của bảng nhan_viens
        );
    }

}