<section class="panel empty-state error-state">
    <span class="error-code"><?= (int) $status ?></span>
    <h1><?= e($title) ?></h1>
    <p><?= e($message) ?></p>
    <a href="<?= e(url($user ? 'dashboard' : 'login')) ?>" class="button primary">Trở về <?= icon('arrow') ?></a>
</section>
