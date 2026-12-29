<div class="page-heading">
    <div>
        <p class="eyebrow">LỚP HỌC 1A · KHÔNG GIAN CHUNG</p>
        <h1>
            Một ngày tốt để học điều mới
            <span class="heading-spark">✳</span>
        </h1>
        <p class="muted">Chào <?= e($user['full_name']) ?>, cùng xem lớp mình hôm nay có gì nhé.</p>
    </div>
    <span class="date-chip"><?= icon('clock') ?><?= date('d / m / Y') ?></span>
</div>
<section class="welcome-banner">
    <div>
        <span class="banner-label">
            <span class="live-dot"></span>
            CHÚNG MÌNH CÙNG TIẾN BỘ
        </span>
        <h2>
            Lớp học nhỏ.
            <br />
            Những ý tưởng
            <em>lớn.</em>
        </h2>
        <p>
            Mọi bài tập, lời nhắn và thử thách của lớp
            <br />
            đều ở đây, sẵn sàng cho bạn khám phá.
        </p>
        <a class="button banner-button" href="<?= e(url(teacher() ? 'assignment-new' : 'assignments')) ?>">
            <?= teacher() ? 'Giao bài tập mới' : 'Khám phá bài tập' ?><?= icon('arrow') ?>
        </a>
    </div>
    <div class="banner-art" aria-hidden="true">
        <div class="art-circle"></div>
        <span class="art-star one">✦</span>
        <span class="art-star two">✧</span>
        <div class="art-card art-card-back">
            <span>01</span>
            <div></div>
            <div></div>
        </div>
        <div class="art-card art-card-front">
            <span class="art-card-label">GHI CHÚ HÔM NAY</span>
            <strong>
                Học một chút.
                <br />
                Giỏi hơn một chút.
            </strong>
            <span class="art-flower">✳</span>
            <span class="art-card-bottom">TỪNG NGÀY MỘT</span>
        </div>
        <span class="art-sticker"><?= icon('check') ?>Cùng nhau tiến bộ</span>
    </div>
</section>
<section class="stats-grid" aria-label="Thống kê lớp học">
    <?php foreach ([['users', 'mint', $stats['students'], 'Sinh viên trong lớp', 'users'], ['book', 'blue', $stats['assignments'], 'Bài tập đã giao', 'assignments'], ['check', 'purple', $stats['submissions'], teacher() ? 'Bài làm đã nhận' : 'Bài tập bạn đã nộp', 'assignments'], ['puzzle', 'amber', $stats['challenges'], 'Thử thách khám phá', 'challenges']] as [$glyph, $color, $count, $label, $target]): ?>
    <a class="stat-card" href="<?= e(url($target)) ?>">
        <div class="stat-top">
            <span class="stat-icon <?= $color ?>"><?= icon($glyph) ?></span>
            <?= icon('arrow', 'stat-arrow') ?>
        </div>
        <strong>
            <?= e($count) ?>
            <span><?= $glyph === 'puzzle' ? '✦' : '' ?></span>
        </strong>
        <p><?= e($label) ?></p>
    </a>
    <?php endforeach ?>
</section>
<div class="dashboard-columns">
    <section class="panel assignments-panel">
        <div class="section-heading">
            <div>
                <h2>Bài tập gần đây</h2>
                <p class="muted">Từng bước nhỏ, thêm nhiều kiến thức.</p>
            </div>
            <a class="text-link" href="<?= e(url('assignments')) ?>">Xem tất cả <?= icon('arrow') ?></a>
        </div>
        <?php if (!$assignments): ?>
        <div class="empty-state">
            <?= icon('book') ?>
            <h3>Lớp chưa có bài tập</h3>
            <p>Bài tập mới sẽ xuất hiện tại đây.</p>
        </div>
        <?php else: foreach ($assignments as $assignment): ?>
        <a class="assignment-row" href="<?= e(url('assignment', ['id' => $assignment['id']])) ?>">
            <span class="document-icon">
                <?= icon('file') ?>
                <small><?= e(strtoupper(pathinfo($assignment['original_name'], PATHINFO_EXTENSION))) ?></small>
            </span>
            <div class="assignment-info">
                <h3><?= e($assignment['title']) ?></h3>
                <p>
                    <?= e($assignment['teacher_name']) ?>
                    <span>·</span>
                    <?= $assignment['due_at'] ? 'Hạn ' . e(date_label($assignment['due_at'])) : 'Không giới hạn thời gian' ?>
                </p>
            </div>
            <div class="assignment-status">
                <?php if (teacher()): ?>
                <span class="badge neutral"><?= (int) $assignment['submission_count'] ?> bài nộp</span>
                <?php else: ?>
                <span class="badge <?= $assignment['mine'] ? 'success' : 'amber' ?>"><?= $assignment['mine'] ? 'Đã nộp' : 'Chưa nộp' ?></span>
                <?php endif ?><?= icon('arrow') ?>
            </div>
        </a>
        <?php endforeach; endif ?>
        <div class="panel-bottom">
            <?= icon('spark') ?>
            <span>Mỗi bài tập là một cơ hội để tiến bộ.</span>
        </div>
    </section>
    <section class="puzzle-feature">
        <div class="feature-heading">
            <span class="feature-tag"><?= icon('puzzle') ?>GÓC THỬ THÁCH</span>
            <span>↗</span>
        </div>
        <span class="feature-flower" aria-hidden="true">✳</span>
        <p class="eyebrow">MỘT CHÚT TÒ MÒ, MỘT CHÚT TƯ DUY</p>
        <h2>
            Đọc gợi ý.
            <br />
            Tìm điều bí ẩn.
        </h2>
        <p><?= $challenge ? e($challenge['title']) : 'Những câu đố nho nhỏ đang chờ bạn khám phá.' ?></p>
        <a class="button dark" href="<?= e(url($challenge && !teacher() ? 'challenge' : 'challenges', $challenge && !teacher() ? ['id' => $challenge['id']] : [])) ?>"><?= teacher() ? 'Quản lý thử thách' : 'Thử sức ngay' ?><?= icon('arrow') ?></a>
    </section>
</div>
<section class="panel members-panel">
    <div class="section-heading">
        <div>
            <h2>Những gương mặt cùng lớp</h2>
            <p class="muted">Kết nối và để lại một lời nhắn cho nhau.</p>
        </div>
        <a class="text-link" href="<?= e(url('users')) ?>">Tất cả thành viên <?= icon('arrow') ?></a>
    </div>
    <div class="member-strip">
        <?php foreach ($members as $index => $member): ?>
        <a class="member-mini" href="<?= e(url('profile', ['id' => $member['id']])) ?>">
            <span class="avatar color-<?= $index % 4 ?>"><?= e(initials($member['full_name'])) ?></span>
            <div>
                <strong><?= e($member['full_name']) ?></strong>
                <small><?= $member['role'] === 'teacher' ? 'Giáo viên' : 'Sinh viên' ?></small>
            </div>
        </a>
        <?php endforeach ?>
    </div>
</section>
