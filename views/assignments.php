<div class="page-heading">
    <div>
        <p class="eyebrow">HỌC THÊM MỖI NGÀY</p>
        <h1>
            Từng bài tập, thêm một bước
            <span class="heading-spark">✳</span>
        </h1>
        <p class="muted">Tài liệu và bài tập của lớp, gọn gàng trong một không gian.</p>
    </div>
    <?php if (teacher()): ?>
    <a class="button primary" href="<?= e(url('assignment-new')) ?>"><?= icon('plus') ?>Giao bài tập</a>
    <?php endif ?>
</div>
<div class="list-summary">
    <span class="badge success"><?= count($assignments) ?> bài tập</span>
    <span class="muted"><?= teacher() ? 'Theo dõi bài làm của cả lớp tại từng bài tập.' : 'Tải đề bài, hoàn thành và nộp bài làm của bạn.' ?></span>
</div>
<div class="assignment-grid">
    <?php foreach ($assignments as $assignment): ?>
    <article class="panel assignment-card">
        <div class="card-top">
            <span class="file-tile"><?= icon('file') ?></span>
            <span class="badge <?= teacher() ? 'neutral' : ($assignment['mine'] ? 'success' : 'amber') ?>"><?= teacher() ? (int) $assignment['submission_count'] . ' bài nộp' : ($assignment['mine'] ? 'Đã nộp bài' : 'Chưa nộp') ?></span>
        </div>
        <p class="small-overline">BÀI TẬP #<?= str_pad((string) $assignment['id'], 2, '0', STR_PAD_LEFT) ?></p>
        <h2><a href="<?= e(url('assignment', ['id' => $assignment['id']])) ?>"><?= e($assignment['title']) ?></a></h2>
        <p class="muted card-description"><?= e($assignment['description']) ?></p>
        <div class="assignment-card-meta">
            <span><?= icon('user') ?><?= e($assignment['teacher_name']) ?></span>
            <span><?= icon('clock') ?><?= $assignment['due_at'] ? 'Hạn ' . e(date_label($assignment['due_at'], true)) : 'Không có hạn nộp' ?></span>
        </div>
        <a class="card-footer-link" href="<?= e(url('assignment', ['id' => $assignment['id']])) ?>">Xem chi tiết<?= icon('arrow') ?></a>
    </article>
    <?php endforeach ?>
</div>
<?php if (!$assignments): ?>
<div class="panel empty-state">
    <?= icon('book') ?>
    <h3>Chưa có bài tập nào</h3>
    <p>Bài tập mới sẽ được cập nhật tại đây.</p>
</div>
<?php endif ?>
