<a class="back-link" href="<?= e(url('assignments')) ?>">← Trở về bài tập</a>
<div class="page-heading">
    <div>
        <p class="eyebrow">THÊM CƠ HỘI HỌC TẬP</p>
        <h1>Giao một bài tập mới</h1>
        <p class="muted">Chia sẻ đề bài và tài liệu để cả lớp cùng bắt đầu.</p>
    </div>
</div>
<section class="panel form-panel">
    <form method="post" enctype="multipart/form-data" action="<?= e(url('assignment-new')) ?>" class="stack-form">
        <?= csrf() ?>
        <input type="hidden" name="action" value="assignment_create" />
        <label>
            Tên bài tập
            <input
                name="title"
                maxlength="180"
                placeholder="Ví dụ: Thiết kế trang giới thiệu bản thân"
                required
            />
        </label>
        <label>
            Nội dung hướng dẫn
            <textarea
                name="description"
                rows="5"
                maxlength="6000"
                placeholder="Mục tiêu, yêu cầu và những lưu ý dành cho sinh viên..."
                required
            ></textarea>
        </label>
        <label>
            Hạn nộp
            <span class="optional">(không bắt buộc)</span>
            <input type="datetime-local" name="due_at" />
            <small class="field-hint">Giờ Việt Nam (UTC+7). Bài nộp muộn vẫn được nhận và đánh dấu.</small>
        </label>
        <label class="upload-zone">
            <?= icon('upload') ?>
            <strong>Chọn file đề bài</strong>
            <span>Tài liệu, bảng tính, ảnh hoặc ZIP · Tối đa 10 MB</span>
            <input
                type="file"
                name="file"
                accept=".txt,.pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.csv,.zip,.png,.jpg,.jpeg"
                required
            />
        </label>
        <div class="form-actions">
            <a href="<?= e(url('assignments')) ?>" class="button secondary">Hủy</a>
            <button class="button primary"><?= icon('plus') ?>Giao bài cho lớp</button>
        </div>
    </form>
</section>
