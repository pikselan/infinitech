<?php
$siteName = $general['site_name'] !== '' ? $general['site_name'] : 'infinitech';
$homeUrl = '/?lang=' . $lang;
$socialLinks = array_filter([$general['linkedin'] ?? '', $general['instagram'] ?? ''], static fn (mixed $url): bool => is_string($url) && is_http_url($url));
$structuredData = [
    '@context' => 'https://schema.org',
    '@type' => 'ProfessionalService',
    'name' => $siteName,
    'url' => APP_URL . '/',
    'image' => $ogImage,
    'logo' => app_url('assets/images/favicon.svg'),
    'inLanguage' => $lang,
    'description' => $description,
    'email' => $general['email'],
    'address' => ['@type' => 'PostalAddress', 'addressLocality' => $general['location']],
    'knowsLanguage' => ['en', 'id'],
];
if ($socialLinks !== []) {
    $structuredData['sameAs'] = array_values($socialLinks);
}
?>
<!doctype html>
<html lang="<?= e($lang) ?>" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($description) ?>">
    <meta name="keywords" content="<?= e($keywords) ?>">
    <meta name="author" content="<?= e($siteName) ?>">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="theme-color" content="#f6f8f2">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <link rel="alternate" hreflang="en" href="<?= e(APP_URL . '/?lang=en') ?>">
    <link rel="alternate" hreflang="id" href="<?= e(APP_URL . '/?lang=id') ?>">
    <link rel="alternate" hreflang="x-default" href="<?= e(APP_URL . '/?lang=en') ?>">
    <link rel="icon" href="<?= asset('assets/images/favicon.svg') ?>" type="image/svg+xml">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($siteName) ?>">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta property="og:locale" content="<?= $lang === 'id' ? 'id_ID' : 'en_US' ?>">
    <meta property="og:locale:alternate" content="<?= $lang === 'id' ? 'en_US' : 'id_ID' ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($title) ?>">
    <meta name="twitter:description" content="<?= e($description) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('infinitech-theme');
                document.documentElement.dataset.theme = saved === 'dark' ? 'dark' : 'light';
            } catch (error) {
                document.documentElement.dataset.theme = 'light';
            }
        }());
    </script>
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
    <script src="<?= asset('assets/js/main.js') ?>" defer></script>
    <script type="application/ld+json"><?= json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
</head>
<body>
<a class="skip-link" href="#main-content"><?= e($ui['skip']) ?></a>
<header class="site-header">
    <div class="section-shell header-inner">
        <a class="brand" href="<?= e($homeUrl) ?>" aria-label="<?= e($siteName) ?> — <?= e($ui['home']) ?>">
            <?= brand_mark() ?>
            <span class="brand-word"><?= e($siteName) ?><span class="brand-dot">.</span></span>
        </a>
        <nav class="desktop-nav" aria-label="<?= e($ui['main_navigation']) ?>">
            <a href="#services"><?= e($ui['nav_services']) ?></a>
            <a href="#work"><?= e($ui['nav_work']) ?></a>
            <a href="#about"><?= e($ui['nav_about']) ?></a>
            <a href="#contact"><?= e($ui['nav_contact']) ?></a>
        </nav>
        <div class="header-actions">
            <div class="language-switcher" aria-label="<?= e($ui['language']) ?>">
                <a href="<?= e(lang_url('en')) ?>" class="<?= $lang === 'en' ? 'is-active' : '' ?>" lang="en" hreflang="en" aria-current="<?= $lang === 'en' ? 'page' : 'false' ?>">EN</a>
                <span aria-hidden="true">/</span>
                <a href="<?= e(lang_url('id')) ?>" class="<?= $lang === 'id' ? 'is-active' : '' ?>" lang="id" hreflang="id" aria-current="<?= $lang === 'id' ? 'page' : 'false' ?>">ID</a>
            </div>
            <button class="icon-button theme-toggle" type="button" data-theme-toggle aria-label="<?= e($ui['theme']) ?>" title="<?= e($ui['theme']) ?>">
                <span class="theme-icon-sun"><?= icon('sun') ?></span>
                <span class="theme-icon-moon"><?= icon('moon') ?></span>
            </button>
            <a class="header-cta" href="#contact"><?= e($ui['header_cta']) ?><?= icon('arrow-up-right') ?></a>
            <button class="icon-button mobile-menu-button" type="button" data-menu-toggle aria-expanded="false" aria-controls="mobile-nav" aria-label="<?= e($ui['menu']) ?>">
                <span class="menu-icon-open"><?= icon('menu') ?></span>
                <span class="menu-icon-close"><?= icon('close') ?></span>
            </button>
        </div>
    </div>
    <nav class="mobile-nav" id="mobile-nav" aria-label="<?= e($ui['mobile_navigation']) ?>" hidden>
        <div class="section-shell mobile-nav-inner">
            <a href="#services"><?= e($ui['nav_services']) ?><?= icon('arrow-up-right') ?></a>
            <a href="#work"><?= e($ui['nav_work']) ?><?= icon('arrow-up-right') ?></a>
            <a href="#about"><?= e($ui['nav_about']) ?><?= icon('arrow-up-right') ?></a>
            <a href="#contact"><?= e($ui['nav_contact']) ?><?= icon('arrow-up-right') ?></a>
            <a class="button button-dark" href="#contact"><?= e($ui['header_cta']) ?><?= icon('arrow-up-right') ?></a>
        </div>
    </nav>
</header>
<main id="main-content">
