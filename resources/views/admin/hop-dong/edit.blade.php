@extends('layouts.admin')

@section('title', 'Chỉnh sửa Hợp đồng')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Chỉnh sửa Hợp đồng</h1>
    
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-edit me-1"></i>
            Thông tin hợp đồng
        </div>
        <div class="card-body">
            <form action="{{ route('admin.hop-dong.update', $hopDong->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="so_hop_dong" class="form-label">Số hợp đồng</label>
                    <input type="text" class="form-control" value="{{ $hopDong->so_hop_dong }}" readonly>
                </div>
                
                <div class="mb-3">
                    <label for="nhan_vien_id" class="form-label">Nhân viên <span class="text-danger">*</span></label>
                    <select name="nhan_vien_id" id="nhan_vien_id" class="form-select @error('nhan_vien_id') is-invalid @enderror" required>
                        <option value="">-- Chọn nhân viên --</option>
                        @foreach($nhanViens as $nhanVien)
                            <option value="{{ $nhanVien->id }}" {{ $hopDong->nhan_vien_id == $nhanVien->id ? 'selected' : '' }}>
                                {{ $nhanVien->ho_ten }} ({{ $nhanVien->ma_nhan_vien }})
                            </option>
                        @endforeach
                    </select>
                    @error('nhan_vien_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="loai_hop_dong" class="form-label">Loại hợp đồng <span class="text-danger">*</span></label>
                    <select name="loai_hop_dong" id="loai_hop_dong" class="form-select @error('loai_hop_dong') is-invalid @enderror" required>
                        <option value="">-- Chọn loại hợp đồng --</option>
                        @foreach(App\Models\HopDong::$loaiHopDongText as $key => $text)
                            <option value="{{ $key }}" {{ $hopDong->loai_hop_dong == $key ? 'selected' : '' }}>
                                {{ $text }}
                            </option>
                        @endforeach
                    </select>
                    @error('loai_hop_dong')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="ngay_bat_dau" class="form-label">Ngày bắt đầu <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('ngay_bat_dau') is-invalid @enderror" 
                           id="ngay_bat_dau" name="ngay_bat_dau" 
                           value="{{ old('ngay_bat_dau', \Carbon\Carbon::parse($hopDong->ngay_bat_dau)->format('Y-m-d')) }}" required>
                    @error('ngay_bat_dau')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="ngay_ket_thuc" class="form-label">Ngày kết thúc</label>
                    <input type="date" class="form-control @error('ngay_ket_thuc') is-invalid @enderror" 
                           id="ngay_ket_thuc" name="ngay_ket_thuc" 
                           value="{{ old('ngay_ket_thuc', $hopDong->ngay_ket_thuc ? \Carbon\Carbon::parse($hopDong->ngay_ket_thuc)->format('Y-m-d') : '') }}">
                    @error('ngay_ket_thuc')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="muc_luong" class="form-label">Mức lương (VND)</label>
                    <input type="number" class="form-control @error('muc_luong') is-invalid @enderror" 
                           id="muc_luong" name="muc_luong" 
                           value="{{ old('muc_luong', $hopDong->muc_luong) }}" min="0" step="100000">
                    @error('muc_luong')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Trạng thái</label>
                    <div class="form-control bg-light">
                        @if($hopDong->trang_thai == 'dang_hieu_luc')
                            <span class="badge bg-success">{{ $hopDong->ten_trang_thai }}</span>
                        @elseif($hopDong->trang_thai == 'sap_het_han')
                            <span class="badge bg-warning">{{ $hopDong->ten_trang_thai }}</span>
                        @else
                            <span class="badge bg-danger">{{ $hopDong->ten_trang_thai }}</span>
                        @endif
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="ghi_chu" class="form-label">Ghi chú</label>
                    <textarea class="form-control @error('ghi_chu') is-invalid @enderror" 
                              id="ghi_chu" name="ghi_chu" rows="2">{{ old('ghi_chu', $hopDong->ghi_chu) }}</textarea>
                    @error('ghi_chu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.hop-dong.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Quay lại
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Cập nhật
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const loaiHopDong = document.getElementById('loai_hop_dong');
    const ngayBatDau = document.getElementById('ngay_bat_dau');
    const ngayKetThuc = document.getElementById('ngay_ket_thuc');
    const mucLuong = document.getElementById('muc_luong');
    
    // Cập nhật ngày kết thúc dựa trên loại hợp đồng và ngày bắt đầu
    function updateNgayKetThuc() {
        if (!loaiHopDong.value || !ngayBatDau.value) return;
        
        const ngayBatDauValue = new Date(ngayBatDau.value);
        let ngayKetThucValue = new Date(ngayBatDauValue);
        
        switch(loaiHopDong.value) {
            case 'thu_viec':
                ngayKetThucValue.setMonth(ngayBatDauValue.getMonth() + 3);
                break;
            case '6_thang':
                ngayKetThucValue.setMonth(ngayBatDauValue.getMonth() + 6);
                break;
            case '1_nam':
                ngayKetThucValue.setFullYear(ngayBatDauValue.getFullYear() + 1);
                break;
            case '2_nam':
                ngayKetThucValue.setFullYear(ngayBatDauValue.getFullYear() + 2);
                break;
            case '3_nam':
                ngayKetThucValue.setFullYear(ngayBatDauValue.getFullYear() + 3);
                break;
            case '5_nam':
                ngayKetThucValue.setFullYear(ngayBatDauValue.getFullYear() + 5);
                break;
        }
        
        ngayKetThuc.value = ngayKetThucValue.toISOString().split('T')[0];
    }
    
    // Cập nhật mức lương dựa trên loại hợp đồng
    function updateMucLuong() {
        const luongTheoLoai = {
            'thu_viec': 5000000,
            '6_thang': 7000000,
            '1_nam': 8000000,
            '2_nam': 9000000,
            '3_nam': 10000000,
            '5_nam': 12000000
        };
        
        if (loaiHopDong.value && !mucLuong.value) {
            mucLuong.value = luongTheoLoai[loaiHopDong.value] || '';
        }
    }
    
    // Gọi hàm khi thay đổi loại hợp đồng hoặc ngày bắt đầu
    loaiHopDong.addEventListener('change', function() {
        updateNgayKetThuc();
        updateMucLuong();
    });
    
    ngayBatDau.addEventListener('change', updateNgayKetThuc);
    
    // Khởi tạo giá trị ban đầu
    updateNgayKetThuc();
    updateMucLuong();
});
</script>
@endpush