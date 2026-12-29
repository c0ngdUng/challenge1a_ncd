<?php

declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; font-src 'self'; base-uri 'none'; form-action 'self'; frame-ancestors 'none'");
header('Cache-Control: no-store');

$sessionDir = storage_path('sessions');
if (!is_dir($sessionDir)) {
    mkdir($sessionDir, 0770, true);
}
session_save_path($sessionDir);
session_name('classroom_session');
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax',
    'secure' => env('SESSION_SECURE', 'false') === 'true',
]);
session_start();

try {
    $page = is_string($_GET['page'] ?? null) ? $_GET['page'] : 'dashboard';
    if (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) === '/health') {
        $page = 'health';
    }
    if ($page === 'health') {
        query('SELECT 1');
        header('Content-Type: application/json');
        $writable = is_writable(storage_path());
        http_response_code($writable ? 200 : 503);
        echo json_encode(['status' => $writable ? 'ok' : 'storage_unavailable']);
        exit;
    }
    if (isset($_SESSION['last_active']) && time() - $_SESSION['last_active'] > 7200) {
        $_SESSION = [];
        session_regenerate_id(true);
    }
    $_SESSION['last_active'] = time();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf'] ?? '';
        if (!is_string($token) || !hash_equals($_SESSION['csrf'] ?? '', $token) || $token === '') {
            abort_request(403, 'Phiên biểu mẫu đã hết hạn. Hãy tải lại trang rồi thử lại.');
        }
        if ($page !== 'login' && !current_user()) {
            redirect('login');
        }
        require BASE_PATH . '/app/actions.php';
        handle_action($page);
    }

    if (!current_user() && $page !== 'login') {
        redirect('login');
    }
    if ($page === 'login') {
        if (current_user()) {
            redirect('dashboard');
        }
        render('login', ['title' => 'Đăng nhập']);
    } else {
        require BASE_PATH . '/app/pages.php';
        show_page($page);
    }
} catch (Throwable $error) {
    error_log(get_class($error) . ': ' . $error->getMessage());
    http_response_code(500);
    // Deliberately do not expose database settings, paths, or stack traces.
    echo '<!doctype html><html lang="vi"><meta charset="utf-8"><title>Hệ thống đang bận</title><h1>Hệ thống đang bận</h1><p>Vui lòng thử lại sau. Quản trị viên có thể kiểm tra nhật ký máy chủ.</p></html>';
}
