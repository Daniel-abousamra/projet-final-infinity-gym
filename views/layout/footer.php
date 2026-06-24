</main>
<footer class="footer"><p>© 2026 Infinity Gym. Your fitness journey starts here.</p></footer>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.password-toggle').forEach(function (button) {
        button.addEventListener('click', function () {
            var input = document.getElementById(button.getAttribute('data-target'));
            if (!input) return;

            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.classList.toggle('is-visible', show);
            button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            button.setAttribute('title', show ? 'Hide password' : 'Show password');
        });
    });
});
</script>
</body>
</html>
