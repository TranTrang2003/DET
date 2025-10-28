@extends('layouts.quanlyphongban')

@section('title', 'Tạo mới chấm công')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-plus-circle me-2"></i> Tạo mới chấm công
        </h1>
        <a href="{{ route('quanlyphongban.chamcong.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5>Thông tin nhân viên</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th>Mã NV:</th>
                            <td>NV{{ str_pad($nhanVien->id, 4, '0', STR_PAD_LEFT) }}</td>
                        </tr>
                        <tr>
                            <th>Họ tên:</th>
                            <td>{{ $nhanVien->ho_ten }}</td>
                        </tr>
                        <tr>
                            <th>Chức vụ:</th>
                            <td>{{ $nhanVien->chucVu->ten_chuc_vu ?? 'Chưa xác định' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5>Thông tin chấm công</h5>
                    <form action="{{ route('quanlyphongban.chamcong.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="nhan_vien_id" value="{{ $nhanVien->id }}">
                        <input type="hidden" name="thang" value="{{ $thang }}">
                        
                        <div class="mb-3">
                            <label for="so_ngay_cong" class="form-label">Số ngày công</label>
                            <input type="number" class="form-control" id="so_ngay_cong" name="so_ngay_cong" 
                                   min="0" max="31" step="0.5" value="0" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="so_gio_tang_ca" class="form-label">Giờ tăng ca</label>
                            <input type="number" class="form-control" id="so_gio_tang_ca" name="so_gio_tang_ca" 
                                   min="0" step="0.5" value="0" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="file" class="form-label">File chứng minh (nếu có)</label>
                            <input type="file" class="form-control" id="file" name="file">
                            <div class="form-text">Chỉ chấp nhận file ảnh hoặc PDF, tối đa 5MB</div>
                        </div>
                        
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Lưu lại
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection