<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class PhongBan extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'phong_bans';

    protected $fillable = [
        'ma_phong',
        'ten_phong',
        'email_du_kien'
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = ['email_du_kien_attribute'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($phongBan) {
            if (empty($phongBan->ma_phong)) {
                $phongBan->ma_phong = 'PB' . str_pad(static::withTrashed()->count() + 1, 3, '0', STR_PAD_LEFT);
            }
        });
    }


    // Quan hệ với bảng ung_viens
    public function ungViens()
    {
        return $this->hasMany(UngVien::class);
    }
    // Thêm quan hệ với user đại diện phòng ban
    public function user()
    {
        return $this->hasOne(User::class, 'phong_ban_id')->where('is_phong_ban', true);
    }
    // Quan hệ với bảng nhan_viens
    public function nhanViens()
    {
        return $this->hasMany(NhanVien::class, 'phong_ban_id');
    }

    // Scope để lấy các phòng ban chưa có tài khoản
    public function scopeChuaCoTaiKhoan($query)
    {
        return $query->whereDoesntHave('user');
    }

    /**
     * Get the email_du_kien attribute.
     *
     * @return string
     */
    public function getEmailDuKienAttribute($value)
    {
        return $value ?? $this->getEmailDuKienAttributeValue();
    }

    /**
     * Get the generated email_du_kien value.
     *
     * @return string
     */
    public function getEmailDuKienAttributeValue()
    {
        return 'phongban_' . strtolower(Str::slug($this->ten_phong)) . '@gmail.com';
    }
}