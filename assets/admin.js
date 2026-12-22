(function () {
    'use strict';
    var form = document.getElementById('desheelabs-settings-form');
    var sim = document.getElementById('desheelabs-preview');
    if (!form || !sim) return;
    var words = window.desheeLabsEditorStrings || {};
    var type = document.getElementById('desheelabs-sim-type');
    var role = document.getElementById('desheelabs-sim-role');
    var post = document.getElementById('desheelabs-sim-post');
    var temp = document.getElementById('desheelabs-sim-temp');
    var compatible = document.getElementById('desheelabs-sim-compatible');
    var result = document.getElementById('desheelabs-sim-result');
    var reason = document.getElementById('desheelabs-sim-reason');
    var status = document.getElementById('desheelabs-save-status');
    function field(name, selector) {
        var fields = form.elements.namedItem(name);
        if (!fields) return null;
        if (fields.tagName) return fields;
        for (var i = 0; i < fields.length; i++) if (fields[i].matches(selector)) return fields[i];
        return null;
    }
    function checked(name) {
        var el = field(name, 'input[type="checkbox"]');
        return !!(el && el.checked);
    }
    function val(name) {
        var el = field(name, 'select');
        return el ? el.value : '';
    }
    function show(mode, why) {
        result.textContent = words[mode] || mode;
        reason.textContent = words[why] || why;
        result.parentElement.dataset.mode = mode;
    }
    function simulate() {
        var option = type.options[type.selectedIndex];
        var allowed = !!option && option.dataset.compatible === '1' && compatible.checked;
        var enableSwitch = checked('desheelabs_editor_allow_user_switch');
        temp.disabled = !enableSwitch;
        if (!allowed) return show('unsupported', '');
        if (enableSwitch && temp.value) return show(temp.value, 'temporary');
        if (post.value) return show(post.value, 'post');
        var rule = val('desheelabs_editor_role_rules[' + role.value + ']');
        if (rule) return show(rule, 'role');
        var classic = checked('desheelabs_editor_status');
        if (classic && sim.dataset.woocommerce === '1' && checked('desheelabs_editor_wc_smart_mode')) {
            if (type.value === 'post') return show('classic', 'woo');
            if (type.value === 'product') return show('block', 'woo');
        }
        if (classic && checked('desheelabs_editor_post_type_status[' + type.value + ']')) return show('classic', 'type');
        show('block', 'default');
    }
    var initial = new URLSearchParams(new FormData(form)).toString();
    form.addEventListener('change', function () {
        var changed = initial !== new URLSearchParams(new FormData(form)).toString();
        status.textContent = changed ? words.unsaved : words.saved;
        status.classList.toggle('is-dirty', changed);
        simulate();
    });
    sim.addEventListener('change', simulate);
    simulate();
    var links = document.querySelectorAll('.desheelabs-nav a');
    function highlight() {
        var target = window.location.hash || '#desheelabs-overview';
        Array.prototype.forEach.call(links,function(link){
            if (link.getAttribute('href') === target) link.setAttribute('aria-current','location');
            else link.removeAttribute('aria-current');
        });
    }
    window.addEventListener('hashchange', highlight);
    highlight();
}());
