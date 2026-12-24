(() => {
    const root = document.documentElement;
    const sidebar = document.querySelector('#admin-sidebar');
    const overlay = document.querySelector('[data-admin-overlay]');

    const setSidebar = (open) => {
        if (!sidebar) return;
        sidebar.classList.toggle('is-open', open);
        if (overlay) overlay.hidden = !open;
        document.body.classList.toggle('admin-menu-open', open);
        document.querySelectorAll('[data-admin-menu]').forEach((button) => button.setAttribute('aria-expanded', String(open)));
    };

    document.querySelectorAll('[data-admin-menu]').forEach((button) => {
        button.addEventListener('click', () => setSidebar(!sidebar?.classList.contains('is-open')));
    });
    overlay?.addEventListener('click', () => setSidebar(false));
    sidebar?.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setSidebar(false)));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') setSidebar(false);
    });
    window.addEventListener('resize', () => {
        if (window.innerWidth > 1000) setSidebar(false);
    });

    const syncTheme = () => {
        const dark = root.dataset.theme === 'dark';
        document.querySelectorAll('[data-theme-toggle]').forEach((button) => button.setAttribute('aria-pressed', String(dark)));
    };
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
            root.dataset.theme = theme;
            try { localStorage.setItem('infinitech-theme', theme); } catch (error) { /* no-op */ }
            syncTheme();
        });
    });
    syncTheme();

    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = button.parentElement.querySelector('input');
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            button.classList.toggle('is-visible', show);
        });
    });

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm || 'Are you sure?')) event.preventDefault();
        });
    });

    const dropzone = document.querySelector('.admin-upload-dropzone');
    const fileInput = document.querySelector('#media-file');
    if (dropzone && fileInput) {
        const label = dropzone.querySelector('strong');
        const originalLabel = label?.textContent;
        dropzone.addEventListener('dragover', (event) => {
            event.preventDefault();
            dropzone.classList.add('is-dragover');
        });
        dropzone.addEventListener('dragleave', () => dropzone.classList.remove('is-dragover'));
        dropzone.addEventListener('drop', (event) => {
            event.preventDefault();
            dropzone.classList.remove('is-dragover');
            const files = event.dataTransfer?.files;
            if (!files?.length || typeof DataTransfer === 'undefined') return;
            const transfer = new DataTransfer();
            transfer.items.add(files[0]);
            fileInput.files = transfer.files;
            if (label) label.textContent = files[0].name;
        });
        fileInput.addEventListener('change', () => {
            if (label && fileInput.files?.length) label.textContent = fileInput.files[0].name;
            else if (label) label.textContent = originalLabel;
        });
    }
})();
