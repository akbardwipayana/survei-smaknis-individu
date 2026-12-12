document.addEventListener('DOMContentLoaded', function () {
    const button = document.getElementById('guruThemeToggle');
    const icon = document.getElementById('guruThemeIcon');
    const label = document.getElementById('guruThemeLabel');

    const savedTheme = localStorage.getItem('guru-theme') || 'light';

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-guru-theme', theme);

        if (icon && label) {
            if (theme === 'dark') {
                icon.textContent = '☀';
                label.textContent = 'Mode Terang';
            } else {
                icon.textContent = '☾';
                label.textContent = 'Mode Gelap';
            }
        }
    }

    applyTheme(savedTheme);

    if (button) {
        button.addEventListener('click', function () {
            const currentTheme =
                document.documentElement.getAttribute('data-guru-theme');

            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

            localStorage.setItem('guru-theme', newTheme);
            applyTheme(newTheme);
        });
    }
});