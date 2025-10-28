@extends('layouts.quanlyphongban')

@section('title', 'Quản lý hợp đồng')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Danh sách hợp đồng</h3>
                    <a href="{{ route('quanlyphongban.hopdong.index') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Thêm mới
                    </a>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Mã hợp đồng</th>
                                    <th>Nhân viên</th>
                                    <th>Loại hợp đồng</th>
                                    <th>Ngày bắt đầu</th>
                                    <th>Ngày kết thúc</th>
                                    <th>Lương cơ bản</th>
                                    <th>Hệ số lương</th>
                                    <th>Trạng thái</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($hopDongs as $index => $hopDong)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>HD{{ str_pad($hopDong->id, 5, '0', STR_PAD_LEFT) }}</td>
                                        <td>{{ $hopDong->nhanVien->ho_ten ?? 'N/A' }}</td>
                                        <td>{{ $hopDong->loaiHopDong->ten_loai_hop_dong ?? 'N/A' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($hopDong->ngay_bat_dau)->format('d/m/Y') }}</td>
                                        <td>{{ $hopDong->ngay_ket_thuc ? \Carbon\Carbon::parse($hopDong->ngay_ket_thuc)->format('d/m/Y') : 'Không xác định' }}</td>
                                        <td>{{ number_format($hopDong->luong_co_ban) }} VNĐ</td>
                                        <td>{{ $hopDong->he_so_luong }}</td>
                                        <td>
                                            @if($hopDong->trang_thai == 1)
                                                <span class="badge badge-success">Đang hiệu lực</span>
                                            @else
                                                <span class="badge badge-secondary">Hết hiệu lực</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('quanlyphongban.hopdong.index', $hopDong->id) }}" 
                                               class="btn btn-info btn-sm" 
                                               title="Xem chi tiết">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('quanlyphongban.hopdong.index', $hopDong->id) }}" 
                                               class="btn btn-warning btn-sm" 
                                               title="Chỉnh sửa">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('quanlyphongban.hopdong.index', $hopDong->id) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Bạn có chắc chắn muốn xóa hợp đồng này?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Xóa">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center">Không có dữ liệu</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        {{ $hopDongs->links() }}
                    </div>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.table').DataTable({
            "paging": false,
            "lengthChange": false,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Vietnamese.json"
            }
        });
    });
</script>
@endpush