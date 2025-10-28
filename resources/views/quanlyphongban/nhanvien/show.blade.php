@extends('layouts.quanlyphongban')

@section('title', 'Chi Tiết Nhân Viên')
@section('page_title', 'Chi Tiết Nhân Viên')

@section('content')
<div class="container-fluid">

    <!-- ====== TIÊU ĐỀ & CÁC NÚT ====== -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user"></i> Chi Tiết Nhân Viên
        </h1>
        <div class="d-flex gap-2">
        
            <a href="{{ route('quanlyphongban.nhanvien.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay Lại
            </a>


        </div>
    </div>

    <!-- ====== THÔNG TIN NHÂN VIÊN ====== -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white fw-bold">
            <i class="fas fa-id-card"></i> Thông Tin Chi Tiết
        </div>
        <div class="card-body">
            <div class="row">
                <!-- ====== ẢNH ĐẠI DIỆN ====== -->
                <div class="col-md-3 text-center border-end">
                    <img 
                        src="{{ $nhanVien->anh_dai_dien 
                            ? asset('storage/' . $nhanVien->anh_dai_dien) 
                            : 'https://ui-avatars.com/api/?name=' . urlencode($nhanVien->ho_ten) . '&size=200&background=0D6EFD&color=fff' }}"
                        class="img-thumbnail mb-3"
                        alt="Ảnh đại diện"
                        style="width: 180px; height: 220px; object-fit: cover;">

                    <!-- <form id="uploadForm" enctype="multipart/form-data" class="mt-2">
                        @csrf
                        <input type="file" id="anh_dai_dien" name="anh_dai_dien" accept="image/*" class="form-control mb-2">
                        <button type="button" id="btnUpload" class="btn btn-sm btn-primary w-100">
                            <i class="fas fa-upload"></i> Cập nhật ảnh
                        </button>
                    </form> -->
                </div>

                <!-- ====== THÔNG TIN CHI TIẾT ====== -->
                <div class="col-md-9">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Mã nhân viên:</strong> {{ $nhanVien->ma_nhan_vien }}</p>
                            <p><strong>Họ và tên:</strong> {{ $nhanVien->ho_ten }}</p>
                            <p><strong>Ngày sinh:</strong> {{ $nhanVien->ngay_sinh ? \Carbon\Carbon::parse($nhanVien->ngay_sinh)->format('d/m/Y') : 'Chưa cập nhật' }}</p>
                            <p><strong>Giới tính:</strong> {{ ucfirst($nhanVien->gioi_tinh ?? 'Chưa cập nhật') }}</p>
                            <p><strong>Số điện thoại:</strong> {{ $nhanVien->sdt ?? 'Chưa cập nhật' }}</p>
                            <p><strong>Email:</strong> {{ $nhanVien->email ?? 'Chưa cập nhật' }}</p>
                            <p><strong>Địa chỉ:</strong> {{ $nhanVien->dia_chi ?? 'Chưa cập nhật' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>CCCD:</strong> {{ $nhanVien->cccd ?? 'Chưa cập nhật' }}</p>
                            <p><strong>Ngày bắt đầu:</strong> {{ $nhanVien->ngay_bat_dau ? \Carbon\Carbon::parse($nhanVien->ngay_bat_dau)->format('d/m/Y') : 'Chưa cập nhật' }}</p>                            <p><strong>Phòng ban:</strong> {{ $nhanVien->phongBan->ten_phong ?? 'Chưa phân công' }}</p>
                            <p><strong>Chức vụ:</strong> {{ $nhanVien->chucVu->ten_chuc_vu ?? 'Chưa cập nhật' }}</p>
                            <p><strong>Kinh nghiệm:</strong> {{ $nhanVien->kinh_nghiem ?? 'Chưa cập nhật' }}</p>
                            <p><strong>Ghi chú:</strong> {{ $nhanVien->ghi_chu ?? 'Không có' }}</p>
                            <p><strong>Trạng thái:</strong> 
                                <span class="badge bg-{{ $nhanVien->trang_thai == 'dang_lam_viec' ? 'success' : 'secondary' }}">
                                    {{ $nhanVien->ten_trang_thai }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <hr>
                    <p><strong>File CV:</strong> 
                        @if($nhanVien->cv_path)
                            <a href="{{ asset('storage/' . $nhanVien->cv_path) }}" target="_blank" class="text-decoration-none">
                                <i class="fas fa-file-pdf text-danger"></i> Xem CV
                            </a>
                        @else
                            <span class="text-muted">Chưa có</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')

@endpush
