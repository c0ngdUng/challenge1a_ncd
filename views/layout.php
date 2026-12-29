<!doctype html>
<html lang="vi">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="theme-color" content="#173e35" />
        <meta
            name="description"
            content="Không gian lớp học để kết nối, giao bài và khám phá những điều mới mỗi ngày."
        />
        <title><?= e($title ?? 'Lớp mình') ?> · Lớp mình</title>
        <link rel="icon" href="/assets/favicon.svg" type="image/svg+xml" />
        <link rel="stylesheet" href="/assets/app.css" />
        <script src="/assets/app.js" defer></script>
    </head>
    <body class="<?= $user ? 'app-shell' : 'auth-shell' ?>">
        <?php if ($user): ?>
        <a class="skip-link" href="#main">Đến nội dung chính</a>
        <aside class="sidebar" id="sidebar">
            <a class="brand" href="<?= e(url('dashboard')) ?>">
                <span class="brand-mark"><?= icon('book') ?></span>
                <span>
                    Lớp mình
                    <span class="brand-dot">.</span>
                    <small>HỌC CÙNG NHAU, TIẾN XA HƠN</small>
                </span>
            </a>
            <div class="class-switch">
                <span class="class-icon">1A</span>
                <div>
                    <strong>Lớp học 1A</strong>
                    <small>Không gian học tập của chúng mình</small>
                </div>
            </div>
            <p class="nav-label">KHÔNG GIAN LỚP HỌC</p>
            <nav aria-label="Điều hướng chính">
                <?php foreach ([['dashboard', 'grid', 'Tổng quan'], ['users', 'users', 'Thành viên'], ['assignments', 'book', 'Bài tập'], ['challenges', 'puzzle', 'Thử thách']] as [$target, $glyph, $label]):
        $active = $page === $target || ($target === 'users' && in_array($page, ['profile', 'student-form'], true)) || ($target === 'assignments' && in_array($page, ['assignment', 'assignment-new'], true)) || ($target === 'challenges' && in_array($page, ['challenge', 'challenge-new'], true)); ?>
                <a
                    href="<?= e(url($target)) ?>"
                    class="nav-item <?= $active ? 'active' : '' ?>"
                    <?= $active ? 'aria-current="page"' : '' ?>
                >
                    <?= icon($glyph) ?>
                    <span><?= $label ?></span>
                    <?php if ($target === 'challenges'): ?>
                    <span class="nav-new">MỚI</span>
                    <?php endif ?>
                </a>
                <?php endforeach ?>
                <p class="nav-label nav-account">CÁ NHÂN</p>
                <a class="nav-item <?= $page === 'settings' ? 'active' : '' ?>" href="<?= e(url('settings')) ?>">
                    <?= icon('user') ?>
                    <span>Hồ sơ của tôi</span>
                </a>
            </nav>
            <div class="sidebar-note">
                <span class="tiny-star">✦</span>
                <strong>Mỗi ngày, một điều mới.</strong>
                <p>
                    Một câu hỏi hay có thể bắt đầu
                    <br />
                    một hành trình tuyệt vời.
                </p>
                <span class="note-line"></span>
            </div>
            <div class="sidebar-user">
                <span class="avatar small"><?= e(initials($user['full_name'])) ?></span>
                <div>
                    <strong><?= e($user['full_name']) ?></strong>
                    <small><?= teacher() ? 'Giáo viên' : 'Sinh viên' ?></small>
                </div>
                <form method="post" action="<?= e(url('dashboard')) ?>">
                    <?= csrf() ?>
                    <input type="hidden" name="action" value="logout" />
                    <button class="icon-button" aria-label="Đăng xuất" title="Đăng xuất">
                        <?= icon('logout') ?>
                    </button>
                </form>
            </div>
        </aside>
        <div class="workspace">
            <header class="topbar">
                <div class="breadcrumb">
                    <button
                        class="icon-button mobile-toggle"
                        aria-label="Mở menu"
                        aria-controls="sidebar"
                        aria-expanded="false"
                    >
                        <?= icon('menu') ?>
                    </button>
                    <span>Lớp học 1A</span>
                    <span class="crumb-sep">/</span>
                    <strong><?= e($title ?? '') ?></strong>
                </div>
                <div class="topbar-right">
                    <span class="semester">
                        <span></span>
                        Học kỳ đang diễn ra
                    </span>
                    <a href="<?= e(url('settings')) ?>" class="avatar tiny" aria-label="Hồ sơ của tôi">
                        <?= e(initials($user['full_name'])) ?>
                    </a>
                </div>
            </header>
            <main id="main" class="main-content">
                <?php endif ?> <?php if (isset($_SESSION['flash'])): $notice = $_SESSION['flash']; unset($_SESSION['flash']); ?>
                <div class="flash <?= e($notice['type']) ?>" role="status">
                    <?= icon($notice['type'] === 'success' ? 'check' : 'spark') ?>
                    <span><?= e($notice['message']) ?></span>
                    <button class="icon-button dismiss-flash" aria-label="Đóng thông báo">×</button>
                </div>
                <?php endif ?> <?= $content ?> <?php if ($user): ?>
                <footer class="footer">
                    <span>Học tập, kết nối và cùng nhau tiến bộ.</span>
                    <span>
                        Lớp mình
                        <span class="brand-dot">✦</span>
                        Challenge 1A
                    </span>
                </footer>
            </main>
        </div>
        <?php endif ?>
    </body>
</html>
