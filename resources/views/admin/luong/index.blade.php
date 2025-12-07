@extends('layouts.admin')

@section('title', 'Quản lý lương')

@section('content')

<div class="container-fluid">
        <div class="d-sm-flex align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Quản lý lương nhân viên</h1>
        <div class="ms-auto d-flex gap-2">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalKhauTru">
                <i class="fas fa-minus-circle me-1"></i> Ứng lương
            </button>
            <a href="{{ route('admin.luong.export-all', ['month' => $selectedMonth]) }}" class="btn btn-outline-success">
                <i class="fas fa-file-excel me-1"></i> Xuất lương
            </a>
        </div>
</div>

    <!-- Thống kê -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(45deg, #1d8ea4ff); color: white; border-radius: 10px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase font-weight-bold" style="font-size: 0.8rem; opacity: 0.9; color: white !important;">
                                Tổng lương tháng</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($tongTatCa) }} VND
                        </div>
                    </div>
                    <div>
                        <i class="fas fa-coins fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Thống kê theo từng phòng ban -->
    @foreach($tongTheoPhongBan as $phongBan => $tongLuong)
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(45deg, #7c2206ff); color: white; border-radius: 10px;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase font-weight-bold" style="font-size: 0.8rem; opacity: 0.9; color: white !important;">
                            {{ $phongBan }}</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ number_format($tongLuong) }} VND
                        </div>
                    </div>
                    <div>
                        <i class="fas fa-building fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>


    <!-- Filters -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.luong.index') }}" method="GET" class="row gy-2 gx-3 align-items-center">
                <div class="col-sm-3">
                    <label for="month" class="form-label">Chọn tháng</label>
                    <input type="month" class="form-control" id="month" name="month" value="{{ $selectedMonth }}">
                </div>
                <div class="col-sm-3">
                    <label for="ma_nhan_vien" class="form-label">Mã nhân viên</label>
                    <input type="text" class="form-control" id="ma_nhan_vien" name="ma_nhan_vien" value="{{ $maNhanVien }}" placeholder="VD: NV0001">
                </div>
                <div class="col-sm-3">
                    <label for="birthday_only" class="form-label">Nhân viên có sinh nhật trong tháng</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="birthday_only" name="birthday_only" {{ $birthdayOnly ? 'checked' : '' }}>
                        <label class="form-check-label" for="birthday_only">Chỉ hiển thị</label>
                    </div>
                </div>
                <div class="col-sm-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search me-1"></i> Lọc</button>
                    <a href="{{ route('admin.luong.index') }}" class="btn btn-outline-secondary"><i class="fas fa-rotate-left me-1"></i> Reset</a>
                </div>
            </form>
        </div>
    </div>


    <!-- Salary Table -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table id="dataTable" class="table table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>STT</th>
                            <th>Mã NV</th>
                            <th>Họ tên</th>
                            <th>Ngày sinh</th>
                            <th>Phòng ban</th>
                            <th class="text-center">Tháng</th>
                            <th class="text-end">Thưởng</th>
                            <th class="text-end">Ứng lương</th>
                            <th class="text-end">Thực lãnh</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($luongThang as $index => $luong)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $luong['ma_nv'] }}</td>
                            <td>{{ $luong['nhan_vien']->ho_ten }}</td>
                            <td>{{ $luong['nhan_vien']->ngay_sinh ? \Carbon\Carbon::parse($luong['nhan_vien']->ngay_sinh)->format('d-m-Y') : '' }}</td>
                            <td>{{ $luong['phong_ban'] ?? 'Chưa xác định' }}</td>
                            <td class="text-center">{{ date('m/Y', strtotime($luong['thang'])) }}</td>
                            <td class="text-end">{{ number_format($luong['thuong']) }}</td>
                            <td class="text-end">{{ number_format($luong['khau_tru']) }}</td>
                            <td class="text-end">
                                <span class="fw-semibold">{{ number_format($luong['thuc_lanh']) }} VND</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.luong.show', ['luong' => $luong['nhan_vien']->id, 'month' => $selectedMonth]) }}" class="btn btn-sm btn-info" title="Xem chi tiết lương">
                                    <i class="fas fa-eye"></i>
                                </a>
                            
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="fw-semibold">
                            <td colspan="7" class="text-end">Tổng cộng:</td>
                            <td class="text-end">{{ number_format($tongTatCa) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <!-- Modal Thêm Khấu Trừ -->
    <div class="modal fade" id="modalKhauTru" tabindex="-1" aria-labelledby="modalKhauTruLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalKhauTruLabel">Ứng lương</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('admin.luong.khau-tru.store') }}" id="formKhauTru">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Mã nhân viên</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" name="ma_nhan_vien" id="kt_ma_nhan_vien" placeholder="VD: NV0001" required>
                                    <button type="button" class="btn btn-outline-secondary" id="btnTimNV">Tìm</button>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Họ tên</label>
                                <input type="text" class="form-control" id="kt_ho_ten" disabled>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Phòng ban</label>
                                <input type="text" class="form-control" id="kt_phong_ban" disabled>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Ngày sinh</label>
                                <input type="text" class="form-control" id="kt_ngay_sinh" placeholder="dd-mm-YYYY" disabled>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tháng ứng lương</label>
                                <input type="month" class="form-control" name="thang" id="kt_thang" value="{{ $selectedMonth }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Số tiền ứng lương (VND)</label>
                                <input type="number" class="form-control" name="so_tien" id="kt_so_tien" min="0" step="1000" placeholder="0" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Lý do (không bắt buộc)</label>
                                <input type="text" class="form-control" name="ly_do" id="kt_ly_do" placeholder="Ứng lương, phạt,...">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-primary">Lưu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
@endpush
@push('scripts')
<script>
    window.LuongConfig = {
        findNvUrl: "{{ route('admin.luong.find-nv') }}",
        selectedMonth: "{{ $selectedMonth }}"
    };
</script>
<script src="{{ asset('js/luong-index.js') }}"></script>
@endpush