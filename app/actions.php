<?php

declare(strict_types=1);

function handle_action(string $page): never
{
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    if ($action === '' || strlen($action) > 40) {
        abort_request(400, 'Yêu cầu không hợp lệ.');
    }
    $id = (int) ($_POST['id'] ?? 0);
    $user = current_user();
    if (!$user && $action !== 'login') {
        abort_request(401, 'Vui lòng đăng nhập trước khi thực hiện thao tác.');
    }
    try {
        switch ($action) {
            case 'login':
                $username = text_input('username', 40);
                $password = password_input('password', true);
                $bucket = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . '|' . strtolower($username));
                $limit = one('SELECT * FROM login_limits WHERE bucket_key = ?', [$bucket]);
                if ($limit && (int) $limit['attempts'] >= 10 && strtotime($limit['window_start'] . ' UTC') > time() - 900) {
                    throw new DomainException('Bạn đã thử quá nhiều lần. Vui lòng chờ 15 phút.');
                }
                $account = one('SELECT * FROM users WHERE username = ?', [$username]);
                if (!$account || !password_verify($password, $account['password_hash'])) {
                    query('INSERT INTO login_limits (bucket_key, attempts) VALUES (?, 1) ON DUPLICATE KEY UPDATE attempts = IF(window_start < UTC_TIMESTAMP() - INTERVAL 15 MINUTE, 1, attempts + 1), window_start = IF(window_start < UTC_TIMESTAMP() - INTERVAL 15 MINUTE, UTC_TIMESTAMP(), window_start)', [$bucket]);
                    throw new DomainException('Tên đăng nhập hoặc mật khẩu chưa đúng.');
                }
                query('DELETE FROM login_limits WHERE bucket_key = ?', [$bucket]);
                session_regenerate_id(true);
                $_SESSION = ['user_id' => $account['id'], 'auth_version' => (int) $account['auth_version'], 'last_active' => time()];
                flash('Chào mừng bạn quay lại lớp học!');
                redirect('dashboard');

            case 'logout':
                $_SESSION = [];
                session_destroy();
                setcookie(session_name(), '', ['expires' => time() - 3600, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax', 'secure' => env('SESSION_SECURE') === 'true']);
                redirect('login');

            case 'student_save':
                require_teacher();
                $username = text_input('username', 40);
                $fullName = text_input('full_name', 120);
                $email = text_input('email', 190);
                $phone = text_input('phone', 24);
                $password = password_input('password', $id === 0);
                validate_contact($email, $phone);
                if (!preg_match('/^[a-zA-Z0-9_]{3,40}$/D', $username)) {
                    throw new DomainException('Tên đăng nhập cần từ 3–40 chữ cái, chữ số hoặc dấu gạch dưới.');
                }
                if ($password !== '') {
                    validate_password($password);
                }
                if ($id) {
                    if (!one("SELECT id FROM users WHERE id = ? AND role = 'student'", [$id])) {
                        abort_request(404, 'Không tìm thấy sinh viên.');
                    }
                    if ($password !== '') {
                        query("UPDATE users SET username = ?, full_name = ?, email = ?, phone = ?, password_hash = ?, auth_version = auth_version + 1 WHERE id = ? AND role = 'student'", [$username, $fullName, $email, $phone, password_hash($password, PASSWORD_DEFAULT), $id]);
                    } else {
                        query("UPDATE users SET username = ?, full_name = ?, email = ?, phone = ? WHERE id = ? AND role = 'student'", [$username, $fullName, $email, $phone, $id]);
                    }
                } else {
                    query("INSERT INTO users (username, password_hash, full_name, email, phone, role) VALUES (?, ?, ?, ?, ?, 'student')", [$username, password_hash($password, PASSWORD_DEFAULT), $fullName, $email, $phone]);
                }
                flash($id ? 'Đã cập nhật thông tin sinh viên.' : 'Đã thêm sinh viên vào lớp.');
                redirect('users');

            case 'student_delete':
                require_teacher();
                $files = all('SELECT storage_key FROM submissions WHERE student_id = ?', [$id]);
                query("DELETE FROM users WHERE id = ? AND role = 'student'", [$id]);
                foreach ($files as $file) {
                    @unlink(storage_path($file['storage_key']));
                }
                flash('Đã xóa sinh viên và dữ liệu liên quan.');
                redirect('users');

            case 'profile_save':
                $email = text_input('email', 190);
                $phone = text_input('phone', 24);
                $password = password_input('password');
                validate_contact($email, $phone);
                if ($password !== '') {
                    validate_password($password);
                    $account = one('SELECT password_hash FROM users WHERE id = ?', [$user['id']]);
                    if (!password_verify(password_input('current_password', true), $account['password_hash'])) {
                        throw new DomainException('Mật khẩu hiện tại chưa đúng.');
                    }
                }
                if ($password !== '') {
                    query('UPDATE users SET email = ?, phone = ?, password_hash = ?, auth_version = auth_version + 1 WHERE id = ?', [$email, $phone, password_hash($password, PASSWORD_DEFAULT), $user['id']]);
                    $_SESSION['auth_version'] = (int) $user['auth_version'] + 1;
                    session_regenerate_id(true);
                } else {
                    query('UPDATE users SET email = ?, phone = ? WHERE id = ?', [$email, $phone, $user['id']]);
                }
                flash('Đã lưu thông tin cá nhân.');
                redirect('settings');

            case 'message_send':
                $recipient = (int) ($_POST['recipient_id'] ?? 0);
                if (!one('SELECT id FROM users WHERE id = ?', [$recipient])) {
                    abort_request(404, 'Không tìm thấy người nhận.');
                }
                query('INSERT INTO messages (sender_id, recipient_id, body) VALUES (?, ?, ?)', [$user['id'], $recipient, text_input('body', 2000)]);
                flash('Đã gửi lời nhắn.');
                redirect('profile', ['id' => $recipient]);

            case 'message_edit':
            case 'message_delete':
                $message = one('SELECT * FROM messages WHERE id = ?', [$id]);
                if (!$message || (int) $message['sender_id'] !== (int) $user['id']) {
                    abort_request(403, 'Bạn chỉ có thể sửa hoặc xóa tin nhắn do mình gửi.');
                }
                if ($action === 'message_edit') {
                    query('UPDATE messages SET body = ?, updated_at = UTC_TIMESTAMP() WHERE id = ? AND sender_id = ?', [text_input('body', 2000), $id, $user['id']]);
                } else {
                    query('DELETE FROM messages WHERE id = ? AND sender_id = ?', [$id, $user['id']]);
                }
                flash($action === 'message_edit' ? 'Đã sửa lời nhắn.' : 'Đã xóa lời nhắn.');
                redirect('profile', ['id' => $message['recipient_id']]);

            case 'assignment_create':
                require_teacher();
                $title = text_input('title', 180);
                $description = text_input('description', 6000);
                $due = text_input('due_at', 20, false);
                $dueAt = null;
                if ($due !== '') {
                    $parsed = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $due);
                    if (!$parsed || $parsed->format('Y-m-d\TH:i') !== $due) {
                        throw new DomainException('Hạn nộp không hợp lệ.');
                    }
                    $dueAt = $parsed->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
                }
                store_upload_record('file', 'assignments', function ($file) use ($user, $title, $description, $dueAt) {
                    query('INSERT INTO assignments (teacher_id, title, description, original_name, storage_key, file_size, due_at) VALUES (?, ?, ?, ?, ?, ?, ?)', [$user['id'], $title, $description, $file['name'], $file['path'], $file['size'], $dueAt]);
                });
                flash('Đã giao bài tập mới cho lớp.');
                redirect('assignments');

            case 'submission_create':
                if (teacher()) {
                    abort_request(403, 'Chỉ sinh viên được nộp bài.');
                }
                if (!one('SELECT id FROM assignments WHERE id = ?', [$id])) {
                    abort_request(404, 'Không tìm thấy bài tập.');
                }
                $old = one('SELECT storage_key FROM submissions WHERE assignment_id = ? AND student_id = ?', [$id, $user['id']]);
                store_upload_record('file', 'submissions', function ($file) use ($user, $id) {
                    query('INSERT INTO submissions (assignment_id, student_id, original_name, storage_key, file_size) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE original_name = VALUES(original_name), storage_key = VALUES(storage_key), file_size = VALUES(file_size), submitted_at = UTC_TIMESTAMP()', [$id, $user['id'], $file['name'], $file['path'], $file['size']]);
                });
                if ($old) {
                    @unlink(storage_path($old['storage_key']));
                }
                flash('Đã nộp bài thành công. Giáo viên có thể xem bài làm của bạn.');
                redirect('assignment', ['id' => $id]);

            case 'challenge_create':
                require_teacher();
                $title = text_input('title', 180);
                $hint = text_input('hint', 4000);
                store_upload_record('file', 'challenges', function ($file) use ($user, $title, $hint) {
                    // The original filename is intentionally not written to the database.
                    query('INSERT INTO challenges (teacher_id, title, hint, storage_key) VALUES (?, ?, ?, ?)', [$user['id'], $title, $hint, $file['path']]);
                }, true);
                flash('Đã mở thử thách mới cho lớp.');
                redirect('challenges');

            case 'challenge_guess':
                if (teacher()) {
                    abort_request(403, 'Chức năng trả lời dành cho sinh viên.');
                }
                $challenge = one('SELECT * FROM challenges WHERE id = ?', [$id]);
                if (!$challenge) {
                    abort_request(404, 'Không tìm thấy thử thách.');
                }
                $candidate = challenge_answer_path($challenge['storage_key'], text_input('answer', CHALLENGE_ANSWER_MAX_BYTES));
                $correct = $candidate !== null;
                query('INSERT INTO challenge_progress (challenge_id, student_id, attempts, solved_at) VALUES (?, ?, 1, ?) ON DUPLICATE KEY UPDATE attempts = attempts + 1, solved_at = COALESCE(solved_at, VALUES(solved_at))', [$id, $user['id'], $correct ? gmdate('Y-m-d H:i:s') : null]);
                if ($correct) {
                    $_SESSION['challenge_content'] = ['id' => $id, 'content' => file_get_contents($candidate)];
                    flash('Chính xác! Bạn đã mở khóa tác phẩm.');
                } else {
                    flash('Chưa chính xác. Đọc lại gợi ý và thử thêm lần nữa nhé!', 'error');
                }
                redirect('challenge', ['id' => $id]);

            default:
                abort_request(400, 'Yêu cầu không hợp lệ.');
        }
    } catch (DomainException $error) {
        flash($error->getMessage(), 'error');
    } catch (PDOException $error) {
        if ($error->getCode() !== '23000') {
            throw $error;
        }
        flash('Tên đăng nhập hoặc email đã được sử dụng, hoặc dữ liệu liên quan vừa thay đổi.', 'error');
    }
    $allowed = ['login', 'student-form', 'settings', 'profile', 'assignment', 'assignment-new', 'challenge', 'challenge-new'];
    // A rejected message must return to the recipient's profile, not the sender's.
    $redirectId = $action === 'message_send' ? (int) ($_POST['recipient_id'] ?? 0) : $id;
    redirect(in_array($page, $allowed, true) ? $page : 'dashboard', $redirectId ? ['id' => $redirectId] : []);
}
