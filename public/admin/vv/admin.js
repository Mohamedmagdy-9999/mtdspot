/* Vibe Vamp admin: sidebar, theme, confirmations, messages, tables */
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

    // Ask before deleting, and for any form marked with data-confirm
    var dialog = document.getElementById('vvConfirm');
    var pending = null;

    document.addEventListener('submit', function (event) {
        var form = event.target;
        var method = form.querySelector('input[name="_method"]');
        var deleting = method && method.value.toUpperCase() === 'DELETE';
        var message = form.getAttribute('data-confirm') || (deleting ? body.dataset.confirm : '');
        if (!message || event.defaultPrevented) return;

        event.preventDefault();
        if (!dialog || !dialog.showModal) {
            if (window.confirm(message)) form.submit();
            return;
        }
        pending = form;
        dialog.classList.toggle('vv-dialog--danger', deleting);
        dialog.querySelector('p').textContent = message;
        dialog.showModal();
    });

    if (dialog) {
        dialog.querySelector('[data-cancel]').addEventListener('click', function () { dialog.close(); });
        dialog.querySelector('[data-ok]').addEventListener('click', function () {
            this.disabled = true;
            pending.submit();
        });
    }

    // Success and error messages
    document.addEventListener('click', function (event) {
        var close = event.target.closest('[data-dismiss]');
        if (close) close.parentElement.remove();
    });
    document.querySelectorAll('[data-autohide]').forEach(function (toast) {
        setTimeout(function () { toast.remove(); }, 5000);
    });

    initTable();

    // Every list page: search, rows per page, export and column choice. The last column holds the actions.
    function initTable() {
        var $ = window.jQuery;
        if (!$ || !$.fn.DataTable || !$('#file-datatable').length) return;

        var text = JSON.parse(body.dataset.tableText || '{}');
        var table = $('#file-datatable');
        // Report tables (data-plain) have no action column, so every column sorts and exports
        var plain = table.is('[data-plain]');
        var exported = plain ? {} : { columns: ':not(:last-child)' };
        var item = function (type, label) { return { extend: type, text: label, exportOptions: exported }; };

        // Keeps the theme from turning the "rows per page" list into a select2
        $.fn.dataTable.ext.classes.sLengthSelect = 'form-select';
        // The table gets its own scroll area, so menus above it are not clipped
        table.parent('.table-responsive').removeClass('table-responsive');

        table.DataTable({
            dom: '<"vv-toolbar"f<"vv-toolbar__end"lB>><"table-responsive"t><"vv-tablefoot"ip>',
            autoWidth: false,
            order: [],
            columnDefs: plain ? [] : [{ targets: -1, orderable: false, searchable: false, className: 'vv-col-actions' }],
            buttons: [
                {
                    extend: 'collection',
                    text: '<i class="fa fa-download"></i> ' + text.export,
                    buttons: [item('copy', text.copy), item('excel', 'Excel'), item('pdf', 'PDF')]
                },
                { extend: 'colvis', text: '<i class="fa fa-columns"></i> ' + text.columns }
            ],
            language: {
                search: '',
                searchPlaceholder: text.search,
                lengthMenu: text.per_page + ' _MENU_',
                info: text.info,
                infoEmpty: text.info_empty,
                infoFiltered: text.info_filtered,
                zeroRecords: text.no_matches,
                emptyTable: text.no_data,
                paginate: { previous: '\u2039', next: '\u203a' }
            }
        });
    }
});
