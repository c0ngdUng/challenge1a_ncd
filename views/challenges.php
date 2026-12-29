<div class="page-heading">
    <div>
        <p class="eyebrow">DÀNH CHO NHỮNG BỘ ÓC TÒ MÒ</p>
        <h1>
            Mở gợi ý, tìm điều bí ẩn
            <span class="heading-spark amber-text">✳</span>
        </h1>
        <p class="muted">Một chút văn thơ, một chút suy luận. Bạn đã sẵn sàng?</p>
    </div>
    <?php if (teacher()): ?>
    <a class="button primary" href="<?= e(url('challenge-new')) ?>"><?= icon('plus') ?>Tạo thử thách</a>
    <?php endif ?>
</div>
<div class="challenge-intro">
    <span class="challenge-intro-icon"><?= icon('puzzle') ?></span>
    <div>
        <h2>Đoán tên tác phẩm, mở khóa nội dung.</h2>
        <p>Đọc gợi ý của giáo viên, nhập tên không dấu và khám phá tác phẩm ẩn phía sau.</p>
    </div>
    <span class="intro-star" aria-hidden="true">✧</span>
</div>
<div class="challenge-grid">
    <?php foreach ($challenges as $index => $challenge): ?>
    <article class="panel challenge-card">
        <div class="card-top">
            <span class="challenge-number">THỬ THÁCH <?= str_pad((string) $challenge['id'], 2, '0', STR_PAD_LEFT) ?></span>
            <span class="badge <?= $challenge['solved_at'] ? 'success' : 'amber' ?>"><?= $challenge['solved_at'] ? 'Đã khám phá' : 'Chờ khám phá' ?></span>
        </div>
        <span class="challenge-decoration" aria-hidden="true"><?= ['✳', '✦', '✺'][$index % 3] ?></span>
        <h2><a href="<?= e(url('challenge', ['id' => $challenge['id']])) ?>"><?= e($challenge['title']) ?></a></h2>
        <p class="muted challenge-hint"><?= e($challenge['hint']) ?></p>
        <div class="challenge-author"><?= icon('user') ?><?= e($challenge['teacher_name']) ?></div>
        <a class="card-footer-link" href="<?= e(url('challenge', ['id' => $challenge['id']])) ?>">
            <?= teacher() ? 'Xem gợi ý' : 'Giải câu đố' ?><?= icon('arrow') ?>
        </a>
    </article>
    <?php endforeach ?>
</div>
<?php if (!$challenges): ?>
<div class="panel empty-state">
    <?= icon('puzzle') ?>
    <h3>Một bí ẩn mới đang được chuẩn bị</h3>
    <p>Quay lại sau để cùng thử sức nhé.</p>
</div>
<?php endif ?>
