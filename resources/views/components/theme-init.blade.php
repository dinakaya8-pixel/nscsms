<script>
    (() => {
        let theme;

        try {
            theme = localStorage.getItem('theme');
        } catch {
            theme = null;
        }

        const isDark = theme === 'dark'
            || (theme !== 'light' && window.matchMedia('(prefers-color-scheme: dark)').matches);

        document.documentElement.classList.toggle('dark', isDark);
        document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
    })();
</script>
