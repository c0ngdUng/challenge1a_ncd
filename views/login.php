<main class="login-layout">
    <section class="login-story">
        <a class="brand light" href="/">
            <span class="brand-mark"><?= icon('book') ?></span>
            <span>
                Lớp mình
                <span class="brand-dot">.</span>
                <small>HỌC CÙNG NHAU, TIẾN XA HƠN</small>
            </span>
        </a>
        <div class="story-copy">
            <span class="eyebrow light-text">MỘT LỚP HỌC. NHIỀU KHẢ NĂNG.</span>
            <h1>
                Nơi mỗi ngày
                <br />
                đều có điều
                <em>mới.</em>
            </h1>
            <p>
                Một không gian nhỏ để kết nối với lớp,
                <br />
                hoàn thành bài tập và nuôi dưỡng sự tò mò.
            </p>
            <div class="book-scene" aria-hidden="true">
                <div class="scene-orbit"></div>
                <span class="scene-star star-one">✦</span>
                <span class="scene-star star-two">✧</span>
                <div class="scene-book book-back"></div>
                <div class="scene-book book-front">
                    <span>
                        LỚP
                        <br />
                        MÌNH
                        <span class="book-flower">✳</span>
                    </span>
                    <div class="book-rule"></div>
                    <small>CÙNG NHAU KHÁM PHÁ</small>
                </div>
                <div class="scene-pill"><?= icon('check') ?>Thêm một điều mới mỗi ngày</div>
            </div>
        </div>
        <div class="story-footer">
            <span>CHALLENGE 1A</span>
            <span>Được tạo cho những người ham học hỏi ↗</span>
        </div>
    </section>
    <section class="login-form-section">
        <div class="login-form-wrap">
            <span class="welcome-icon"><?= icon('spark') ?></span>
            <p class="eyebrow">KHÔNG GIAN LỚP HỌC 1A</p>
            <h2>Chào bạn trở lại.</h2>
            <p class="muted login-description">Đăng nhập để tiếp tục hành trình học tập cùng lớp.</p>
            <form method="post" action="<?= e(url('login')) ?>" class="stack-form">
                <?= csrf() ?>
                <input type="hidden" name="action" value="login" />
                <label>
                    Tên đăng nhập
                    <input
                        name="username"
                        placeholder="Nhập tên đăng nhập của bạn"
                        autocomplete="username"
                        maxlength="40"
                        required
                        autofocus
                    />
                </label>
                <label>
                    Mật khẩu
                    <span class="password-wrap">
                        <input
                            id="login-password"
                            type="password"
                            name="password"
                            placeholder="Nhập mật khẩu"
                            autocomplete="current-password"
                            maxlength="72"
                            required
                        />
                        <button
                            class="password-toggle"
                            type="button"
                            data-password="login-password"
                            aria-label="Hiện mật khẩu"
                        >
                            Hiện
                        </button>
                    </span>
                </label>
                <button class="button primary full" type="submit">Vào lớp học <?= icon('arrow') ?></button>
            </form>
            <div class="demo-accounts">
                <div>
                    <span class="small-overline">TÀI KHOẢN TRẢI NGHIỆM</span>
                    <span class="badge neutral">Demo</span>
                </div>
                <p>
                    Giáo viên:
                    <code>teacher1</code>
                    ,
                    <code>teacher2</code>
                    <br />
                    Sinh viên:
                    <code>student1</code>
                    ,
                    <code>student2</code>
                </p>
                <p>
                    Mật khẩu chung:
                    <code>123456a@A</code>
                </p>
            </div>
            <p class="login-help">
                <?= icon('lock') ?>Thông tin lớp học chỉ dành cho thành viên đã đăng nhập.
            </p>
        </div>
    </section>
</main>
