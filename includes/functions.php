<?php

declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function asset(string $path): string
{
    return '/' . ltrim($path, '/');
}

function app_url(string $path = ''): string
{
    return APP_URL . ($path !== '' ? '/' . ltrim($path, '/') : '');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('Your session expired. Please go back and try again.');
    }
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message === null) {
        $message = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $message;
    }

    $_SESSION['flash'][$key] = $message;
    return null;
}

function current_lang(): string
{
    $requested = $_GET['lang'] ?? null;
    if (is_string($requested) && in_array($requested, ['en', 'id'], true)) {
        $_SESSION['language'] = $requested;
        setcookie('infinitech_lang', $requested, [
            'expires' => time() + 31536000,
            'path' => '/',
            'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
            'httponly' => false,
            'samesite' => 'Lax',
        ]);
        return $requested;
    }

    $sessionLanguage = $_SESSION['language'] ?? null;
    $cookieLanguage = $_COOKIE['infinitech_lang'] ?? null;
    if (is_string($sessionLanguage) && in_array($sessionLanguage, ['en', 'id'], true)) {
        return $sessionLanguage;
    }
    if (is_string($cookieLanguage) && in_array($cookieLanguage, ['en', 'id'], true)) {
        return $cookieLanguage;
    }

    return 'en';
}

function lang_url(string $lang): string
{
    return '?lang=' . ($lang === 'id' ? 'id' : 'en');
}

function clean_text(mixed $value, int $maxLength = 5000): string
{
    if (!is_scalar($value) && $value !== null) {
        return '';
    }
    $value = trim(strip_tags((string) $value));
    if (function_exists('mb_substr')) {
        return mb_substr($value, 0, $maxLength);
    }
    return substr($value, 0, $maxLength);
}

function is_valid_email(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function is_http_url(string $url): bool
{
    return (bool) preg_match('#^https?://#i', $url) && filter_var($url, FILTER_VALIDATE_URL) !== false;
}

function is_safe_image_url(string $url): bool
{
    return is_http_url($url) || (str_starts_with($url, '/') && !str_starts_with($url, '//'));
}
