<?php

namespace App\Rules;
use App\Models\NhanVien;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class KiemTraViTri implements ValidationRule
{
    protected $phongBanId;
        protected $truNhanVienId;

        public function __construct($phongBanId, $truNhanVienId = null)
        {
            $this->phongBanId = $phongBanId;
            $this->truNhanVienId = $truNhanVienId;
        }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!NhanVien::kiemTraViTri($this->phongBanId, $value, $this->truNhanVienId)) {
            $chucVu = \App\Models\ChucVu::find($value);
            $fail("Phòng ban này đã có {$chucVu->ten_chuc_vu}.");
        }
    }
}
