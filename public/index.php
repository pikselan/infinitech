<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';

$lang = current_lang();
$repository = new ContentRepository();
$settings = $repository->settings();
$general = $settings['general'];
$home = $settings['home'][$lang];
$seo = $settings['seo'];
$portfolio = $repository->publicPortfolio(3);

$title = (string) ($seo['title_' . $lang] ?? $seo['title_en']);
$description = (string) ($seo['description_' . $lang] ?? $seo['description_en']);
$keywords = (string) ($seo['keywords_' . $lang] ?? $seo['keywords_en']);
$canonical = APP_URL . '/?lang=' . $lang;
$ogImage = (string) ($seo['og_image'] ?? '/assets/images/og-image.png');
if (!preg_match('#^https?://#', $ogImage)) {
    $ogImage = app_url(ltrim($ogImage, '/'));
}

require __DIR__ . '/../templates/home.php';
