<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (current_admin()) {
    redirect('dashboard.php');
}

$error = '';
$email = '';
$loggedOut = isset($_GET['logged_out']);

if (is_post()) {
    verify_csrf();
    $email = clean_text($_POST['email'] ?? '', 190);
    $password = (string) ($_POST['password'] ?? '');
    $lockedUntil = (int) ($_SESSION['login_locked_until'] ?? 0);

    if ($lockedUntil > time()) {
        $error = 'Too many attempts. Please wait a minute and try again.';
    } elseif ($email === '' || $password === '') {
        $error = 'Enter your email and password.';
    } else {
        try {
            $statement = db()->prepare('SELECT * FROM admin_users WHERE email = ? LIMIT 1');
            $statement->execute([$email]);
            $user = $statement->fetch();

            if ($user && password_verify($password, (string) $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin'] = [
                    'id' => (int) $user['id'],
                    'name' => (string) $user['name'],
                    'email' => (string) $user['email'],
                    'role' => (string) $user['role'],
                ];
                unset($_SESSION['login_attempts'], $_SESSION['login_locked_until']);
                redirect('dashboard.php');
            }

            $attempts = (int) ($_SESSION['login_attempts'] ?? 0) + 1;
            $_SESSION['login_attempts'] = $attempts;
            if ($attempts >= 5) {
                $_SESSION['login_locked_until'] = time() + 60;
                $_SESSION['login_attempts'] = 0;
            }
            $error = 'Those credentials do not match our records.';
            sleep(1);
        } catch (Throwable $exception) {
            $error = 'The admin database is unavailable. Check the schema and connection settings.';
        }
    }
}
?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign in · infinitech CMS</title>
    <script>try { document.documentElement.dataset.theme = localStorage.getItem('infinitech-theme') === 'dark' ? 'dark' : 'light'; } catch (error) { document.documentElement.dataset.theme = 'light'; }</script>
    <link rel="icon" href="<?= asset('assets/images/favicon.svg') ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= asset('admin/assets/admin.css') ?>">
    <script src="<?= asset('admin/assets/admin.js') ?>" defer></script>
</head>
<body class="login-body">
<main class="login-layout">
    <section class="login-brand-panel">
        <a class="admin-brand login-brand" href="/"><?= brand_mark() ?><span>infinitech<span>.</span><small>CMS</small></span></a>
        <div class="login-brand-copy"><p class="login-kicker">YOUR DIGITAL HOME, IN GOOD HANDS</p><h1>Make every<br>update feel effortless.</h1><p>Manage your story, showcase your work, and keep your website moving forward.</p></div>
        <div class="login-orbit" aria-hidden="true"><span></span><span></span><span></span><i>∞</i></div>
        <a class="login-back" href="/"><?= icon('arrow-left') ?>Back to website</a>
    </section>
    <section class="login-form-panel">
        <div class="login-form-wrap">
            <div class="login-mobile-brand"><a class="admin-brand" href="/"><?= brand_mark() ?><span>infinitech<span>.</span><small>CMS</small></span></a></div>
            <p class="login-eyebrow">ADMIN ACCESS</p>
            <h2>Welcome back.</h2>
            <p class="login-subtitle">Sign in to manage your infinitech website.</p>
            <?php if ($loggedOut): ?><div class="admin-alert admin-alert-success"><?= icon('check') ?>You have been signed out safely.</div><?php endif; ?>
            <?php if ($error !== ''): ?><div class="admin-alert admin-alert-error"><?= e($error) ?></div><?php endif; ?>
            <form class="login-form" method="post" action="login.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <label for="email">Email address</label>
                <div class="login-input"><?= icon('mail') ?><input id="email" name="email" type="email" autocomplete="username" required value="<?= e($email) ?>" placeholder="you@example.com"></div>
                <div class="login-label-row"><label for="password">Password</label><span>Secure access</span></div>
                <div class="login-input"><?= icon('lock') ?><input id="password" name="password" type="password" autocomplete="current-password" required placeholder="Enter your password"><button type="button" data-password-toggle aria-label="Show password"><?= icon('eye') ?></button></div>
                <button class="login-submit" type="submit"><span>Sign in to dashboard</span><?= icon('arrow-right') ?></button>
            </form>
            <p class="login-help">Need an account? Ask your website administrator.</p>
        </div>
        <div class="login-form-footer"><span>infinitech.my.id</span><button type="button" data-theme-toggle><?= icon('sun') ?><?= icon('moon') ?><span>Toggle theme</span></button></div>
    </section>
</main>
</body>
</html>
