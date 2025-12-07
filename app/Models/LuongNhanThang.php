<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LuongNhanThang extends Model
{
    protected $fillable = ['nhan_vien_id','thang','da_nhan','received_at','received_by'];

    public function nhanVien(): BelongsTo {
        return $this->belongsTo(NhanVien::class, 'nhan_vien_id');
    }

    public function nguoiNhan(): BelongsTo {
        return $this->belongsTo(User::class, 'received_by');
    }
}