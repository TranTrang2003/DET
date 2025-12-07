@extends('layouts.admin')
@section('title', 'Quản Lý Tài Khoản')
@section('page_title', 'Quản Lý Tài Khoản')
@section('content')
<div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-users"></i> Quản Lý Tài Khoản
        </h1>
        <a href="{{ route('admin.nguoi-dung.create') }}" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Thêm Tài Khoản
        </a>
    </div>


    <!-- Thống kê -->
    <div class="row mb-4">
        @php
            $cards = [
                ['title' => 'Tổng Tài Khoản', 'value' => $tongNguoiDung ?? 0, 'icon' => 'fa-users', 'color' => 'primary'],
                ['title' => 'Đang Hoạt Động', 'value' => $dangHoatDong ?? 0, 'icon' => 'fa-user-check', 'color' => 'success'],
            ];
        @endphp


        @foreach($cards as $card)
        <div class="col-md-3">
            <div class="card bg-{{ $card['color'] }} text-white">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6>{{ $card['title'] }}</h6>
                        <h2>{{ $card['value'] }}</h2>
                    </div>
                    <i class="fas {{ $card['icon'] }} fa-2x"></i>
                </div>
            </div>
        </div>
        @endforeach
    </div>


    <!-- Bộ lọc -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-filter"></i> Bộ Lọc & Tìm Kiếm
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.nguoi-dung.index') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="search" class="form-label">Tìm kiếm</label>
                    <input type="text" class="form-control" id="search" name="search"
                           placeholder="Mã NV, tên hoặc email" value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label for="phong_ban_id" class="form-label">Phòng Ban</label>
                    <select class="form-select" id="phong_ban_id" name="phong_ban_id">
                        <option value="">Tất cả phòng ban</option>
                        @foreach($phongBans as $phongBan)
                            <option value="{{ $phongBan->id }}" {{ request('phong_ban_id') == $phongBan->id ? 'selected' : '' }}>
                                {{ $phongBan->ten_phong }}
                            </option>
                        @endforeach
                    </select>
                </div>
         
                <div class="col-md-2 d-flex">
                    <button type="submit" class="btn btn-primary me-2 w-100">
                        <i class="fas fa-search"></i>
                    </button>
                    <a href="{{ route('admin.nguoi-dung.index') }}" class="btn btn-secondary w-100">
                        <i class="fas fa-sync-alt"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>


    <!-- Danh sách người dùng -->
    <div class="card">
        <div class="card-header"><i class="fas fa-list"></i> Danh Sách Tài Khoản</div>
        <div class="card-body">
            @if($users->count())
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>STT</th>
                            <th>Mã NV</th>
                            <th>Họ Tên</th>
                            <th>Email</th>
                            <th>Phòng Ban</th>
                            <th>Chức Vụ</th>
                            <th>Trạng Thái</th>
                            <th class="text-center">Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>{{ ($users->currentPage()-1)*$users->perPage() + $loop->iteration }}</td>
                            <td>{{ $user->nhanVien->ma_nhan_vien ?? 'N/A' }}</td>
                            <td>{{ $user->nhanVien->ho_ten ?? $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->nhanVien->phongBan->ten_phong ?? 'N/A' }}</td>
                            <td>{{ $user->nhanVien->chucVu->ten_chuc_vu ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-{{ $user->is_active ? 'success' : 'danger' }}">
                                    @if($user->is_active)
                                        Hoạt động
                                    @endif
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <button data-url="{{ route('admin.nguoi-dung.reset-password', $user->id) }}"
                                            data-action="reset" class="btn btn-primary">
                                        <i class="fas fa-key"></i>
                                    </button>

                                    @unless($user->is_admin)
                                    <button data-url="{{ route('admin.nguoi-dung.destroy', $user->id) }}"
                                            data-action="delete" class="btn btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>


            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <small>Hiển thị {{ $users->firstItem() }}–{{ $users->lastItem() }} / {{ $users->total() }}</small>
                {{ $users->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>


            @else
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-user-slash fa-2x mb-3"></i>
                    <p>Không tìm thấy người dùng nào</p>
                    <a href="{{ route('admin.nguoi-dung.create') }}" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Thêm Người Dùng
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/nguoidung-index.js') }}"></script>
@endpush





