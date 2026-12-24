<?php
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

require __DIR__ . '/partials/header.php';
?>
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

<?php require __DIR__ . '/partials/footer.php'; ?>
