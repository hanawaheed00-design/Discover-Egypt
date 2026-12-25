<footer class="text-center py-4 mt-5">
    <p>© 2026 Discover Egypt | Explore the Beauty of Egypt</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    (function () {
        var button = document.getElementById('theme-toggle');
        var icon = document.getElementById('theme-icon');
        var label = document.getElementById('theme-label');

        if (!button) {
            return;
        }

        function show() {
            var dark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
            icon.className = dark ? 'bi bi-sun' : 'bi bi-moon-stars';
            label.textContent = dark ? 'Light' : 'Dark';
        }

        button.addEventListener('click', function () {
            var dark = document.documentElement.getAttribute('data-bs-theme') === 'dark';

            document.documentElement.setAttribute('data-bs-theme', dark ? 'light' : 'dark');
            localStorage.setItem('theme', dark ? 'light' : 'dark');
            show();
        });

        show();
    })();
</script>
</body>
</html>