<a class="back-link" href="<?= e(url('users')) ?>">← Trở về danh sách thành viên</a>
<div class="page-heading">
    <div>
        <p class="eyebrow">QUẢN LÝ LỚP HỌC</p>
        <h1><?= $student ? 'Chỉnh sửa sinh viên' : 'Chào đón thành viên mới' ?></h1>
        <p class="muted"><?= $student ? 'Cập nhật thông tin và tài khoản của sinh viên.' : 'Thêm tài khoản để sinh viên bắt đầu học cùng lớp.' ?></p>
    </div>
</div>
<section class="panel form-panel">
    <form method="post" class="stack-form" action="<?= e(url('student-form', $student ? ['id' => $student['id']] : [])) ?>">
        <?= csrf() ?>
        <input type="hidden" name="action" value="student_save" />
        <input type="hidden" name="id" value="<?= $student['id'] ?? 0 ?>" />
        <h2>Thông tin sinh viên</h2>
        <div class="form-grid">
            <label>
                Họ và tên
                <input
                    name="full_name"
                    value="<?= e($student['full_name'] ?? '') ?>"
                    maxlength="120"
                    placeholder="Nguyễn Minh An"
                    required
                />
            </label>
            <label>
                Tên đăng nhập
                <input
                    name="username"
                    value="<?= e($student['username'] ?? '') ?>"
                    pattern="[a-zA-Z0-9_]{3,40}"
                    maxlength="40"
                    placeholder="student3"
                    required
                    autocomplete="off"
                />
            </label>
            <label>
                Email
                <input
                    type="email"
                    name="email"
                    value="<?= e($student['email'] ?? '') ?>"
                    maxlength="190"
                    placeholder="sinhvien@example.com"
                    required
                />
            </label>
            <label>
                Số điện thoại
                <input
                    type="tel"
                    name="phone"
                    value="<?= e($student['phone'] ?? '') ?>"
                    maxlength="24"
                    placeholder="0901234567"
                    required
                />
            </label>
        </div>
        <label>
            <?= $student ? 'Mật khẩu mới' : 'Mật khẩu' ?>
            <input
                type="password"
                name="password"
                minlength="8"
                maxlength="72"
                autocomplete="new-password"
                <?= $student ? '' : 'required' ?>
            />
            <small class="field-hint"><?= $student ? 'Để trống nếu giữ mật khẩu hiện tại.' : 'Sử dụng ít nhất 8 ký tự.' ?></small>
        </label>
        <div class="form-actions">
            <a class="button secondary" href="<?= e(url('users')) ?>">Hủy</a>
            <button class="button primary"><?= icon('check') ?><?= $student ? 'Lưu thay đổi' : 'Thêm sinh viên' ?></button>
        </div>
    </form>
</section>
