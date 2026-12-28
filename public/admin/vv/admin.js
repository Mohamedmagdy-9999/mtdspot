/* Vibe Vamp admin: sidebar, theme, delete confirmation */
document.addEventListener('DOMContentLoaded', function () {
    var body = document.body;
    var root = document.documentElement;

    function on(id, handler) {
        var element = document.getElementById(id);
        if (element) element.addEventListener('click', handler);
    }

    on('vvSidebarToggle', function () { body.classList.toggle('vv-open'); });
    on('vvOverlay', function () { body.classList.remove('vv-open'); });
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
