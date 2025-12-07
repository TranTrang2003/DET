

<?php $__env->startSection('title', 'Danh sách nhân viên phòng ban'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
        <div class="d-sm-flex align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Quản lý lương nhân viên</h1>
        <div class="ms-auto d-flex gap-2">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalKhauTru">
                <i class="fas fa-minus-circle me-1"></i> Ứng lương
            </button>
            <a href="<?php echo e(route('admin.luong.export-all', ['month' => $selectedMonth])); ?>" class="btn btn-outline-success">
                <i class="fas fa-file-excel me-1"></i> Xuất lương
            </a>
        </div>
</div>

    <!-- Thống kê -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(45deg, #1d8ea4ff); color: white; border-radius: 10px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase font-weight-bold" style="font-size: 0.8rem; opacity: 0.9; color: white !important;">
                                Tổng lương tháng</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php echo e(number_format($tongTatCa)); ?> VND
                        </div>
                    </div>
                    <div>
                        <i class="fas fa-coins fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Thống kê theo từng phòng ban -->
    <?php $__currentLoopData = $tongTheoPhongBan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phongBan => $tongLuong): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(45deg, #7c2206ff); color: white; border-radius: 10px;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase font-weight-bold" style="font-size: 0.8rem; opacity: 0.9; color: white !important;">
                            <?php echo e($phongBan); ?></div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php echo e(number_format($tongLuong)); ?> VND
                        </div>
                    </div>
                    <div>
                        <i class="fas fa-building fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


    <!-- Filters -->
    <div class="card shadow mb-4">
        <div class="card-body">
    <form action="<?php echo e(route('quanlyphongban.luong.index')); ?>" method="GET" class="row gy-2 gx-3 align-items-center">
                <div class="col-sm-3">
                    <label for="month" class="form-label">Chọn tháng</label>
                    <input type="month" class="form-control" id="month" name="month" value="<?php echo e($selectedMonth); ?>">
                </div>
                <div class="col-sm-3">
                    <label for="ma_nhan_vien" class="form-label">Mã nhân viên</label>
                    <input type="text" class="form-control" id="ma_nhan_vien" name="ma_nhan_vien" value="<?php echo e($maNhanVien); ?>" placeholder="VD: NV0001">
                </div>
                <div class="col-sm-3">
                    <label for="birthday_only" class="form-label">Nhân viên có sinh nhật trong tháng</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="birthday_only" name="birthday_only" <?php echo e($birthdayOnly ? 'checked' : ''); ?>>
                        <label class="form-check-label" for="birthday_only">Chỉ hiển thị</label>
                    </div>
                </div>
                <div class="col-sm-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search me-1"></i> Lọc</button>
                    <a href="<?php echo e(route('quanlyphongban.luong.index')); ?>" class="btn btn-outline-secondary"><i class="fas fa-rotate-left me-1"></i> Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table id="dataTable" class="table table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>STT</th>
                            <th>Mã NV</th>
                            <th>Họ tên</th>
                            <th>Ngày sinh</th>
                            <th class="text-center">Tháng</th>
                            <th class="text-end">Thưởng</th>
                            <th class="text-end">Ứng lương</th>
                            <th class="text-end">Thực lãnh</th>
                            <th class="text-center">Đã nhận</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $__currentLoopData = $luongThang; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $luong): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                    <td><?php echo e($index + 1); ?></td>
                    <td><?php echo e($luong['ma_nv']); ?></td>
                    <td><?php echo e($luong['nhan_vien']->ho_ten); ?></td>
                    <td><?php echo e($luong['nhan_vien']->ngay_sinh ? \Carbon\Carbon::parse($luong['nhan_vien']->ngay_sinh)->format('d-m-Y') : ''); ?></td>
                    <!-- <td><?php echo e($luong['phong_ban'] ?? 'Chưa xác định'); ?></td> -->
                    <td class="text-center"><?php echo e(date('m/Y', strtotime($luong['thang'].'-01'))); ?></td>
                    <td class="text-end"><?php echo e(number_format($luong['thuong'])); ?></td>
                    <td class="text-end"><?php echo e(number_format($luong['khau_tru'])); ?></td>
                    <td class="text-end"><span class="fw-semibold"><?php echo e(number_format($luong['thuc_lanh'])); ?> VND</span></td>
                    <td class="text-center">
                        <input type="checkbox"
                            class="chk-da-nhan"
                            data-nv="<?php echo e($luong['nhan_vien']->id); ?>"
                            data-thang="<?php echo e($selectedMonth); ?>"
                            <?php echo e(!empty($luong['da_nhan']) ? 'checked disabled' : ''); ?>>
                    </td>
                    <td class="text-center">
                        <a href="<?php echo e(route('quanlyphongban.luong.show', ['luong' => $luong['nhan_vien']->id, 'month' => $selectedMonth])); ?>" class="btn btn-sm btn-info" title="Xem chi tiết lương">
                        <i class="fas fa-eye"></i>
                        </a>
                    </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                    <tfoot>
                        <tr class="fw-semibold">
                            <td colspan="7" class="text-end">Tổng cộng:</td>
                            <td class="text-end"><?php echo e(number_format($tongTatCa)); ?></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <!-- Modal Thêm Khấu Trừ -->
    <div class="modal fade" id="modalKhauTru" tabindex="-1" aria-labelledby="modalKhauTruLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalKhauTruLabel">Ứng lương</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo e(route('admin.luong.khau-tru.store')); ?>" id="formKhauTru">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Mã nhân viên</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" name="ma_nhan_vien" id="kt_ma_nhan_vien" placeholder="VD: NV0001" required>
                                    <button type="button" class="btn btn-outline-secondary" id="btnTimNV">Tìm</button>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Họ tên</label>
                                <input type="text" class="form-control" id="kt_ho_ten" disabled>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Phòng ban</label>
                                <input type="text" class="form-control" id="kt_phong_ban" disabled>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Ngày sinh</label>
                                <input type="text" class="form-control" id="kt_ngay_sinh" placeholder="dd-mm-YYYY" disabled>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tháng ứng lương</label>
                                <input type="month" class="form-control" name="thang" id="kt_thang" value="<?php echo e($selectedMonth); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Số tiền ứng lương (VND)</label>
                                <input type="number" class="form-control" name="so_tien" id="kt_so_tien" min="0" step="1000" placeholder="0" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Lý do (không bắt buộc)</label>
                                <input type="text" class="form-control" name="ly_do" id="kt_ly_do" placeholder="Ứng lương, phạt,...">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-primary">Lưu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<?php $__env->stopPush(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
  window.QLPB = {
    markUrl: "<?php echo e(route('quanlyphongban.luong.mark-received')); ?>",
    csrf: "<?php echo e(csrf_token()); ?>"
  };

  document.querySelectorAll('.chk-da-nhan').forEach(chk => {
    chk.addEventListener('change', async (e) => {
      const el = e.target;
      // Không cho bỏ tick
      if (!el.checked) { el.checked = false; return; }
      el.disabled = true;
      try {
        const res = await fetch(window.QLPB.markUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': window.QLPB.csrf,
            'Accept': 'application/json'
          },
          body: JSON.stringify({
            nhan_vien_id: el.dataset.nv,
            thang: el.dataset.thang
          })
        });
        if (!res.ok) throw new Error('Update failed');
        // thành công: giữ disabled
      } catch (err) {
        el.disabled = false;
        el.checked = false;
        alert('Cập nhật thất bại, vui lòng thử lại.');
      }
    });
  });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.quanlyphongban', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/quanlyphongban/luong/index.blade.php ENDPATH**/ ?>