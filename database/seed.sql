-- Demo data. All four accounts use the mentor-required password 123456a@A.
-- Passwords are stored using password_hash / bcrypt, never as plaintext.
INSERT IGNORE INTO users (id, username, password_hash, full_name, email, phone, role) VALUES
(1, 'teacher1', '$2y$12$f8C5HuX7IjdHObfWCGLUNOHmy4dBa9xZNxptor6Ir2XbVpZLON3qi', 'Nguyễn Hoàng Anh', 'teacher1@lopminh.example', '0901000001', 'teacher'),
(2, 'teacher2', '$2y$12$f8C5HuX7IjdHObfWCGLUNOHmy4dBa9xZNxptor6Ir2XbVpZLON3qi', 'Trần Thu Hà', 'teacher2@lopminh.example', '0901000002', 'teacher'),
(3, 'student1', '$2y$12$f8C5HuX7IjdHObfWCGLUNOHmy4dBa9xZNxptor6Ir2XbVpZLON3qi', 'Nguyễn Minh An', 'student1@lopminh.example', '0902000001', 'student'),
(4, 'student2', '$2y$12$f8C5HuX7IjdHObfWCGLUNOHmy4dBa9xZNxptor6Ir2XbVpZLON3qi', 'Lê Bảo Ngọc', 'student2@lopminh.example', '0902000002', 'student');

INSERT IGNORE INTO assignments (id, teacher_id, title, description, original_name, storage_key, file_size, due_at) VALUES
(1, 1, 'Thiết kế trang giới thiệu bản thân', 'Làm quen với HTML và CSS bằng một trang web của riêng bạn. Hãy kể câu chuyện của mình qua bố cục, màu sắc và những điều bạn yêu thích. Chi tiết yêu cầu có trong file đính kèm.', 'bai tap html css.txt', 'assignments/demo-html.txt', 508, DATE_ADD(UTC_TIMESTAMP(), INTERVAL 14 DAY)),
(2, 2, 'Xử lý biểu mẫu với PHP', 'Cùng tạo biểu mẫu đăng ký thành viên bằng PHP thuần. Đừng quên kiểm tra thông tin nhập vào và thông báo rõ ràng cho người dùng nhé.', 'bai tap php.txt', 'assignments/demo-php.txt', 419, DATE_ADD(UTC_TIMESTAMP(), INTERVAL 10 DAY)),
(3, 1, 'Làm quen với cơ sở dữ liệu MySQL', 'Thiết kế bảng dữ liệu sinh viên và thực hành các thao tác thêm, sửa, xóa, tìm kiếm. Kết nối PHP với MySQL bằng PDO.', 'bai tap mysql.txt', 'assignments/demo-mysql.txt', 340, DATE_ADD(UTC_TIMESTAMP(), INTERVAL 7 DAY));

INSERT IGNORE INTO challenges (id, teacher_id, title, hint, storage_key) VALUES
(1, 1, 'Một hành trình mỗi sớm mai', 'Mỗi sớm, bạn mang cặp sách rời nhà, gặp thầy cô và bạn bè. Tên tác phẩm là hành động quen thuộc ấy, gồm hai từ.', 'challenges/7bb2518d22ab4f089b55b55a60e6417e'),
(2, 2, 'Điều đẹp nhất dưới mái trường', 'Không phải điểm số hay trang vở, mà là sự gắn bó giữa những người cùng lớp. Hai từ nói về tình cảm giữa những người bạn.', 'challenges/12e6b03509e044e8b7885fb032afef67');

INSERT IGNORE INTO messages (id, sender_id, recipient_id, body) VALUES
(1, 1, 3, 'Chào Minh An, chào mừng em đến với lớp! Nếu cần hỗ trợ bài tập, hãy để lại lời nhắn cho thầy nhé.'),
(2, 4, 3, 'Chào An! Cùng cố gắng hoàn thành bài tập đầu tiên nhé.'),
(3, 3, 4, 'Chào Ngọc, rất vui được học cùng bạn!');
