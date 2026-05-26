</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const themeToggleBtn = document.getElementById('theme-toggle');
    const root = document.body;
    const storageKey = 'blogspots-theme';

    const setTheme = (theme) => {
        root.classList.remove('theme-dark', 'theme-light');
        root.classList.add(`theme-${theme}`);

        if (theme === 'dark') {
            themeToggleBtn.textContent = '🌙 Gelap';
            themeToggleBtn.classList.remove('btn-outline-dark');
            themeToggleBtn.classList.add('btn-outline-light');
        } else {
            themeToggleBtn.textContent = '☀️ Terang';
            themeToggleBtn.classList.remove('btn-outline-light');
            themeToggleBtn.classList.add('btn-outline-dark');
        }
    };

    const preferredTheme = localStorage.getItem(storageKey)
        || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');

    setTheme(preferredTheme);

    themeToggleBtn.addEventListener('click', () => {
        const nextTheme = root.classList.contains('theme-dark') ? 'light' : 'dark';
        setTheme(nextTheme);
        localStorage.setItem(storageKey, nextTheme);
    });
</script>

</body>
</html>