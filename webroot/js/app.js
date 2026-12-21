/* VSES - small UI helpers (no jQuery needed) */
document.addEventListener('DOMContentLoaded', function () {
    // Show / hide password buttons: <button data-toggle-password="#field-id">
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.querySelector(btn.getAttribute('data-toggle-password'));
            if (!input) { return; }
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            var icon = btn.querySelector('i');
            if (icon) { icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye'; }
        });
    });

    // User form: only show the extra fields for the selected role.
    // <select data-role-switch> + <div data-role-section="student">...</div>
    var roleSelect = document.querySelector('[data-role-switch]');
    if (roleSelect) {
        var sections = document.querySelectorAll('[data-role-section]');
        var update = function () {
            sections.forEach(function (s) {
                var on = s.getAttribute('data-role-section') === roleSelect.value;
                s.classList.toggle('d-none', !on);
                s.querySelectorAll('input, select, textarea').forEach(function (el) { el.disabled = !on; });
            });
        };
        roleSelect.addEventListener('change', update);
        update();
    }

    // Auto-hide success messages after 5 seconds
    document.querySelectorAll('.alert-success').forEach(function (el) {
        setTimeout(function () {
            if (window.bootstrap) { bootstrap.Alert.getOrCreateInstance(el).close(); }
        }, 5000);
    });
});
