@extends('layouts.admin')

@section('title', 'Quản Lý Hợp Đồng')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4 class="fw-bold mb-0">📋 Danh Sách Hợp Đồng</h4>
    <div class="d-flex gap-2">
        <!-- <button class="btn btn-success" id="btn-export">
            <i class="fas fa-file-export me-1"></i> Xuất Excel
        </button> -->
        <a href="{{ route('admin.hop-dong.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Thêm hợp đồng
        </a>
    </div>
</div>

<!-- ====== THỐNG KÊ ====== -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Tổng Hợp Đồng</h6>
                        <h2 class="mb-0">{{ $stats['total'] }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-file-contract fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Đang Hiệu Lực</h6>
                        <h2 class="mb-0">{{ $stats['active'] }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Sắp Hết Hạn</h6>
                        <h2 class="mb-0">{{ $stats['expiring'] }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-exclamation-triangle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Đã Hết Hạn</h6>
                        <h2 class="mb-0">{{ $stats['expired'] }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-times-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ====== BỘ LỌC ====== -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Bộ Lọc</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.hop-dong.index') }}" id="filter-form">
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="search" class="form-label">Tìm kiếm</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               value="{{ request('search') }}" placeholder="Số HĐ, tên NV...">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="loai_hop_dong" class="form-label">Loại hợp đồng</label>
                        <select class="form-select" id="loai_hop_dong" name="loai_hop_dong">
                            <option value="">Tất cả</option>
                            @foreach(\App\Models\HopDong::$loaiHopDongText as $key => $text)
                                <option value="{{ $key }}" {{ request('loai_hop_dong') == $key ? 'selected' : '' }}>
                                    {{ $text }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="trang_thai" class="form-label">Trạng thái</label>
                        <select class="form-select" id="trang_thai" name="trang_thai">
                            <option value="">Tất cả</option>
                            <option value="dang_hieu_luc" {{ request('trang_thai') == 'dang_hieu_luc' ? 'selected' : '' }}>Đang hiệu lực</option>
                            <option value="sap_het_han" {{ request('trang_thai') == 'sap_het_han' ? 'selected' : '' }}>Sắp hết hạn</option>
                            <option value="het_han" {{ request('trang_thai') == 'het_han' ? 'selected' : '' }}>Hết hạn</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <div class="d-flex gap-2 w-100">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="fas fa-search me-1"></i> Tìm kiếm
                        </button>
                        <a href="{{ route('admin.hop-dong.index') }}" class="btn btn-secondary" title="Đặt lại bộ lọc">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Bảng danh sách -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="table-dark">
                    <tr>
                        <th>STT</th>
                        <th>Số HĐ</th>
                        <th>Nhân viên</th>
                        <th>Loại HĐ</th>
                        <th>Ngày bắt đầu</th>
                        <th>Ngày kết thúc</th>
                        <th>Mức lương</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($hopDongs as $index => $hopDong)
                    <tr>
                        <td>{{ ($hopDongs->currentPage() - 1) * $hopDongs->perPage() + $loop->iteration }}</td>
                        <td>{{ $hopDong->so_hop_dong }}</td>
                        <td>
                            <a href="{{ route('admin.nhan-vien.show', $hopDong->nhan_vien_id) }}" class="text-primary">
                                {{ $hopDong->nhanVien->ho_ten ?? 'N/A' }}
                            </a>
                        </td>
                        <td>{{ $hopDong->ten_loai_hop_dong }}</td>
                        <td>{{ \Carbon\Carbon::parse($hopDong->ngay_bat_dau)->format('d/m/Y') }}</td>
                        <td>{{ $hopDong->ngay_ket_thuc ? \Carbon\Carbon::parse($hopDong->ngay_ket_thuc)->format('d/m/Y') : 'Không xác định' }}</td>
                        <td class="text-end">{{ number_format($hopDong->muc_luong) }} đ</td>
                        <td>
                            @if($hopDong->trang_thai == 'dang_hieu_luc')
                                <span class="badge bg-success">{{ $hopDong->ten_trang_thai }}</span>
                            @elseif($hopDong->trang_thai == 'sap_het_han')
                                <span class="badge bg-warning">{{ $hopDong->ten_trang_thai }}</span>
                            @else
                                <span class="badge bg-danger">{{ $hopDong->ten_trang_thai }}</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.hop-dong.show', $hopDong->id) }}" 
                                   class="btn btn-sm btn-info" 
                                   title="Xem chi tiết">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.hop-dong.edit', $hopDong->id) }}" 
                                   class="btn btn-sm btn-warning" 
                                   title="Chỉnh sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" 
                                        class="btn btn-sm btn-danger btn-delete" 
                                        data-url="{{ route('admin.hop-dong.destroy', $hopDong->id) }}"
                                        title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center">Không có dữ liệu</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">
                Hiển thị {{ $hopDongs->firstItem() ?? 0 }} đến {{ $hopDongs->lastItem() ?? 0 }} trong số {{ $hopDongs->total() }} bản ghi
            </div>
            <div>
                {{ $hopDongs->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Xác nhận xóa -->
<form id="form-delete" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('styles')
<style>
    .badge {
        font-size: 0.85em;
        padding: 0.4em 0.6em;
    }
    .btn-group .btn {
        margin: 0 2px;
    }
    .card.hover-shadow {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .card.hover-shadow:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Xử lý xóa
// Xử lý xóa
$('.btn-delete').click(function(e) {
    e.preventDefault();
    var url = $(this).data('url');
    
    if (confirm('Bạn có chắc chắn muốn xóa hợp đồng này?')) {
        var row = $(this).closest('tr');
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _method: 'DELETE',
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    row.fadeOut(400, function() {
                        $(this).remove();
                        // Cập nhật lại số thứ tự
                        $('tbody tr').each(function(index) {
                            $(this).find('td:first').text(index + 1);
                        });
                    });
                } else {
                    alert('Có lỗi xảy ra khi xóa hợp đồng');
                }
            }
        });
    }
});

    // Xuất Excel
    // $('#btn-export').click(function() {
    //     var form = $('#filter-form');
    //     form.attr('action', "{{ route('admin.hop-dong.export') }}");
    //     form.append('<input type="hidden" name="_token" value="{{ csrf_token() }}">');
    //     form.submit();
    //     form.attr('action', "{{ route('admin.hop-dong.index') }}");
    //     form.find('input[name="_token"]').remove();
    // });

    // // Tự động submit khi thay đổi bộ lọc
    // $('#loai_hop_dong, #trang_thai').change(function() {
    //     $('#filter-form').submit();
    // });
});
</script>
@endpush