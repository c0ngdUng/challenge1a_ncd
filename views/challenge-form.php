<a class="back-link" href="<?= e(url('challenges')) ?>">← Trở về thử thách</a>
<div class="page-heading">
    <div>
        <p class="eyebrow">KHƠI GỢI TRÍ TÒ MÒ</p>
        <h1>Tạo một điều bí ẩn</h1>
        <p class="muted">Chọn tác phẩm, viết gợi ý và mời cả lớp thử sức.</p>
    </div>
</div>
<section class="panel form-panel">
    <form class="stack-form" method="post" enctype="multipart/form-data" action="<?= e(url('challenge-new')) ?>">
        <?= csrf() ?>
        <input type="hidden" name="action" value="challenge_create" />
        <label>
            Tên thử thách
            <input name="title" maxlength="180" placeholder="Ví dụ: Một miền ký ức" required />
            <small class="field-hint">Đặt một tiêu đề gợi tò mò, tránh tiết lộ đáp án.</small>
        </label>
        <label>
            Gợi ý cho sinh viên
            <textarea
                name="hint"
                rows="5"
                maxlength="4000"
                placeholder="Những manh mối để tìm ra tên tác phẩm..."
                required
            ></textarea>
        </label>
        <div class="info-box">
            <?= icon('spark') ?>
            <p>
                Tên file chính là đáp án. Dùng tên không dấu, chấp nhận chữ hoa/chữ thường; các từ cách nhau
                một dấu cách. Ví dụ:
                <code>ten tac pham.txt</code>
                . Nội dung file là tác phẩm sẽ được mở khi trả lời đúng.
            </p>
        </div>
        <label class="upload-zone amber-zone">
            <?= icon('upload') ?>
            <strong>Chọn file tác phẩm .txt</strong>
            <span>Văn bản UTF-8 · Tối đa 256 KB · Tên file tối đa 255 byte</span>
            <input type="file" name="file" accept=".txt" required />
        </label>
        <div class="form-actions">
            <a class="button secondary" href="<?= e(url('challenges')) ?>">Hủy</a>
            <button class="button primary"><?= icon('puzzle') ?>Mở thử thách</button>
        </div>
    </form>
</section>
