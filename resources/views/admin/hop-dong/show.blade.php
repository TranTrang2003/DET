@extends('layouts.admin')

@section('title', 'Chi tiết Hợp đồng')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h4 class="fw-bold">📋 Chi tiết Hợp đồng</h4>
        <div>
            <a href="{{ route('admin.hop-dong.edit', $hopDong->id) }}" class="btn btn-warning">
                <i class="fas fa-edit me-1"></i> Chỉnh sửa
            </a>
            <a href="{{ route('admin.hop-dong.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th style="width: 30%">Số hợp đồng</th>
                    <td>{{ $hopDong->so_hop_dong }}</td>
                </tr>
                <tr>
                    <th>Nhân viên</th>
                    <td>
                        <a href="{{ route('admin.nhan-vien.show', $hopDong->nhan_vien_id) }}" class="text-primary">
                            {{ $hopDong->nhanVien->ho_ten ?? 'N/A' }}
                        </a>
                    </td>
                </tr>
                <tr>
                    <th>Loại hợp đồng</th>
                    <td>{{ $hopDong->ten_loai_hop_dong }}</td>
                </tr>
                <tr>
                    <th>Ngày bắt đầu</th>
                    <td>{{ \Carbon\Carbon::parse($hopDong->ngay_bat_dau)->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <th>Ngày kết thúc</th>
                    <td>
                        @if($hopDong->ngay_ket_thuc)
                            {{ \Carbon\Carbon::parse($hopDong->ngay_ket_thuc)->format('d/m/Y') }}
                        @else
                            Không xác định
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Mức lương</th>
                    <td>{{ number_format($hopDong->muc_luong, 0, ',', '.') }} VND</td>
                </tr>
                    <tr>
                    <th>Trạng thái</th>
                    <td>
                        @if($hopDong->trang_thai == 'dang_hieu_luc')
                            <span class="badge bg-success">{{ $hopDong->ten_trang_thai }}</span>
                        @elseif($hopDong->trang_thai == 'sap_het_han')
                            <span class="badge bg-warning">{{ $hopDong->ten_trang_thai }}</span>
                        @else
                            <span class="badge bg-danger">{{ $hopDong->ten_trang_thai }}</span>
                        @endif
                    </td>
                </tr>
                @if($hopDong->mo_ta)
                <tr>
                    <th>Mô tả</th>
                    <td>{!! nl2br(e($hopDong->mo_ta)) !!}</td>
                </tr>
                @endif
                @if($hopDong->ghi_chu)
                <tr>
                    <th>Ghi chú</th>
                    <td>{!! nl2br(e($hopDong->ghi_chu)) !!}</td>
                </tr>
                @endif
                <tr>
                    <th>Ngày tạo</th>
                    <td>{{ $hopDong->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <th>Ngày cập nhật</th>
                    <td>{{ $hopDong->updated_at->format('d/m/Y H:i') }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>

@push('styles')
<style>
    .table th {
        width: 30%;
    }
    .table td {
        vertical-align: middle;
    }
    .text-end {
        text-align: right !important;
    }
</style>
@endpush
@endsection