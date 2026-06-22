<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Pengolahan Data</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/auth.css') ?>">
</head>
<body>
    <div class="page-background">
        <span class="shape shape-1"></span>
        <span class="shape shape-2"></span>
        <span class="shape shape-3"></span>
    </div>

    <div class="login-card">
        <div class="login-card">
            <div class="login-header">
                <img src="<?= base_url('assets/img/image.png') ?>" alt="Pusbangkom Logo">
                <div>
                    <h1>Login</h1>
                    <p>Kelola data peserta dan laporan dengan cepat.</p>
                </div>
            </div>

            <?php if($this->session->flashdata('error')): ?>
                <div class="error-message">
                    <?= $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= base_url('auth/login') ?>">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" placeholder="Masukkan username" required>

                <label for="password">Password</label>
                <input id="password" type="password" name="password" placeholder="Masukkan password" required>

                <button type="submit">Masuk</button>
            </form>
    </div>
</body>
</html>

</body>
</html>