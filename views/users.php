<div class="page-heading">
    <div>
        <p class="eyebrow">KẾT NỐI CÙNG LỚP</p>
        <h1>
            Những gương mặt thân quen
            <span class="heading-spark">✳</span>
        </h1>
        <p class="muted">Một lớp học, nhiều cá tính. Cùng học và cùng tiến bộ.</p>
    </div>
    <?php if (teacher()): ?>
    <a class="button primary" href="<?= e(url('student-form')) ?>"><?= icon('plus') ?>Thêm sinh viên</a>
    <?php endif ?>
</div>
<section class="panel">
    <div class="table-toolbar">
        <div>
            <h2>
                Thành viên lớp học
                <span class="count-pill"><?= count($members) ?></span>
            </h2>
        </div>
        <form method="get" class="search-form">
            <input type="hidden" name="page" value="users" />
            <label class="search-box">
                <?= icon('search') ?>
                <input
                    name="q"
                    aria-label="Tìm thành viên"
                    placeholder="Tìm tên, tài khoản, email..."
                    value="<?= e($search) ?>"
                    maxlength="100"
                />
            </label>
            <select name="role" aria-label="Vai trò">
                <option value="">Tất cả vai trò</option>
                <option value="teacher" <?= $role === 'teacher' ? 'selected' : '' ?>>Giáo viên</option>
                <option value="student" <?= $role === 'student' ? 'selected' : '' ?>>Sinh viên</option>
            </select>
            <button class="button secondary compact">Tìm</button>
        </form>
    </div>
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>THÀNH VIÊN</th>
                    <th>TÊN ĐĂNG NHẬP</th>
                    <th>LIÊN HỆ</th>
                    <th>VAI TRÒ</th>
                    <th><span class="sr-only">Thao tác</span></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($members as $index => $member): ?>
                <tr>
                    <td>
                        <a class="person-cell" href="<?= e(url('profile', ['id' => $member['id']])) ?>">
                            <span class="avatar color-<?= $index % 4 ?>"><?= e(initials($member['full_name'])) ?></span>
                            <strong><?= e($member['full_name']) ?></strong>
                        </a>
                    </td>
                    <td><span class="username">@<?= e($member['username']) ?></span></td>
                    <td>
                        <div class="contact-cell">
                            <span><?= e($member['email']) ?></span>
                            <small><?= e($member['phone']) ?></small>
                        </div>
                    </td>
                    <td><span class="badge <?= $member['role'] === 'teacher' ? 'purple' : 'success' ?>"><?= $member['role'] === 'teacher' ? 'Giáo viên' : 'Sinh viên' ?></span></td>
                    <td>
                        <div class="row-actions">
                            <a
                                class="icon-button"
                                title="Xem hồ sơ"
                                aria-label="Xem hồ sơ <?= e($member['full_name']) ?>"
                                href="<?= e(url('profile', ['id' => $member['id']])) ?>"
                            >
                                <?= icon('arrow') ?>
                            </a>
                            <?php if (teacher() && $member['role'] === 'student'): ?>
                            <a
                                class="icon-button"
                                title="Sửa sinh viên"
                                aria-label="Sửa <?= e($member['username']) ?>"
                                href="<?= e(url('student-form', ['id' => $member['id']])) ?>"
                            >
                                <?= icon('edit') ?>
                            </a>
                            <form
                                method="post"
                                action="<?= e(url('users')) ?>"
                                data-confirm="Xóa sinh viên này cùng tin nhắn và bài nộp? Thao tác không thể hoàn tác."
                            >
                                <?= csrf() ?>
                                <input type="hidden" name="action" value="student_delete" />
                                <input type="hidden" name="id" value="<?= $member['id'] ?>" />
                                <button class="icon-button danger" aria-label="Xóa <?= e($member['username']) ?>">
                                    <?= icon('trash') ?>
                                </button>
                            </form>
                            <?php endif ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach ?> <?php if (!$members): ?>
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <?= icon('users') ?>
                            <h3>Chưa tìm thấy thành viên</h3>
                            <p>Thử một tên hoặc địa chỉ email khác.</p>
                        </div>
                    </td>
                </tr>
                <?php endif ?>
            </tbody>
        </table>
    </div>
    <div class="table-footer">Hiển thị <?= count($members) ?> thành viên<?= $search !== '' ? ' phù hợp với tìm kiếm' : ' trong lớp' ?>.</div>
</section>
