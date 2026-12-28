/* Vibe Vamp admin: sidebar, theme, delete confirmation */
document.addEventListener('DOMContentLoaded', function () {
    var body = document.body;
    var root = document.documentElement;

    function on(id, handler) {
        var element = document.getElementById(id);
        if (element) element.addEventListener('click', handler);
    }

    var wide = window.matchMedia('(min-width: 992px)');
    var toggle = document.getElementById('vvSidebarToggle');

    function syncToggle() {
        var open = wide.matches ? !root.classList.contains('vv-collapsed') : body.classList.contains('vv-open');
        if (toggle) toggle.setAttribute('aria-expanded', open);
    }

    on('vvSidebarToggle', function () {
        if (wide.matches) {
            var closed = root.classList.toggle('vv-collapsed');
            try { localStorage.setItem('vibe-vamp-menu', closed ? 'closed' : 'open'); } catch (e) {}
            // Lets tables recalculate their columns for the new width
            setTimeout(function () { window.dispatchEvent(new Event('resize')); }, 300);
        } else {
            body.classList.toggle('vv-open');
        }
        syncToggle();
    });
    wide.addEventListener('change', syncToggle);
    syncToggle();
    on('vvOverlay', function () { body.classList.remove('vv-open'); syncToggle(); });
    on('vvThemeToggle', function () {
        var theme = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        root.setAttribute('data-theme', theme);
        try { localStorage.setItem('vibe-vamp-theme', theme); } catch (e) {}
    });

    var active = document.querySelector('.vv-nav a.active');
    if (active) active.scrollIntoView({ block: 'nearest' });

    // Ask before any delete that does not already ask
    document.addEventListener('submit', function (event) {
        var form = event.target;
        var method = form.querySelector('input[name="_method"]');
        if (method && method.value.toUpperCase() === 'DELETE' && !form.getAttribute('onsubmit') && !window.confirm(body.dataset.confirm)) {
            event.preventDefault();
        }
    });
});
