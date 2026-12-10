<?= $this->extend('layout/v_template') ?>
<?= $this->section('title') ?>Admin Login<?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="surface login-panel">
    <div class="login-cover" aria-hidden="true">
        <div class="login-cover-icon"><i class="bi bi-shield-lock"></i></div>
    </div>
    <section class="login-content" aria-labelledby="login-title">
        <a class="text-link login-back" href="<?= esc(base_url(), 'attr') ?>">
            <i class="bi bi-arrow-left" aria-hidden="true"></i> Back to portfolio
        </a>
        <h1 id="login-title">Admin Login</h1>
        <p>Sign in to manage work experience.</p>
        <?= view('layout/notifications') ?>
        <form action="<?= esc(base_url('auth/login_process'), 'attr') ?>" method="post" class="vstack gap-3">
            <?= csrf_field() ?>
            <div>
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" id="username" class="form-control" autocomplete="username" maxlength="100" required>
            </div>
            <div>
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Sign In <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
        </form>
    </section>
</div>

<?= $this->endSection() ?>
