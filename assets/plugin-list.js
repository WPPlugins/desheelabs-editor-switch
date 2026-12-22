(function () {
    'use strict';
    var config = window.desheelabsEditorList;
    if (!config) { return; }
    var dialog = document.getElementById('desheelabs-deactivate-dialog');
    var pending = null;
    var cancel = dialog && dialog.querySelector('.desheelabs-dialog-actions [data-desheelabs-cancel]');
    function restore() {
        var previous = pending;
        pending = null;
        if (previous) { previous.focus(); }
    }
    if (dialog && typeof dialog.showModal === 'function') {
        Array.prototype.forEach.call(dialog.querySelectorAll('[data-desheelabs-cancel]'), function (button) {
            button.addEventListener('click', function () { dialog.close(); });
        });
        dialog.addEventListener('close', restore);
        dialog.querySelector('[data-desheelabs-confirm]').addEventListener('click', function () {
            if (!pending) { return; }
            var href = pending.href;
            pending = null;
            dialog.close();
            window.location.assign(href);
        });
    }
    document.addEventListener('click', function (event) {
        if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) { return; }
        var link = event.target.closest && event.target.closest('.deactivate a');
        var row = link && link.closest('tr[data-plugin]');
        if (!row || row.getAttribute('data-plugin') !== config.plugin) { return; }
        if (dialog && typeof dialog.showModal === 'function') {
            try {
                pending = link;
                dialog.showModal();
                cancel.focus();
                event.preventDefault();
                return;
            } catch (error) {
                pending = null;
            }
        }
        if (!window.confirm(config.confirm)) { event.preventDefault(); }
    });
}());
