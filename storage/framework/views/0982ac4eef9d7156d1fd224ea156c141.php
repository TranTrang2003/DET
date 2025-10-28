<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký ứng tuyển - Công Ty Dệt May</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color:rgb(100, 91, 90);
            --light-gray:rgb(241, 243, 245);
            --dark-gray: #6c757d;
        }
        
        body {
            background-color:rgb(149, 150, 124);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            line-height: 1.6;
        }
        
        .registration-container {
            max-width: 1000px;
            margin: 2rem auto;
            background: white; /* Nền trắng */
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .registration-header {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .registration-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .registration-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 0;
        }
        
        .registration-body {
            padding: 2rem;
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            color: var(--secondary-color);
            text-decoration: none;
            margin-bottom: 1.5rem;
            transition: color 0.3s;
        }
        
        .back-link:hover {
            color: var(--primary-color);
        }
        
        .form-section {
            background: var(--light-gray);
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .section-title {
            color: var(--primary-color);
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--secondary-color);
            display: flex;
            align-items: center;
        }
        
        .section-title i {
            margin-right: 10px;
        }
        
        .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        
        .form-control, .form-select {
            border-radius: 6px;
            padding: 0.6rem 0.75rem;
            border: 1px solidrgb(167, 227, 107);
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
        }
        
        .btn-submit {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
            color: white;
        }
        
        .text-danger {
            color: var(--accent-color) !important;
        }
        
        .alert {
            border-radius: 8px;
            border: none;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        @media (max-width: 768px) {
            .registration-container {
                margin: 0;
                border-radius: 0;
            }
            
            .registration-header {
                padding: 1.5rem 1rem;
            }
            
            .registration-title {
                font-size: 1.5rem;
            }
            
            .registration-body {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="registration-container">
        <div class="registration-header">
            <h1 class="registration-title">
                <i class="fas fa-user-plus me-2"></i>
                Hãy điền thông tin để đăng ký ứng tuyển ngay bạn nhé!
            </h1>
            <p class="registration-subtitle">Công Ty Dệt May - Cơ hội việc làm tốt nhất dành cho bạn</p>
        </div>
        
        <div class="registration-body">
            <a href="<?php echo e(route('trang_chu')); ?>" class="back-link">
                <i class="fas fa-arrow-left me-1"></i> Quay lại trang chủ
            </a>
            
            <?php if(session('success')): ?>
                <div class="alert alert-success" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            
            <?php if(session('error')): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>
            
            <form method="POST" action="<?php echo e(route('ung-tuyen.store')); ?>" enctype="multipart/form-data" id="registrationForm">
                <?php echo csrf_field(); ?>
                
                <!-- Thông tin cá nhân -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-user me-2"></i>Thông tin cá nhân
                    </h3>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="ho_ten" class="form-label">Họ tên <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?php $__errorArgs = ['ho_ten'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="ho_ten" name="ho_ten" value="<?php echo e(old('ho_ten')); ?>" required>
                            <?php $__errorArgs = ['ho_ten'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="ngay_sinh" class="form-label">Ngày sinh <span class="text-danger">*</span></label>
                            <input type="date" class="form-control <?php $__errorArgs = ['ngay_sinh'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="ngay_sinh" name="ngay_sinh" value="<?php echo e(old('ngay_sinh')); ?>" required>
                            <?php $__errorArgs = ['ngay_sinh'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="gioi_tinh" class="form-label">Giới tính <span class="text-danger">*</span></label>
                            <select class="form-select <?php $__errorArgs = ['gioi_tinh'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                    id="gioi_tinh" name="gioi_tinh" required>
                                <option value="">Chọn giới tính</option>
                                <option value="nam" <?php echo e(old('gioi_tinh') == 'nam' ? 'selected' : ''); ?>>Nam</option>
                                <option value="nu" <?php echo e(old('gioi_tinh') == 'nu' ? 'selected' : ''); ?>>Nữ</option>
                                <option value="khac" <?php echo e(old('gioi_tinh') == 'khac' ? 'selected' : ''); ?>>Khác</option>
                            </select>
                            <?php $__errorArgs = ['gioi_tinh'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="sdt" class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control <?php $__errorArgs = ['sdt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="sdt" name="sdt" value="<?php echo e(old('sdt')); ?>" required>
                            <?php $__errorArgs = ['sdt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="dia_chi" class="form-label">Địa chỉ <span class="text-danger">*</span></label>
                        <input type="text" class="form-control <?php $__errorArgs = ['dia_chi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               id="dia_chi" name="dia_chi" value="<?php echo e(old('dia_chi')); ?>" required>
                        <?php $__errorArgs = ['dia_chi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                
                <!-- Thông tin liên hệ -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-envelope me-2"></i>Thông tin liên hệ
                    </h3>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="email" name="email" value="<?php echo e(old('email')); ?>" required>
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="cccd" class="form-label">Số CCCD/CMND <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?php $__errorArgs = ['cccd'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="cccd" name="cccd" value="<?php echo e(old('cccd')); ?>" required>
                            <?php $__errorArgs = ['cccd'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                    
    
                    <!-- Trường upload CV -->
                    <div class="mb-3">
                        <label for="cv" class="form-label">Tải lên CV (PDF/DOC/DOCX) <span class="text-danger">*</span></label>
                        <input type="file" class="form-control <?php $__errorArgs = ['cv'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                            id="cv" name="cv" accept=".pdf,.doc,.docx" required>
                        <div class="form-text">Chỉ chấp nhận file PDF, DOC hoặc DOCX, tối đa 5MB</div>
                        <?php $__errorArgs = ['cv'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                
                <!-- Thông tin ứng tuyển -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-briefcase me-2"></i>Thông tin ứng tuyển
                    </h3>
                    
                    <div class="row">
                        <!-- <div class="col-md-6 mb-3">
                            <label for="trinh_do" class="form-label">Trình độ <span class="text-danger">*</span></label>
                            <select class="form-select <?php $__errorArgs = ['trinh_do'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                    id="trinh_do" name="trinh_do" required>
                                <option value="">Chọn trình độ</option>
                                <option value="Trung học cơ sở" <?php echo e(old('trinh_do') == 'Trung học cơ sở' ? 'selected' : ''); ?>>Trung học cơ sở</option>
                                <option value="Trung học phổ thông" <?php echo e(old('trinh_do') == 'Trung học phổ thông' ? 'selected' : ''); ?>>Trung học phổ thông</option>
                                <option value="Trung cấp" <?php echo e(old('trinh_do') == 'Trung cấp' ? 'selected' : ''); ?>>Trung cấp</option>
                                <option value="Cao đẳng" <?php echo e(old('trinh_do') == 'Cao đẳng' ? 'selected' : ''); ?>>Cao đẳng</option>
                                <option value="Đại học" <?php echo e(old('trinh_do') == 'Đại học' ? 'selected' : ''); ?>>Đại học</option>
                                <option value="Sau đại học" <?php echo e(old('trinh_do') == 'Sau đại học' ? 'selected' : ''); ?>>Sau đại học</option>
                            </select>
                            <?php $__errorArgs = ['trinh_do'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div> -->
                        
                        <div class="col-md-6 mb-3">
                        <label for="vi_tri_ung_tuyen" class="form-label">Vị trí ứng tuyển <span class="text-danger">*</span></label>
                            <select class="form-select <?php $__errorArgs = ['vi_tri_ung_tuyen'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                    id="vi_tri_ung_tuyen" name="vi_tri_ung_tuyen" required>
                                <option value="">Chọn vị trí ứng tuyển</option>
                                <option value="Nhân viên" <?php echo e(old('vi_tri_ung_tuyen') == 'Nhân viên' ? 'selected' : ''); ?>>Nhân viên</option>
                                <option value="Trưởng phòng" <?php echo e(old('vi_tri_ung_tuyen') == 'Trưởng phòng' ? 'selected' : ''); ?>>Trưởng phòng</option>
                            </select>
                            <?php $__errorArgs = ['vi_tri_ung_tuyen'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kinh_nghiem" class="form-label">Kinh nghiệm <span class="text-danger">*</span></label>
                            <select class="form-select <?php $__errorArgs = ['kinh_nghiem'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                    id="kinh_nghiem" name="kinh_nghiem" required>
                                <option value="">Chọn kinh nghiệm</option>
                                <option value="Chưa có kinh nghiệm" <?php echo e(old('kinh_nghiem') == 'Chưa có kinh nghiệm' ? 'selected' : ''); ?>>Chưa có kinh nghiệm</option>
                                <option value="Dưới 1 năm" <?php echo e(old('kinh_nghiem') == 'Dưới 1 năm' ? 'selected' : ''); ?>>Dưới 1 năm</option>
                                <option value="1-2 năm" <?php echo e(old('kinh_nghiem') == '1-2 năm' ? 'selected' : ''); ?>>1-2 năm</option>
                                <option value="2-3 năm" <?php echo e(old('kinh_nghiem') == '2-3 năm' ? 'selected' : ''); ?>>2-3 năm</option>
                                <option value="3-5 năm" <?php echo e(old('kinh_nghiem') == '3-5 năm' ? 'selected' : ''); ?>>3-5 năm</option>
                                <option value="Trên 5 năm" <?php echo e(old('kinh_nghiem') == 'Trên 5 năm' ? 'selected' : ''); ?>>Trên 5 năm</option>
                            </select>
                            <?php $__errorArgs = ['kinh_nghiem'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="ghi_chu" class="form-label">Ghi chú thêm</label>
                        <textarea class="form-control <?php $__errorArgs = ['ghi_chu'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                  id="ghi_chu" name="ghi_chu" rows="3"><?php echo e(old('ghi_chu')); ?></textarea>
                        <?php $__errorArgs = ['ghi_chu'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                
                
                <div class="text-center">
                    <button type="submit" class="btn btn-submit">
                        <i class="fas fa-paper-plane me-2"></i>
                        Gửi Đơn Ứng Tuyển
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Xử lý upload file
        const fileInput = document.getElementById('cv');
        const maxFileSize = 5 * 1024 * 1024; // 5MB
        const allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Kiểm tra loại file
                if (!allowedTypes.includes(file.type)) {
                    alert('Chỉ chấp nhận file PDF hoặc Word (DOC/DOCX)');
                    this.value = '';
                    return;
                }
                
                // Kiểm tra kích thước file
                if (file.size > maxFileSize) {
                    alert('Kích thước file không được vượt quá 5MB');
                    this.value = '';
                    return;
                }
            }
        });

        // Xử lý submit form
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            // Kiểm tra xem đã chọn file chưa
            if (!fileInput.files || fileInput.files.length === 0) {
                e.preventDefault();
                alert('Vui lòng tải lên CV của bạn');
                return;
            }
        });
    </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\DET\resources\views/dangky.blade.php ENDPATH**/ ?>