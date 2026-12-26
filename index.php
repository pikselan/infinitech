<?php

declare(strict_types=1);

define('APP_URL', 'https://infinitech.my.id');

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

function lang_url(string $lang): string
{
    return '?lang=' . ($lang === 'id' ? 'id' : 'en');
}

function is_http_url(string $url): bool
{
    return (bool) preg_match('#^https?://#i', $url) && filter_var($url, FILTER_VALIDATE_URL) !== false;
}

/** Read a small, human-readable MDX frontmatter + Markdown document. */
function ix_read_mdx(string $path): array
{
    if (!is_readable($path)) {
        throw new RuntimeException('Missing content file: ' . basename($path));
    }
    $raw = file_get_contents($path);
    if ($raw === false) {
        throw new RuntimeException('Could not read content file: ' . basename($path));
    }
    $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw) ?? $raw;
    $meta = [];
    $body = $raw;

    if (preg_match('/\A---[ \t]*\R(.*?)\R---[ \t]*\R?(.*)\z/s', $raw, $matches)) {
        $body = $matches[2];
        foreach (preg_split('/\R/', $matches[1]) ?: [] as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            if (!preg_match('/^([A-Za-z0-9_]+)\s*:\s*(.*)$/', $line, $field)) {
                continue;
            }
            $value = trim($field[2]);
            if (strlen($value) >= 2) {
                $first = $value[0];
                $last = substr($value, -1);
                if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                    $value = substr($value, 1, -1);
                }
            }
            $meta[$field[1]] = $value;
        }
    }

    return ['meta' => $meta, 'sections' => ix_mdx_sections($body), 'body' => $body];
}

/** Parse ## sections, ### items, and simple Markdown lists. */
function ix_mdx_sections(string $markdown): array
{
    $sections = [];
    $current = null;
    $itemIndex = null;

    foreach (preg_split('/\R/', $markdown) ?: [] as $line) {
        if (preg_match('/^##\s+(.+?)\s*$/', $line, $match)) {
            $current = strtolower(trim($match[1]));
            $sections[$current] = ['text' => [], 'list' => [], 'items' => []];
            $itemIndex = null;
            continue;
        }
        if ($current === null) {
            continue;
        }
        if (preg_match('/^###\s+(.+?)\s*$/', $line, $match)) {
            $sections[$current]['items'][] = ['title' => trim($match[1]), 'body' => []];
            $itemIndex = count($sections[$current]['items']) - 1;
            continue;
        }
        if ($itemIndex !== null) {
            $sections[$current]['items'][$itemIndex]['body'][] = $line;
            continue;
        }
        if (preg_match('/^\s*[-+*]\s+(.+?)\s*$/', $line, $match)) {
            $sections[$current]['list'][] = trim($match[1]);
        } else {
            $sections[$current]['text'][] = $line;
        }
    }

    return $sections;
}

/** Convert the small Markdown subset used by the content files to plain text. */
function ix_md_plain(string $markdown): string
{
    $clean = [];
    foreach (preg_split('/\R/', $markdown) ?: [] as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $line = preg_replace('/^#{1,6}\s+/', '', $line) ?? $line;
        $line = preg_replace('/^[-+*]\s+/', '', $line) ?? $line;
        $line = preg_replace('/\[([^\]]+)\]\(([^)]+)\)/', '$1', $line) ?? $line;
        $line = preg_replace('/(\*\*|__)(.*?)\1/', '$2', $line) ?? $line;
        $line = preg_replace('/(\*|_)(.*?)\1/', '$2', $line) ?? $line;
        $clean[] = str_replace('`', '', $line);
    }
    return trim(preg_replace('/\s+/', ' ', implode(' ', $clean)) ?? '');
}

function ix_section_text(array $sections, string $key): string
{
    return ix_md_plain(implode("\n", $sections[$key]['text'] ?? []));
}

function ix_mdx_items(array $sections, string $key): array
{
    $items = [];
    foreach ($sections[$key]['items'] ?? [] as $index => $item) {
        $title = trim($item['title']);
        $number = (string) ($index + 1);
        if (preg_match('/^(\d+)\s+(?:—|–|-)\s+(.+)$/u', $title, $match)) {
            $number = $match[1];
            $title = trim($match[2]);
        }
        $items[] = [
            'number' => $number,
            'title' => $title,
            'description' => ix_md_plain(implode("\n", $item['body'] ?? [])),
        ];
    }
    return $items;
}

function ix_tags(string $value): array
{
    return array_values(array_filter(array_map('trim', explode(',', $value)), static fn (string $tag): bool => $tag !== ''));
}

function ix_bool(mixed $value): bool
{
    return in_array(strtolower((string) $value), ['1', 'true', 'yes', 'on'], true);
}

function ix_load_portfolio(): array
{
    $items = [];
    $files = glob(__DIR__ . '/content/portfolio/*.mdx') ?: [];
    foreach ($files as $index => $file) {
        $document = ix_read_mdx($file);
        $meta = $document['meta'];
        $sections = $document['sections'];
        $english = ix_section_text($sections, 'english');
        $indonesian = ix_section_text($sections, 'indonesia');
        $items[] = [
            'id' => $index + 1,
            'title_en' => $meta['title_en'] ?? '',
            'title_id' => $meta['title_id'] ?? '',
            'description_en' => $english !== '' ? $english : ($meta['description_en'] ?? ''),
            'description_id' => $indonesian !== '' ? $indonesian : ($meta['description_id'] ?? ''),
            'image' => $meta['image'] ?? '/assets/images/portfolio-retail.svg',
            'tags' => [
                'en' => ix_tags($meta['tags_en'] ?? ''),
                'id' => ix_tags($meta['tags_id'] ?? ''),
            ],
            'project_url' => $meta['url'] ?? '',
            'featured' => isset($meta['featured']) && ix_bool($meta['featured']) ? 1 : 0,
            'published' => !isset($meta['published']) || ix_bool($meta['published']) ? 1 : 0,
            'sort_order' => (int) ($meta['order'] ?? ($index + 1)),
        ];
    }

    $items = array_values(array_filter($items, static fn (array $item): bool => $item['published'] === 1));
    usort($items, static function (array $a, array $b): int {
        $featured = $b['featured'] <=> $a['featured'];
        if ($featured !== 0) {
            return $featured;
        }
        $order = $a['sort_order'] <=> $b['sort_order'];
        return $order !== 0 ? $order : $b['id'] <=> $a['id'];
    });
    return $items;
}

$requestedLanguage = $_GET['lang'] ?? $_COOKIE['infinitech_lang'] ?? 'en';
$lang = is_string($requestedLanguage) && $requestedLanguage === 'id' ? 'id' : 'en';
if (isset($_GET['lang']) && is_string($_GET['lang']) && in_array($_GET['lang'], ['en', 'id'], true)) {
    setcookie('infinitech_lang', $_GET['lang'], [
        'expires' => time() + 31536000,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => false,
        'samesite' => 'Lax',
    ]);
}

$siteDocument = ix_read_mdx(__DIR__ . '/content/site.mdx');
$homeDocument = ix_read_mdx(__DIR__ . '/content/home.' . $lang . '.mdx');
$site = $siteDocument['meta'];
$home = $homeDocument['meta'];
$siteSections = $siteDocument['sections'];
$homeSections = $homeDocument['sections'];

$general = [
    'site_name' => $site['site_name'] ?? 'infinitech',
    'domain' => $site['domain'] ?? 'infinitech.my.id',
    'tagline' => $site['tagline'] ?? '',
    'description_en' => ix_section_text($siteSections, 'english'),
    'description_id' => ix_section_text($siteSections, 'indonesia'),
    'email' => $site['email'] ?? 'hello@infinitech.my.id',
    'phone' => $site['phone'] ?? '',
    'location' => $site['location'] ?? '',
    'linkedin' => $site['linkedin'] ?? '',
    'instagram' => $site['instagram'] ?? '',
];

$home['services'] = [];
$serviceIcons = ['compass', 'cloud', 'database', 'shield', 'code', 'layers'];
foreach (ix_mdx_items($homeSections, 'services') as $index => $service) {
    $home['services'][] = [
        'icon' => $serviceIcons[$index] ?? 'sparkles',
        'title' => $service['title'],
        'description' => $service['description'],
    ];
}
$home['about_points'] = array_map('ix_md_plain', $homeSections['about']['list'] ?? []);
$home['process'] = ix_mdx_items($homeSections, 'process');
$portfolio = ix_load_portfolio();

$seo = [
    'title_en' => $site['seo_title_en'] ?? 'infinitech',
    'title_id' => $site['seo_title_id'] ?? 'infinitech',
    'description_en' => $site['seo_description_en'] ?? $general['description_en'],
    'description_id' => $site['seo_description_id'] ?? $general['description_id'],
    'keywords_en' => $site['seo_keywords_en'] ?? '',
    'keywords_id' => $site['seo_keywords_id'] ?? '',
];
$title = $seo['title_' . $lang] !== '' ? $seo['title_' . $lang] : $seo['title_en'];
$description = $seo['description_' . $lang] !== '' ? $seo['description_' . $lang] : $general['description_' . $lang];
$keywords = $seo['keywords_' . $lang];
$canonical = APP_URL . '/?lang=' . $lang;
$ogImage = $site['og_image'] ?? '/assets/images/og-image.png';
if (!preg_match('#^https?://#', $ogImage)) {
    $ogImage = app_url(ltrim($ogImage, '/'));
}

/**
 * Small, dependency-free SVG icon set. All icons inherit currentColor.
 */
function icon(string $name, string $class = ''): string
{
    $icons = [
        'arrow-up-right' => '<path d="M7 17 17 7"/><path d="M7 7h10v10"/>',
        'arrow-up' => '<path d="M12 19V5M5 12l7-7 7 7"/>',
        'arrow-right' => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close' => '<path d="m6 6 12 12M18 6 6 18"/>',
        'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.42 1.42M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.42-1.42M17.66 6.34l1.41-1.41"/>',
        'moon' => '<path d="M20.5 14.2A8.5 8.5 0 0 1 9.8 3.5 8.5 8.5 0 1 0 20.5 14.2Z"/>',
        'compass' => '<circle cx="12" cy="12" r="9"/><path d="m16 8-2.5 5.5L8 16l2.5-5.5L16 8Z"/>',
        'cloud' => '<path d="M17.5 19H7a5 5 0 1 1 1.7-9.7A6 6 0 0 1 20 11a4 4 0 0 1-2.5 8Z"/><path d="m9 15 3-3 3 3M12 12v7"/>',
        'shield' => '<path d="M12 3 4.5 6v5.5c0 4.6 3.2 7.8 7.5 9.5 4.3-1.7 7.5-4.9 7.5-9.5V6L12 3Z"/><path d="m9 12 2 2 4-4"/>',
        'code' => '<path d="m8 9-3 3 3 3M16 9l3 3-3 3M14 5l-4 14"/>',
        'check' => '<path d="m5 12 4 4L19 6"/>',
        'sparkles' => '<path d="m12 3 1.4 4.6L18 9l-4.6 1.4L12 15l-1.4-4.6L6 9l4.6-1.4L12 3Z"/><path d="m19 15 .7 2.3L22 18l-2.3.7L19 21l-.7-2.3L16 18l2.3-.7L19 15Z"/>',
        'database' => '<ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v6c0 1.7 3.6 3 8 3s8-1.3 8-3V5M4 11v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'phone' => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2Z"/>',
        'map-pin' => '<path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
        'linkedin' => '<path d="M7 10v7M7 7v.01M11 17v-4a3 3 0 0 1 6 0v4M11 10v7"/><rect x="3" y="3" width="18" height="18" rx="3"/>',
        'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
    ];

    $content = $icons[$name] ?? $icons['sparkles'];
    $class = $class !== '' ? ' ' . e($class) : '';

    return '<svg class="icon' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $content . '</svg>';
}

function brand_mark(string $class = ''): string
{
    $class = $class !== '' ? ' ' . e($class) : '';
    return '<svg class="brand-mark' . $class . '" viewBox="0 0 40 40" fill="none" aria-hidden="true"><rect width="40" height="40" rx="12" fill="currentColor"/><path d="M10 12h5M12.5 12v16M10 28h5M22 28V12h9M22 20h7" stroke="var(--logo-ink, #fff)" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
}

$ui = $lang === 'id' ? [
    'skip' => 'Lewati ke konten utama',
    'home' => 'Beranda',
    'main_navigation' => 'Navigasi utama',
    'mobile_navigation' => 'Navigasi seluler',
    'nav_services' => 'Layanan',
    'nav_work' => 'Portofolio',
    'nav_about' => 'Tentang',
    'nav_contact' => 'Kontak',
    'header_cta' => 'Mari bicara',
    'language' => 'Pilih bahasa',
    'theme' => 'Ubah tema terang atau gelap',
    'menu' => 'Buka atau tutup menu',
    'ribbon' => ['Infrastruktur cloud', 'Data & otomatisasi', 'Keamanan siber', 'Software & integrasi'],
    'services_index' => 'Keahlian / 01',
    'work_index' => 'Karya / 02',
    'about_index' => 'Tentang / 03',
    'process_index' => 'Proses / 04',
    'project_link' => 'Lihat proyek',
    'project_contact' => 'Diskusikan proyek serupa',
    'no_projects' => 'Portofolio akan segera hadir.',
    'about_label' => 'Prinsip kami',
    'process_label' => 'Langkah',
    'cta_email' => 'Atau kirim email langsung',
    'footer_nav' => 'Jelajahi',
    'footer_contact' => 'Hubungi kami',
    'footer_rights' => 'Hak cipta dilindungi.',
    'back_top' => 'Kembali ke atas',
] : [
    'skip' => 'Skip to main content',
    'home' => 'Home',
    'main_navigation' => 'Main navigation',
    'mobile_navigation' => 'Mobile navigation',
    'nav_services' => 'Services',
    'nav_work' => 'Work',
    'nav_about' => 'About',
    'nav_contact' => 'Contact',
    'header_cta' => "Let's talk",
    'language' => 'Choose language',
    'theme' => 'Switch light or dark theme',
    'menu' => 'Open or close menu',
    'ribbon' => ['Cloud infrastructure', 'Data & automation', 'Cybersecurity', 'Software & integration'],
    'services_index' => 'Expertise / 01',
    'work_index' => 'Selected work / 02',
    'about_index' => 'About / 03',
    'process_index' => 'Process / 04',
    'project_link' => 'View project',
    'project_contact' => 'Discuss a similar project',
    'no_projects' => 'New projects are on their way.',
    'about_label' => 'Our principles',
    'process_label' => 'Step',
    'cta_email' => 'Or send us an email directly',
    'footer_nav' => 'Explore',
    'footer_contact' => 'Get in touch',
    'footer_rights' => 'All rights reserved.',
    'back_top' => 'Back to top',
];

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
    <style>
/* infinitech — public homepage */
:root {
    --bg: #f6f8f2;
    --surface: #ffffff;
    --surface-soft: #edf2e8;
    --surface-deep: #e5eddf;
    --ink: #18352e;
    --muted: #68776f;
    --line: #dce4d8;
    --deep: #173f35;
    --deep-2: #245749;
    --lime: #d9f99d;
    --lime-strong: #b7e778;
    --logo-ink: #ffffff;
    --header-bg: rgba(246, 248, 242, .88);
    --shadow: 0 18px 50px rgba(23, 63, 53, .08);
    --font: Inter, ui-sans-serif, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    color-scheme: light;
}

html[data-theme="dark"] {
    --bg: #101916;
    --surface: #17231f;
    --surface-soft: #1d2d26;
    --surface-deep: #24372e;
    --ink: #eef5e9;
    --muted: #a4b5aa;
    --line: #2c4036;
    --header-bg: rgba(16, 25, 22, .88);
    --shadow: 0 18px 50px rgba(0, 0, 0, .2);
    color-scheme: dark;
}

* { box-sizing: border-box; }
html { scroll-behavior: smooth; scroll-padding-top: 100px; }
body {
    margin: 0;
    background: var(--bg);
    color: var(--ink);
    font-family: var(--font);
    font-size: 16px;
    line-height: 1.6;
    -webkit-font-smoothing: antialiased;
    transition: background-color .25s ease, color .25s ease;
}
body.menu-open { overflow: hidden; }
a { color: inherit; text-decoration: none; }
button, input, textarea, select { font: inherit; }
button { cursor: pointer; }
img, svg { display: block; max-width: 100%; }
img { height: auto; }
p, h1, h2, h3, ul { margin-top: 0; }
::selection { background: var(--lime); color: var(--deep); }
:focus-visible { outline: 3px solid #7ea85e; outline-offset: 4px; }
[hidden] { display: none !important; }

.section-shell { width: min(1240px, calc(100% - 64px)); margin-inline: auto; }
.section { padding: 110px 0; }
.icon { width: 20px; height: 20px; flex: 0 0 auto; }
.skip-link { position: fixed; z-index: 100; top: 12px; left: 12px; padding: 10px 16px; border-radius: 8px; background: var(--deep); color: #fff; transform: translateY(-160%); }
.skip-link:focus { transform: translateY(0); }

/* Header */
.site-header { position: sticky; z-index: 50; top: 0; background: var(--header-bg); border-bottom: 1px solid transparent; backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); transition: border-color .2s ease, background .2s ease; }
.site-header.is-scrolled { border-bottom-color: var(--line); }
.header-inner { min-height: 88px; display: flex; align-items: center; justify-content: space-between; gap: 28px; }
.brand { display: inline-flex; align-items: center; gap: 10px; color: var(--deep); flex: 0 0 auto; }
.brand-mark { width: 38px; height: 38px; }
.brand-word { font-size: 25px; font-weight: 800; letter-spacing: -.075em; line-height: 1; }
.brand-dot { color: #78a65e; }
html[data-theme="dark"] .brand { --logo-ink: #173f35; color: var(--lime); }
.desktop-nav { display: flex; align-items: center; gap: 30px; margin-left: auto; margin-right: auto; }
.desktop-nav a { position: relative; color: var(--muted); font-size: 13px; font-weight: 650; }
.desktop-nav a::after { content: ""; position: absolute; right: 0; bottom: -7px; left: 0; height: 1px; background: var(--ink); transform: scaleX(0); transform-origin: right; transition: transform .2s ease; }
.desktop-nav a:hover { color: var(--ink); }
.desktop-nav a:hover::after { transform: scaleX(1); transform-origin: left; }
.header-actions { display: flex; align-items: center; gap: 12px; }
.language-switcher { display: flex; align-items: center; gap: 5px; color: var(--muted); font-size: 11px; font-weight: 800; letter-spacing: .04em; }
.language-switcher a { padding: 5px 2px; }
.language-switcher a.is-active { color: var(--ink); }
.language-switcher a:hover { color: #6c9b55; }
.icon-button { width: 39px; height: 39px; display: inline-grid; place-items: center; padding: 0; border: 1px solid var(--line); border-radius: 50%; background: transparent; color: var(--ink); transition: background .2s ease, border-color .2s ease, transform .2s ease; }
.icon-button:hover { background: var(--surface-soft); border-color: #b8c9b2; transform: translateY(-1px); }
.theme-icon-sun { display: none; }
.theme-icon-moon { display: block; }
html[data-theme="dark"] .theme-icon-sun { display: block; }
html[data-theme="dark"] .theme-icon-moon { display: none; }
.header-cta { display: inline-flex; align-items: center; gap: 9px; padding: 11px 17px; border-radius: 100px; background: var(--deep); color: #fff; font-size: 12px; font-weight: 700; transition: transform .2s ease, background .2s ease; }
.header-cta .icon { width: 16px; height: 16px; }
.header-cta:hover { background: var(--deep-2); transform: translateY(-2px); }
html[data-theme="dark"] .header-cta, html[data-theme="dark"] .button-dark { background: var(--lime); color: var(--deep); }
html[data-theme="dark"] .header-cta:hover, html[data-theme="dark"] .button-dark:hover { background: var(--lime-strong); }
.mobile-menu-button { display: none; }
.menu-icon-close { display: none; }
.mobile-menu-button[aria-expanded="true"] .menu-icon-open { display: none; }
.mobile-menu-button[aria-expanded="true"] .menu-icon-close { display: block; }
.mobile-nav { border-top: 1px solid var(--line); background: var(--bg); }
.mobile-nav-inner { display: grid; gap: 0; padding-top: 14px; padding-bottom: 24px; }
.mobile-nav-inner > a:not(.button) { display: flex; align-items: center; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid var(--line); font-size: 20px; font-weight: 650; }
.mobile-nav-inner > a .icon { width: 18px; height: 18px; }
.mobile-nav-inner .button { margin-top: 22px; justify-content: center; }

/* Shared type and buttons */
.eyebrow { display: flex; align-items: center; gap: 9px; margin-bottom: 20px; color: var(--muted); font-size: 11px; font-weight: 800; letter-spacing: .16em; line-height: 1.4; text-transform: uppercase; }
.eyebrow-dot { width: 7px; height: 7px; border-radius: 50%; background: #83ad65; box-shadow: 0 0 0 4px rgba(131, 173, 101, .12); }
.button { display: inline-flex; align-items: center; justify-content: center; gap: 12px; min-height: 50px; padding: 13px 22px; border: 1px solid transparent; border-radius: 100px; font-size: 13px; font-weight: 750; line-height: 1.2; transition: transform .2s ease, background .2s ease, box-shadow .2s ease; }
.button .icon { width: 18px; height: 18px; transition: transform .2s ease; }
.button:hover { transform: translateY(-3px); }
.button:hover .icon { transform: translate(2px, -2px); }
.button-dark { background: var(--deep); color: #fff; box-shadow: 0 8px 20px rgba(23, 63, 53, .12); }
.button-dark:hover { background: var(--deep-2); box-shadow: 0 12px 24px rgba(23, 63, 53, .18); }
.text-link { display: inline-flex; align-items: center; gap: 9px; color: var(--ink); font-size: 13px; font-weight: 700; }
.text-link .icon { width: 17px; height: 17px; transition: transform .2s ease; }
.text-link:hover .icon { transform: translateX(4px); }
.section-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 48px; margin-bottom: 48px; }
.section-heading h2 { max-width: 690px; margin-bottom: 0; font-size: clamp(2.25rem, 4vw, 3.75rem); font-weight: 750; letter-spacing: -.065em; line-height: 1.04; }
.section-heading-side { width: 330px; flex: 0 0 auto; padding-bottom: 4px; }
.section-heading-side p { margin: 17px 0 0; color: var(--muted); font-size: 14px; line-height: 1.75; }
.section-index { display: block; color: var(--muted); font-size: 10px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }

/* Hero banner */
.hero { padding-top: 64px; padding-bottom: 82px; }
.hero-grid { display: grid; grid-template-columns: minmax(0, 1.04fr) minmax(420px, .96fr); align-items: center; gap: 64px; }
.hero-copy { padding: 30px 0; }
.hero-copy .eyebrow { margin-bottom: 28px; }
.hero h1 { max-width: 650px; margin-bottom: 28px; font-size: clamp(3.25rem, 5.1vw, 5rem); font-weight: 780; letter-spacing: -.075em; line-height: .99; }
.hero-accent { color: #6b9b58; }
html[data-theme="dark"] .hero-accent { color: var(--lime); }
.hero-description { max-width: 480px; margin-bottom: 32px; color: var(--muted); font-size: 17px; line-height: 1.75; }
.hero-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 25px; }
.hero-footnote { display: flex; align-items: center; gap: 12px; margin-top: 54px; color: var(--muted); font-size: 10px; font-weight: 750; letter-spacing: .12em; text-transform: uppercase; }
.mini-line { width: 32px; height: 1px; background: #8eaa80; }
.hero-visual { position: relative; min-height: 570px; overflow: hidden; border-radius: 28px; background: var(--deep); color: #fff; box-shadow: var(--shadow); isolation: isolate; }
.hero-visual::before { content: ""; position: absolute; z-index: -1; inset: 0; background-image: linear-gradient(rgba(255,255,255,.035) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.035) 1px, transparent 1px); background-size: 42px 42px; mask-image: linear-gradient(to bottom, black, transparent 90%); }
.visual-topline { position: absolute; z-index: 2; top: 27px; right: 28px; left: 28px; display: flex; align-items: center; justify-content: space-between; gap: 12px; }
.visual-label { color: rgba(255,255,255,.58); font-size: 9px; font-weight: 800; letter-spacing: .15em; }
.visual-status { display: inline-flex; align-items: center; gap: 7px; color: rgba(255,255,255,.72); font-size: 9px; }
.status-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--lime); box-shadow: 0 0 0 4px rgba(217,249,157,.12); }
.hero-orbit { position: absolute; z-index: -1; top: 18px; left: 0; width: 100%; height: 88%; }
.visual-copy { position: absolute; bottom: 91px; left: 34px; max-width: 320px; }
.visual-kicker { display: block; margin-bottom: 8px; color: var(--lime); font-size: 47px; font-weight: 400; line-height: 1; }
.visual-copy h2 { max-width: 290px; margin-bottom: 12px; color: #fff; font-size: 29px; font-weight: 650; letter-spacing: -.055em; line-height: 1.08; }
.visual-copy p { max-width: 285px; margin-bottom: 0; color: rgba(255,255,255,.62); font-size: 12px; line-height: 1.65; }
.visual-card { position: absolute; z-index: 3; display: flex; align-items: center; gap: 10px; min-width: 137px; padding: 11px 14px; border: 1px solid rgba(255,255,255,.45); border-radius: 13px; background: rgba(255,255,255,.94); color: var(--deep); box-shadow: 0 12px 25px rgba(0,0,0,.13); animation: float 6s ease-in-out infinite; }
.visual-card-one { top: 112px; right: 25px; }
.visual-card-two { top: 220px; left: 25px; animation-delay: -3s; }
.visual-card-icon { display: grid; width: 32px; height: 32px; place-items: center; border-radius: 9px; background: var(--lime); }
.visual-card-icon .icon { width: 17px; height: 17px; }
.visual-card small { display: block; color: #7b8b80; font-size: 8px; font-weight: 800; letter-spacing: .12em; line-height: 1; }
.visual-card strong { display: block; margin-top: 4px; font-size: 12px; line-height: 1; }
.visual-bottom { position: absolute; right: 28px; bottom: 25px; left: 28px; display: flex; align-items: center; justify-content: space-between; color: rgba(255,255,255,.42); font-size: 9px; font-weight: 700; letter-spacing: .12em; }
.visual-dots { display: flex; gap: 5px; }
.visual-dots i { display: block; width: 5px; height: 5px; border-radius: 50%; background: rgba(255,255,255,.25); }
.visual-dots i:first-child { background: var(--lime); }
@keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }

/* Expertise ribbon */
.expertise-ribbon { overflow: hidden; background: var(--deep); color: #fff; }
.ribbon-inner { min-height: 76px; display: flex; align-items: center; justify-content: space-between; gap: 18px; }
.ribbon-inner > span { display: inline-flex; align-items: center; gap: 9px; color: rgba(255,255,255,.82); font-size: 11px; font-weight: 650; white-space: nowrap; }
.ribbon-inner > span .icon { width: 17px; height: 17px; color: var(--lime); }
.ribbon-inner > i { color: var(--lime); font-size: 13px; font-style: normal; opacity: .65; }

/* Services */
.services-grid { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); gap: 18px; }
.service-card { position: relative; min-height: 295px; display: flex; flex-direction: column; padding: 27px; overflow: hidden; border: 1px solid var(--line); border-radius: 22px; background: var(--surface); transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease; }
.service-card-1, .service-card-4 { grid-column: span 7; }
.service-card-2, .service-card-3 { grid-column: span 5; }
.service-card:hover { border-color: #b8c9b2; box-shadow: var(--shadow); transform: translateY(-5px); }
.service-card-top { display: flex; align-items: flex-start; justify-content: space-between; }
.service-icon { display: grid; width: 51px; height: 51px; place-items: center; border-radius: 14px; background: var(--surface-soft); color: var(--deep); }
html[data-theme="dark"] .service-icon { color: var(--lime); }
.service-icon .icon { width: 25px; height: 25px; }
.service-number { color: var(--muted); font-size: 11px; font-weight: 750; letter-spacing: .1em; }
.service-card-content { max-width: 420px; margin-top: auto; padding-top: 45px; padding-right: 35px; }
.service-card h3 { margin-bottom: 10px; font-size: 23px; font-weight: 700; letter-spacing: -.045em; line-height: 1.15; }
.service-card p { margin-bottom: 0; color: var(--muted); font-size: 13px; line-height: 1.7; }
.card-arrow { position: absolute; right: 25px; bottom: 25px; display: grid; width: 37px; height: 37px; place-items: center; border: 1px solid var(--line); border-radius: 50%; color: var(--ink); transition: background .2s ease, color .2s ease, transform .2s ease; }
.card-arrow .icon { width: 17px; height: 17px; }
.card-arrow:hover { background: var(--deep); color: #fff; transform: rotate(8deg); }
html[data-theme="dark"] .card-arrow:hover { background: var(--lime); color: var(--deep); }

/* Work */
.work-section { background: var(--surface-soft); }
.projects-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 23px; }
.project-card { min-width: 0; }
.project-image-link { position: relative; display: block; aspect-ratio: 1.18; overflow: hidden; border-radius: 20px; background: var(--surface-deep); }
.project-image-link img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s cubic-bezier(.2,.7,.2,1); }
.project-card:hover .project-image-link img { transform: scale(1.045); }
.project-image-arrow { position: absolute; right: 17px; bottom: 17px; display: grid; width: 43px; height: 43px; place-items: center; border-radius: 50%; background: var(--lime); color: var(--deep); transform: translateY(5px); opacity: 0; transition: transform .25s ease, opacity .25s ease; }
.project-image-arrow .icon { width: 19px; height: 19px; }
.project-card:hover .project-image-arrow { transform: translateY(0); opacity: 1; }
.project-number { position: absolute; top: 17px; left: 17px; display: grid; width: 31px; height: 31px; place-items: center; border-radius: 50%; background: rgba(255,255,255,.88); color: var(--deep); font-size: 10px; font-weight: 800; backdrop-filter: blur(8px); }
.project-content { padding: 20px 3px 0; }
.project-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 12px; }
.project-tags span { padding: 4px 9px; border: 1px solid var(--line); border-radius: 100px; color: var(--muted); font-size: 9px; font-weight: 750; letter-spacing: .06em; text-transform: uppercase; }
.project-content h3 { margin-bottom: 8px; font-size: 24px; font-weight: 700; letter-spacing: -.05em; line-height: 1.15; }
.project-content h3 a:hover { color: #6b9b58; }
.project-content p { max-width: 340px; margin-bottom: 0; color: var(--muted); font-size: 13px; line-height: 1.7; }
.empty-state { padding: 35px; border: 1px dashed var(--line); border-radius: 18px; color: var(--muted); text-align: center; }
.work-footer { display: flex; justify-content: flex-end; margin-top: 35px; }

/* About */
.about-section { background: var(--deep); color: #f4f8ef; }
.about-grid { display: grid; grid-template-columns: minmax(300px, .88fr) minmax(0, 1.12fr); align-items: center; gap: 90px; }
.about-visual { position: relative; width: 100%; max-width: 480px; color: #fff; }
.about-visual > svg { width: 100%; }
.about-stamp { position: absolute; right: 25px; bottom: 25px; display: grid; width: 92px; height: 92px; place-items: center; border-radius: 50%; background: var(--lime); color: var(--deep); text-align: center; transform: rotate(9deg); }
.about-stamp span { display: block; font-size: 35px; line-height: .8; }
.about-stamp small { display: block; margin-top: 7px; font-size: 9px; font-weight: 800; letter-spacing: .04em; }
.about-copy .eyebrow { color: var(--lime); }
.about-copy .section-index { color: rgba(255,255,255,.45); }
.about-heading { align-items: flex-start; margin-bottom: 27px; }
.about-heading h2 { max-width: 560px; color: #fff; }
.about-description { max-width: 550px; margin-bottom: 29px; color: rgba(255,255,255,.65); font-size: 15px; line-height: 1.8; }
.about-points { margin-bottom: 28px; padding: 0; list-style: none; }
.about-points li { display: flex; align-items: center; gap: 12px; padding: 13px 0; border-top: 1px solid rgba(255,255,255,.14); color: rgba(255,255,255,.88); font-size: 13px; }
.about-points li:last-child { border-bottom: 1px solid rgba(255,255,255,.14); }
.about-points .icon { width: 17px; height: 17px; color: var(--lime); }
.about-note { display: flex; align-items: center; gap: 9px; margin-bottom: 0; color: var(--lime); font-size: 11px; font-weight: 650; }
.about-note .icon { width: 16px; height: 16px; }

/* Process */
.process-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 32px; }
.process-card { display: grid; grid-template-columns: auto 1fr; gap: 20px; padding-top: 25px; border-top: 1px solid var(--line); }
.process-number { color: #8fb47a; font-size: 42px; font-weight: 500; letter-spacing: -.08em; line-height: 1; }
.process-label { margin-bottom: 17px; color: var(--muted); font-size: 9px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
.process-card h3 { margin-bottom: 10px; font-size: 23px; font-weight: 700; letter-spacing: -.045em; }
.process-card div > p:last-child { max-width: 280px; margin-bottom: 0; color: var(--muted); font-size: 13px; line-height: 1.75; }

/* CTA */
.cta-section { padding-top: 15px; padding-bottom: 110px; }
.cta-banner { position: relative; display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(230px, .75fr); align-items: end; gap: 45px; padding: 62px; overflow: hidden; border-radius: 28px; background: var(--lime); color: var(--deep); isolation: isolate; }
.cta-decoration { position: absolute; z-index: -1; top: -70px; right: -50px; width: 570px; opacity: .8; }
.cta-copy { position: relative; }
.cta-copy .eyebrow { color: #52734a; }
.cta-copy h2 { max-width: 700px; margin-bottom: 19px; font-size: clamp(2.25rem, 4.4vw, 4rem); font-weight: 760; letter-spacing: -.07em; line-height: 1.02; }
.cta-copy > p:last-child { max-width: 480px; margin-bottom: 0; color: #52734a; font-size: 14px; line-height: 1.7; }
.cta-action { position: relative; display: grid; justify-items: start; gap: 17px; padding-bottom: 4px; }
.cta-action .button-dark { background: var(--deep); color: #fff; }
.cta-action .button-dark:hover { background: var(--deep-2); }
.cta-email { display: inline-flex; align-items: center; gap: 7px; color: #52734a; font-size: 11px; font-weight: 650; }
.cta-email .icon { width: 15px; height: 15px; }

/* Footer */
.site-footer { padding: 72px 0 24px; background: #101d18; color: #f4f8ef; }
.footer-main { display: grid; grid-template-columns: 1.5fr .7fr 1fr; gap: 60px; padding-bottom: 60px; }
.footer-brand { color: var(--lime); --logo-ink: #173f35; }
.footer-tagline { display: block; margin-top: 22px; color: var(--lime); font-size: 10px; font-weight: 750; letter-spacing: .04em; }
.footer-brand-column > p { max-width: 350px; margin: 12px 0 22px; color: rgba(255,255,255,.53); font-size: 13px; line-height: 1.8; }
.footer-socials { display: flex; gap: 9px; }
.footer-socials a { display: grid; width: 34px; height: 34px; place-items: center; border: 1px solid rgba(255,255,255,.17); border-radius: 50%; color: rgba(255,255,255,.7); transition: background .2s ease, color .2s ease; }
.footer-socials a:hover { background: var(--lime); color: var(--deep); }
.footer-socials .icon { width: 16px; height: 16px; }
.footer-column { display: flex; flex-direction: column; align-items: flex-start; gap: 10px; }
.footer-label { margin-bottom: 11px; color: rgba(255,255,255,.4); font-size: 9px; font-weight: 800; letter-spacing: .15em; text-transform: uppercase; }
.footer-column > a, .footer-column > span { display: inline-flex; align-items: center; gap: 8px; color: rgba(255,255,255,.72); font-size: 12px; }
.footer-column > a:hover { color: var(--lime); }
.footer-column .icon { width: 15px; height: 15px; color: var(--lime); }
.footer-domain { margin-top: 8px; color: rgba(255,255,255,.35) !important; font-size: 10px !important; letter-spacing: .05em; }
.footer-bottom { display: flex; align-items: center; justify-content: space-between; gap: 20px; padding-top: 22px; border-top: 1px solid rgba(255,255,255,.12); color: rgba(255,255,255,.38); font-size: 10px; }
.footer-bottom a { display: inline-flex; align-items: center; gap: 7px; color: rgba(255,255,255,.65); }
.footer-bottom .icon { width: 14px; height: 14px; }

/* Scroll to top */
.scroll-top {
    position: fixed;
    z-index: 60;
    right: 24px;
    bottom: 24px;
    display: grid;
    width: 46px;
    height: 46px;
    padding: 0;
    place-items: center;
    border: 1px solid rgba(217,249,157,.35);
    border-radius: 50%;
    background: var(--deep);
    color: var(--lime);
    box-shadow: var(--shadow);
    transition: transform .2s ease, background .2s ease;
}
.scroll-top:hover { background: var(--deep-2); transform: translateY(-3px); }
.scroll-top .icon { width: 20px; height: 20px; }
html[data-theme="dark"] .scroll-top { background: var(--lime); color: var(--deep); }
@media (max-width: 650px) {
    .scroll-top { right: 16px; bottom: 16px; width: 42px; height: 42px; }
}

/* Responsive */
@media (max-width: 1100px) {
    .desktop-nav { gap: 20px; }
    .header-cta { display: none; }
    .hero-grid { grid-template-columns: minmax(0, 1fr) minmax(380px, .9fr); gap: 35px; }
    .hero h1 { font-size: clamp(3rem, 5.4vw, 4.3rem); }
    .hero-visual { min-height: 530px; }
    .about-grid { gap: 50px; }
    .cta-banner { padding: 48px; }
}

@media (max-width: 900px) {
    .section-shell { width: min(100% - 44px, 760px); }
    .section { padding: 80px 0; }
    .desktop-nav { display: none; }
    .mobile-menu-button { display: inline-grid; }
    .header-inner { min-height: 76px; }
    .header-actions { margin-left: auto; }
    .hero { padding-top: 42px; padding-bottom: 60px; }
    .hero-grid { grid-template-columns: 1fr; gap: 25px; }
    .hero-copy { padding: 15px 0 25px; }
    .hero h1 { max-width: 680px; font-size: clamp(3.4rem, 9vw, 5rem); }
    .hero-description { max-width: 570px; }
    .hero-visual { min-height: 550px; }
    .hero-orbit { height: 90%; }
    .visual-copy { max-width: 350px; }
    .visual-copy h2 { max-width: 340px; }
    .ribbon-inner { flex-wrap: wrap; justify-content: flex-start; gap: 13px 20px; padding-top: 20px; padding-bottom: 20px; }
    .ribbon-inner > i { display: none; }
    .section-heading { align-items: flex-start; gap: 25px; }
    .section-heading-side { width: 260px; }
    .services-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .service-card-1, .service-card-2, .service-card-3, .service-card-4 { grid-column: span 1; }
    .service-card { min-height: 280px; }
    .projects-grid { gap: 15px; }
    .project-content h3 { font-size: 21px; }
    .about-grid { grid-template-columns: 1fr; gap: 45px; }
    .about-visual { max-width: 400px; margin-inline: auto; }
    .about-copy { max-width: 650px; }
    .process-grid { gap: 20px; }
    .process-card { grid-template-columns: 1fr; gap: 15px; }
    .process-number { font-size: 35px; }
    .cta-banner { grid-template-columns: 1fr; gap: 30px; }
    .cta-action { justify-items: start; }
    .footer-main { grid-template-columns: 1.3fr .7fr; gap: 40px; }
    .footer-contact-column { grid-column: 2; }
}

@media (max-width: 650px) {
    .section-shell { width: calc(100% - 36px); }
    .section { padding: 65px 0; }
    .header-inner { gap: 12px; }
    .brand-mark { width: 34px; height: 34px; }
    .brand-word { font-size: 22px; }
    .header-actions { gap: 8px; }
    .language-switcher { font-size: 10px; }
    .icon-button { width: 35px; height: 35px; }
    .hero { padding-top: 30px; }
    .hero-copy { padding-top: 10px; }
    .hero-copy .eyebrow { margin-bottom: 22px; font-size: 9px; }
    .hero h1 { margin-bottom: 22px; font-size: clamp(3rem, 13vw, 4.4rem); line-height: 1; }
    .hero-description { font-size: 15px; line-height: 1.7; }
    .hero-actions { align-items: flex-start; flex-direction: column; gap: 20px; }
    .hero-actions .button { width: 100%; }
    .hero-footnote { margin-top: 35px; font-size: 9px; }
    .hero-visual { min-height: 490px; border-radius: 22px; }
    .visual-topline { top: 21px; right: 20px; left: 20px; }
    .visual-label { max-width: 145px; font-size: 8px; }
    .visual-status { max-width: 125px; font-size: 8px; text-align: right; }
    .visual-copy { bottom: 80px; left: 23px; max-width: 260px; }
    .visual-copy h2 { font-size: 25px; }
    .visual-copy p { font-size: 11px; }
    .visual-card { min-width: 120px; padding: 9px 11px; }
    .visual-card-one { top: 90px; right: 17px; }
    .visual-card-two { top: 185px; left: 17px; }
    .visual-card-icon { width: 28px; height: 28px; }
    .visual-card strong { font-size: 11px; }
    .visual-bottom { right: 20px; bottom: 20px; left: 20px; }
    .ribbon-inner { display: grid; grid-template-columns: 1fr 1fr; gap: 15px 10px; }
    .ribbon-inner > span { font-size: 10px; white-space: normal; }
    .section-heading { display: block; margin-bottom: 32px; }
    .section-heading h2 { font-size: 2.55rem; }
    .section-heading-side { width: auto; margin-top: 20px; }
    .section-heading-side p { margin-top: 12px; font-size: 13px; }
    .section-index { margin-bottom: 13px; }
    .services-grid { grid-template-columns: 1fr; gap: 13px; }
    .service-card { min-height: 255px; padding: 23px; }
    .service-card-content { padding-top: 35px; }
    .service-card h3 { font-size: 22px; }
    .projects-grid { grid-template-columns: 1fr; gap: 35px; }
    .project-image-link { aspect-ratio: 1.25; }
    .project-image-arrow { opacity: 1; transform: none; }
    .work-footer { justify-content: flex-start; margin-top: 28px; }
    .project-content h3 { font-size: 25px; }
    .about-grid { gap: 35px; }
    .about-visual { max-width: 320px; }
    .about-stamp { width: 72px; height: 72px; right: 15px; bottom: 15px; }
    .about-stamp span { font-size: 28px; }
    .about-heading { display: block; }
    .about-heading .section-index { margin-top: 15px; }
    .about-copy h2 { font-size: 2.55rem; }
    .about-description { font-size: 14px; }
    .about-points li { align-items: flex-start; font-size: 12px; }
    .about-note { align-items: flex-start; font-size: 10px; line-height: 1.6; }
    .process-grid { grid-template-columns: 1fr; gap: 30px; }
    .process-card { grid-template-columns: auto 1fr; gap: 18px; }
    .process-number { font-size: 36px; }
    .process-label { margin-bottom: 10px; }
    .process-card div > p:last-child { font-size: 12px; }
    .cta-section { padding-top: 0; padding-bottom: 65px; }
    .cta-banner { padding: 35px 25px; border-radius: 22px; }
    .cta-copy h2 { font-size: 2.65rem; }
    .cta-copy > p:last-child { font-size: 13px; }
    .cta-action { width: 100%; }
    .cta-action .button { width: 100%; }
    .cta-email { font-size: 10px; }
    .site-footer { padding-top: 50px; }
    .footer-main { grid-template-columns: 1fr; gap: 35px; padding-bottom: 40px; }
    .footer-contact-column { grid-column: auto; }
    .footer-brand-column > p { font-size: 12px; }
    .footer-bottom { align-items: flex-start; flex-direction: column; gap: 15px; }
}

@media (prefers-reduced-motion: reduce) {
    html { scroll-behavior: auto; }
    *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
}

</style>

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

<section class="hero section-shell" aria-labelledby="hero-title">
    <div class="hero-grid">
        <div class="hero-copy">
            <p class="eyebrow"><span class="eyebrow-dot"></span><?= e($home['hero_eyebrow']) ?></p>
            <h1 id="hero-title"><?= e($home['hero_title']) ?><br><span class="hero-accent"><?= e($home['hero_accent']) ?></span></h1>
            <p class="hero-description"><?= e($home['hero_description']) ?></p>
            <div class="hero-actions">
                <a class="button button-dark" href="#contact"><?= e($home['primary_cta']) ?><?= icon('arrow-up-right') ?></a>
                <a class="text-link" href="#services"><?= e($home['secondary_cta']) ?><?= icon('arrow-right') ?></a>
            </div>
            <div class="hero-footnote"><span class="mini-line"></span><?= e($home['hero_note']) ?></div>
        </div>
        <div class="hero-visual">
            <div class="visual-topline">
                <span class="visual-label"><?= e($home['visual_label']) ?></span>
                <span class="visual-status"><span class="status-dot"></span><?= e($home['visual_status']) ?></span>
            </div>
            <svg class="hero-orbit" viewBox="0 0 620 500" fill="none" aria-hidden="true">
                <defs>
                    <linearGradient id="orbit-gradient" x1="80" y1="40" x2="550" y2="470" gradientUnits="userSpaceOnUse"><stop stop-color="#D9F99D"/><stop offset="1" stop-color="#75B798"/></linearGradient>
                    <radialGradient id="orbit-glow" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(310 250) rotate(90) scale(220)"><stop stop-color="#B7E778" stop-opacity=".28"/><stop offset="1" stop-color="#B7E778" stop-opacity="0"/></radialGradient>
                </defs>
                <circle cx="310" cy="250" r="220" fill="url(#orbit-glow)"/>
                <path d="M70 250h480M310 30v440M135 90l350 320M485 90 135 410" stroke="#FFFFFF" stroke-opacity=".08"/>
                <ellipse cx="310" cy="250" rx="218" ry="104" transform="rotate(-28 310 250)" stroke="url(#orbit-gradient)" stroke-opacity=".7"/>
                <ellipse cx="310" cy="250" rx="218" ry="104" transform="rotate(38 310 250)" stroke="url(#orbit-gradient)" stroke-opacity=".35"/>
                <circle cx="310" cy="250" r="76" fill="#D9F99D" fill-opacity=".1" stroke="#D9F99D" stroke-opacity=".5"/>
                <circle cx="310" cy="250" r="48" fill="#D9F99D" fill-opacity=".13"/>
                <path d="m286 250 18 18 34-40" stroke="#D9F99D" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="135" cy="90" r="8" fill="#D9F99D"/><circle cx="485" cy="90" r="6" fill="#FFFFFF" fill-opacity=".65"/><circle cx="135" cy="410" r="6" fill="#FFFFFF" fill-opacity=".65"/><circle cx="485" cy="410" r="8" fill="#D9F99D"/>
                <circle cx="104" cy="294" r="4" fill="#D9F99D"/><circle cx="516" cy="206" r="4" fill="#D9F99D"/>
            </svg>
            <div class="visual-copy">
                <span class="visual-kicker">∞</span>
                <h2><?= e($home['visual_title']) ?></h2>
                <p><?= e($home['visual_text']) ?></p>
            </div>
            <div class="visual-card visual-card-one">
                <span class="visual-card-icon"><?= icon('compass') ?></span>
                <div><small>01</small><strong><?= e($home['visual_item_one']) ?></strong></div>
            </div>
            <div class="visual-card visual-card-two">
                <span class="visual-card-icon"><?= icon('sparkles') ?></span>
                <div><small>02</small><strong><?= e($home['visual_item_two']) ?></strong></div>
            </div>
            <div class="visual-bottom"><span><?= e($siteName) ?> / <?= e(strtoupper($lang)) ?></span><span class="visual-dots"><i></i><i></i><i></i></span></div>
        </div>
    </div>
</section>

<div class="expertise-ribbon" aria-label="<?= e($lang === 'id' ? 'Keahlian' : 'Expertise') ?>">
    <div class="section-shell ribbon-inner">
        <?php foreach ($ui['ribbon'] as $ribbonIndex => $ribbonItem): ?>
            <span><?= icon(['cloud', 'database', 'shield', 'code'][$ribbonIndex] ?? 'sparkles') ?><?= e($ribbonItem) ?></span>
            <?php if ($ribbonIndex < count($ui['ribbon']) - 1): ?><i aria-hidden="true">✦</i><?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>

<section class="section section-shell" id="services" aria-labelledby="services-title">
    <div class="section-heading">
        <div><p class="eyebrow"><?= e($home['services_eyebrow']) ?></p><h2 id="services-title"><?= e($home['services_title']) ?></h2></div>
        <div class="section-heading-side"><span class="section-index"><?= e($ui['services_index']) ?></span><p><?= e($home['services_description']) ?></p></div>
    </div>
    <div class="services-grid">
        <?php foreach ($home['services'] as $serviceIndex => $service): ?>
            <article class="service-card service-card-<?= e($serviceIndex + 1) ?>">
                <div class="service-card-top"><span class="service-icon"><?= icon($service['icon'] ?? 'sparkles') ?></span><span class="service-number">0<?= e($serviceIndex + 1) ?></span></div>
                <div class="service-card-content"><h3><?= e($service['title']) ?></h3><p><?= e($service['description']) ?></p></div>
                <a class="card-arrow" href="#contact" aria-label="<?= e($home['primary_cta']) ?>: <?= e($service['title']) ?>"><?= icon('arrow-up-right') ?></a>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section work-section" id="work" aria-labelledby="work-title">
    <div class="section-shell">
        <div class="section-heading">
            <div><p class="eyebrow"><?= e($home['work_eyebrow']) ?></p><h2 id="work-title"><?= e($home['work_title']) ?></h2></div>
            <div class="section-heading-side"><span class="section-index"><?= e($ui['work_index']) ?></span><p><?= e($home['work_description']) ?></p></div>
        </div>
        <?php if ($portfolio !== []): ?>
            <div class="projects-grid">
                <?php foreach ($portfolio as $projectIndex => $project): ?>
                    <?php
                    $projectUrl = !empty($project['project_url']) && preg_match('#^https?://#', (string) $project['project_url']) ? (string) $project['project_url'] : '#contact';
                    $projectTitle = (string) ($project['title_' . $lang] ?? $project['title_en']);
                    $projectDescription = (string) ($project['description_' . $lang] ?? $project['description_en'] ?? '');
                    $projectTags = $project['tags'][$lang] ?? $project['tags']['en'] ?? [];
                    ?>
                    <article class="project-card">
                        <a class="project-image-link" href="<?= e($projectUrl) ?>" <?= $projectUrl !== '#contact' ? 'target="_blank" rel="noopener noreferrer"' : '' ?> aria-label="<?= e($ui['project_link']) ?>: <?= e($projectTitle) ?>">
                            <img src="<?= e($project['image']) ?>" alt="<?= e($projectTitle) ?>" loading="lazy">
                            <span class="project-image-arrow"><?= icon('arrow-up-right') ?></span>
                            <span class="project-number">0<?= e($projectIndex + 1) ?></span>
                        </a>
                        <div class="project-content">
                            <div class="project-tags"><?php foreach ($projectTags as $tag): ?><span><?= e($tag) ?></span><?php endforeach; ?></div>
                            <h3><a href="<?= e($projectUrl) ?>" <?= $projectUrl !== '#contact' ? 'target="_blank" rel="noopener noreferrer"' : '' ?>><?= e($projectTitle) ?></a></h3>
                            <p><?= e($projectDescription) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="empty-state"><?= e($ui['no_projects']) ?></p>
        <?php endif; ?>
        <div class="work-footer"><a class="text-link" href="#services"><?= e($home['work_cta']) ?><?= icon('arrow-right') ?></a></div>
    </div>
</section>

<section class="section about-section" id="about" aria-labelledby="about-title">
    <div class="section-shell about-grid">
        <div class="about-visual" aria-hidden="true">
            <svg viewBox="0 0 520 520" fill="none">
                <rect x="1" y="1" width="518" height="518" rx="28" stroke="currentColor" stroke-opacity=".16"/>
                <path d="M0 390 390 0M110 520 520 110M0 170 170 0M350 520l170-170" stroke="currentColor" stroke-opacity=".1"/>
                <circle cx="260" cy="260" r="152" stroke="currentColor" stroke-opacity=".18"/>
                <circle cx="260" cy="260" r="105" stroke="currentColor" stroke-opacity=".25"/>
                <path d="M260 155v210M155 260h210" stroke="currentColor" stroke-opacity=".2"/>
                <path d="m205 260 38 38 78-92" stroke="#D9F99D" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="260" cy="108" r="7" fill="#D9F99D"/><circle cx="412" cy="260" r="7" fill="#D9F99D"/><circle cx="260" cy="412" r="7" fill="#D9F99D"/><circle cx="108" cy="260" r="7" fill="#D9F99D"/>
            </svg>
            <div class="about-stamp"><span>∞</span><small><?= e($siteName) ?></small></div>
        </div>
        <div class="about-copy">
            <div class="section-heading about-heading"><div><p class="eyebrow"><?= e($home['about_eyebrow']) ?></p><h2 id="about-title"><?= e($home['about_title']) ?></h2></div><span class="section-index"><?= e($ui['about_index']) ?></span></div>
            <p class="about-description"><?= e($home['about_description']) ?></p>
            <ul class="about-points">
                <?php foreach ($home['about_points'] as $point): ?><li><?= icon('check') ?><span><?= e($point) ?></span></li><?php endforeach; ?>
            </ul>
            <p class="about-note"><?= icon('sparkles') ?><?= e($home['about_note']) ?></p>
        </div>
    </div>
</section>

<section class="section process-section" aria-labelledby="process-title">
    <div class="section-shell">
        <div class="section-heading">
            <div><p class="eyebrow"><?= e($home['process_eyebrow']) ?></p><h2 id="process-title"><?= e($home['process_title']) ?></h2></div>
            <div class="section-heading-side"><span class="section-index"><?= e($ui['process_index']) ?></span><p><?= e($home['process_description']) ?></p></div>
        </div>
        <div class="process-grid">
            <?php foreach ($home['process'] as $step): ?>
                <article class="process-card"><span class="process-number"><?= e($step['number']) ?></span><div><p class="process-label"><?= e($ui['process_label']) ?> <?= e($step['number']) ?></p><h3><?= e($step['title']) ?></h3><p><?= e($step['description']) ?></p></div></article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section cta-section" id="contact" aria-labelledby="cta-title">
    <div class="section-shell">
        <div class="cta-banner">
            <svg class="cta-decoration" viewBox="0 0 500 300" fill="none" aria-hidden="true"><circle cx="400" cy="40" r="180" stroke="currentColor" stroke-opacity=".18"/><circle cx="400" cy="40" r="125" stroke="currentColor" stroke-opacity=".18"/><circle cx="400" cy="40" r="70" stroke="currentColor" stroke-opacity=".18"/><path d="M0 260 500 0M100 300 500 100" stroke="currentColor" stroke-opacity=".12"/></svg>
            <div class="cta-copy"><p class="eyebrow"><?= e($home['cta_eyebrow']) ?></p><h2 id="cta-title"><?= e($home['cta_title']) ?></h2><p><?= e($home['cta_description']) ?></p></div>
            <div class="cta-action"><a class="button button-dark" href="mailto:<?= e($general['email']) ?>"><?= e($home['cta_button']) ?><?= icon('arrow-up-right') ?></a><a class="cta-email" href="mailto:<?= e($general['email']) ?>"><?= icon('mail') ?><?= e($ui['cta_email']) ?></a></div>
        </div>
    </div>
</section>

</main>
<footer class="site-footer">
    <div class="section-shell footer-main">
        <div class="footer-brand-column">
            <a class="brand footer-brand" href="<?= e($homeUrl) ?>" aria-label="<?= e($siteName) ?>">
                <?= brand_mark() ?>
                <span class="brand-word"><?= e($siteName) ?><span class="brand-dot">.</span></span>
            </a>
            <span class="footer-tagline"><?= e($general['tagline']) ?></span>
            <p><?= e($general['description_' . $lang] ?? $general['description_en']) ?></p>
            <div class="footer-socials">
                <?php if (!empty($general['linkedin']) && is_string($general['linkedin']) && is_http_url($general['linkedin'])): ?>
                    <a href="<?= e($general['linkedin']) ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><?= icon('linkedin') ?></a>
                <?php endif; ?>
                <?php if (!empty($general['instagram']) && is_string($general['instagram']) && is_http_url($general['instagram'])): ?>
                    <a href="<?= e($general['instagram']) ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><?= icon('instagram') ?></a>
                <?php endif; ?>
            </div>
        </div>
        <div class="footer-column">
            <p class="footer-label"><?= e($ui['footer_nav']) ?></p>
            <a href="#services"><?= e($ui['nav_services']) ?></a>
            <a href="#work"><?= e($ui['nav_work']) ?></a>
            <a href="#about"><?= e($ui['nav_about']) ?></a>
            <a href="#contact"><?= e($ui['nav_contact']) ?></a>
        </div>
        <div class="footer-column footer-contact-column">
            <p class="footer-label"><?= e($ui['footer_contact']) ?></p>
            <a href="mailto:<?= e($general['email']) ?>"><?= icon('mail') ?><?= e($general['email']) ?></a>
            <?php if (!empty($general['phone'])): ?><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', (string) $general['phone'])) ?>"><?= icon('phone') ?><?= e($general['phone']) ?></a><?php endif; ?>
            <?php if (!empty($general['location'])): ?>
                <span><?= icon('map-pin') ?><?= e($general['location']) ?></span>
            <?php endif; ?>
            <span class="footer-domain"><?= e($general['domain']) ?></span>
        </div>
    </div>
    <div class="section-shell footer-bottom">
        <span>© <?= e(date('Y')) ?> <?= e($siteName) ?>. <?= e($ui['footer_rights']) ?></span>
        <a href="#main-content"><?= e($ui['back_top']) ?><?= icon('arrow-up-right') ?></a>
    </div>
</footer>
<button class="scroll-top" type="button" data-scroll-top aria-label="<?= e($ui['back_top']) ?>" title="<?= e($ui['back_top']) ?>" hidden>
    <?= icon('arrow-up') ?>
</button>
<script>
(() => {
    const root = document.documentElement;
    const themeColor = document.querySelector('meta[name="theme-color"]');

    const syncThemeButtons = () => {
        const isDark = root.dataset.theme === 'dark';
        document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
            button.setAttribute('aria-pressed', String(isDark));
            button.title = isDark ? 'Switch to light theme' : 'Switch to dark theme';
        });
        if (themeColor) {
            themeColor.content = isDark ? '#101916' : '#f6f8f2';
        }
    };

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const nextTheme = root.dataset.theme === 'dark' ? 'light' : 'dark';
            root.dataset.theme = nextTheme;
            try {
                localStorage.setItem('infinitech-theme', nextTheme);
            } catch (error) {
                // The theme still works when storage is unavailable.
            }
            syncThemeButtons();
        });
    });
    syncThemeButtons();

    const menuButton = document.querySelector('[data-menu-toggle]');
    const mobileNav = document.querySelector('#mobile-nav');
    const setMenu = (open) => {
        if (!menuButton || !mobileNav) return;
        menuButton.setAttribute('aria-expanded', String(open));
        mobileNav.hidden = !open;
        document.body.classList.toggle('menu-open', open);
    };

    if (menuButton && mobileNav) {
        menuButton.addEventListener('click', () => {
            setMenu(menuButton.getAttribute('aria-expanded') !== 'true');
        });
        mobileNav.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setMenu(false)));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') setMenu(false);
        });
        window.addEventListener('resize', () => {
            if (window.innerWidth > 900) setMenu(false);
        });
    }

    const scrollTopButton = document.querySelector('[data-scroll-top]');
    const updateScrollTop = () => {
        if (scrollTopButton) {
            scrollTopButton.hidden = window.scrollY < 500;
        }
    };

    if (scrollTopButton) {
        scrollTopButton.addEventListener('click', () => {
            const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
        });
        window.addEventListener('scroll', updateScrollTop, { passive: true });
        window.addEventListener('resize', updateScrollTop);
        updateScrollTop();
    }

    const header = document.querySelector('.site-header');
    if (header) {
        const updateHeader = () => header.classList.toggle('is-scrolled', window.scrollY > 12);
        updateHeader();
        window.addEventListener('scroll', updateHeader, { passive: true });
    }
})();

</script>
</body>
</html>
