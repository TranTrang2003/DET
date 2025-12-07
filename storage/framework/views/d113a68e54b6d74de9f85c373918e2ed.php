<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Chủ - Công Ty Dệt May DenTa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background:rgb(39, 110, 180);
        }
        .hero-section {
            background: linear-gradient(135deg,rgb(22, 57, 215) 0%,rgb(52, 175, 17) 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
        }
        .hero-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .hero-subtitle {
            font-size: 1.3rem;
            opacity: 0.9;
        }
        .company-gallery {
            padding: 60px 0;
            background: white;
        }
        .gallery-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 50px;
        }
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .gallery-item {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            background: white;
            position: relative;
        }
        .gallery-item:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }
        .gallery-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        .gallery-item:hover img {
            transform: scale(1.1);
        }
        
        /* Bố cục 2 cột mới cho phần tuyển dụng */
        .job-section {
            padding: 60px 0;
            background: #f8f9fa;
        }
        .job-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .job-main {
            padding: 40px;
        }
        .job-sidebar {
            background: linear-gradient(135deg,rgb(119, 75, 5) 0%,rgb(97, 157, 37) 100%);
            color: white;
            padding: 40px 30px;
        }
        .company-info {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            backdrop-filter: blur(10px);
        }
        .company-info h3 {
            font-size: 1.3rem;
            margin-bottom: 20px;
            color: #fff;
            border-bottom: 2px solid rgba(255, 255, 255, 0.3);
            padding-bottom: 10px;
        }
        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            font-size: 0.95rem;
        }
        .info-item i {
            width: 20px;
            margin-right: 12px;
            color: #ffd700;
        }
        .apply-deadline {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            border: 2px solid rgba(255, 255, 255, 0.3);
            margin-bottom: 25px;
        }
        .deadline-title {
            font-size: 1.1rem;
            margin-bottom: 10px;
            color: #ffd700;
        }
        .deadline-time {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 5px;
        }

        /* CSS cho phần nội dung chính */
        .job-header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e9ecef;
        }
        .job-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .job-salary {
            font-size: 1.5rem;
            font-weight: 600;
            color: #e74c3c;
            margin-bottom: 20px;
        }
        .job-meta {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
        }
        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 1rem;
            color: #6c757d;
        }
        .meta-item i {
            color: #ffa726;
        }
        .job-section-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #ffa726;
        }
        .job-description, .job-requirements {
            margin-bottom: 30px;
        }
        .job-description ul, .job-requirements ul {
            padding-left: 20px;
        }
        .job-description li, .job-requirements li {
            margin-bottom: 10px;
            line-height: 1.6;
        }
        .benefits-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        .benefit-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            background: #f8f9fa;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .benefit-item:hover {
            background: #e9ecef;
            transform: translateY(-2px);
        }
        .benefit-item i {
            color: #ffa726;
            font-size: 1.2rem;
            width: 20px;
        }
        .apply-section {
            text-align: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid #e9ecef;
        }
        .btn-apply {
            display: inline-block;
            padding: 15px 40px;
            background: linear-gradient(135deg,rgb(11, 42, 127) 0%,rgb(26, 121, 65) 100%);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(255, 167, 39, 0.3);
        }
        .btn-apply:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .job-container {
                grid-template-columns: 1fr;
                margin: 0 20px;
            }
            .job-main, .job-sidebar {
                padding: 20px;
            }
            .benefits-list {
                grid-template-columns: 1fr;
            }
            .job-meta {
                flex-direction: column;
                gap: 10px;
            }
            .hero-title {
                font-size: 2rem;
            }
            .gallery-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(135deg,rgb(22, 57, 215) 0%,rgb(52, 175, 17) 100%); padding: 15px 0;">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?php echo e(route('trang_chu')); ?>">
                <i class="fas fa-building me-2"></i>Chào mừng bạn !!!
            </a>
            <div class="ms-auto">
                <a href="<?php echo e(route('dang_nhap')); ?>" class="btn btn-outline-light me-2">
                    <i class="fas fa-sign-in-alt me-1"></i> Đăng Nhập
                </a>
                <a href="<?php echo e(route('dang-ky')); ?>" class="btn btn-light">
                    <i class="fas fa-user-plus me-1"></i> Đăng Ký
                </a>
            </div>
        </div>
    </nav>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title">Công Ty Cổ phần Dệt </h1>
            <p class="hero-subtitle">Chất lượng tạo nên thương hiệu - Uy tín xây dựng tương lai</p>
        </div>
    </section>

    <!-- Company Gallery -->
    <section class="company-gallery">
        <div class="container">
            <h2 class="gallery-title">Hình ảnh công ty</h2>
            <div class="gallery-grid">
                <div class="gallery-item">
                    <img src="/images/nha_xuong.jpg" alt="Nhà xưởng sản xuất">
                </div>
                <div class="gallery-item">
                    <img src="/images/day_chuyen.jpg" alt="Dây chuyền sản xuất">
                </div>
                <div class="gallery-item">
                    <img src="/images/san_pham.jpg" alt="Sản phẩm hoàn thiện">
                </div>
                <div class="gallery-item">
                    <img src="/images/doi_ngu.jpg" alt="Đội ngũ nhân viên">
                </div>
            </div>
        </div>
    </section>

    <!-- Job Section -->
    <section class="job-section">
        <div class="job-container">
            <!-- Cột chính - Nội dung tuyển dụng -->
            <div class="job-main">
                <div class="job-header">
                    <h2 class="job-title">CÔNG NHÂN MAY CÔNG NGHỆ CAO</h2>
                    <p class="job-salary">7,000,000 - 15,000,000 VNĐ</p>
                    <div class="job-meta">
                        <div class="meta-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>TPHCM</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-users"></i>
                            <span>1000 người</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-calendar-alt"></i>
                            <span>30/09/2025</span>
                        </div>
                    </div>
                </div>
                
                <div class="job-content">
                    <div class="job-description">
                        <h3 class="job-section-title">Mô tả công việc</h3>
                        <p><strong>CHI TIẾT CÔNG VIỆC</strong></p>
                        <ul>
                            <li>Vận hành máy may công nghiệp, máy cắt vải</li>
                            <li>Thực hiện các công đoạn may, cắt, hoàn thiện sản phẩm dệt may</li>
                            <li>Kiểm tra chất lượng sản phẩm trước khi xuất xưởng</li>
                            <li>Bảo quản và bảo dưỡng máy móc, thiết bị sản xuất</li>
                            <li>Tuân thủ quy trình an toàn lao động</li>
                            <li>Làm việc theo dây chuyền sản xuất hiện đại</li>
                        </ul>
                        
                        <p><strong>THỜI GIAN LÀM VIỆC:</strong></p>
                        <ul>
                            <li>Giờ làm việc: 7h00 - 19h00 (Nghỉ trưa 1 tiếng)</li>
                            <li>Lương cơ bản: 7tr + thưởng </li>
                            <li>Lương kinh nghiệm: 12tr - 15tr + thưởng KPI</li>
                        </ul>
                    </div>
                    
                    <div class="job-requirements">
                        <h3 class="job-section-title">Yêu cầu</h3>
                        <ul>
                            <li>Từ 18-45 tuổi, sức khỏe tốt</li>
                            <li>Không yêu cầu bằng cấp, có kinh nghiệm may là lợi thế</li>
                            <li>Trung thực, chăm chỉ, có tinh thần trách nhiệm</li>
                            <li>Khả năng làm việc nhóm và chịu áp lực công việc</li>
                            <li><strong>Ưu tiên:</strong> Ứng viên đã từng làm trong ngành dệt may</li>
                            <li><strong>Lưu ý:</strong> Tuyển dụng trực tiếp, không thu bất kỳ chi phí nào</li>
                        </ul>
                    </div>
                    
                    <div>
                        <h3 class="job-section-title">Quyền lợi được hưởng</h3>
                        <div class="benefits-list">
                            <div class="benefit-item">
                                <i class="fas fa-medal"></i>
                                <span>Thưởng Năng Suất</span>
                            </div>
                            <div class="benefit-item">
                                <i class="fas fa-chart-line"></i>
                                <span>Thưởng KPI</span>
                            </div>
                            <div class="benefit-item">
                                <i class="fas fa-gift"></i>
                                <span>Thưởng Lễ-Tết</span>
                            </div>
                            <div class="benefit-item">
                                <i class="fas fa-coins"></i>
                                <span>Thưởng Tháng 13</span>
                            </div>
                            <div class="benefit-item">
                                <i class="fas fa-utensils"></i>
                                <span>Suất ăn ca miễn phí</span>
                            </div>
                            <div class="benefit-item">
                                <i class="fas fa-bus"></i>
                                <span>Phương tiện đưa rước</span>
                            </div>
                            <div class="benefit-item">
                                <i class="fas fa-shield-alt"></i>
                                <span>BHXH, BHYT, BHTN</span>
                            </div>
                            <div class="benefit-item">
                                <i class="fas fa-home"></i>
                                <span>Hỗ trợ nhà ở (nếu cần)</span>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            
            <!-- Cột phụ - Thông tin công ty -->
            <div class="job-sidebar">
                <div class="apply-deadline">
                    <div class="deadline-title">Bạn có đang quan tâm đến công việc này?</div>
                    <div class="deadline-time">Còn 30 ngày nữa để nộp đơn</div>
                </div>
                
                <div class="company-info">
                  
                        <h3 class="job-section-title">Bạn có muốn gia nhập đội ngũ của chúng tôi?</h3>
                        <a href="<?php echo e(route('dang-ky')); ?>" class="btn-apply">                            <i class="fas fa-paper-plane me-2"></i>
                            Ứng Tuyển Ngay
                        </a>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-eye"></i>
                        <span><strong>Tổng quan</strong></span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-briefcase"></i>
                        <span>Việc làm: 2</span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-users"></i>
                        <span>Quy mô: 200+</span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-user-tie"></i>
                        <span>Liên hệ: Nguyệt Trang</span>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>11L Cầu Xéo, Tân Sơn Nhì, Tân Phú, Hcm</span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-globe"></i>
                        <span>Website: Chưa cập nhật</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\xampp\htdocs\DET\resources\views/trangchu.blade.php ENDPATH**/ ?>