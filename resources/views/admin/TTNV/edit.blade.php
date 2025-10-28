@extends('layouts.admin')

@section('title', 'Chỉnh Sửa Nhân Viên')
@section('page_title', 'Chỉnh Sửa Nhân Viên')

@push('styles')
<style>
    .form-control:disabled, .form-control[readonly] {
        background-color: #e9ecef;
        opacity: 1;
    }
    .required-field::after {
        content: " *";
        color: red;
    }
    .img-preview {
        max-width: 200px;
        max-height: 200px;
        margin-top: 10px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user-edit"></i> Chỉnh Sửa Nhân Viên
        </h1>
        <div>
            <a href="{{ route('admin.nhan-vien.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay Lại
            </a>
            <a href="{{ route('admin.nhan-vien.show', $nhanVien->id) }}" class="btn btn-info">
                <i class="fas fa-eye"></i> Xem Chi Tiết
            </a>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Chỉnh Sửa Thông Tin Nhân Viên</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.nhan-vien.update', $nhanVien->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <!-- Mã nhân viên -->
                                <div class="form-group">
                                    <label for="ma_nhan_vien">Mã nhân viên</label>
                                    <input type="text" class="form-control" 
                                           value="{{ $nhanVien->ma_nhan_vien }}" readonly>
                                    <small class="form-text text-muted">Mã nhân viên được tạo tự động</small>
                                </div>

                                <!-- Họ và tên -->
                                <div class="form-group">
                                    <label for="ho_ten" class="required-field">Họ và tên</label>
                                    <input type="text" class="form-control @error('ho_ten') is-invalid @enderror" 
                                           id="ho_ten" name="ho_ten" 
                                           value="{{ old('ho_ten', $nhanVien->ho_ten) }}" required>
                                    @error('ho_ten')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Ngày sinh -->
                                <div class="form-group">
                                    <label for="ngay_sinh">Ngày sinh</label>
                                    <input type="date" class="form-control @error('ngay_sinh') is-invalid @enderror" 
                                           id="ngay_sinh" name="ngay_sinh" 
                                           value="{{ old('ngay_sinh', $nhanVien->ngay_sinh ? \Carbon\Carbon::parse($nhanVien->ngay_sinh)->format('Y-m-d') : '') }}">
                                    @error('ngay_sinh')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Giới tính -->
                                <div class="form-group">
                                    <label for="gioi_tinh">Giới tính</label>
                                    <select class="form-control @error('gioi_tinh') is-invalid @enderror" 
                                            id="gioi_tinh" name="gioi_tinh">
                                        <option value="">-- Chọn giới tính --</option>
                                        <option value="nam" {{ old('gioi_tinh', $nhanVien->gioi_tinh) == 'nam' ? 'selected' : '' }}>Nam</option>
                                        <option value="nu" {{ old('gioi_tinh', $nhanVien->gioi_tinh) == 'nu' ? 'selected' : '' }}>Nữ</option>
                                        <option value="khac" {{ old('gioi_tinh', $nhanVien->gioi_tinh) == 'khac' ? 'selected' : '' }}>Khác</option>
                                    </select>
                                    @error('gioi_tinh')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Số điện thoại -->
                                <div class="form-group">
                                    <label for="sdt">Số điện thoại</label>
                                    <input type="text" class="form-control @error('sdt') is-invalid @enderror" 
                                           id="sdt" name="sdt" 
                                           value="{{ old('sdt', $nhanVien->sdt) }}">
                                    @error('sdt')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" 
                                           value="{{ old('email', $nhanVien->email) }}">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Địa chỉ -->
                                <div class="form-group">
                                    <label for="dia_chi">Địa chỉ</label>
                                    <textarea class="form-control @error('dia_chi') is-invalid @enderror" 
                                              id="dia_chi" name="dia_chi" 
                                              rows="3">{{ old('dia_chi', $nhanVien->dia_chi) }}</textarea>
                                    @error('dia_chi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <!-- CCCD -->
                                <div class="form-group">
                                    <label for="cccd">Số CCCD/CMND</label>
                                    <input type="text" class="form-control @error('cccd') is-invalid @enderror" 
                                           id="cccd" name="cccd" 
                                           value="{{ old('cccd', $nhanVien->cccd) }}">
                                    @error('cccd')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Phòng ban -->
                                <div class="form-group">
                                    <label for="phong_ban_id">Phòng ban</label>
                                    <select class="form-control @error('phong_ban_id') is-invalid @enderror" 
                                            id="phong_ban_id" name="phong_ban_id">
                                        <option value="">-- Chọn phòng ban --</option>
                                        @foreach($phongBans as $phongBan)
                                            <option value="{{ $phongBan->id }}" 
                                                {{ old('phong_ban_id', $nhanVien->phong_ban_id) == $phongBan->id ? 'selected' : '' }}>
                                                {{ $phongBan->ten_phong }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('phong_ban_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Chức vụ -->
                                <div class="form-group">
                                    <label for="chuc_vu_id">Chức vụ</label>
                                    <select class="form-control @error('chuc_vu_id') is-invalid @enderror" 
                                            id="chuc_vu_id" name="chuc_vu_id">
                                        <option value="">-- Chọn chức vụ --</option>
                                        @foreach($chucVus as $chucVu)
                                            <option value="{{ $chucVu->id }}" 
                                                {{ old('chuc_vu_id', $nhanVien->chuc_vu_id) == $chucVu->id ? 'selected' : '' }}>
                                                {{ $chucVu->ten_chuc_vu }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('chuc_vu_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Ngày bắt đầu -->
                                <div class="form-group">
                                    <label for="ngay_bat_dau">Ngày bắt đầu làm việc</label>
                                    <input type="date" class="form-control @error('ngay_bat_dau') is-invalid @enderror" 
                                           id="ngay_bat_dau" name="ngay_bat_dau" 
                                           value="{{ old('ngay_bat_dau', $nhanVien->ngay_bat_dau ? \Carbon\Carbon::parse($nhanVien->ngay_bat_dau)->format('Y-m-d') : '') }}">
                                    @error('ngay_bat_dau')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Kinh nghiệm -->
                                <div class="form-group">
                                    <label for="kinh_nghiem">Kinh nghiệm</label>
                                    <input type="text" class="form-control @error('kinh_nghiem') is-invalid @enderror" 
                                           id="kinh_nghiem" name="kinh_nghiem" 
                                           value="{{ old('kinh_nghiem', $nhanVien->kinh_nghiem) }}">
                                    @error('kinh_nghiem')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Trạng thái -->
                                <div class="form-group">
                                    <label for="trang_thai" class="required-field">Trạng thái</label>
                                    <select class="form-control @error('trang_thai') is-invalid @enderror" 
                                            id="trang_thai" name="trang_thai" required>
                                        <option value="{{ \App\Models\NhanVien::TRANG_THAI_DANG_LAM_VIEC }}" 
                                            {{ old('trang_thai', $nhanVien->trang_thai) == \App\Models\NhanVien::TRANG_THAI_DANG_LAM_VIEC ? 'selected' : '' }}>
                                            Đang làm việc
                                        </option>
                                        <option value="{{ \App\Models\NhanVien::TRANG_THAI_DA_NGHI_VIEC }}"
                                            {{ old('trang_thai', $nhanVien->trang_thai) == \App\Models\NhanVien::TRANG_THAI_DA_NGHI_VIEC ? 'selected' : '' }}>
                                            Nghỉ việc
                                        </option>
                                    </select>
                                    @error('trang_thai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Ảnh đại diện -->
                                <div class="form-group">
                                    <label for="anh_dai_dien">Ảnh đại diện</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input @error('anh_dai_dien') is-invalid @enderror" 
                                               id="anh_dai_dien" name="anh_dai_dien" onchange="previewImage(this)">
                                        <label class="custom-file-label" for="anh_dai_dien">Chọn ảnh...</label>
                                        @error('anh_dai_dien')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    @if($nhanVien->anh_dai_dien)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/' . $nhanVien->anh_dai_dien) }}" 
                                                 alt="Ảnh đại diện" class="img-thumbnail img-preview">
                                        </div>
                                    @else
                                        <div class="mt-2">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($nhanVien->ho_ten) }}&size=200" 
                                                 alt="Ảnh đại diện" class="img-thumbnail img-preview">
                                        </div>
                                    @endif
                                </div>

                                <!-- Ghi chú -->
                                <div class="form-group">
                                    <label for="ghi_chu">Ghi chú</label>
                                    <textarea class="form-control @error('ghi_chu') is-invalid @enderror" 
                                              id="ghi_chu" name="ghi_chu" 
                                              rows="2">{{ old('ghi_chu', $nhanVien->ghi_chu) }}</textarea>
                                    @error('ghi_chu')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="form-group text-center mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Cập Nhật Thông Tin
                            </button>
                            <a href="{{ route('admin.nhan-vien.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Hủy Bỏ
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Hiển thị tên file khi chọn file ảnh
    document.querySelector('.custom-file-input').addEventListener('change', function(e) {
        var fileName = document.getElementById("anh_dai_dien").files[0]?.name || "Chọn ảnh...";
        var nextSibling = e.target.nextElementSibling;
        nextSibling.innerText = fileName;
    });

    // Xem trước ảnh khi chọn
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function(e) {
                var preview = document.querySelector('.img-preview');
                if (preview) {
                    preview.src = e.target.result;
                }
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Xử lý hiển thị lỗi khi có lỗi từ server
    @if($errors->any())
        @foreach($errors->all() as $error)
            toastr.error('{{ $error }}');
        @endforeach
    @endif
</script>
@endpush