@extends('layouts.admin')

@section('title', 'Thêm Ứng Viên Mới')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">
            <a href="{{ route('admin.ung-vien.index') }}" class="text-decoration-none text-dark">
                <i class="fas fa-arrow-left me-2"></i>
            </a>
            Thêm Ứng Viên Mới
        </h4>
    </div>

<div class="card shadow-sm">
    <div class="card-body">

        {{-- Hiển thị lỗi validation tổng quát --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.ung-vien.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            <div class="row g-4">
                <!-- Left Column -->
                <div class="col-md-6">
                    <h5 class="text-primary mb-4">Thông tin cá nhân</h5>
                    
                    <!-- Họ tên -->
                    <div class="mb-3">
                        <label class="form-label">Họ và Tên <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('ho_ten') is-invalid @enderror" 
                               name="ho_ten" value="{{ old('ho_ten') }}" placeholder="Nguyễn Văn A" required>
                        @error('ho_ten')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <!-- CCCD & Ngày sinh -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Số CCCD <span class="text-danger">*</span></label>
                            <input id="cccd" type="text" class="form-control @error('cccd') is-invalid @enderror" 
                                   name="cccd" value="{{ old('cccd') }}" placeholder="012345678901" required>
                            @error('cccd')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Ngày sinh <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('ngay_sinh') is-invalid @enderror" 
                                   name="ngay_sinh" value="{{ old('ngay_sinh') }}" required>
                            @error('ngay_sinh')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <!-- Giới tính & SĐT -->
                    <div class="row g-3 mt-0">
                        <div class="col-md-6">
                            <label class="form-label">Giới tính <span class="text-danger">*</span></label>
                            <select class="form-select @error('gioi_tinh') is-invalid @enderror" name="gioi_tinh" required>
                                <option value="">-- Chọn --</option>
                                <option value="nam" {{ old('gioi_tinh') == 'nam' ? 'selected' : '' }}>Nam</option>
                                <option value="nu" {{ old('gioi_tinh') == 'nu' ? 'selected' : '' }}>Nữ</option>
                            </select>
                            @error('gioi_tinh')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                            <input id="sdt" type="text" class="form-control @error('sdt') is-invalid @enderror" 
                                   name="sdt" value="{{ old('sdt') }}" placeholder="09xxxxxxxx" required>
                            @error('sdt')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               name="email" value="{{ old('email') }}" placeholder="email@example.com">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-md-6">
                    <h5 class="text-primary mb-4">Thông tin bổ sung</h5>
                    
                    <!-- Địa chỉ -->
                    <div class="mb-3">
                        <label class="form-label">Địa chỉ <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('dia_chi') is-invalid @enderror" 
                               name="dia_chi" value="{{ old('dia_chi') }}" placeholder="Địa chỉ hiện tại" required>
                        @error('dia_chi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <!-- Vị trí & Kinh nghiệm -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Vị trí ứng tuyển <span class="text-danger">*</span></label>
                            <select class="form-select @error('vi_tri_ung_tuyen') is-invalid @enderror" 
                                    name="vi_tri_ung_tuyen" required>
                                <option value="">-- Chọn --</option>
                                <option value="Nhân viên" {{ old('vi_tri_ung_tuyen') == 'Nhân viên' ? 'selected' : '' }}>Nhân viên</option>
                                <option value="Trưởng phòng" {{ old('vi_tri_ung_tuyen') == 'Trưởng phòng' ? 'selected' : '' }}>Trưởng phòng</option>
                            </select>
                            @error('vi_tri_ung_tuyen')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kinh nghiệm</label>
                            <select class="form-select @error('kinh_nghiem') is-invalid @enderror" name="kinh_nghiem">
                                <option value="">-- Chọn --</option>
                                <option value="chưa có kinh nghiệm" {{ old('kinh_nghiem') == 'chưa có kinh nghiệm' ? 'selected' : '' }}>Chưa có kinh nghiệm</option>
                                <option value="dưới 1 năm" {{ old('kinh_nghiem') == 'dưới 1 năm' ? 'selected' : '' }}>Dưới 1 năm</option>
                                <option value="1-2 năm" {{ old('kinh_nghiem') == '1-2 năm' ? 'selected' : '' }}>1-2 năm</option>
                                <option value="2-3 năm" {{ old('kinh_nghiem') == '2-3 năm' ? 'selected' : '' }}>2-3 năm</option>
                                <option value="3-5 năm" {{ old('kinh_nghiem') == '3-5 năm' ? 'selected' : '' }}>3-5 năm</option>
                                <option value="trên 5 năm" {{ old('kinh_nghiem') == 'trên 5 năm' ? 'selected' : '' }}>Trên 5 năm</option>
                            </select>
                            @error('kinh_nghiem')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <!-- CV Upload -->
                    <div class="mb-3">
                        <label class="form-label">Tải lên CV <span class="text-danger">*</span></label>
                        <input type="file" class="form-control @error('cv') is-invalid @enderror" 
                               name="cv" accept=".pdf,.doc,.docx" required aria-describedby="cvHelp">
                        <div id="cvHelp" class="form-text small">Định dạng: PDF/DOC/DOCX, tối đa 5MB</div>
                        @error('cv')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <!-- Ghi chú -->
                    <div class="mb-3">
                        <label class="form-label">Ghi chú</label>
                        <textarea class="form-control @error('ghi_chu') is-invalid @enderror" 
                                 name="ghi_chu" rows="2" placeholder="Ghi chú nội bộ...">{{ old('ghi_chu') }}</textarea>
                        @error('ghi_chu')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <!-- Ngày ứng tuyển -->
                 <div class="mb-3">
                    <label class="form-label">Ngày giờ ứng tuyển</label>
                    <input type="datetime-local" 
                        step="1" 
                        class="form-control @error('ngay_ung_tuyen') is-invalid @enderror" 
                        name="ngay_ung_tuyen" 
                        value="{{ old('ngay_ung_tuyen', date('Y-m-d\TH:i:s')) }}">
                    @error('ngay_ung_tuyen')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text small">Mặc định là thời gian hiện tại nếu không chọn.</div>
                </div>
                    <!-- Trạng thái -->
                    <div class="mb-3">
                        <label class="form-label">Trạng thái</label>
                        <select name="trang_thai" class="form-select @error('trang_thai') is-invalid @enderror">
                            <option value="dang_xu_ly" {{ old('trang_thai') == 'dang_xu_ly' ? 'selected' : '' }}>Đang xử lý</option>
                            <option value="hen_phong_van" {{ old('trang_thai') == 'hen_phong_van' ? 'selected' : '' }}>Hẹn phỏng vấn</option>
                            <option value="da_phong_van" {{ old('trang_thai') == 'da_phong_van' ? 'selected' : '' }}>Đã phỏng vấn</option>
                            <option value="trung_tuyen" {{ old('trang_thai') == 'trung_tuyen' ? 'selected' : '' }}>Trúng tuyển</option>
                            <option value="loai" {{ old('trang_thai') == 'loai' ? 'selected' : '' }}>Loại</option>
                        </select>
                        @error('trang_thai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-between mt-5 pt-3 border-top">
                <a href="{{ route('admin.ung-vien.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Quay lại
                </a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-save me-2"></i>Lưu lại
                </button>
            </div>
        </form>
    </div>
</div>
</div>

@push('scripts')
<script>
    // Bảo vệ: chỉ chạy nếu phần tử tồn tại
    (function () {
        const sdtEl = document.getElementById('sdt');
        const cccdEl = document.getElementById('cccd');

        if (sdtEl) {
            sdtEl.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                e.target.value = value;
            });
        }

        if (cccdEl) {
            cccdEl.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                e.target.value = value;
            });
        }
    })();
</script>
@endpush
@endsection
