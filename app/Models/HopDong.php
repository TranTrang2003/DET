<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\NhanVien;
use App\Models\ChamCong;
use App\Models\User;


class HopDong extends Model
{
    use HasFactory;

    // Các trường fillable
    protected $fillable = [
        'nhan_vien_id',
        'so_hop_dong',
        'loai_hop_dong',
        'ngay_bat_dau',
        'ngay_ket_thuc',
        'muc_luong',
        'trang_thai',
        'mo_ta',
        'ghi_chu'
    ];

    // Định dạng ngày tháng
    protected $dates = [
        'ngay_bat_dau',
        'ngay_ket_thuc',
        'created_at',
        'updated_at'
    ];

    // Các hằng số trạng thái
    const DANG_HIEU_LUC = 'dang_hieu_luc';
    const SAP_HET_HAN = 'sap_het_han';
    const HET_HAN = 'het_han';

    // Các hằng số loại hợp đồng
    const THU_VIEC = 'thu_viec';
    const SAU_THANG = '6_thang';
    const MOT_NAM = '1_nam';
    const HAI_NAM = '2_nam';
    const BA_NAM = '3_nam';
    const NAM_NAM = '5_nam';

    // Mảng chứa tên hiển thị của các trạng thái
    public static $trangThaiText = [
        self::DANG_HIEU_LUC => 'Đang hiệu lực',
        self::SAP_HET_HAN => 'Sắp hết hạn',
        self::HET_HAN => 'Đã hết hạn'
    ];

    // Mảng chứa mức lương cơ bản theo loại hợp đồng
    public static $mucLuongTheoLoai = [
        self::THU_VIEC => 5000000,
        self::SAU_THANG => 7000000,
        self::MOT_NAM => 8000000,
        self::HAI_NAM => 9000000,
        self::BA_NAM => 10000000,
        self::NAM_NAM => 12000000,
    ];

    // Mảng chứa tên hiển thị của các loại hợp đồng
    public static $loaiHopDongText = [
        self::THU_VIEC => 'Thử việc (3 tháng)',
        self::SAU_THANG => '6 tháng',
        self::MOT_NAM => '1 năm',
        self::HAI_NAM => '2 năm',
        self::BA_NAM => '3 năm',
        self::NAM_NAM => '5 năm'
    ];

    // Quan hệ với bảng nhân viên
    public function nhanVien()
    {
        return $this->belongsTo(NhanVien::class);
    }

    // Accessor để lấy tên trạng thái
    public function getTenTrangThaiAttribute()
    {
        return self::$trangThaiText[$this->trang_thai] ?? 'Không xác định';
    }

    // Accessor để lấy tên loại hợp đồng
    public function getTenLoaiHopDongAttribute()
    {
        return self::$loaiHopDongText[$this->loai_hop_dong] ?? 'Không xác định';
    }

    // Phương thức tính lương dựa trên loại hợp đồng
    public static function tinhMucLuong($loaiHopDong)
    {
        return self::$mucLuongTheoLoai[$loaiHopDong] ?? 0;
    }

    public function capNhatTrangThai()
    {
        $now = now();
        $ngayKetThuc = Carbon::parse($this->ngay_ket_thuc);
        $ngayBatDau = Carbon::parse($this->ngay_bat_dau);

        if ($ngayKetThuc->isPast()) {
            $this->trang_thai = self::HET_HAN;
        } 
        elseif ($ngayKetThuc->diffInDays($now) <= 30) {
            $this->trang_thai = self::SAP_HET_HAN;
        } 
        // Các trường hợp còn lại là đang hiệu lực
        else {
            $this->trang_thai = self::DANG_HIEU_LUC;
        }

        if ($this->isDirty('trang_thai')) {
            $this->save();
        }
    }

    // Tự động tạo số hợp đồng
    public static function taoSoHopDong()
    {
        $now = now();
        $count = self::whereYear('created_at', $now->year)
                    ->whereMonth('created_at', $now->month)
                    ->count() + 1;
        
        return 'HD-' . $now->format('Ym') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    // Boot method để tự động cập nhật trạng thái khi truy vấn
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->so_hop_dong)) {
                $model->so_hop_dong = self::taoSoHopDong();
            }
            
            if (empty($model->muc_luong) && !empty($model->loai_hop_dong)) {
                $model->muc_luong = self::tinhMucLuong($model->loai_hop_dong);
            }

            // Tự động tính ngày kết thúc nếu chưa có
            if (empty($model->ngay_ket_thuc) && !empty($model->ngay_bat_dau) && !empty($model->loai_hop_dong)) {
                $ngayBatDau = Carbon::parse($model->ngay_bat_dau);
                switch ($model->loai_hop_dong) {
                    case self::THU_VIEC:
                        $model->ngay_ket_thuc = $ngayBatDau->copy()->addMonths(3);
                        break;
                    case self::SAU_THANG:
                        $model->ngay_ket_thuc = $ngayBatDau->copy()->addMonths(6);
                        break;
                    case self::MOT_NAM:
                        $model->ngay_ket_thuc = $ngayBatDau->copy()->addYear();
                        break;
                    case self::HAI_NAM:
                        $model->ngay_ket_thuc = $ngayBatDau->copy()->addYears(2);
                        break;
                    case self::BA_NAM:
                        $model->ngay_ket_thuc = $ngayBatDau->copy()->addYears(3);
                        break;
                    case self::NAM_NAM:
                        $model->ngay_ket_thuc = $ngayBatDau->copy()->addYears(5);
                        break;
                }
            }
        });

        static::retrieved(function ($model) {
            if ($model->trang_thai !== self::HET_HAN) {
                $model->capNhatTrangThai();
            }
        });
    }
    public function hopDongs()
    {
        return $this->hasMany(HopDong::class);
    }

    public function hopDongHienTai()
    {
        return $this->where('nhan_vien_id', $this->nhan_vien_id)
            ->where('ngay_bat_dau', '<=', now())
            ->where(function($query) {
                $query->whereNull('ngay_ket_thuc')
                    ->orWhere('ngay_ket_thuc', '>=', now());
            })
            ->orderBy('ngay_bat_dau', 'desc')
            ->first();
    }

    public function chamCong()
    {
        return $this->belongsTo(ChamCong::class);
    }
}