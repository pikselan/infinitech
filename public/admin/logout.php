<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (!is_post()) {
    redirect('dashboard.php');
}
verify_csrf();
unset($_SESSION['admin']);
session_regenerate_id(true);
redirect('login.php?logged_out=1');
