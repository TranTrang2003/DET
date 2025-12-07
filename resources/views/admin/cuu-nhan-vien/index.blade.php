@startuml
actor Admin
actor UngVien

participant "Frontend\n\\resources\\views\\admin\\ung-vien\\index.blade.php" as FE
participant "Backend\nDET\\app\\Http\\Controllers\\Admin\\UngVienController.php" as BE
database "Database\n(det: bảng ung_viens)" as DB

' Ứng viên nộp hồ sơ
UngVien -> FE : Nộp hồ sơ trực tuyến
FE -> BE : Gửi hồ sơ mới
BE -> DB : Lưu hồ sơ ứng viên
DB --> BE : Xác nhận
BE -> FE : Thông báo đã lưu
FE -> UngVien : Hiển thị kết quả

' Admin xem danh sách
Admin -> FE : Quản lý ứng viên
FE -> BE : Lấy danh sách
BE -> DB : Truy vấn dữ liệu
DB --> BE : Trả dữ liệu
BE -> FE : Hiển thị danh sách
FE -> Admin : Hiển thị danh sách ứng viên

' Xem chi tiết
Admin -> FE : Chọn ứng viên
FE -> BE : Yêu cầu chi tiết
BE -> DB : Lấy hồ sơ
DB --> BE : Trả dữ liệu
BE -> FE : Hiển thị chi tiết
FE -> Admin : Hiển thị chi tiết

' Cập nhật trạng thái
Admin -> FE : Cập nhật trạng thái
FE -> BE : Gửi trạng thái mới
BE -> DB : Cập nhật trạng thái

' Nếu trạng thái = Hẹn phỏng vấn
BE -> BE : -----> Check: Trạng thái = "Hẹn phỏng vấn"
Admin -> FE : Nhập ngày giờ phỏng vấn
FE -> BE : Gửi lịch phỏng vấn
BE -> UngVien : Gửi email hẹn phỏng vấn

' Nếu trạng thái = Trúng tuyển
BE -> BE : -----> Check: Trạng thái = "Trúng tuyển"
Admin -> FE : Chọn phòng ban
FE -> BE : Gửi yêu cầu gửi email trúng tuyển
BE -> UngVien : Gửi email trúng tuyển

' Chuyển sang nhân viên
FE -> BE : Tạo hồ sơ nhân viên
BE -> DB : Tạo mới nhân viên
DB --> BE : Xác nhận
BE -> FE : Thông báo thành công
FE -> Admin : Hiển thị kết quả
@enduml