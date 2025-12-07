<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thư mời phỏng vấn của Công ty Cổ Phần Dệt</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; background: #f6f9fc; margin: 0; padding: 40px; }
        .mail-container { background: #fff; padding: 30px; border-radius: 10px; max-width: 600px; margin: auto; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .header { text-align: center; }
        .header img { height: 60px; margin-bottom: 10px; }
        .content { color: #333; line-height: 1.6; }
        .footer { text-align: center; font-size: 13px; color: #777; margin-top: 20px; }
        .highlight { color: #007bff; font-weight: bold; }
    </style>
</head>
<body>
    <div class="mail-container">
        <div class="header">
            <!-- <img src="<?php echo e(asset('images/kim.png')); ?>" alt="Logo Công ty" style="max-width: 200px;"> -->
            <h2>Thư mời phỏng vấn của Công ty Cổ Phần Dệt</h2>
        </div>

        <div class="content">
            <p>Xin chào <strong><?php echo e($hoTen); ?></strong>,</p>
            <p>Cảm ơn bạn đã ứng tuyển vị trí <strong><?php echo e($viTri); ?></strong> tại công ty chúng tôi.</p>
            <p>Chúng tôi trân trọng mời bạn tham dự buổi phỏng vấn:</p>
            <ul>
                <li><strong>Thời gian:</strong> <?php echo e(\Carbon\Carbon::parse($ngayPhongVan)->format('H:i d/m/Y')); ?></li>
                <li><strong>Địa điểm:</strong> Văn phòng Công ty , số 123 Nguyễn Văn A, TP.HCM</li>
            </ul>
            <p>Vui lòng phản hồi email này để xác nhận sự tham gia của bạn.</p>

            <p>Trân trọng,<br><strong>Phòng Nhân sự - Công ty CP Dệt</strong></p>
        </div>

        <div class="footer">
            &copy; <?php echo e(date('Y')); ?> Công ty CP Dệt . Mọi quyền được bảo lưu.
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\DET\resources\views/emails/hen_phong_van.blade.php ENDPATH**/ ?>