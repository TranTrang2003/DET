@extends('layouts.admin')

@section('title', 'Thêm Tài Khoản')
@section('page_title', 'Thêm Tài Khoản')

@section('content')
<div class="container-fluid">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Department Creation Form -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-building"></i> Tạo Tài Khoản Phòng Ban</h5>
            <a href="{{ route('admin.nguoi-dung.index') }}" class="btn btn-light btn-sm">
                <i class="bi bi-arrow-left"></i> Quay lại
            </a>
        </div>
        <div class="card-body">
            @if($phongBans->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th width="5%">
                                    <input type="checkbox" id="checkAllPhongBan" class="form-check-input">
                                </th>
                                <th>Mã Phòng Ban</th>
                                <th>Tên Phòng Ban</th>
                                <th>Email Dự Kiến</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($phongBans as $phongBan)
                            <tr>
                                <td class="text-center">
                                    <input type="checkbox" name="phong_ban_ids[]" value="{{ $phongBan->id }}" 
                                        class="form-check-input phong-ban-checkbox">
                                </td>
                                <td>{{ $phongBan->ma_phong }}</td>
                                <td>{{ $phongBan->ten_phong }}</td>
                                <td>{{ $phongBan->email_du_kien ?? $phongBan->getEmailDuKienAttribute() }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!-- Phan trang -->
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 mt-3">
                        <small class="text-muted mb-0">
                            Hiển thị {{ $phongBans->firstItem() }}–{{ $phongBans->lastItem() }} trên tổng {{ $phongBans->total() }} phòng ban
                        </small>
                        <div>
                            {{ $phongBans->onEachSide(1)->links() }}
                        </div>
                    </div>
                </div>
                <div class="mt-4 d-flex justify-content-between align-items-center">
                    <button type="button" id="createPhongBanAccount" class="btn btn-primary" data-url="{{ route('admin.phong-ban.tao-tai-khoan') }}">
                        <i class="fas fa-plus-circle"></i> Tạo Tài Khoản Phòng Ban
                    </button>
                    <small class="text-muted">  
                        (*) Mật khẩu mặc định cho tài khoản mới là <strong>12345</strong>
                    </small>
                </div>
            @else
                <div class="text-center py-3">
                    <i class="fas fa-building fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Tất cả phòng ban đã có tài khoản</h5>
                </div>
            @endif
        </div>
    </div>

    <!-- Employee Creation Form -->
    <div class="card">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="fas fa-user-plus"></i> Tạo Tài Khoản Nhân Viên</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.nguoi-dung.store') }}" method="POST" id="createUserForm">
                @csrf
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th width="5%">
                                    <input type="checkbox" id="checkAllNhanVien" class="form-check-input">
                                </th>
                                <th>Mã NV</th>
                                <th>Họ và tên</th>
                                <th>Trạng thái</th>
                                <th>Email dự kiến</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($nhanViens as $nhanVien)
                                @php
                                    $email = strtolower(Str::slug($nhanVien->ho_ten)) . '_' . $nhanVien->ma_nhan_vien . '@gmail.com';
                                @endphp
                                <tr>
                                    <td class="text-center">
                                        <input type="checkbox" 
                                               class="form-check-input nhan-vien-checkbox" 
                                               name="nhan_vien_ids[]" 
                                               value="{{ $nhanVien->id }}">
                                    </td>
                                    <td>{{ $nhanVien->ma_nhan_vien }}</td>
                                    <td>{{ $nhanVien->ho_ten }}</td>
                                    <td>
                                        <span class="badge bg-{{ $nhanVien->trang_thai === 'dang_lam_viec' ? 'success' : 'secondary' }}">
                                            {{ $nhanVien->ten_trang_thai }}
                                        </span>
                                    </td>
                                    <td><small>{{ $email }}</small></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        Không có nhân viên nào cần tạo tài khoản.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <!-- Phan trang -->
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 mt-3">
                        <small class="text-muted mb-0">
                            Hiển thị {{ $nhanViens->firstItem() }}–{{ $nhanViens->lastItem() }} trên tổng {{ $nhanViens->total() }} nhân viên
                        </small>
                        <div>
                            {{ $nhanViens->onEachSide(1)->links() }}
                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-between align-items-center">
                    <button type="submit" id="submitBtn" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> Tạo Tài Khoản Nhân Viên
                    </button>
                    <small class="text-muted">  
                        (*) Mật khẩu mặc định cho tài khoản mới là <strong>12345</strong>
                    </small>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('styles')
<link rel="stylesheet" href="{{ asset('css/nguoi-dung.css') }}">
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@push('scripts')
<script src="{{ asset('js/nguoi-dung.js') }}"></script>
@endpush
