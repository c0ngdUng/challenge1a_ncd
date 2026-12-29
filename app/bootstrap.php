<?php

declare(strict_types=1);

const BASE_PATH = __DIR__ . '/..';
const UPLOAD_FILENAME_MAX_BYTES = 255;
const CHALLENGE_ANSWER_MAX_BYTES = UPLOAD_FILENAME_MAX_BYTES;

if (is_file(BASE_PATH . '/.env')) {
    foreach (file(BASE_PATH . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        if (getenv(trim($key)) === false) {
            putenv(trim($key) . '=' . trim($value, " \t\n\r\0\x0B\"'"));
        }
    }
}

date_default_timezone_set('Asia/Bangkok');
ini_set('display_errors', '0');
ini_set('log_errors', '1');

function env(string $key, string $default = ''): string
{
    $value = getenv($key);
    return $value === false ? $default : $value;
}

function storage_path(string $suffix = ''): string
{
    $base = env('STORAGE_PATH', BASE_PATH . '/storage');
    if (!preg_match('~^(?:[A-Za-z]:[\\\\/]|/)~', $base)) {
        $base = BASE_PATH . '/' . $base;
    }
    return rtrim($base, '/\\') . ($suffix !== '' ? '/' . $suffix : '');
}

function db(): PDO
{
    static $connection;
    if (!$connection) {
        $connection = new PDO(
            'mysql:host=' . env('DB_HOST', '127.0.0.1') . ';port=' . env('DB_PORT', '3306')
            . ';dbname=' . env('DB_DATABASE', 'challenge1_ncd') . ';charset=utf8mb4',
            env('DB_USERNAME', 'root'),
            env('DB_PASSWORD'),
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false]
        );
        $connection->exec("SET time_zone = '+00:00'");
    }
    return $connection;
}

function query(string $sql, array $params = []): PDOStatement
{
    $statement = db()->prepare($sql);
    $statement->execute($params);
    return $statement;
}

function one(string $sql, array $params = []): ?array
{
    return query($sql, $params)->fetch() ?: null;
}

function all(string $sql, array $params = []): array
{
    return query($sql, $params)->fetchAll();
}

function e(mixed $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $page, array $params = []): string
{
    return '/?' . http_build_query(['page' => $page] + $params);
}

function redirect(string $page, array $params = []): never
{
    header('Location: ' . url($page, $params), true, 303);
    exit;
}

function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function csrf(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function current_user(): ?array
{
    static $loaded = false;
    static $user = null;
    if (!$loaded) {
        $loaded = true;
        $user = isset($_SESSION['user_id'])
            ? one('SELECT id, username, full_name, email, phone, role, auth_version, created_at FROM users WHERE id = ?', [$_SESSION['user_id']])
            : null;
        if ($user && (int) ($_SESSION['auth_version'] ?? 0) !== (int) $user['auth_version']) {
            // A password change/reset invalidates every older session, including pre-migration sessions.
            unset($_SESSION['user_id'], $_SESSION['auth_version'], $_SESSION['challenge_content']);
            $user = null;
        }
    }
    return $user;
}

function teacher(): bool
{
    return (current_user()['role'] ?? '') === 'teacher';
}

function require_teacher(): void
{
    if (!teacher()) {
        abort_request(403, 'Chức năng này chỉ dành cho giáo viên.');
    }
}

function abort_request(int $status, string $message): never
{
    http_response_code($status);
    $title = 'Không thể thực hiện yêu cầu';
    render('error', compact('status', 'message', 'title'));
    exit;
}

function render(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);
    $user = current_user();
    $page = (string) ($_GET['page'] ?? 'dashboard');
    ob_start();
    require BASE_PATH . '/views/' . $view . '.php';
    $content = ob_get_clean();
    require BASE_PATH . '/views/layout.php';
}

function text_input(string $name, int $max = 255, bool $required = true): string
{
    $value = trim(is_string($_POST[$name] ?? null) ? $_POST[$name] : '');
    $length = preg_match_all('/./us', $value);
    if (($required && $value === '') || $length === false || $length > $max) {
        throw new DomainException('Vui lòng nhập đầy đủ thông tin và đúng độ dài cho phép.');
    }
    return $value;
}

function password_input(string $name, bool $required = false): string
{
    // Passwords are byte-limited by bcrypt and must never be trimmed like display text.
    $value = is_string($_POST[$name] ?? null) ? $_POST[$name] : '';
    if (($required && $value === '') || strlen($value) > 72) {
        throw new DomainException('Vui lòng nhập mật khẩu không vượt quá 72 byte.');
    }
    return $value;
}

function validate_contact(string $email, string $phone): void
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new DomainException('Địa chỉ email không hợp lệ.');
    }
    $digits = preg_replace('/[^0-9]/', '', $phone);
    if (!preg_match('/^\+?[0-9 ()-]{9,24}$/D', $phone) || strlen($digits) < 9 || strlen($digits) > 15) {
        throw new DomainException('Số điện thoại cần có 9–15 chữ số; có thể dùng +, dấu cách, dấu ngoặc hoặc dấu gạch ngang.');
    }
}

function validate_password(string $password): void
{
    if (strlen($password) < 8 || strlen($password) > 72) {
        throw new DomainException('Mật khẩu cần có từ 8 đến 72 byte.');
    }
}

function date_label(?string $value, bool $time = false): string
{
    if (!$value) {
        return 'Chưa có';
    }
    $date = new DateTimeImmutable($value, new DateTimeZone('UTC'));
    return $date->setTimezone(new DateTimeZone('Asia/Bangkok'))->format($time ? 'd/m/Y · H:i' : 'd/m/Y');
}

function initials(string $name): string
{
    $parts = preg_split('/\s+/u', trim($name));
    $last = array_slice($parts, -2);
    return implode('', array_map(fn ($part) => preg_match('/^./u', $part, $match) ? $match[0] : '', $last));
}

function icon(string $name, string $class = ''): string
{
    $paths = [
        'grid' => '<rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/>',
        'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m20 0v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/><circle cx="9" cy="7" r="4"/>',
        'book' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20M6.5 3H20v19H6.5A2.5 2.5 0 0 1 4 19.5v-14A2.5 2.5 0 0 1 6.5 3Z"/><path d="M8 7h8m-8 4h5"/>',
        'puzzle' => '<path d="M8 3h3a2.5 2.5 0 1 0 5 0h4v6a2.5 2.5 0 1 0 0 5v6h-6a2.5 2.5 0 1 0-5 0H3v-6a2.5 2.5 0 1 0 0-5V3h5Z"/>',
        'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/>',
        'arrow' => '<path d="M5 12h14m-6-6 6 6-6 6"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'download' => '<path d="M12 3v12m-5-5 5 5 5-5M4 15v5h16v-5"/>',
        'upload' => '<path d="M12 16V3M7 8l5-5 5 5M4 15v6h16v-6"/>',
        'file' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Zm0 0v6h6M8 13h8m-8 4h5"/>',
        'check' => '<path d="m5 12 4 4L19 6"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'logout' => '<path d="M9 3H4v18h5m5-14 5 5-5 5m-6-5h13"/>',
        'search' => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 6 9 7 9-7"/>',
        'edit' => '<path d="m16 3 5 5-12 12-6 1 1-6Z M14 5l5 5"/>',
        'trash' => '<path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7"/>',
        'spark' => '<path d="m12 2 2.5 7.5L22 12l-7.5 2.5L12 22l-2.5-7.5L2 12l7.5-2.5Z"/>',
        'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'lock' => '<rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v2"/>',
    ];
    return '<svg class="icon ' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($paths[$name] ?? $paths['file']) . '</svg>';
}

function challenge_answer_path(string $storageKey, string $answer): ?string
{
    $answer = trim($answer);
    if (strlen($answer) > CHALLENGE_ANSWER_MAX_BYTES || !preg_match('/^[a-z0-9]+(?: [a-z0-9]+)*(?:\.txt)?$/iD', $answer)) {
        return null;
    }
    $filename = str_ends_with(strtolower($answer), '.txt') ? $answer : $answer . '.txt';
    $directory = storage_path($storageKey);
    if (!is_dir($directory)) {
        return null;
    }
    // Preserve the uploaded filename and compare without relying on filesystem case rules.
    // Only the original file is consulted; no answer metadata is stored or sent to the client.
    foreach (new FilesystemIterator($directory, FilesystemIterator::SKIP_DOTS) as $file) {
        if ($file->isFile() && strcasecmp($file->getFilename(), $filename) === 0) {
            return $file->getPathname();
        }
    }
    return null;
}

function upload_file(string $field, string $folder, bool $puzzle = false): array
{
    $file = $_FILES[$field] ?? null;
    if (!$file || !is_int($file['error'] ?? null) || $file['error'] !== UPLOAD_ERR_OK
        || !is_string($file['tmp_name'] ?? null) || !is_uploaded_file($file['tmp_name'])) {
        throw new DomainException('Vui lòng chọn file hợp lệ (tối đa 10 MB; file câu đố tối đa 256 KB).');
    }
    $name = is_string($file['name'] ?? null) ? $file['name'] : '';
    if ($name === '' || strlen($name) > UPLOAD_FILENAME_MAX_BYTES
        || !preg_match('//u', $name) || preg_match('~[/\\\\\x00-\x1F\x7F]~', $name)) {
        throw new DomainException('Tên file không hợp lệ hoặc vượt quá 255 byte.');
    }
    $size = filesize($file['tmp_name']);
    if ($size === false || $size < 1 || $size > ($puzzle ? 262144 : 10485760)) {
        throw new DomainException('File trống hoặc vượt quá dung lượng cho phép.');
    }
    $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    $mime = strtolower((new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']) ?: '');
    $ole = ['application/x-ole-storage', 'application/cdfv2', 'application/vnd.ms-office'];
    $allowed = [
        'txt' => ['text/plain'],
        'csv' => ['text/plain', 'text/csv', 'application/csv', 'application/vnd.ms-excel'],
        'pdf' => ['application/pdf'],
        'doc' => ['application/msword', ...$ole],
        'xls' => ['application/vnd.ms-excel', ...$ole],
        'ppt' => ['application/vnd.ms-powerpoint', ...$ole],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
        'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip'],
        'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation', 'application/zip'],
        'zip' => ['application/zip', 'application/x-zip', 'application/x-zip-compressed'],
        'png' => ['image/png'],
        'jpg' => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
    ];
    if (!isset($allowed[$extension])) {
        throw new DomainException('Định dạng không hỗ trợ. Chọn tài liệu, ảnh, bảng tính hoặc file ZIP.');
    }
    $content = null;
    if (in_array($extension, ['txt', 'csv'], true)) {
        $content = file_get_contents($file['tmp_name']);
        $plainText = is_string($content) && preg_match('//u', $content)
            && !preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $content);
        // libmagic may classify a one-character text file as application/octet-stream.
        if (!$plainText || (!in_array($mime, $allowed[$extension], true)
            && !($mime === 'application/octet-stream' && $size <= 4))) {
            throw new DomainException('File văn bản phải là UTF-8 hợp lệ và có nội dung đúng định dạng.');
        }
    } elseif (!in_array($mime, $allowed[$extension], true)) {
        throw new DomainException('Nội dung file không khớp với phần mở rộng. Vui lòng chọn đúng định dạng.');
    }
    if ($puzzle) {
        if ($extension !== 'txt' || !preg_match('/^[a-z0-9]+(?: [a-z0-9]+)*\.txt$/iD', $name)) {
            throw new DomainException('Tên file cần không dấu; chấp nhận chữ hoa/chữ thường, các từ cách nhau đúng một dấu cách và kết thúc bằng .txt.');
        }
    }
    $key = bin2hex(random_bytes(16));
    $relative = $folder . '/' . $key . ($puzzle ? '/' . $name : '.' . $extension);
    $destination = storage_path($relative);
    if (!is_dir(dirname($destination)) && !mkdir(dirname($destination), 0770, true) && !is_dir(dirname($destination))) {
        throw new RuntimeException('Cannot create upload directory.');
    }
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('Cannot store upload.');
    }
    chmod($destination, 0600);
    return ['name' => $name, 'path' => $puzzle ? $folder . '/' . $key : $relative, 'size' => $size];
}

function store_upload_record(string $field, string $folder, callable $save, bool $puzzle = false): void
{
    $file = upload_file($field, $folder, $puzzle);
    try {
        $save($file);
    } catch (Throwable $error) {
        if ($puzzle) {
            @unlink(storage_path($file['path'] . '/' . $file['name']));
            @rmdir(storage_path($file['path']));
        } else {
            @unlink(storage_path($file['path']));
        }
        throw $error;
    }
}
