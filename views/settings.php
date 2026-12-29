<div class="page-heading">
    <div>
        <p class="eyebrow">GÓC CÁ NHÂN</p>
        <h1>
            Hồ sơ của tôi
            <span class="heading-spark">✳</span>
        </h1>
        <p class="muted">Giữ thông tin liên hệ luôn chính xác để kết nối với lớp.</p>
    </div>
</div>
<section class="panel form-panel">
    <div class="profile-intro">
        <span class="avatar large"><?= e(initials($user['full_name'])) ?></span>
        <div>
            <h2><?= e($user['full_name']) ?></h2>
            <p class="muted">@<?= e($user['username']) ?> · <?= teacher() ? 'Giáo viên' : 'Sinh viên' ?></p>
        </div>
    </div>
    <form method="post" action="<?= e(url('settings')) ?>" class="stack-form">
        <?= csrf() ?>
        <input type="hidden" name="action" value="profile_save" />
        <div class="form-grid">
            <label>
                Họ và tên
                <input value="<?= e($user['full_name']) ?>" readonly aria-readonly="true" />
                <small class="field-hint">Họ tên do giáo viên quản lý.</small>
            </label>
            <label>
                Tên đăng nhập
                <input value="<?= e($user['username']) ?>" readonly aria-readonly="true" />
                <small class="field-hint">Tên đăng nhập do giáo viên quản lý.</small>
            </label>
            <label>
                Email
                <input type="email" name="email" value="<?= e($user['email']) ?>" maxlength="190" required />
            </label>
            <label>
                Số điện thoại
                <input type="tel" name="phone" value="<?= e($user['phone']) ?>" maxlength="24" required />
            </label>
        </div>
        <div class="form-divider"></div>
        <div>
            <h2>Đổi mật khẩu</h2>
            <p class="muted">Để trống các ô bên dưới nếu chưa cần thay đổi.</p>
        </div>
        <div class="form-grid">
            <label>
                Mật khẩu hiện tại
                <input
                    type="password"
                    name="current_password"
                    maxlength="72"
                    autocomplete="current-password"
                />
            </label>
            <label>
                Mật khẩu mới
                <input
                    type="password"
                    name="password"
                    minlength="8"
                    maxlength="72"
                    autocomplete="new-password"
                />
            </label>
        </div>
        <div class="form-actions">
            <button class="button primary"><?= icon('check') ?>Lưu thay đổi</button>
        </div>
    </form>
</section>
