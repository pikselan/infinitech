<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit('Not found');
}

require_once dirname(__DIR__) . '/includes/bootstrap.php';

$prompt = static function (string $label): string {
    echo $label;
    $value = fgets(STDIN);
    return $value === false ? '' : trim($value);
};

$hiddenPrompt = static function (string $label): string {
    echo $label;
    $value = '';
    if (function_exists('shell_exec')) {
        @shell_exec('stty -echo');
        $line = fgets(STDIN);
        @shell_exec('stty echo');
        echo PHP_EOL;
        $value = $line === false ? '' : trim($line);
    } else {
        $line = fgets(STDIN);
        $value = $line === false ? '' : trim($line);
    }
    return $value;
};

try {
    $email = getenv('INFINITECH_ADMIN_EMAIL') ?: $prompt('Admin email: ');
    $email = strtolower(clean_text($email, 190));
    if (!is_valid_email($email)) {
        fwrite(STDERR, "Please enter a valid email address.\n");
        exit(1);
    }

    $name = getenv('INFINITECH_ADMIN_NAME') ?: $prompt('Admin name: ');
    $name = clean_text($name, 190);
    if ($name === '') {
        fwrite(STDERR, "Please enter a name.\n");
        exit(1);
    }

    $password = getenv('INFINITECH_ADMIN_PASSWORD') ?: $hiddenPrompt('Admin password (minimum 12 characters): ');
    if (strlen($password) < 12) {
        fwrite(STDERR, "Password must be at least 12 characters long.\n");
        exit(1);
    }

    $statement = db()->prepare(
        'INSERT INTO admin_users (name, email, password_hash, role) VALUES (?, ?, ?, ?) '
        . 'ON DUPLICATE KEY UPDATE name = VALUES(name), password_hash = VALUES(password_hash), role = VALUES(role)'
    );
    $statement->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), 'admin']);
    echo "Admin account ready: {$email}\n";
    echo "Sign in at /admin/login.php\n";
} catch (Throwable $exception) {
    fwrite(STDERR, "Could not create the admin account: " . $exception->getMessage() . "\n");
    fwrite(STDERR, "Check database/schema.sql and your .env database settings.\n");
    exit(1);
}
