@extends('layouts.quanlyphongban')

@section('title', 'Chi tiết chấm công')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-calendar-check me-2"></i> Chi tiết chấm công
        </h1>
        <a href="{{ route('quanlyphongban.chamcong.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5>Thông tin nhân viên</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th>Mã NV:</th>
                            <td>NV{{ str_pad($chamCong->nhanVien->id, 4, '0', STR_PAD_LEFT) }}</td>
                        </tr>
                        <tr>
                            <th>Họ tên:</th>
                            <td>{{ $chamCong->nhanVien->ho_ten }}</td>
                        </tr>
                        <tr>
                            <th>Chức vụ:</th>
                            <td>{{ $chamCong->nhanVien->chucVu->ten_chuc_vu ?? 'Chưa xác định' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5>Thông tin chấm công</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th>Tháng/Năm:</th>
                            <td>{{ \Carbon\Carbon::parse($chamCong->thang)->format('m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Số ngày công:</th>
                            <td>{{ $chamCong->so_ngay_cong }}</td>
                        </tr>
                        <tr>
                            <th>Giờ tăng ca:</th>
                            <td>{{ $chamCong->so_gio_tang_ca }} giờ</td>
                        </tr>
                        <tr>
                            <th>Trạng thái:</th>
                            <td>
                                @switch($chamCong->trang_thai)
                                    @case('cho_duyet')
                                        <span class="badge bg-warning">Chờ duyệt</span>
                                        @break
                                    @case('da_duyet')
                                        <span class="badge bg-success">Đã duyệt</span>
                                        @break
                                    @case('da_chot')
                                        <span class="badge bg-secondary">Đã chốt</span>
                                        @break
                                    @default
                                        <span class="badge bg-light text-dark">Nháp</span>
                                @endswitch
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            @if($chamCong->file_path)
            <div class="mt-4">
                <h5>File đính kèm</h5>
                @php
                    $fileIcon = '';
                    $fileExt = strtolower(pathinfo($chamCong->file_path, PATHINFO_EXTENSION));
                    
                    if (in_array($fileExt, ['jpg', 'jpeg', 'png'])) {
                        $fileIcon = 'fa-image';
                    } elseif (in_array($fileExt, ['doc', 'docx'])) {
                        $fileIcon = 'fa-file-word';
                    } else {
                        $fileIcon = 'fa-file';
                    }
                @endphp
                <a href="{{ asset('storage/' . $chamCong->file_path) }}" 
                target="_blank" 
                class="btn btn-info">
                    <i class="fas {{ $fileIcon }} me-1"></i> Xem file
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection