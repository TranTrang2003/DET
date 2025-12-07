<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PhongBan;
use App\Models\ChucVu;
use App\Models\NguoiDung;
use App\Models\HopDong;
use App\Models\Luong;
use App\Models\ChamCong;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
class NhanVien extends Model
{
    use HasFactory;

    protected $table = 'nhan_viens';
    protected $primaryKey = 'id';
    protected $fillable = [
        'anh_dai_dien',
        'ma_nhan_vien',
        'ho_ten',
        'ngay_sinh',
        'gioi_tinh',
        'sdt',
        'email',
        'cccd',
        'dia_chi',
//        'vi_tri_ung_tuyen',
        'phong_ban_id',
        'ngay_bat_dau',
        'ngay_nghi_viec',
        'kinh_nghiem',
        'cv_path',
        'ghi_chu',
        'trang_thai',
        'user_id',
        'chuc_vu_id'
    ];

    protected $dates = ['ngay_sinh', 'ngay_bat_dau', 'ngay_nghi_viec'];
    protected $casts = [
        'trang_thai' => 'string',
    ];
    const TRANG_THAI_DANG_LAM_VIEC = 'dang_lam_viec';
    const TRANG_THAI_DA_NGHI_VIEC = 'da_nghi_viec';

    public static $trangThaiOptions = [
        self::TRANG_THAI_DANG_LAM_VIEC => 'Đang làm việc',
        self::TRANG_THAI_DA_NGHI_VIEC => 'Đã nghỉ việc'
    ];
        // Thêm giá trị mặc định
    protected $attributes = [
        'trang_thai' => 'dang_lam_viec'
    ];

    public function phongBan()
    {
        return $this->belongsTo(PhongBan::class, 'phong_ban_id');
    }
    // Quan hệ với người dùng
    // public function user()
    // {
    //     return $this->hasOne(User::class, 'nhan_vien_id');
    // }

    public function user()
    {
        return $this->hasOne(User::class, 'nhan_vien_id', 'id');
    }

    public function chucVu()
    {
        return $this->belongsTo(ChucVu::class, 'chuc_vu_id');
    }
    public function chamCongs()
    {
        return $this->hasMany(ChamCong::class, 'nhan_vien_id', 'id');
    }
    // Quan hệ với hợp đồng
    public function hopDongs()
    {
        return $this->hasMany(HopDong::class, 'nhan_vien_id', 'id');
    }

    // Scope cho trạng thái đang làm việc
    public function nhanVien()
    {
        return $this->belongsTo(NhanVien::class, 'ma_nhan_vien', 'ma_nhan_vien');
    }
    
    public function scopeDangLamViec($query)
    {
        return $query->where('trang_thai', 'dang_lam_viec');
    }

    // Scope cho trạng thái đã nghỉ việc
    public function scopeDaNghiViec($query)
    {
        return $query->where('trang_thai', 'da_nghi_viec');
    }

    // Tạo mã nhân viên tự động //phương thức tĩnh từ chính model NhanVien/giảm dần
    ///ấy bản ghi đầu tiên//có nhân viên thì ?, = 0
    //Cắt bỏ 2 ký tự đầu tiên ('NV') của mã nhân viên


    public static function taoMaNhanVien()
    {
        $lastNhanVien = self::orderBy('id', 'desc')->first();
        $lastMa = $lastNhanVien ? intval(substr($lastNhanVien->ma_nhan_vien, 2)) : 0;
        $nextId = $lastMa + 1;
        return 'NV' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
    }


    // Lấy tên trạng thái
    public function getTenTrangThaiAttribute()
    {
        switch ($this->trang_thai) {
            case 'dang_lam_viec':
                return 'Đang làm việc';
            case 'da_nghi_viec':
                return 'Đã nghỉ việc';
            default:
                return 'Không xác định';
        }
    }
    public static function kiemTraViTri($phongBanId, $chucVuId, $truNhanVienId = null)
    {
        $chucVu = \App\Models\ChucVu::find($chucVuId);
        if (!$chucVu) return true;
        
        // Chỉ kiểm tra với trưởng phòng và phó phòng
        if (!in_array($chucVu->ten_chuc_vu, ['Trưởng phòng', 'Phó phòng'])) {
            return true;
        }
        
        $query = self::where('phong_ban_id', $phongBanId)
            ->where('chuc_vu_id', $chucVuId)
            ->where('trang_thai', 'dang_lam_viec');
            
        if ($truNhanVienId) {
            $query->where('id', '!=', $truNhanVienId);
        }
        
        return $query->count() === 0;
    }

    public function hopDongHienTai()
    {
        return $this->hasOne(HopDong::class, 'nhan_vien_id')
            ->where('ngay_bat_dau', '<=', now())
            ->where(function($query) {
                $query->whereNull('ngay_ket_thuc')
                    ->orWhere('ngay_ket_thuc', '>=', now());
            })
            ->orderBy('ngay_bat_dau', 'desc');
    }

    public function hopDong()
    {
        return $this->hasOne(HopDong::class, 'nhan_vien_id')
            ->where('trang_thai', 'dang_hieu_luc')
            ->where(function($query) {
                $query->whereNull('ngay_ket_thuc')
                    ->orWhereDate('ngay_ket_thuc', '>=', now());
            })
            ->latest('ngay_bat_dau');
    }

    // Thêm attribute vào JSON response
    protected $appends = ['ten_trang_thai'];
}


