<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>

<body>

<div class="login-page">

    <div class="login-card">

        <div class="login-icon">
            <i class="bi bi-mortarboard-fill"></i>
        </div>

        <h3 class="login-title">Login Mahasiswa</h3>

        <p class="login-subtitle">
            Silakan masuk menggunakan akun akademik Anda
        </p>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle me-1"></i>
                <?= html_escape($error); ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('login/proses'); ?>" method="post">

            <div class="mb-3">
                <label class="form-label">NIM</label>

                <input
                    type="text"
                    name="nim"
                    class="form-control"
                    placeholder="Masukkan NIM"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-box-arrow-in-right me-1"></i>
                Login
            </button>

        </form>

        <div class="login-footer">
            © <?= date('Y'); ?> Sistem Informasi Akademik
        </div>

    </div>

</div>

</body>
</html>