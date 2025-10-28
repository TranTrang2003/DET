@extends('layouts.admin')

@section('title', 'Quản Lý Phòng Ban')
@section('page_title', 'Quản Lý Phòng Ban')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-building"></i> Quản Lý Phòng Ban
        </h1>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus"></i> Thêm Phòng Ban
        </button>
    </div>

    <!-- Statistics Card -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Tổng Phòng Ban</h6>
                            <h2 class="mb-0">{{ $tongPhongBan }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-building fa-2x"></i>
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
            <form method="GET" action="{{ route('admin.phong-ban.index') }}">
                <div class="row">
                    <div class="col-md-4">
                        <label for="search" class="form-label">Tìm kiếm</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="Mã phòng ban hoặc Tên phòng ban" 
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Tìm kiếm
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Danh sách phòng ban -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-list"></i> Danh Sách Phòng Ban</h5>
        </div>
        <div class="card-body">
            @if($phongBans->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>STT</th>
                                <th>Mã Phòng Ban</th>
                                <th>Tên Phòng Ban</th>
                                <th>Số Lượng Nhân Viên</th>
                                <th>Ngày Tạo</th>
                                <th>Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($phongBans as $phongBan)
                                <tr>
                                    <td>{{ ($phongBans->currentPage() - 1) * $phongBans->perPage() + $loop->iteration }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $phongBan->ma_phong }}</span>
                                    </td>
                                    <td>{{ $phongBan->ten_phong }}</td>
                                    <td>
                                        <span class="badge {{ ($phongBan->so_luong_nhan_vien ?? 0) > 0 ? 'bg-primary' : 'bg-secondary' }}">
                                            {{ $phongBan->so_luong_nhan_vien ?? 0 }}
                                        </span>
                                    </td>
                                    <td>{{ $phongBan->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <!-- <button class="btn btn-sm btn-warning" 
                                                    onclick="editPhongBan({{ $phongBan->id }}, '{{ addslashes($phongBan->ten_phong) }}')"
                                                    title="Chỉnh sửa">
                                                <i class="fas fa-edit"></i>
                                            </button> -->
                                            <form action="{{ route('admin.phong-ban.destroy', $phongBan->id) }}" 
                                                  method="POST" style="display: inline;"
                                                  onsubmit="return confirm('Bạn có chắc muốn xóa phòng ban này?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Xóa">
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
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <small class="text-muted">
                            Hiển thị {{ $phongBans->firstItem() }} - {{ $phongBans->lastItem() }} của {{ $phongBans->total() }} phòng ban
                        </small>
                    </div>
                    <div>
                        {{ $phongBans->withQueryString()->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-building fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Không tìm thấy phòng ban nào</h5>
                    <p class="text-muted">Hãy tạo phòng ban đầu tiên của bạn!</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                        <i class="fas fa-plus"></i> Thêm Phòng Ban
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Thêm Phòng Ban -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus"></i> Thêm Phòng Ban</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.phong-ban.store') }}" method="POST" id="addForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="ten_phong" class="form-label">Tên Phòng Ban <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="ten_phong" name="ten_phong" required>
                        @error('ten_phong')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Thêm Phòng Ban</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Chỉnh Sửa Phòng Ban -->
<!-- <div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit"></i> Chỉnh Sửa Phòng Ban</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_ten_phong" class="form-label">Tên Phòng Ban <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_ten_phong" name="ten_phong" required>
                        @error('ten_phong')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Cập Nhật</button>
                </div>
            </form>
        </div>
    </div>
</div> -->
@endsection

@section('scripts')
<script>
// function editPhongBan(id, tenPhong) {
//     console.log('Editing:', id, tenPhong);
    
//     const editForm = document.getElementById('editForm');
//     const editTenPhong = document.getElementById('edit_ten_phong');
    
//     if (!editForm || !editTenPhong) {
//         console.error('Không tìm thấy form hoặc input cần thiết');
//         return;
//     }
    
//     // Cập nhật action URL
//     editForm.action = "{{ route('admin.phong-ban.update', '') }}/" + id;
//     editTenPhong.value = tenPhong;
    
//     // Khởi tạo và hiển thị modal
//     const editModal = new bootstrap.Modal(document.getElementById('editModal'));
//     editModal.show();
// }

// Handle form submission with AJAX
$(document).ready(function() {
    // Edit form submission
    $('#editForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    // Hiển thị thông báo thành công
                    alert('Cập nhật thành công!');
                    // Tải lại trang để cập nhật dữ liệu
                    window.location.reload();
                }
            },
            error: function(xhr) {
                console.error('Lỗi:', xhr.responseText);
                alert('Có lỗi xảy ra: ' + (xhr.responseJSON?.message || 'Lỗi không xác định'));
            }
        });
    });
});

    // Add form submission
    $('#addForm').on('submit', function(e) {
        e.preventDefault();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if(response.success) {
                    $('#addModal').modal('hide');
                    window.location.reload();
                }
            },
            error: function(xhr) {
                const errors = xhr.responseJSON?.errors;
                if (errors) {
                    let errorMessage = '';
                    for (const [key, value] of Object.entries(errors)) {
                        errorMessage += value[0] + '\n';
                    }
                    alert(errorMessage);
                } else {
                    alert('Có lỗi xảy ra: ' + (xhr.responseJSON?.message || 'Lỗi không xác định'));
                }
            }
        });
    });
});
</script>
@endsection