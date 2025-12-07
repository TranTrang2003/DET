<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\NhanVien;
use App\Models\PhongBan;
use App\Models\HopDong;
use App\Models\Luong;


class ChamCong extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'nhan_vien_id',
        'ma_nhan_vien',
        'ho_ten',
        'phong_ban_id',
        'thang',
        'so_ngay_cong',
        'so_gio_tang_ca',
        'hop_dong_id',
        'muc_luong',
        'ghi_chu',
        'file_path',
        'file_type',
        'trang_thai',
        'nguoi_gui_id',
        'nguoi_duyet_id',
        'ly_do',
        'thoi_gian_gui',
        'thoi_gian_duyet'
    ];

    protected $dates = [
        'thang',
        'created_at',
        'updated_at',
        'thoi_gian_gui',
        'thoi_gian_duyet'
    ];

    /**
     * Get the nhanVien that owns the ChamCong
     */
    public function nhanVien(): BelongsTo
    {
        return $this->belongsTo(NhanVien::class, 'nhan_vien_id');
    }

    public function phongBan(): BelongsTo
    {
        return $this->belongsTo(PhongBan::class, 'phong_ban_id');
    }

    /**
     * Scope a query to only include records for a specific month and year
     */
    public function scopeThangNam($query, $thang, $nam = null)
    {
        if (is_null($nam)) {
            $date = \Carbon\Carbon::parse($thang);
            $thang = $date->month;
            $nam = $date->year;
        }
        
        return $query->whereYear('thang', $nam)
                    ->whereMonth('thang', $thang);
    }

    /**
     * Get the formatted thang attribute
     */
     public function getThangFormattedAttribute()
    {
        return $this->thang ? $this->thang->format('m/Y') : null;
    }
    public function nguoiGui()
    {
        return $this->belongsTo(User::class, 'nguoi_gui_id');
    }
    
//     public function tinhLuong()
// {
//     // Sử dụng mức lương đã lưu trong bảng chấm công nếu có
//     $luongCoBan = $this->muc_luong;
    
//     // Nếu không có mức lương trong bảng chấm công, thử lấy từ hợp đồng
//     if (!$luongCoBan) {
//         if (!$this->relationLoaded('hopDong')) {
//             $this->load('hopDong');
//         }
        
//         if (!$this->hopDong) {
//             throw new \Exception("Không tìm thấy hợp đồng cho chấm công #{$this->id}");
//         }
        
//         $luongCoBan = $this->hopDong->muc_luong;
//     }

//     // Kiểm tra dữ liệu đầu vào
//     if (!is_numeric($luongCoBan) || $luongCoBan <= 0) {
//         throw new \Exception("Mức lương cơ bản không hợp lệ");
//     }

//     if (!is_numeric($this->so_ngay_cong) || $this->so_ngay_cong <= 0 || $this->so_ngay_cong > 26) {
//         throw new \Exception("Số ngày công phải lớn hơn 0 và nhỏ hơn hoặc bằng 26");
//     }

//     $soNgayCong = (float) $this->so_ngay_cong;
//     $soGioTangCa = max(0, (float) $this->so_gio_tang_ca); // Đảm bảo số giờ không âm

//     // Tính lương cơ bản theo ngày (26 ngày công/tháng)
//     $luongTheoNgay = ($luongCoBan / 26) * $soNgayCong;
    
//     // Tính lương giờ (lương 1 giờ làm việc bình thường)
//     $luongGio = $luongCoBan / (26 * 8);
    
//     // Tính lương tăng ca (hệ số 1.5)
//     $luongTangCa = $soGioTangCa * ($luongGio * 1.5);
    
//     // Tổng thực lãnh
//     $thucLanh = $luongTheoNgay + $luongTangCa;

//     // Làm tròn đến hàng đơn vị VNĐ
//     return [
//         'luong_theo_ngay' => round($luongTheoNgay),
//         'luong_tang_ca' => round($luongTangCa),
//         'thuc_lanh' => round($thucLanh)
//     ];
// }



    public function nguoiDuyet()
    {
        return $this->belongsTo(User::class, 'nguoi_duyet_id');
    }

    public function lichSu()
    {
        return $this->hasMany(ChamCongLichSu::class);
    }
    public function getFileUrlAttribute()
    {
        return $this->file_path ? asset('storage/' . $this->file_path) : null;
    }

    public function hopDong()
    {
        return $this->belongsTo(HopDong::class, 'hop_dong_id');
    }
    public function luong(): HasOne
    {
        return $this->hasOne(Luong::class, 'cham_cong_id');
    }
}