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
            <a href="{{ route('trang_chu') }}" class="back-link">
                <i class="fas fa-arrow-left me-1"></i> Quay lại trang chủ
            </a>
            
            @if(session('success'))
                <div class="alert alert-success" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                </div>
            @endif
            
            <form method="POST" action="{{ route('ung-tuyen.store') }}" enctype="multipart/form-data" id="registrationForm">
                @csrf
                
                <!-- Thông tin cá nhân -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-user me-2"></i>Thông tin cá nhân
                    </h3>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="ho_ten" class="form-label">Họ tên <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('ho_ten') is-invalid @enderror" 
                                   id="ho_ten" name="ho_ten" value="{{ old('ho_ten') }}" required>
                            @error('ho_ten')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="ngay_sinh" class="form-label">Ngày sinh <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('ngay_sinh') is-invalid @enderror" 
                                   id="ngay_sinh" name="ngay_sinh" value="{{ old('ngay_sinh') }}" required>
                            @error('ngay_sinh')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="gioi_tinh" class="form-label">Giới tính <span class="text-danger">*</span></label>
                            <select class="form-select @error('gioi_tinh') is-invalid @enderror" 
                                    id="gioi_tinh" name="gioi_tinh" required>
                                <option value="">Chọn giới tính</option>
                                <option value="nam" {{ old('gioi_tinh') == 'nam' ? 'selected' : '' }}>Nam</option>
                                <option value="nu" {{ old('gioi_tinh') == 'nu' ? 'selected' : '' }}>Nữ</option>
                                <option value="khac" {{ old('gioi_tinh') == 'khac' ? 'selected' : '' }}>Khác</option>
                            </select>
                            @error('gioi_tinh')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="sdt" class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control @error('sdt') is-invalid @enderror" 
                                   id="sdt" name="sdt" value="{{ old('sdt') }}" required>
                            @error('sdt')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="dia_chi" class="form-label">Địa chỉ <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('dia_chi') is-invalid @enderror" 
                               id="dia_chi" name="dia_chi" value="{{ old('dia_chi') }}" required>
                        @error('dia_chi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="cccd" class="form-label">Số CCCD/CMND <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('cccd') is-invalid @enderror" 
                                   id="cccd" name="cccd" value="{{ old('cccd') }}" required>
                            @error('cccd')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
    
                    <!-- Trường upload CV -->
                    <div class="mb-3">
                        <label for="cv" class="form-label">Tải lên CV (PDF/DOC/DOCX) <span class="text-danger">*</span></label>
                        <input type="file" class="form-control @error('cv') is-invalid @enderror" 
                            id="cv" name="cv" accept=".pdf,.doc,.docx" required>
                        <div class="form-text">Chỉ chấp nhận file PDF, DOC hoặc DOCX, tối đa 5MB</div>
                        @error('cv')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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
                            <select class="form-select @error('trinh_do') is-invalid @enderror" 
                                    id="trinh_do" name="trinh_do" required>
                                <option value="">Chọn trình độ</option>
                                <option value="Trung học cơ sở" {{ old('trinh_do') == 'Trung học cơ sở' ? 'selected' : '' }}>Trung học cơ sở</option>
                                <option value="Trung học phổ thông" {{ old('trinh_do') == 'Trung học phổ thông' ? 'selected' : '' }}>Trung học phổ thông</option>
                                <option value="Trung cấp" {{ old('trinh_do') == 'Trung cấp' ? 'selected' : '' }}>Trung cấp</option>
                                <option value="Cao đẳng" {{ old('trinh_do') == 'Cao đẳng' ? 'selected' : '' }}>Cao đẳng</option>
                                <option value="Đại học" {{ old('trinh_do') == 'Đại học' ? 'selected' : '' }}>Đại học</option>
                                <option value="Sau đại học" {{ old('trinh_do') == 'Sau đại học' ? 'selected' : '' }}>Sau đại học</option>
                            </select>
                            @error('trinh_do')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div> -->
                        
                        <div class="col-md-6 mb-3">
                        <label for="vi_tri_ung_tuyen" class="form-label">Vị trí ứng tuyển <span class="text-danger">*</span></label>
                            <select class="form-select @error('vi_tri_ung_tuyen') is-invalid @enderror" 
                                    id="vi_tri_ung_tuyen" name="vi_tri_ung_tuyen" required>
                                <option value="">Chọn vị trí ứng tuyển</option>
                                <option value="Nhân viên" {{ old('vi_tri_ung_tuyen') == 'Nhân viên' ? 'selected' : '' }}>Nhân viên</option>
                                <option value="Trưởng phòng" {{ old('vi_tri_ung_tuyen') == 'Trưởng phòng' ? 'selected' : '' }}>Trưởng phòng</option>
                            </select>
                            @error('vi_tri_ung_tuyen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kinh_nghiem" class="form-label">Kinh nghiệm <span class="text-danger">*</span></label>
                            <select class="form-select @error('kinh_nghiem') is-invalid @enderror" 
                                    id="kinh_nghiem" name="kinh_nghiem" required>
                                <option value="">Chọn kinh nghiệm</option>
                                <option value="Chưa có kinh nghiệm" {{ old('kinh_nghiem') == 'Chưa có kinh nghiệm' ? 'selected' : '' }}>Chưa có kinh nghiệm</option>
                                <option value="Dưới 1 năm" {{ old('kinh_nghiem') == 'Dưới 1 năm' ? 'selected' : '' }}>Dưới 1 năm</option>
                                <option value="1-2 năm" {{ old('kinh_nghiem') == '1-2 năm' ? 'selected' : '' }}>1-2 năm</option>
                                <option value="2-3 năm" {{ old('kinh_nghiem') == '2-3 năm' ? 'selected' : '' }}>2-3 năm</option>
                                <option value="3-5 năm" {{ old('kinh_nghiem') == '3-5 năm' ? 'selected' : '' }}>3-5 năm</option>
                                <option value="Trên 5 năm" {{ old('kinh_nghiem') == 'Trên 5 năm' ? 'selected' : '' }}>Trên 5 năm</option>
                            </select>
                            @error('kinh_nghiem')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="ghi_chu" class="form-label">Ghi chú thêm</label>
                        <textarea class="form-control @error('ghi_chu') is-invalid @enderror" 
                                  id="ghi_chu" name="ghi_chu" rows="3">{{ old('ghi_chu') }}</textarea>
                        @error('ghi_chu')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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
</html>