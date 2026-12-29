-- Challenge 1A / Lop minh: complete importable demo database.
-- Import into an existing MySQL 8+ database using utf8mb4.

-- MySQL 8.0+ / utf8mb4. Import into a database you have already created.
CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(40) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    phone VARCHAR(24) NOT NULL,
    role ENUM('teacher', 'student') NOT NULL DEFAULT 'student',
    auth_version INT UNSIGNED NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS messages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sender_id BIGINT UNSIGNED NOT NULL,
    recipient_id BIGINT UNSIGNED NOT NULL,
    body TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (recipient_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_messages_recipient (recipient_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS assignments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    teacher_id BIGINT UNSIGNED NOT NULL,
    title VARCHAR(180) NOT NULL,
    description TEXT NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    storage_key VARCHAR(255) NOT NULL,
    file_size BIGINT UNSIGNED NOT NULL,
    due_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES users(id),
    INDEX idx_assignments_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS submissions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    assignment_id BIGINT UNSIGNED NOT NULL,
    student_id BIGINT UNSIGNED NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    storage_key VARCHAR(255) NOT NULL,
    file_size BIGINT UNSIGNED NOT NULL,
    submitted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_student_assignment (assignment_id, student_id),
    FOREIGN KEY (assignment_id) REFERENCES assignments(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- No answer, filename, answer hash, or submitted guess is stored here.
CREATE TABLE IF NOT EXISTS challenges (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    teacher_id BIGINT UNSIGNED NOT NULL,
    title VARCHAR(180) NOT NULL,
    hint TEXT NOT NULL,
    storage_key VARCHAR(80) NOT NULL UNIQUE,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS challenge_progress (
    challenge_id BIGINT UNSIGNED NOT NULL,
    student_id BIGINT UNSIGNED NOT NULL,
    attempts INT UNSIGNED NOT NULL DEFAULT 0,
    solved_at TIMESTAMP NULL,
    PRIMARY KEY (challenge_id, student_id),
    FOREIGN KEY (challenge_id) REFERENCES challenges(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS login_limits (
    bucket_key CHAR(64) PRIMARY KEY,
    attempts INT UNSIGNED NOT NULL DEFAULT 0,
    window_start TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
