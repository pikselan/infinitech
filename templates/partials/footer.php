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
</body>
</html>
