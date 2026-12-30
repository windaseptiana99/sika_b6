
<?php
require_once __DIR__ . '/../../Core/Auth.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SIKA</title>
    <link rel="stylesheet" href="/sika_b6/assets/style.css">
</head>
<body class="login-page">

<div class="login-wrapper">

    <div class="login-brand">
        <div class="brand-logo">S</div>
        <h1>SIKA</h1>
        <p>Sistem Informasi Akademik</p>
    </div>

    <div class="login-card">
        <h2>Selamat Datang!</h2>
        <p>Silakan masuk ke akun akademik Anda.</p>

        <?php if (!empty($error)): ?>
            <div class="error-message">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?action=login">

            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars(Auth::csrfToken()) ?>">

            <label>Username</label>
            <input type="text" name="username"
                placeholder="Masukkan username" required>

            <label>Password</label>
            <input type="password" name="password"
                placeholder="Masukkan password" required>

            <button type="submit" class="login-button">
                Masuk ke SIKA
            </button>

        </form>
    </div>

    <p class="login-footer">
        © 2026 Sistem Informasi Akademik SIKA
    </p>

</div>

</body>
</html>
