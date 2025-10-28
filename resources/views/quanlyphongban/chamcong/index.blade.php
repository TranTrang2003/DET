@extends('layouts.quanlyphongban')

@section('title', 'Danh sách chấm công')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-calendar-check me-2"></i> Danh Sách Chấm Công
        </h1>
        <div class="d-flex align-items-center">
            <div class="input-group me-3" style="width: 250px;">
                <input type="month" 
                       class="form-control" 
                       id="filterMonth" 
                       value="{{ request('thang', \Carbon\Carbon::now()->format('Y-m')) }}"
                       onchange="filterByMonth(this.value)">
                <button class="btn btn-warning" type="button" onclick="showImportModal()">
                    <i class="fas fa-file-import me-1"></i> Import 
                </button>
            </div>
            
        </div>
    </div>

    <!-- Thống kê -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Tổng Nhân Viên</h6>
                            <h2 class="mb-0">{{ $nhanViens->total() }}</h2>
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
                            <h6 class="card-title">Đã Chấm Công</h6>
                            <h2 class="mb-0">{{ $daChamCong ?? 0 }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Chưa Chấm Công</h6>
                            <h2 class="mb-0">{{ $chuaChamCong ?? 0 }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clock fa-2x"></i>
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
            <form method="GET" action="{{ route('quanlyphongban.chamcong.index') }}">
                <input type="hidden" name="thang" value="{{ request('thang', \Carbon\Carbon::now()->format('Y-m')) }}">
                <div class="row">
                    <div class="col-md-8">
                        <label for="search" class="form-label">Tìm kiếm</label>
                        <div class="input-group">
                            <input type="text" 
                                   class="form-control" 
                                   id="search" 
                                   name="search" 
                                   placeholder="Mã nhân viên hoặc Họ tên" 
                                   value="{{ request('search') }}">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-1"></i> Tìm kiếm
                            </button>
                            <a href="{{ route('quanlyphongban.chamcong.index', ['thang' => request('thang')]) }}" 
                               class="btn btn-secondary">
                                <i class="fas fa-redo"></i> Làm mới
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Danh sách chấm công -->
    <div class="card">
        <div class="card-body">
            @if($nhanViens->count() > 0)
                <form method="POST" action="{{ route('quanlyphongban.chamcong.store') }}" id="chamCongForm">
                    @csrf
                    <input type="hidden" name="thang" value="{{ request('thang', \Carbon\Carbon::now()->format('Y-m')) }}">
                    
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>STT</th>
                                    <th>Mã NV</th>
                                    <th>Họ và tên</th>
                                    <th class="text-center">Số ngày công</th>
                                    <th class="text-center">Giờ tăng ca</th>
                                    <th class="text-center">File chứng minh</th>
                                    <th class="text-center">Trạng thái</th>
                                    <th class="text-center">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($nhanViens as $index => $nhanVien)
                                    @php
                                        $chamCong = $nhanVien->chamCongs->first();
                                        $isLocked = $chamCong ? in_array($chamCong->trang_thai, ['cho_duyet', 'da_duyet', 'da_chot']) : false;
                                    @endphp
                                    <tr>
                                        <td>{{ $nhanViens->firstItem() + $index }}</td>
                                        <td>NV{{ str_pad($nhanVien->id, 4, '0', STR_PAD_LEFT) }}</td>
                                        <td>{{ $nhanVien->ho_ten }}</td>
                                        
                                        <!-- Số ngày công -->
                                        <td class="text-center">
                                            @if($isLocked)
                                                {{ $chamCong->so_ngay_cong ?? 0 }}
                                            @else
                                                <input type="number" 
                                                       name="nhan_vien[{{ $nhanVien->id }}][so_ngay_cong]" 
                                                       class="form-control form-control-sm text-center" 
                                                       value="{{ $chamCong->so_ngay_cong ?? 0 }}" 
                                                       min="0" max="31" step="0.5" required>
                                            @endif
                                        </td>
                                        
                                        <!-- Giờ tăng ca -->
                                        <td class="text-center">
                                            @if($isLocked)
                                                {{ $chamCong->so_gio_tang_ca ?? 0 }}
                                            @else
                                                <input type="number" 
                                                       name="nhan_vien[{{ $nhanVien->id }}][so_gio_tang_ca]" 
                                                       class="form-control form-control-sm text-center" 
                                                       value="{{ $chamCong->so_gio_tang_ca ?? 0 }}" 
                                                       min="0" step="0.5" required>
                                            @endif
                                        </td>
                                        
                                         <!-- File chứng minh -->
                                        <td class="text-center">
                                        @if($chamCong && $chamCong->file_path)
                                            @php
                                                $fileIcon = '';
                                                $fileExt = strtolower(pathinfo($chamCong->file_path, PATHINFO_EXTENSION));
                                                
                                                if (in_array($fileExt, ['jpg', 'jpeg', 'png'])) {
                                                    $fileIcon = 'fa-image';
                                                } elseif (in_array($fileExt, ['doc', 'docx'])) {
                                                    $fileIcon = 'fa-file-word';
                                                } else {
                                                    $fileIcon = 'fa-file';
                                                }
                                                
                                                $fileUrl = asset('storage/' . $chamCong->file_path);
                                            @endphp
                                            
                                            <a href="{{ $fileUrl }}" 
                                            target="_blank" 
                                            class="btn btn-sm btn-info"
                                            title="Xem file chứng minh">
                                                <i class="fas {{ $fileIcon }} me-1"></i> Xem file
                                            </a>
                                        @else
                                            <span class="text-muted">Chưa có file</span>
                                        @endif
                                        </td>
                                        
                                        <!-- Trạng thái -->
                                        <td class="text-center">
                                            @if($chamCong)
                                                @switch($chamCong->trang_thai)
                                                    @case('cho_duyet')
                                                        <span class="badge bg-warning">Chờ duyệt</span>
                                                        @break
                                                    @case('da_duyet')
                                                        <span class="badge bg-success">Đã duyệt</span>
                                                        @break
                                                    @case('da_chot')
                                                        <span class="badge bg-secondary">Đã chốt</span>
                                                        @break
                                                    @default
                                                        <span class="badge bg-light text-dark">Nháp</span>
                                                @endswitch
                                            @else
                                                <span class="badge bg-light text-dark">Chưa chấm công</span>
                                            @endif
                                        </td>
                                        
                                        <!-- Thao tác -->
                                        <td class="text-center">
                                            @if($chamCong)
                                                <a href="{{ route('quanlyphongban.chamcong.edit', $chamCong->id) }}" 
                                                   class="btn btn-sm btn-primary" 
                                                   @if($isLocked) disabled @endif
                                                   title="Chỉnh sửa">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="{{ route('quanlyphongban.chamcong.show', $chamCong->id) }}" 
                                                   class="btn btn-sm btn-info"
                                                   title="Xem chi tiết">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            @else
                                                <a href="{{ route('quanlyphongban.chamcong.create', ['nhan_vien_id' => $nhanVien->id, 'thang' => request('thang', \Carbon\Carbon::now()->format('Y-m'))]) }}" 
                                                   class="btn btn-sm btn-success"
                                                   title="Tạo mới chấm công">
                                                    <i class="fas fa-plus"></i>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    @if(!$daGuiDuyet)
                    <div class="mt-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <button type="submit" class="btn btn-primary" name="action" value="save">
                                    <i class="fas fa-save me-1"></i> Lưu thay đổi
                                </button>
                                <button type="button" id="submitForApproval" class="btn btn-success">
                                    <i class="fas fa-paper-plane me-1"></i> Gửi duyệt
                                </button>
                            </div>
                            <div>
                                {{ $nhanViens->appends(request()->query())->links() }}
                            </div>
                        </div>
                    </div>
                    @endif
                </form>
            @else
                <div class="alert alert-info">
                    Không có nhân viên nào trong phòng ban của bạn.
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tải lên file chứng minh</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="importForm" action="{{ route('quanlyphongban.chamcong.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Chọn file chứng minh gốc</label>
                        <div class="input-group">
                            <input type="file" name="file_chung" class="form-control" 
                                   accept=".jpg,.jpeg,.png,.doc,.docx" required>
                        </div>
                        <div id="filePreview" class="mt-2"></div>
                    </div>
                    <input type="hidden" name="thang" value="{{ $thang }}">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary">Tải lên</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.querySelector('input[name="file_chung"]');
    const filePreview = document.getElementById('filePreview');
    
    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;
        
        const fileType = file.type;
        const fileName = file.name;
        const fileSize = (file.size / 1024 / 1024).toFixed(2) + ' MB';
        
        let previewHtml = `
            <div class="card">
                <div class="card-body p-2">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-file me-2" style="font-size: 2rem;"></i>
                        <div>
                            <div class="fw-bold">${fileName}</div>
                            <small class="text-muted">${fileType} • ${fileSize}</small>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        filePreview.innerHTML = previewHtml;
    });
});
</script>
@endpush

@push('scripts')
<script>
// Hàm mở modal import
function showImportModal() {
    $('#importForm')[0].reset();
    $('.form-text').html('Tải lên file Excel (tối đa 5MB)');
    $('#importModal').modal('show');
}

// Xử lý submit form import
$('#importForm').on('submit', function(e) {
    e.preventDefault();
    
    const form = $(this);
    const formData = new FormData(this);
    const url = "{{ route('quanlyphongban.chamcong.import') }}?thang=" + $('#filterMonth').val();
    const loadingToast = toastr.info('Đang xử lý file...', {timeOut: 0, closeButton: false});
    
    // Vô hiệu hóa nút và hiển thị trạng thái loading
    const submitBtn = form.find('button[type="submit"]');
    const originalBtnText = submitBtn.html();
    submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Đang xử lý...');
    
    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            toastr.clear(loadingToast);
            toastr.success(response.message || 'Nhập dữ liệu thành công!');
            $('#importModal').modal('hide');
            
            // Tự động làm mới trang sau 1 giây
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        },
        error: function(xhr) {
            toastr.clear(loadingToast);
            let errorMsg = 'Có lỗi xảy ra khi nhập file';
            
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
            } else if (xhr.responseText) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    errorMsg = response.message || errorMsg;
                } catch (e) {
                    errorMsg = xhr.responseText;
                }
            }
            
            toastr.error(errorMsg);
        },
        complete: function() {
            // Khôi phục trạng thái nút
            submitBtn.prop('disabled', false).html(originalBtnText);
        }
    });
});

// Hiển thị tên file khi chọn
$('#importFile').on('change', function() {
    const fileName = $(this).val().split('\\').pop();
    if (fileName) {
        $(this).next('.form-text').html(`Đã chọn: <strong>${fileName}</strong>`);
    }
});

// Xử lý filter theo tháng
function filterByMonth(month) {
    const url = new URL(window.location.href);
    url.searchParams.set('thang', month);
    window.location.href = url.toString();
}

// Xử lý xuất Excel
function exportExcel() {
    const month = document.getElementById('filterMonth').value;
    window.location.href = "{{ route('quanlyphongban.chamcong.export') }}?thang=" + month;
}

// Xử lý khi chọn file chung
$('#commonFile').on('change', function() {
    const file = this.files[0];
    if (!file) return;
    
    const formData = new FormData();
    formData.append('file', file);
    formData.append('thang', $('input[name="thang"]').val());
    formData.append('_token', '{{ csrf_token() }}');
    
    const loadingToast = toastr.info('Đang tải lên file...', {timeOut: 0, closeButton: false});
    
    $.ajax({
        url: '{{ route("quanlyphongban.chamcong.upload-common-file") }}',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            toastr.clear(loadingToast);
            toastr.success(response.message);
            setTimeout(() => window.location.reload(), 1000);
        },
        error: function(xhr) {
            toastr.clear(loadingToast);
            const errorMsg = xhr.responseJSON?.message || 'Có lỗi xảy ra khi tải lên file';
            toastr.error(errorMsg);
        }
    });
});

// Xác nhận trước khi gửi duyệt
$('#submitForApproval').on('click', function(e) {
    e.preventDefault();
    
    const month = document.getElementById('filterMonth').value;
    const monthName = new Date(month + '-01').toLocaleDateString('vi-VN', {month: 'long', year: 'numeric'});
    
    Swal.fire({
        title: 'Xác nhận gửi duyệt',
        html: `Bạn có chắc chắn muốn gửi chấm công tháng <b>${monthName}</b> lên duyệt?<br><br>
              <small class="text-muted">Sau khi gửi, bạn không thể chỉnh sửa dữ liệu tháng này.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Đồng ý',
        cancelButtonText: 'Hủy',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            const form = $('#chamCongForm');
            form.find('input[name="action"]').remove();
            form.append('<input type="hidden" name="action" value="submit">');
            form.append(`<input type="hidden" name="thang" value="${month}">`);
            form.submit();
        }
    });
});

// Hiển thị thông báo từ session
@if(session('success'))
    toastr.success('{{ session('success') }}');
@endif

@if(session('error'))
    toastr.error('{{ session('error') }}');
@endif
</script>
@endpush

@endsection