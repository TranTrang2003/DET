@extends('layouts.admin')

@section('title', 'Chỉnh sửa Ứng viên')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">
            <a href="{{ route('admin.ung-vien.index') }}" class="text-decoration-none text-dark">
                <i class="fas fa-arrow-left me-2"></i>
            </a>
            Chỉnh sửa Ứng viên
        </h4>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.ung-vien.update', $ungVien->id) }}" method="POST" enctype="multipart/form-data" id="ungVienForm">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <!-- Cột trái -->
                    <div class="col-md-6">
                        <h5 class="mb-3 text-primary">Thông tin cá nhân</h5>
                        
                        <div class="mb-3">
                            <label class="form-label">Họ và Tên <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="ho_ten" value="{{ old('ho_ten', $ungVien->ho_ten) }}" required>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">CCCD <span class="text-danger">*</span></label>
                                <input type="text" name="cccd" class="form-control" 
                                    value="{{ old('cccd', $ungVien->cccd) }}" oninput="this.value=this.value.replace(/\D/g,'')" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Ngày sinh <span class="text-danger">*</span></label>
                                <input type="date" name="ngay_sinh" class="form-control"
                                    value="{{ old('ngay_sinh', $ungVien->ngay_sinh ? \Carbon\Carbon::parse($ungVien->ngay_sinh)->format('Y-m-d') : '') }}" required>
                            </div>
                        </div>

                        <div class="row g-3 mt-0">
                            <div class="col-md-6">
                                <label class="form-label">Giới tính <span class="text-danger">*</span></label>
                                <select name="gioi_tinh" class="form-select" required>
                                    <option value="">-- Chọn --</option>
                                    <option value="nam" {{ old('gioi_tinh', $ungVien->gioi_tinh) == 'nam' ? 'selected' : '' }}>Nam</option>
                                    <option value="nu" {{ old('gioi_tinh', $ungVien->gioi_tinh) == 'nu' ? 'selected' : '' }}>Nữ</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" name="sdt" class="form-control"
                                    value="{{ old('sdt', $ungVien->sdt) }}" oninput="this.value=this.value.replace(/\D/g,'')" required>
                            </div>
                        </div>

                        <div class="mb-3 mt-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $ungVien->email) }}">
                        </div>
                    </div>

                    <!-- Cột phải -->
                    <div class="col-md-6">
                        <h5 class="mb-3 text-primary">Thông tin bổ sung</h5>

                        <div class="mb-3">
                            <label class="form-label">Địa chỉ <span class="text-danger">*</span></label>
                            <input type="text" name="dia_chi" class="form-control" value="{{ old('dia_chi', $ungVien->dia_chi) }}" required>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Vị trí ứng tuyển <span class="text-danger">*</span></label>
                                <input type="text" name="vi_tri_ung_tuyen" class="form-control"
                                    value="{{ old('vi_tri_ung_tuyen', $ungVien->vi_tri_ung_tuyen) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kinh nghiệm</label>
                                <input type="text" name="kinh_nghiem" class="form-control"
                                    value="{{ old('kinh_nghiem', $ungVien->kinh_nghiem) }}">
                            </div>
                        </div>

                        <div class="mb-3 mt-3">
                            <label class="form-label">Phòng ban (bắt buộc nếu đã phỏng vấn)</label>
                            <select name="phong_ban_id" class="form-select">
                                <option value="">-- Chọn phòng ban --</option>
                                @foreach($phongBans as $phongBan)
                                    <option value="{{ $phongBan->id }}" 
                                        {{ old('phong_ban_id', $ungVien->phong_ban_id) == $phongBan->id ? 'selected' : '' }}>
                                        {{ $phongBan->ten_phong}}
                                    </option>
                                @endforeach
                            </select>
                                @error('phong_ban_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Trạng thái <span class="text-danger">*</span></label>
                            <select name="trang_thai" class="form-select" required>
                                <option value="dang_xu_ly" {{ old('trang_thai', $ungVien->trang_thai)=='dang_xu_ly'?'selected':'' }}>Đang xử lý</option>
                                <option value="hen_phong_van" {{ old('trang_thai', $ungVien->trang_thai)=='hen_phong_van'?'selected':'' }}>Hẹn phỏng vấn</option>
                                <option value="da_phong_van" {{ old('trang_thai', $ungVien->trang_thai)=='da_phong_van'?'selected':'' }}>Đã phỏng vấn</option>
                                <option value="trung_tuyen" {{ old('trang_thai', $ungVien->trang_thai)=='trung_tuyen'?'selected':'' }}>Trúng tuyển</option>
                                <option value="loai" {{ old('trang_thai', $ungVien->trang_thai)=='loai'?'selected':'' }}>Loại</option>
                            </select>
                        </div>

                        <div class="mb-3" id="ngayPhongVanGroup" style="display:none;">
                            <label class="form-label">Ngày phỏng vấn <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control" name="ngay_phong_van"
                                value="{{ old('ngay_phong_van', $ungVien->ngay_phong_van) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">CV hiện tại:</label><br>
                            @if($ungVien->cv_path)
                                <a href="{{ asset('storage/'.$ungVien->cv_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-download me-1"></i> Tải CV
                                </a>
                            @else
                                <span class="text-muted">Chưa có CV</span>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tải lên CV mới</label>
                            <input type="file" name="cv" class="form-control" accept=".pdf,.doc,.docx">
                            <div class="form-text">Tối đa 5MB</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ghi chú</label>
                            <textarea name="ghi_chu" class="form-control" rows="2">{{ old('ghi_chu', $ungVien->ghi_chu) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                    <a href="{{ route('admin.ung-vien.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Quay lại
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save me-2"></i>Cập nhật
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const trangThai = document.querySelector('[name="trang_thai"]');
    const ngayPhongVan = document.getElementById('ngayPhongVanGroup');

    function toggleNgayPhongVan() {
        ngayPhongVan.style.display = (trangThai.value === 'hen_phong_van') ? 'block' : 'none';
    }

    trangThai.addEventListener('change', toggleNgayPhongVan);
    toggleNgayPhongVan();
});
</script>
@endpush
