<a class="back-link" href="<?= e(url('users')) ?>">← Trở về danh sách thành viên</a>
<div class="page-heading">
    <div>
        <p class="eyebrow">KẾT NỐI CÙNG LỚP</p>
        <h1>Hồ sơ thành viên</h1>
    </div>
</div>
<div class="profile-columns">
    <section class="panel profile-card">
        <span class="avatar extra-large"><?= e(initials($member['full_name'])) ?></span>
        <h2><?= e($member['full_name']) ?></h2>
        <p class="muted">@<?= e($member['username']) ?></p>
        <span class="badge <?= $member['role'] === 'teacher' ? 'purple' : 'success' ?>"><?= $member['role'] === 'teacher' ? 'Giáo viên' : 'Sinh viên' ?></span>
        <div class="profile-details">
            <div>
                <span>Email</span>
                <a href="mailto:<?= e($member['email']) ?>"><?= e($member['email']) ?></a>
            </div>
            <div>
                <span>Số điện thoại</span>
                <a href="tel:<?= e($member['phone']) ?>"><?= e($member['phone']) ?></a>
            </div>
            <div>
                <span>Tham gia lớp</span>
                <strong><?= e(date_label($member['created_at'])) ?></strong>
            </div>
        </div>
        <?php if ((int) $member['id'] === (int) $user['id']): ?>
        <a class="button secondary full" href="<?= e(url('settings')) ?>">
            <?= icon('edit') ?>Chỉnh sửa hồ sơ
        </a>
        <?php elseif (teacher() && $member['role'] === 'student'): ?>
        <a class="button secondary full" href="<?= e(url('student-form', ['id' => $member['id']])) ?>">
            <?= icon('edit') ?>Sửa thông tin sinh viên
        </a>
        <?php endif ?>
    </section>
    <section class="panel messages-panel">
        <div class="section-heading">
            <div>
                <h2>
                    Gửi nhau một lời nhắn
                    <span class="count-pill"><?= count($messages) ?></span>
                </h2>
                <p class="muted">Lời nhắn ở đây có thể được các thành viên trong lớp xem.</p>
            </div>
            <?= icon('mail') ?>
        </div>
        <form class="stack-form message-compose" method="post" action="<?= e(url('profile', ['id' => $member['id']])) ?>">
            <?= csrf() ?>
            <input type="hidden" name="action" value="message_send" />
            <input type="hidden" name="recipient_id" value="<?= $member['id'] ?>" />
            <label class="sr-only" for="message-body">Nội dung lời nhắn</label>
            <textarea
                id="message-body"
                name="body"
                rows="3"
                maxlength="2000"
                placeholder="Một câu hỏi, lời động viên hay chỉ là lời chào..."
                required
            ></textarea>
            <div class="compose-footer">
                <span class="field-hint">Tối đa 2.000 ký tự</span>
                <button class="button primary compact">Gửi lời nhắn <?= icon('arrow') ?></button>
            </div>
        </form>
        <div class="messages-list">
            <?php foreach ($messages as $message): ?>
            <article class="message">
                <a class="avatar small" href="<?= e(url('profile', ['id' => $message['sender_id']])) ?>"><?= e(initials($message['full_name'])) ?></a>
                <div class="message-main">
                    <div class="message-meta">
                        <a href="<?= e(url('profile', ['id' => $message['sender_id']])) ?>"><strong><?= e($message['full_name']) ?></strong></a>
                        <small><?= e(date_label($message['created_at'], true)) ?><?= $message['updated_at'] ? ' · đã chỉnh sửa' : '' ?></small>
                    </div>
                    <p class="message-body"><?= nl2br(e($message['body'])) ?></p>
                    <?php if ((int) $message['sender_id'] === (int) $user['id']): ?>
                    <div class="message-tools">
                        <details>
                            <summary>Chỉnh sửa</summary>
                            <form
                                method="post"
                                class="stack-form edit-message-form"
                                action="<?= e(url('profile', ['id' => $member['id']])) ?>"
                            >
                                <?= csrf() ?>
                                <input type="hidden" name="action" value="message_edit" />
                                <input type="hidden" name="id" value="<?= $message['id'] ?>" />
                                <label class="sr-only" for="edit-<?= $message['id'] ?>">Sửa lời nhắn</label>
                                <textarea
                                    id="edit-<?= $message['id'] ?>"
                                    name="body"
                                    maxlength="2000"
                                    required
                                ><?= e($message['body']) ?></textarea>
                                <button class="button secondary compact">Lưu lời nhắn</button>
                            </form>
                        </details>
                        <form method="post" action="<?= e(url('profile', ['id' => $member['id']])) ?>" data-confirm="Xóa lời nhắn này?">
                            <?= csrf() ?>
                            <input type="hidden" name="action" value="message_delete" />
                            <input type="hidden" name="id" value="<?= $message['id'] ?>" />
                            <button class="text-button danger">Xóa</button>
                        </form>
                    </div>
                    <?php endif ?>
                </div>
            </article>
            <?php endforeach ?> <?php if (!$messages): ?>
            <div class="empty-state">
                <?= icon('mail') ?>
                <h3>Bắt đầu một cuộc trò chuyện</h3>
                <p>Hãy là người đầu tiên để lại lời nhắn.</p>
            </div>
            <?php endif ?>
        </div>
    </section>
</div>
