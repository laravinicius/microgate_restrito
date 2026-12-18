(() => {
    const STORAGE_KEY = 'microgate-theme';
    const root = document.documentElement;

    function getStoredTheme() {
        try {
            const value = localStorage.getItem(STORAGE_KEY);
            return value === 'light' || value === 'dark' ? value : null;
        } catch {
            return null;
        }
    }

    function applyTheme(theme) {
        const next = theme === 'light' ? 'light' : 'dark';
        root.classList.remove('light', 'dark');
        root.classList.add(next);
        root.dataset.theme = next;
        document.querySelectorAll('[data-set-theme]').forEach(button => {
            button.setAttribute('aria-pressed', String(button.dataset.setTheme === next));
        });
    }

    function setTheme(theme) {
        applyTheme(theme);
        try {
            localStorage.setItem(STORAGE_KEY, root.dataset.theme);
        } catch {
            // O seletor continua funcionando na página sem armazenamento.
        }
    }

    const getTheme = () => root.dataset.theme;
    const defaultTheme = 'dark';
    applyTheme(getStoredTheme() ?? defaultTheme);

    document.addEventListener('DOMContentLoaded', () => {
        applyTheme(getTheme());
        document.querySelectorAll('[data-set-theme]').forEach(button => {
            button.addEventListener('click', () => setTheme(button.dataset.setTheme));
        });
    });
    window.addEventListener('storage', event => {
        if (event.key === STORAGE_KEY || event.key === null) {
            applyTheme(getStoredTheme() ?? defaultTheme);
        }
    });

    window.MicrogateTheme = {
        setTheme,
        toggleTheme: () => setTheme(getTheme() === 'dark' ? 'light' : 'dark'),
        getTheme,
    };
})();
