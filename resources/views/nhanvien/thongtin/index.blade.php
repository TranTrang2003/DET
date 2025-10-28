@extends('layouts.nhanvien')

@section('title', 'Thông Tin Cá Nhân')
@section('page_title', 'Thông Tin Cá Nhân')

@section('content')
<div class="container-fluid">
    <!-- ====== TIÊU ĐỀ ====== -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user"></i> Thông Tin Cá Nhân
        </h1>
    </div>

    <!-- ====== THÔNG TIN NHÂN VIÊN ====== -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-secondary text-white fw-bold">
            <i class="fas fa-id-card"></i> Thông Tin Chi Tiết
        </div>
        <div class="card-body">
            <div class="row">
                <!-- ====== ẢNH ĐẠI DIỆN ====== -->
                <div class="col-md-3 text-center">
                    <img 
                        src="{{ $nhanVien->anh_dai_dien 
                            ? asset('storage/' . $nhanVien->anh_dai_dien) 
                            : 'https://ui-avatars.com/api/?name=' . urlencode($nhanVien->ho_ten) . '&size=200&background=0D6EFD&color=fff' }}"
                        class="img-thumbnail mb-3"
                        alt="Ảnh đại diện"
                        style="width: 180px; height: 220px; object-fit: cover;">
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
                            <p><strong>Ngày bắt đầu:</strong> {{ $nhanVien->ngay_bat_dau ? \Carbon\Carbon::parse($nhanVien->ngay_bat_dau)->format('d/m/Y') : 'Chưa cập nhật' }}</p>
                            <p><strong>Phòng ban:</strong> {{ $nhanVien->phongBan->ten_phong ?? 'Chưa phân công' }}</p>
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

    <!-- ====== THÔNG TIN HỢP ĐỒNG ====== -->
    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white fw-bold">
            <i class="fas fa-file-contract me-2"></i>Thông Tin Hợp Đồng
        </div>
        <div class="card-body">
            @if($nhanVien->hopDongs && $nhanVien->hopDongs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th class="fw-bold fs-5">STT</th>
                                <th class="fw-bold fs-5">Số Hợp Đồng</th>
                                <th class="fw-bold fs-5">Loại Hợp Đồng</th>
                                <th class="fw-bold fs-5">Thời hạn</th>
                                <th class="fw-bold fs-5">Lương</th>
                                <th class="fw-bold fs-5">Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($nhanVien->hopDongs as $index => $hopDong)
                                @php
                                    $isActive = $hopDong->trang_thai == 'dang_hieu_luc';
                                    $isExpiring = $hopDong->trang_thai == 'sap_het_han';
                                @endphp
                                <tr>
                                    <td class="fw ">{{ $index + 1 }}</td>
                                    <td class="fw-bold ">{{ $hopDong->so_hop_dong }}</td>
                                    <td>{{ $hopDong->ten_loai_hop_dong }}</td>
                                    <td>
                                        <div>{{ \Carbon\Carbon::parse($hopDong->ngay_bat_dau)->format('d/m/Y') }}</div>
                                        <small class="text-muted">đến</small>
                                        <div>
                                            @if($hopDong->ngay_ket_thuc)
                                                {{ \Carbon\Carbon::parse($hopDong->ngay_ket_thuc)->format('d/m/Y') }}
                                            @else
                                                <span class="text-muted">Không xác định</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-muted">{{ number_format($hopDong->muc_luong, 0, ',', '.') }} đ</td>
                                    <td>
                                        @if($isActive)
                                            <span class="badge bg-success">{{ $hopDong->ten_trang_thai }}</span>
                                        @elseif($isExpiring)
                                            <span class="badge bg-warning">{{ $hopDong->ten_trang_thai }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $hopDong->ten_trang_thai }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-file-contract fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-4">Chưa có thông tin hợp đồng</p>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .card {
        margin-bottom: 1.5rem;
        border: none;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
    
    .card-header {
        font-weight: 600;
        padding: 1rem 1.25rem;
    }
    
    .table {
        margin-bottom: 0;
    }
    
    .table th {
        white-space: nowrap;
        background-color: #f8f9fa;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }
    
    .table td {
        vertical-align: middle;
    }
    
    .badge {
        font-weight: 500;
        padding: 0.35em 0.65em;
    }
    
    @media (max-width: 768px) {
        .table th, 
        .table td {
            font-size: 0.875rem;
            padding: 0.5rem;
        }
        
        .card-header {
            padding: 0.75rem 1rem;
        }
        
        h1 {
            font-size: 1.5rem;
        }
    }
    
    .img-thumbnail {
        transition: all 0.3s ease;
    }
</style>
@endsection