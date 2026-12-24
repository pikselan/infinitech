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

    const header = document.querySelector('.site-header');
    if (header) {
        const updateHeader = () => header.classList.toggle('is-scrolled', window.scrollY > 12);
        updateHeader();
        window.addEventListener('scroll', updateHeader, { passive: true });
    }
})();
