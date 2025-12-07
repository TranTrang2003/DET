<!-- @extends('layouts.admin') -->

@section('title', 'Chi tiết lương')

@section('content')
<div class="mb-3 text-end">
    <a href="{{ route('admin.luong.index', ['month' => $selectedMonth]) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-right me-1"></i> Quay lại
    </a>
</div>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Chi tiết lương nhân viên</h1>
    </div>


    <!-- Thông tin chi tiết -->
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3">Thông tin nhân viên</h5>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="text-muted">Mã nhân viên</div>
                            <div class="fw-semibold">{{ $detail['ma_nhan_vien'] }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted">Họ tên</div>
                            <div class="fw-semibold">{{ $detail['ho_ten'] }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted">Phòng ban</div>
                            <div class="fw-semibold">{{ $detail['phong_ban'] }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted">Tháng</div>
                            <div class="fw-semibold">{{ date('m/Y', strtotime($detail['thang'])) }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted">Ngày sinh</div>
                            <div class="fw-semibold">{{ $detail['ngay_sinh'] ? \Carbon\Carbon::parse($detail['ngay_sinh'])->format('d-m-Y') : '' }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <h5 class="mb-3">Chi tiết lương</h5>
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <tr>
                                <td class="text-muted" style="width: 200px">Lương cơ bản (từ HĐ):</td>
                                <td class="text-end fw-semibold">{{ number_format($detail['luong_co_ban']) }} VND</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Thưởng:</td>
                                <td class="text-end fw-semibold">
                                    {{ number_format($detail['thuong']) }} VND
                                    @if(!empty($detail['ly_do_thuong']))
                                        <div class="small text-muted">({{ $detail['ly_do_thuong'] }})</div>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Số ngày công:</td>
                                <td class="text-end fw-semibold">
                                    {{ $detail['so_ngay_cong'] }} ngày x {{ number_format($detail['luong_co_ban'] / 26, 0) }}
                                    <div class="small text-muted">({{ number_format($detail['tien_ngay_cong']) }} VND)</div>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Tăng ca:</td>
                                <td class="text-end fw-semibold">
                                    {{ $detail['so_gio_tang_ca'] }} giờ
                                    <div class="small text-muted">({{ number_format($detail['tien_tang_ca']) }} VND)</div>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Ứng:</td>
                                <td class="text-end fw-semibold">-{{ number_format($detail['khau_tru']) }} VND</td>
                            </tr>
                            <tr class="border-top">
                                <td class="text-muted"><strong>Thực lãnh:</strong></td>
                                <td class="text-end">
                                    <h5 class="text-primary fw-bold">{{ number_format($detail['thuc_lanh']) }} VND</h5>
                                </td>
                            </tr>
                            <a href="{{ route('admin.luong.export-one', ['id' => $nhanVien->id, 'month' => $selectedMonth]) }}" class="btn btn-outline-success">
                                <i class="fas fa-file-excel me-1"></i> Xuất lương
                            </a>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function(){
        $('#month').val(`{{ $selectedMonth }}`);
    });
</script>
@endpush