@extends('layouts.admin')

@section('title', 'Quản Lý Nhân Viên')
@section('page_title', 'Quản Lý Nhân Viên')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-users"></i> Quản Lý Nhân Viên
        </h1>
        <div>
            <!-- <a href="{{ route('admin.nhan-vien.create') }}" class="btn btn-primary me-2">
                <i class="fas fa-plus"></i> Thêm Mới
            </a> -->
            <button class="btn btn-success" onclick="exportNhanVienExcel(this)" data-export-url="{{ route('admin.nhan-vien.export-excel') }}">
                <i class="fas fa-file-excel"></i> Xuất Danh Sách
            </button>
        </div>
    </div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Tổng Nhân Viên</h6>
                        <h2 class="mb-0">{{ $tongNhanVien }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Đang Làm Việc</h6>
                        <h2 class="mb-0">{{ $dangLamViec }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user-check fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Bộ lọc và Tìm kiếm -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-filter"></i> Bộ Lọc & Tìm Kiếm</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.nhan-vien.index') }}">
                <div class="row">
                    <div class="col-md-4">
                        <label for="search" class="form-label">Tìm kiếm</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="Mã nhân viên hoặc Họ tên" 
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="phong_ban_id" class="form-label">Phòng ban</label>
                        <select class="form-select" id="phong_ban_id" name="phong_ban_id">
                            <option value="">Tất cả</option>
                            @foreach($phongBans as $phongBan)
                                <option value="{{ $phongBan->id }}" {{ request('phong_ban_id') == $phongBan->id ? 'selected' : '' }}>
                                    {{ $phongBan->ten_phong }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="trang_thai" class="form-label">Trạng thái</label>
                        <select class="form-select" id="trang_thai" name="trang_thai">
                            <option value="">Tất cả</option>
                            <option value="dang_lam_viec" {{ request('trang_thai') === 'dang_lam_viec' ? 'selected' : '' }}>Đang làm việc</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search"></i> Tìm kiếm
                        </button>
                        <a href="{{ route('admin.nhan-vien.index') }}" class="btn btn-secondary">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Danh sách nhân viên -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-list"></i> Danh Sách Nhân Viên</h5>
        </div>
        <div class="card-body">
            @if($nhanViens->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>STT</th>
                                <th>Mã Nhân Viên</th>
                                <th>Họ và Tên</th>
                                <th>CCCD</th>
                                <th>Chức vụ</th>
                                <th>Phòng Ban</th>
                                <th>Trạng Thái</th>
                                <th>Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($nhanViens as $nhanVien)
                                <tr>
                                    <td>{{ ($nhanViens->currentPage() - 1) * $nhanViens->perPage() + $loop->iteration }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $nhanVien->ma_nhan_vien }}</span>
                                    </td>
                                    <td>{{ $nhanVien->ho_ten }}</td>
                                    <td>{{ $nhanVien->cccd ?: 'Chưa cập nhật' }}</td>
                                    <td>{{ $nhanVien->chucVu ? $nhanVien->chucVu->ten_chuc_vu : 'Chưa cập nhật' }}</td>
                                    <td>{{ $nhanVien->phongBan ? $nhanVien->phongBan->ten_phong : 'Chưa phân công' }}</td>
                                    <td>
                                        @switch($nhanVien->trang_thai)
                                            @case('dang_lam_viec')
                                                <span class="badge bg-success">Đang làm việc</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.nhan-vien.show', $nhanVien->id) }}" 
                                               class="btn btn-sm btn-info" 
                                               title="Xem chi tiết">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.nhan-vien.edit', $nhanVien->id) }}" 
                                               class="btn btn-sm btn-warning" 
                                               title="Chỉnh sửa">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.nhan-vien.destroy', $nhanVien->id) }}" 
                                                  method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                            <button type="button" 
                                                    class="btn btn-sm btn-danger btn-delete" 
                                                    data-id="{{ $nhanVien->id }}"
                                                    title="Xóa">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- Phân trang -->
                       <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <small>Hiển thị {{ $nhanViens->firstItem() }}–{{ $nhanViens->lastItem() }} / {{ $nhanViens->total() }}</small>
                {{ $nhanViens->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
               
            @else
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Không tìm thấy nhân viên nào</h5>
                    <p class="text-muted">Hãy tạo nhân viên đầu tiên của bạn!</p>
                    <a href="{{ route('admin.nhan-vien.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Thêm nhân viên
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/TTNV_index.js') }}"></script>
@endpush