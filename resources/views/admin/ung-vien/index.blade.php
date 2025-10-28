@extends('layouts.admin')

@section('title', 'Quản Lý Ứng Viên')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4 class="fw-bold mb-0">📋 Danh Sách Ứng Viên</h4>
    <div class="d-flex gap-2">
        <button type="button" class="btn" id="btnChuyenThanhNV" style="background-color:rgba(85, 104, 2, 0.35); color: red;">
            <i class="fas fa-user-plus me-1"></i> Chuyển thành nhân viên
        </button>
        <a href="{{ route('admin.ung-vien.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Thêm ứng viên
        </a>
    </div>
</div>

<!-- ====== THỐNG KÊ VÀ LỌC THEO TRẠNG THÁI ====== -->
<div class="mb-4">
    <div class="d-flex flex-nowrap overflow-auto pb-2">
        <!-- Tất cả -->
        <div class="me-3" style="min-width: 160px;">
            <a href="{{ route('admin.ung-vien.index') }}" class="text-decoration-none">
                <div class="card h-100 {{ request('trang_thai') == '' ? 'border border-dark' : '' }} bg-primary text-white hover-shadow">
                    <div class="card-body text-center p-2">
                        <h6 class="card-title mb-1">Tất Cả</h6>
                        <h4 class="mb-0">{{ number_format($tongUngVien) }}</h4>
                    </div>
                </div>
            </a>
        </div>

        <!-- Đang Xử Lý -->
        <div class="me-3" style="min-width: 160px;">
            <a href="{{ route('admin.ung-vien.index', ['trang_thai' => 'dang_xu_ly']) }}" class="text-decoration-none">
                <div class="card h-100 {{ request('trang_thai') == 'dang_xu_ly' ? 'border border-dark' : '' }} bg-info text-white hover-shadow">
                    <div class="card-body text-center p-2">
                        <h6 class="card-title mb-1">Đang Xử Lý</h6>
                        <h4 class="mb-0">{{ number_format($ungVienDangXuLy) }}</h4>
                    </div>
                </div>
            </a>
        </div>

        <!-- Đã Hẹn Phỏng Vấn -->
        <div class="me-3" style="min-width: 160px;">
            <a href="{{ route('admin.ung-vien.index', ['trang_thai' => 'hen_phong_van']) }}" class="text-decoration-none">
                <div class="card h-100 {{ request('trang_thai') == 'hen_phong_van' ? 'border border-dark' : '' }} bg-warning text-dark hover-shadow">
                    <div class="card-body text-center p-2">
                        <h6 class="card-title mb-1">Đã Hẹn PV</h6>
                        <h4 class="mb-0">{{ number_format($ungVienHenPhongVan) }}</h4>
                    </div>
                </div>
            </a>
        </div>

        <!-- Đã Phỏng Vấn -->
        <div class="me-3" style="min-width: 160px;">
            <a href="{{ route('admin.ung-vien.index', ['trang_thai' => 'da_phong_van']) }}" class="text-decoration-none">
                <div class="card h-100 {{ request('trang_thai') == 'da_phong_van' ? 'border border-dark' : '' }} bg-secondary text-white hover-shadow">
                    <div class="card-body text-center p-2">
                        <h6 class="card-title mb-1">Đã PV</h6>
                        <h4 class="mb-0">{{ number_format($ungVienDaPhongVan) }}</h4>
                    </div>
                </div>
            </a>
        </div>

        <!-- Trúng Tuyển -->
        <div class="me-3" style="min-width: 160px;">
            <a href="{{ route('admin.ung-vien.index', ['trang_thai' => 'trung_tuyen']) }}" class="text-decoration-none">
                <div class="card h-100 {{ request('trang_thai') == 'trung_tuyen' ? 'border border-dark' : '' }} bg-success text-white hover-shadow">
                    <div class="card-body text-center p-2">
                        <h6 class="card-title mb-1">Trúng Tuyển</h6>
                        <h4 class="mb-0">{{ number_format($ungVienTrungTuyen) }}</h4>
                    </div>
                </div>
            </a>
        </div>

        <!-- Đã chuyển thành nhân viên -->
        <div class="me-3" style="min-width: 160px;">
            <a href="{{ route('admin.ung-vien.index', ['trang_thai' => 'da_chuyen_thanh_nhan_vien']) }}" class="text-decoration-none">
                <div class="card h-100 {{ request('trang_thai') == 'da_chuyen_thanh_nhan_vien' ? 'border border-dark' : '' }} bg-success-subtle text-dark hover-shadow">
                    <div class="card-body text-center p-2">
                        <h6 class="card-title mb-1">Đã chuyển NV</h6>
                        <h4 class="mb-0">{{ number_format($ungVienDaChuyen) }}</h4>
                    </div>
                </div>
            </a>
        </div>

        <!-- Đã Loại -->
        <div class="me-3" style="min-width: 160px;">
            <a href="{{ route('admin.ung-vien.index', ['trang_thai' => 'loai']) }}" class="text-decoration-none">
                <div class="card h-100 {{ request('trang_thai') == 'loai' ? 'border border-dark' : '' }} bg-danger text-white hover-shadow">
                    <div class="card-body text-center p-2">
                        <h6 class="card-title mb-1">Đã Loại</h6>
                        <h4 class="mb-0">{{ number_format($ungVienLoai) }}</h4>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
<!-- ====== BỘ LỌC & TÌM KIẾM ====== -->
<div class="card mb-4">
    {{-- Giữ nguyên phần lọc và form tìm kiếm --}}
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-filter"></i> Bộ Lọc & Tìm Kiếm</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.ung-vien.index') }}">
            {{-- giữ nguyên nội dung form --}}
            <div class="row">
                <div class="col-md-3">
                    <label for="search" class="form-label">Tìm kiếm</label>
                    <input type="text" class="form-control" id="search" name="search" placeholder="Nhập tên, CCCD..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label for="trang_thai" class="form-label">Trạng thái</label>
                    <select class="form-select" id="trang_thai" name="trang_thai">
                        <option value="">Tất cả</option>
                        <option value="dang_xu_ly" {{ request('trang_thai') === 'dang_xu_ly' ? 'selected' : '' }}>Đang xử lý</option>
                        <option value="hen_phong_van" {{ request('trang_thai') === 'hen_phong_van' ? 'selected' : '' }}>Đã hẹn phỏng vấn</option>
                        <option value="da_phong_van" {{ request('trang_thai') === 'da_phong_van' ? 'selected' : '' }}>Đã phỏng vấn</option>
                        <option value="trung_tuyen" {{ request('trang_thai') === 'trung_tuyen' ? 'selected' : '' }}>Trúng tuyển</option>
                        <option value="da_chuyen_thanh_nhan_vien" {{ request('trang_thai') === 'da_chuyen_thanh_nhan_vien' ? 'selected' : '' }}>Đã chuyển thành nhân viên</option>
                        <option value="loai" {{ request('trang_thai') === 'loai' ? 'selected' : '' }}>Đã loại</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Tìm kiếm
                        </button>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <a href="{{ route('admin.ung-vien.index') }}" class="btn btn-secondary">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ====== DANH SÁCH ỨNG VIÊN ====== -->
<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-striped align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th><input type="checkbox" id="checkAll"></th>
                    <th>STT</th>
                    <th>Họ Tên</th>
                    <th>CCCD</th>
                    <th>Vị Trí Ứng Tuyển</th>
                    <th>Kinh Nghiệm</th>
                    <th>Trạng Thái</th>
                    <th>Số Lần Ứng Tuyển</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ungViens as $ungVien)
                    <tr>
                        <td class="text-center">
                            <input type="checkbox" name="ids[]" value="{{ $ungVien->id }}" class="checkItem">
                        </td>
                        <td class="text-center">{{ ($ungViens->currentPage() - 1) * $ungViens->perPage() + $loop->iteration }}</td>
                        <td class="text-center">{{ $ungVien->ho_ten ?? '-' }}</td>
                        <td class="text-center">{{ $ungVien->cccd ?? '-' }}</td>
                        <td class="text-center">{{ $ungVien->vi_tri_ung_tuyen ?? '-' }}</td>
                        <td class="text-center">{{ $ungVien->kinh_nghiem ?? '-' }}</td>
                        <td class="text-center">
                            @switch($ungVien->trang_thai)
                                @case('dang_xu_ly') <span class="badge bg-info">Đang xử lý</span> @break
                                @case('hen_phong_van') <span class="badge bg-warning text-dark">Đã hẹn phỏng vấn</span> @break
                                @case('da_phong_van') <span class="badge bg-secondary">Đã phỏng vấn</span> @break
                                @case('trung_tuyen') <span class="badge bg-success">Trúng tuyển</span> @break
                                @case('da_chuyen_thanh_nhan_vien') <span class="badge bg-success">Đã chuyển thành nhân viên</span> @break
                                @case('loai') <span class="badge bg-danger">Đã loại</span> @break
                                @default <span class="badge bg-dark">{{ $ungVien->trang_thai ?? 'Chưa xác định' }}</span>
                            @endswitch
                        </td>
                        <td class="text-center">{{ $soLanUngTuyen[$ungVien->cccd] ?? '0' }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.ung-vien.edit', $ungVien->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.ung-vien.destroy', $ungVien->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('styles')
<style>
    /* Style cho checkbox */
    input[type="checkbox"] {
        width: 18px;
        height: 18px;
        vertical-align: middle;
        margin: 0;
        cursor: pointer;
    }
    th:first-child, 
    td:first-child {
        text-align: center;
        width: 50px;
    }
</style>
@endpush
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ✅ Chọn tất cả / bỏ chọn tất cả@
    const checkAll = document.getElementById('checkAll');
    const items = document.querySelectorAll('.checkItem');

    checkAll.addEventListener('change', function() {
        items.forEach(cb => cb.checked = this.checked);
    });

    // ✅ Nếu bỏ tick từng người → bỏ tick "chọn tất cả"
    items.forEach(cb => {
        cb.addEventListener('change', function() {
            checkAll.checked = document.querySelectorAll('.checkItem:checked').length === items.length;
        });
    });

    // ✅ Nút "Chuyển thành nhân viên"
const btn = document.getElementById('btnChuyenThanhNV');
btn.addEventListener('click', async function() {
    const selected = Array.from(document.querySelectorAll('.checkItem:checked')).map(cb => cb.value);

    if (selected.length === 0) {
        alert('⚠️ Vui lòng chọn ít nhất một ứng viên!');
        return;
    }

    if (confirm('Bạn có chắc chắn muốn chuyển các ứng viên này thành nhân viên?')) {
        try {
            // Hiển thị trạng thái loading
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xử lý...';

            const response = await fetch("{{ route('admin.ung-vien.chuyen-thanh-nhan-vien') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Accept": "application/json"
                },
                body: JSON.stringify({ 
                    ids: selected
                })
            });

            // Kiểm tra nếu response không phải JSON
            const contentType = response.headers.get("content-type");
            if (!contentType || !contentType.includes("application/json")) {
                const text = await response.text();
                console.error('Unexpected response:', text);
                throw new Error('Server returned non-JSON response');
            }

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Có lỗi xảy ra');
            }

            alert(data.message);
            if (data.success) {
                window.location.reload();
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Lỗi: ' + (error.message || 'Đã xảy ra lỗi khi xử lý yêu cầu'));
        } finally {
            // Khôi phục trạng thái nút
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-user-plus me-1"></i> Chuyển thành nhân viên';
        }
    }
});
});
</script>
@endpush
