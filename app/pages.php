<?php

declare(strict_types=1);

function show_page(string $page): void
{
    $user = current_user();
    $id = (int) ($_GET['id'] ?? 0);
    switch ($page) {
        case 'dashboard':
            $stats = [
                'students' => (int) query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn(),
                'assignments' => (int) query('SELECT COUNT(*) FROM assignments')->fetchColumn(),
                'submissions' => (int) query('SELECT COUNT(*) FROM submissions' . (teacher() ? '' : ' WHERE student_id = ?'), teacher() ? [] : [$user['id']])->fetchColumn(),
                'challenges' => (int) query('SELECT COUNT(*) FROM challenges')->fetchColumn(),
            ];
            $assignments = all('SELECT a.*, u.full_name AS teacher_name, (SELECT COUNT(*) FROM submissions s WHERE s.assignment_id = a.id) AS submission_count, (SELECT COUNT(*) FROM submissions s WHERE s.assignment_id = a.id AND s.student_id = ?) AS mine FROM assignments a JOIN users u ON u.id = a.teacher_id ORDER BY a.id DESC LIMIT 3', [$user['id']]);
            $members = all('SELECT id, full_name, username, role FROM users ORDER BY role, id LIMIT 5');
            $challenge = one('SELECT * FROM challenges ORDER BY id DESC LIMIT 1');
            render('dashboard', compact('stats', 'assignments', 'members', 'challenge') + ['title' => 'Tổng quan']);
            break;
        case 'users':
            $search = trim(is_string($_GET['q'] ?? null) ? substr($_GET['q'], 0, 100) : '');
            $role = in_array($_GET['role'] ?? '', ['student', 'teacher'], true) ? $_GET['role'] : '';
            $where = '(full_name LIKE ? OR username LIKE ? OR email LIKE ?)';
            $params = array_fill(0, 3, '%' . $search . '%');
            if ($role) {
                $where .= ' AND role = ?';
                $params[] = $role;
            }
            $members = all('SELECT id, username, full_name, email, phone, role FROM users WHERE ' . $where . ' ORDER BY role, id', $params);
            render('users', compact('members', 'search', 'role') + ['title' => 'Thành viên']);
            break;
        case 'student-form':
            require_teacher();
            $student = $id ? one("SELECT id, username, full_name, email, phone FROM users WHERE id = ? AND role = 'student'", [$id]) : null;
            if ($id && !$student) {
                abort_request(404, 'Không tìm thấy sinh viên.');
            }
            render('student-form', compact('student') + ['title' => $id ? 'Chỉnh sửa sinh viên' : 'Thêm sinh viên']);
            break;
        case 'profile':
            $member = one('SELECT id, username, full_name, email, phone, role, created_at FROM users WHERE id = ?', [$id ?: $user['id']]);
            if (!$member) {
                abort_request(404, 'Không tìm thấy thành viên.');
            }
            $messages = all('SELECT m.*, u.full_name, u.role FROM messages m JOIN users u ON u.id = m.sender_id WHERE m.recipient_id = ? ORDER BY m.id DESC', [$member['id']]);
            render('profile', compact('member', 'messages') + ['title' => 'Hồ sơ thành viên']);
            break;
        case 'settings':
            render('settings', ['title' => 'Hồ sơ của tôi']);
            break;
        case 'assignments':
            $assignments = all('SELECT a.*, u.full_name AS teacher_name, (SELECT COUNT(*) FROM submissions s WHERE s.assignment_id = a.id) AS submission_count, (SELECT COUNT(*) FROM submissions s WHERE s.assignment_id = a.id AND s.student_id = ?) AS mine FROM assignments a JOIN users u ON u.id = a.teacher_id ORDER BY a.id DESC', [$user['id']]);
            render('assignments', compact('assignments') + ['title' => 'Bài tập']);
            break;
        case 'assignment-new':
            require_teacher();
            render('assignment-form', ['title' => 'Giao bài tập']);
            break;
        case 'assignment':
            $assignment = one('SELECT a.*, u.full_name AS teacher_name FROM assignments a JOIN users u ON u.id = a.teacher_id WHERE a.id = ?', [$id]);
            if (!$assignment) {
                abort_request(404, 'Không tìm thấy bài tập.');
            }
            // Never query or render other students\' submissions in the student branch.
            $submissions = teacher() ? all('SELECT s.*, u.full_name, u.username FROM submissions s JOIN users u ON u.id = s.student_id WHERE s.assignment_id = ? ORDER BY s.submitted_at DESC', [$id]) : [];
            $mine = teacher() ? null : one('SELECT * FROM submissions WHERE assignment_id = ? AND student_id = ?', [$id, $user['id']]);
            render('assignment', compact('assignment', 'submissions', 'mine') + ['title' => $assignment['title']]);
            break;
        case 'challenges':
            $challenges = all('SELECT c.id, c.title, c.hint, c.created_at, u.full_name AS teacher_name, p.solved_at, p.attempts FROM challenges c JOIN users u ON u.id = c.teacher_id LEFT JOIN challenge_progress p ON p.challenge_id = c.id AND p.student_id = ? ORDER BY c.id DESC', [$user['id']]);
            render('challenges', compact('challenges') + ['title' => 'Thử thách']);
            break;
        case 'challenge-new':
            require_teacher();
            render('challenge-form', ['title' => 'Tạo thử thách']);
            break;
        case 'challenge':
            $challenge = one('SELECT c.id, c.title, c.hint, c.created_at, u.full_name AS teacher_name FROM challenges c JOIN users u ON u.id = c.teacher_id WHERE c.id = ?', [$id]);
            if (!$challenge) {
                abort_request(404, 'Không tìm thấy thử thách.');
            }
            $progress = one('SELECT attempts, solved_at FROM challenge_progress WHERE challenge_id = ? AND student_id = ?', [$id, $user['id']]);
            $unlocked = $_SESSION['challenge_content'] ?? null;
            unset($_SESSION['challenge_content']);
            $poem = $unlocked && (int) $unlocked['id'] === $id && !teacher() ? $unlocked['content'] : null;
            render('challenge', compact('challenge', 'progress', 'poem') + ['title' => $challenge['title']]);
            break;
        case 'download':
            $type = $_GET['type'] ?? '';
            if ($type === 'assignment') {
                $file = one('SELECT original_name, storage_key, file_size FROM assignments WHERE id = ?', [$id]);
            } elseif ($type === 'submission') {
                $file = one('SELECT original_name, storage_key, file_size, student_id FROM submissions WHERE id = ?', [$id]);
                if ($file && !teacher() && (int) $file['student_id'] !== (int) $user['id']) {
                    abort_request(403, 'Bạn không có quyền tải bài làm của sinh viên khác.');
                }
            } else {
                abort_request(404, 'Không tìm thấy tài liệu.');
            }
            if (!$file || !is_file(storage_path($file['storage_key']))) {
                abort_request(404, 'Không tìm thấy tài liệu.');
            }
            session_write_close();
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="document.' . pathinfo($file['original_name'], PATHINFO_EXTENSION) . '"; filename*=UTF-8\'\'' . rawurlencode($file['original_name']));
            header('Content-Length: ' . filesize(storage_path($file['storage_key'])));
            readfile(storage_path($file['storage_key']));
            break;
        default:
            abort_request(404, 'Trang bạn tìm không tồn tại.');
    }
}
