<a class="back-link" href="<?= e(url('assignments')) ?>">← Trở về bài tập</a>
<div class="page-heading">
    <div>
        <p class="eyebrow">BÀI TẬP #<?= str_pad((string) $assignment['id'], 2, '0', STR_PAD_LEFT) ?></p>
        <h1><?= e($assignment['title']) ?></h1>
        <p class="muted"><?= e($assignment['teacher_name']) ?> · Đăng ngày <?= e(date_label($assignment['created_at'])) ?></p>
    </div>
    <span class="badge <?= $assignment['due_at'] ? 'amber' : 'neutral' ?>"><?= icon('clock') ?><?= $assignment['due_at'] ? 'Hạn ' . e(date_label($assignment['due_at'], true)) : 'Không có hạn nộp' ?></span>
</div>
<section class="panel detail-panel">
    <h2>Hướng dẫn bài tập</h2>
    <div class="prose"><?= nl2br(e($assignment['description'])) ?></div>
    <a class="attachment" href="<?= e(url('download', ['type' => 'assignment', 'id' => $assignment['id']])) ?>">
        <span class="file-tile"><?= icon('file') ?></span>
        <div>
            <strong><?= e($assignment['original_name']) ?></strong>
            <small><?= number_format($assignment['file_size'] / 1024, 1) ?> KB · File đề bài</small>
        </div>
        <span class="download-label"><?= icon('download') ?>Tải đề bài</span>
    </a>
</section>
<?php if (teacher()): ?>
<section class="panel submissions-panel">
    <div class="section-heading">
        <div>
            <h2>
                Bài làm của sinh viên
                <span class="count-pill"><?= count($submissions) ?></span>
            </h2>
            <p class="muted">Danh sách này chỉ hiển thị với giáo viên.</p>
        </div>
        <span class="badge purple"><?= icon('lock') ?>Dành cho giáo viên</span>
    </div>
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>SINH VIÊN</th>
                    <th>BÀI LÀM</th>
                    <th>THỜI GIAN NỘP</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($submissions as $submission): $late = $assignment['due_at'] && $submission['submitted_at'] > $assignment['due_at']; ?>
                <tr>
                    <td>
                        <a class="person-cell" href="<?= e(url('profile', ['id' => $submission['student_id']])) ?>">
                            <span class="avatar small"><?= e(initials($submission['full_name'])) ?></span>
                            <div>
                                <strong><?= e($submission['full_name']) ?></strong>
                                <small>@<?= e($submission['username']) ?></small>
                            </div>
                        </a>
                    </td>
                    <td><?= e($submission['original_name']) ?></td>
                    <td>
                        <?= e(date_label($submission['submitted_at'], true)) ?><?php if ($late): ?>
                        <small class="late-label">Nộp muộn</small>
                        <?php endif ?>
                    </td>
                    <td>
                        <a class="button secondary compact" href="<?= e(url('download', ['type' => 'submission', 'id' => $submission['id']])) ?>">
                            <?= icon('download') ?>Tải bài
                        </a>
                    </td>
                </tr>
                <?php endforeach ?><?php if (!$submissions): ?>
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <?= icon('upload') ?>
                            <h3>Đang chờ những bài làm đầu tiên</h3>
                            <p>Bài nộp của sinh viên sẽ xuất hiện tại đây.</p>
                        </div>
                    </td>
                </tr>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</section>
<?php else: ?>
<section class="panel detail-panel">
    <div class="section-heading">
        <div>
            <h2>Bài làm của bạn</h2>
            <p class="muted">Chỉ bạn và giáo viên có thể tải file bài làm này.</p>
        </div>
        <span class="badge <?= $mine ? 'success' : 'amber' ?>"><?= $mine ? 'Đã nộp bài' : 'Chưa nộp bài' ?></span>
    </div>
    <?php if ($mine): ?>
    <a class="attachment" href="<?= e(url('download', ['type' => 'submission', 'id' => $mine['id']])) ?>">
        <?= icon('file') ?>
        <div>
            <strong><?= e($mine['original_name']) ?></strong>
            <small>Đã nộp lúc <?= e(date_label($mine['submitted_at'], true)) ?></small>
        </div>
        <?= icon('download') ?>
    </a>
    <?php endif ?>
    <form class="stack-form" method="post" enctype="multipart/form-data" action="<?= e(url('assignment', ['id' => $assignment['id']])) ?>">
        <?= csrf() ?>
        <input type="hidden" name="action" value="submission_create" />
        <input type="hidden" name="id" value="<?= $assignment['id'] ?>" />
        <label class="upload-zone">
            <?= icon('upload') ?>
            <strong><?= $mine ? 'Chọn file để nộp lại' : 'Chọn file bài làm của bạn' ?></strong>
            <span>Tối đa 10 MB · Nộp lại sẽ thay thế bài trước</span>
            <input
                type="file"
                name="file"
                accept=".txt,.pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.csv,.zip,.png,.jpg,.jpeg"
                required
            />
        </label>
        <div class="form-actions">
            <button class="button primary"><?= icon('upload') ?><?= $mine ? 'Nộp lại bài làm' : 'Nộp bài làm' ?></button>
        </div>
    </form>
</section>
<?php endif ?>
