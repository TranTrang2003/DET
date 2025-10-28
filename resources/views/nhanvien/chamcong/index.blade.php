@extends('layouts.nhanvien')

@section('title', 'Chấm Công & Lương Của Tôi')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

@section('content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-primary">
                📅 Bảng chấm công & lương của tôi
            </h6>
        </div>

        <div class="card-body">
            <!-- Bộ lọc -->
            <form method="GET" class="row g-3 mb-4">
                <div class="col-md-4">
                    <label for="thang" class="form-label">Chọn tháng/năm</label>
                    <input type="month" id="thang" name="thang" class="form-control"
                           value="{{ request('thang', \Carbon\Carbon::now()->format('Y-m')) }}"
                           max="{{ \Carbon\Carbon::now()->format('Y-m') }}"
                           onchange="this.form.submit()">
                </div>
            </form>

            <!-- Bảng dữ liệu -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>STT</th>
                            <th>Tháng</th>
                            <th>Ngày công</th>
                            <th>Giờ tăng ca</th>
                            <th>Trạng thái</th>
                            <th>Thực lãnh (VNĐ)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($chamCongs as $index => $chamCong)
                            <tr>
                                <td class="text-center">{{ $chamCongs->firstItem() + $index }}</td>
                                <td class="text-center">{{ \Carbon\Carbon::parse($chamCong->thang)->format('m/Y') }}</td>
                                <td class="text-center">{{ $chamCong->so_ngay_cong }}</td>
                                <td class="text-center">{{ $chamCong->so_gio_tang_ca }}</td>
                                <td class="text-center">
                                    @php
                                        $statusText = [
                                            'cho_duyet' => 'Chờ duyệt',
                                            'da_duyet' => 'Đã duyệt',
                                        ][$chamCong->trang_thai] ?? $chamCong->trang_thai;

                                        $badgeClass = [
                                            'cho_duyet' => 'bg-warning',
                                            'da_duyet' => 'bg-success',
                                        ][$chamCong->trang_thai] ?? 'bg-secondary';
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $statusText }}</span>
                                </td>
                                <td class="text-end">
                                    @if($chamCong->trang_thai === 'da_duyet')
                                        @php
                                            try {
                                                $hopDong = \App\Models\HopDong::where('nhan_vien_id', $chamCong->nhan_vien_id)
                                                    ->where('trang_thai', 'dang_hieu_luc')
                                                    ->first();
                                                if ($hopDong) {
                                                    $luongCoBan = $hopDong->muc_luong;
                                                    $luongTheoNgay = $luongCoBan / 26;
                                                    $luongGioBinhThuong = $luongCoBan / (26 * 8);
                                                    $luongTangCa = $chamCong->so_gio_tang_ca * ($luongGioBinhThuong * 1.5);
                                                    $thucLanh = ($luongTheoNgay * $chamCong->so_ngay_cong) + $luongTangCa;
                                                } else {
                                                    $thucLanh = 0;
                                                }
                                            } catch (\Exception $e) {
                                                $thucLanh = 0;
                                            }
                                        @endphp
                                        <strong>{{ number_format($thucLanh, 0, ',', '.') }}</strong>
                                    @else
                                        <span class="text-muted">Chưa duyệt</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">
                                    Không có dữ liệu chấm công cho tháng này.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Phân trang -->
            @if($chamCongs->hasPages())
                <div class="mt-3">
                    {{ $chamCongs->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
flatpickr("input[type=month]", {
    dateFormat: "Y-m",
    allowInput: true
});
</script>
@endpush
