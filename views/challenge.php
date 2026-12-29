<a class="back-link" href="<?= e(url('challenges')) ?>">← Trở về thử thách</a>
<div class="page-heading">
    <div>
        <p class="eyebrow">GÓC THỬ THÁCH · #<?= str_pad((string) $challenge['id'], 2, '0', STR_PAD_LEFT) ?></p>
        <h1>
            <?= e($challenge['title']) ?>
            <span class="heading-spark amber-text">✦</span>
        </h1>
        <p class="muted">Một thử thách từ <?= e($challenge['teacher_name']) ?> · <?= e(date_label($challenge['created_at'])) ?></p>
    </div>
    <?php if ($progress && $progress['solved_at']): ?>
    <span class="badge success"><?= icon('check') ?>Đã khám phá</span>
    <?php endif ?>
</div>
<div class="puzzle-detail-grid">
    <section class="panel puzzle-hint-panel">
        <span class="feature-tag"><?= icon('spark') ?>MANH MỐI DÀNH CHO BẠN</span>
        <span class="hint-flower" aria-hidden="true">✳</span>
        <h2>Điều bí ẩn nằm trong gợi ý.</h2>
        <p class="hint-body"><?= nl2br(e($challenge['hint'])) ?></p>
        <div class="hint-note"><?= icon('puzzle') ?>Chậm một chút, nghĩ thêm một chút.</div>
    </section>
    <section class="panel puzzle-answer-panel">
        <span class="stat-icon mint"><?= icon('lock') ?></span>
        <h2><?= teacher() ? 'Thử thách đã sẵn sàng' : 'Bạn nghĩ đáp án là gì?' ?></h2>
        <?php if (teacher()): ?>
        <p class="muted">
            Sinh viên có thể đọc gợi ý và nhập đáp án tại đây. Khi trả lời đúng, nội dung tác phẩm sẽ được mở.
        </p>
        <a href="<?= e(url('challenges')) ?>" class="button secondary">Trở về danh sách <?= icon('arrow') ?></a>
        <?php else: ?>
        <p class="muted">
            Nhập tên tác phẩm không dấu, không phân biệt chữ hoa/chữ thường. Các từ cách nhau một dấu cách.
        </p>
        <form method="post" action="<?= e(url('challenge', ['id' => $challenge['id']])) ?>" class="stack-form">
            <?= csrf() ?>
            <input type="hidden" name="action" value="challenge_guess" />
            <input type="hidden" name="id" value="<?= $challenge['id'] ?>" />
            <label>
                Đáp án của bạn
                <input
                    name="answer"
                    maxlength="<?= CHALLENGE_ANSWER_MAX_BYTES ?>"
                    placeholder="ten tac pham"
                    required
                    autocomplete="off"
                    spellcheck="false"
                />
            </label>
            <button class="button primary full">Mở khóa tác phẩm <?= icon('arrow') ?></button>
        </form>
        <p class="field-hint attempt-count"><?= $progress ? (int) $progress['attempts'] . ' lần thử · ' : '' ?>Có thể nhập kèm hoặc bỏ đuôi .txt.</p>
        <?php endif ?>
    </section>
</div>
<?php if ($poem !== null): ?>
<section class="panel unlocked-poem">
    <span class="badge success"><?= icon('check') ?>BÍ ẨN ĐÃ ĐƯỢC MỞ</span>
    <h2>Một tác phẩm dành cho bạn.</h2>
    <pre><?= e($poem) ?></pre>
    <p class="muted">Nội dung chỉ mở sau mỗi lần nhập đúng đáp án. Bạn có thể thử lại bất cứ lúc nào.</p>
</section>
<?php endif ?>
