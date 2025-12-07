<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thông báo trúng tuyển của Công ty Cổ Phần Dệt</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; background: #f6f9fc; margin: 0; padding: 40px; }
        .mail-container { background: #fff; padding: 30px; border-radius: 10px; max-width: 600px; margin: auto; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .header { text-align: center; }
        .header img { height: 60px; margin-bottom: 10px; }
        .content { color: #333; line-height: 1.6; }
        .footer { text-align: center; font-size: 13px; color: #777; margin-top: 20px; }
        .highlight { color: #28a745; font-weight: bold; }
    </style>
</head>
<body>
    <div class="mail-container">
        <div class="header">
            <img src="<?php echo e(asset('images/kim.png')); ?>" alt="Logo Công ty" style="max-width: 200px;">
            <h2>Thông báo trúng tuyển của Công ty Cổ Phần Dệt</h2>
        </div>

        <div class="content">
            <p>Xin chào <strong><?php echo e($hoTen); ?></strong>,</p>
            <p>Chúc mừng bạn đã <span class="highlight">trúng tuyển</span> vị trí <strong><?php echo e($viTri); ?></strong> tại Công ty Cổ Phần Dệt.</p>
            <p>Vui lòng phản hồi email này để xác nhận bạn đồng ý nhận việc.</p>
            <p>Phòng Nhân sự sẽ liên hệ lại với bạn trong thời gian sớm nhất để hướng dẫn thủ tục nhận việc.</p>

            <p>Trân trọng,<br><strong>Phòng Nhân sự - Công ty CP Dệt</strong></p>
        </div>

        <div class="footer">
            &copy; <?php echo e(date('Y')); ?> Công ty CP Dệt. Mọi quyền được bảo lưu.
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\DET\resources\views/emails/trung_tuyen.blade.php ENDPATH**/ ?>