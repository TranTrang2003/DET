@extends('layouts.quanlyphongban')

@section('title', 'Chỉnh sửa chấm công')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">
            <i class="fas fa-edit me-2"></i> Chỉnh sửa chấm công nhân viên
        </h1>
        <div>
            <a href="{{ route('quanlyphongban.chamcong.index', ['thang' => $chamCong->thang]) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <strong>Thông tin chấm công</strong>
                </div>
                <div class="card-body">
                    <form id="editChamCongForm" action="{{ route('quanlyphongban.chamcong.update', $chamCong->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" id="chamCongId" value="{{ $chamCong->id }}">

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Tháng</label>
                                <input type="month" class="form-control" value="{{ $chamCong->thang }}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nhân viên</label>
                                <input type="text" class="form-control" value="{{ optional($chamCong->nhanVien)->ho_ten ?? ('NV#' . $chamCong->nhan_vien_id) }}" disabled>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Số ngày công</label>
                                <input type="number" name="so_ngay_cong" class="form-control" value="{{ $chamCong->so_ngay_cong }}" min="0" max="26" step="0.5" required {{ in_array($chamCong->trang_thai, ['cho_duyet','da_duyet','da_chot']) ? 'disabled' : '' }}>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Số giờ tăng ca</label>
                                <input type="number" name="so_gio_tang_ca" class="form-control" value="{{ $chamCong->so_gio_tang_ca }}" min="0" step="1" required {{ in_array($chamCong->trang_thai, ['cho_duyet','da_duyet','da_chot']) ? 'disabled' : '' }}>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ghi chú</label>
                            <textarea name="ghi_chu" class="form-control" rows="3" {{ in_array($chamCong->trang_thai, ['cho_duyet','da_duyet','da_chot']) ? 'disabled' : '' }}>{{ old('ghi_chu', $chamCong->ghi_chu ?: $chamCong->ly_do) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">File đính kèm (ảnh/Word/Excel/PDF)</label>
                            <input type="file" name="file" class="form-control" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx" {{ in_array($chamCong->trang_thai, ['cho_duyet','da_duyet','da_chot']) ? 'disabled' : '' }}>
                            @if($chamCong->file_path)
                                @php
                                    $paths = explode('|', $chamCong->file_path);
                                @endphp
                                {{-- Bạn có thể hiển thị link file nếu muốn:
                                <div class="mt-2">
                                    @foreach($paths as $p)
                                        <a href="{{ asset('storage/' . $p) }}" target="_blank" class="btn btn-sm btn-outline-info me-2 mb-2">
                                            <i class="fas fa-file"></i> Xem file
                                        </a>
                                    @endforeach
                                </div>
                                --}}
                            @endif
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Lưu thay đổi
                            </button>
                            <button type="button" id="btnSubmitForApproval" class="btn btn-success">
                                <i class="fas fa-paper-plane me-1"></i> Gửi duyệt
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function(){
    const recordId = document.getElementById('chamCongId').value;
    const month = `{{ $chamCong->thang }}`;

    function submitThisRecord() {
        $.ajax({
            url: "{{ route('quanlyphongban.chamcong.submit') }}",
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                id: recordId
            },
            success: function(res){
                toastr.success(res?.message || 'Đã gửi duyệt bản chấm công');
                setTimeout(() => window.location.href = "{{ route('quanlyphongban.chamcong.index') }}?thang="+month, 800);
            },
            error: function(xhr){
                toastr.error(xhr.responseJSON?.message || 'Không thể gửi duyệt');
                $('#btnSubmitForApproval').prop('disabled', false).html('<i class="fas fa-paper-plane me-1"></i> Gửi duyệt');
            }
        });
    }

    $('#btnSubmitForApproval').on('click', function(){
        const btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Đang gửi...');
        // Lưu thay đổi trước (đúng như index: số ngày, số giờ, file) rồi mới gửi duyệt theo id
        const form = $('#editChamCongForm')[0];
        const formData = new FormData(form);
        $.ajax({
            url: "{{ route('quanlyphongban.chamcong.update', $chamCong->id) }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(){
                submitThisRecord();
            },
            error: function(xhr){
                const msg = xhr.responseJSON?.message || 'Lưu thay đổi thất bại, không thể gửi duyệt';
                toastr.error(msg);
                btn.prop('disabled', false).html('<i class="fas fa-paper-plane me-1"></i> Gửi duyệt');
            }
        });
    });
});
</script>
@endpush