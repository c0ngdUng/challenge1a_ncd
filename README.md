# Challenge 1A - Lớp mình

Ứng dụng quản lý một lớp học bằng PHP thuần và MySQL, không dùng framework.

## Thành phần

| Đường dẫn | Công dụng |
| --- | --- |
| app/ | Kết nối database, xác thực, phân quyền, xử lý dữ liệu và upload |
| views/ | Giao diện các trang |
| public/ | Document root; index.php, CSS, JavaScript, favicon và font local |
| database/schema.sql | Cấu trúc database |
| database/seed.sql | Bốn tài khoản và dữ liệu mẫu |
| database/challenge1_ncd.sql | Bản schema + seed gộp để import vào database trống |
| database/fixtures/ | File đề bài và tác phẩm tương ứng dữ liệu mẫu |
| scripts/setup.php | Tạo bảng, nâng cấp schema và khởi tạo dữ liệu/file mẫu |
| scripts/migrate.php | Nâng cấp schema của database đã tồn tại |
| scripts/seed_files.php | Đưa file mẫu vào storage khi setup |
| deploy/ | Cấu hình Apache, PHP và script khởi động Docker |
| storage/ | Nơi ứng dụng tạo upload và session khi chạy |
| .env.example | Cấu hình mẫu; sao chép thành .env trước khi chạy local |
| Dockerfile, compose.yaml | Chạy PHP/Apache và MySQL bằng Docker |
| railway.json | Cấu hình build và healthcheck cho Railway |

## Chức năng

- Giáo viên thêm, sửa, xóa sinh viên với username, mật khẩu, họ tên, email, điện thoại.
- Sinh viên sửa email, điện thoại và mật khẩu của mình; không tự sửa username/họ tên.
- Thành viên đã đăng nhập xem danh sách/hồ sơ và gửi lời nhắn trên hồ sơ người khác; chỉ người gửi sửa/xóa tin của mình.
- Giáo viên upload đề bài; sinh viên tải đề, nộp và nộp lại đúng bài tập.
- Chỉ giáo viên xem danh sách bài nộp cả lớp; sinh viên chỉ tải được bài của chính mình.
- Giáo viên tạo challenge bằng gợi ý và file TXT; sinh viên nhập đúng tên file để đọc nội dung. 


## Bốn tài khoản theo yêu cầu

| Vai trò | Tài khoản | Mật khẩu |
| --- | --- | --- |
| Giáo viên | teacher1 | 123456a@A |
| Giáo viên | teacher2 | 123456a@A |
| Sinh viên | student1 | 123456a@A |
| Sinh viên | student2 | 123456a@A |
