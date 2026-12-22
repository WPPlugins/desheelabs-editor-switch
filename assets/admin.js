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
    var personal = document.getElementById('desheelabs-sim-personal');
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
        personal.disabled = !enableSwitch;
        if (!allowed) return show('unsupported', '');
        if (enableSwitch && temp.value) return show(temp.value, 'temporary');
        if (post.value) return show(post.value, 'post');
        var rule = val('desheelabs_editor_role_rules[' + role.value + ']');
        if (rule) return show(rule, 'role');
        if (enableSwitch && personal.value) return show(personal.value, 'personal');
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
    var presets = document.getElementById('desheelabs-presets');
    if (presets) {
        presets.hidden = false;
        presets.addEventListener('click', function(event) {
            var button = event.target.closest('button[data-preset]');
            if (!button || !presets.contains(button)) return;
            var mode = button.dataset.preset;
            var classic = field('desheelabs_editor_status', 'input[type="checkbox"]');
            var allow = field('desheelabs_editor_allow_user_switch', 'input[type="checkbox"]');
            var woo = field('desheelabs_editor_wc_smart_mode', 'input[type="checkbox"]');
            if (classic) classic.checked = mode === 'classic';
            if (allow) allow.checked = mode === 'choice';
            if (woo) woo.checked = false;
            if (mode === 'classic') Array.prototype.forEach.call(form.querySelectorAll('input[type="checkbox"][name^="desheelabs_editor_post_type_status["]'),function(el){el.checked=true;});
            form.dispatchEvent(new Event('change'));
            status.textContent = words.preset || 'Preset staged';
        });
    }
    var toggle = document.getElementById('desheelabs-theme-toggle');
    var wrap = document.querySelector('.desheelabs-editor-wrap');
    if (toggle && wrap) {
        var dark = false;
        try { dark = window.localStorage.getItem('desheelabs-editor-theme') === 'dark'; } catch (e) {}
        function applyTheme() {
            wrap.classList.toggle('desheelabs-dark', dark);
            toggle.setAttribute('aria-pressed', String(dark));
            var themeText = document.getElementById('desheelabs-theme-text');
            if (themeText) themeText.textContent = dark ? words.lightMode : words.darkMode;
        }
        toggle.hidden = false;
        applyTheme();
        toggle.addEventListener('click', function() { dark = !dark; applyTheme(); try { window.localStorage.setItem('desheelabs-editor-theme', dark ? 'dark' : 'light'); } catch(e) {} });
    }
    var links = document.querySelectorAll('.desheelabs-nav a');
    var content = document.getElementById('desheelabs-content');
    var grid = document.getElementById('desheelabs-panel-grid');
    var side = grid ? grid.querySelector('.desheelabs-side') : null;
    // Progressive enhancement: without JS, all panels and the native settings form remain usable.
    if (!content || !grid || !side || !wrap) return;
    var pageMap = {
        'desheelabs-overview': ['desheelabs-overview'],
        'desheelabs-editor-rules': ['desheelabs-presets', 'desheelabs-editor-rules'],
        'desheelabs-types': ['desheelabs-types'],
        'desheelabs-roles': ['desheelabs-roles'],
        'desheelabs-personal': ['desheelabs-personal'],
        'desheelabs-bulk': ['desheelabs-bulk'],
        'desheelabs-diagnostics': ['desheelabs-diagnostics'],
        'desheelabs-performance': ['desheelabs-performance'],
        'desheelabs-preview': ['desheelabs-preview', 'desheelabs-priority'],
        'desheelabs-activity': ['desheelabs-privacy', 'desheelabs-activity'],
        'desheelabs-backup': ['desheelabs-backup']
    };
    var formPanels = form.querySelectorAll('section.desheelabs-card');
    var sidePanels = side.querySelectorAll('section.desheelabs-card');
    var overview = document.getElementById('desheelabs-overview');
    var currentPage = '';
    var navButton = document.getElementById('desheelabs-nav-toggle');
    var navCurrent = document.getElementById('desheelabs-nav-current');
    var nav = navButton ? navButton.closest('.desheelabs-nav') : null;
    var compact = false;
    var navOpen = false;
    function setNavOpen(open) {
        navOpen = !!open;
        if (nav && navButton) {
            nav.classList.toggle('is-open', navOpen);
            navButton.setAttribute('aria-expanded', String(navOpen));
        }
    }
    function updateSize() {
        var width = wrap.getBoundingClientRect().width;
        var nextCompact = width <= 900 || window.innerWidth <= 960;
        if (nextCompact !== compact) setNavOpen(false);
        compact = nextCompact;
        wrap.classList.toggle('desheelabs-compact', compact);
        wrap.classList.toggle('desheelabs-phone', width <= 560 || window.innerWidth <= 660);
    }
    if (nav && navButton) {
        navButton.hidden = false;
        navButton.addEventListener('click', function() { setNavOpen(!navOpen); });
        nav.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && compact && navOpen) {
                setNavOpen(false);
                navButton.focus();
            }
        });
        if (typeof ResizeObserver !== 'undefined') {
            var observer = new ResizeObserver(updateSize);
            observer.observe(wrap);
        }
        window.addEventListener('resize', updateSize);
        updateSize();
    }
    function selectPage(id, scroll) {
        if (!Object.prototype.hasOwnProperty.call(pageMap, id)) id = 'desheelabs-overview';
        var visible = pageMap[id];
        currentPage = id;
        var hasForm = false, hasSide = false;
        Array.prototype.forEach.call(formPanels, function(panel) {
            panel.hidden = visible.indexOf(panel.id) === -1;
            if (!panel.hidden) hasForm = true;
        });
        Array.prototype.forEach.call(sidePanels, function(panel) {
            panel.hidden = visible.indexOf(panel.id) === -1;
            if (!panel.hidden) hasSide = true;
        });
        overview.hidden = id !== 'desheelabs-overview';
        form.hidden = !hasForm;
        side.hidden = !hasSide;
        grid.hidden = !hasForm && !hasSide;
        grid.classList.toggle('has-both', hasForm && hasSide);
        Array.prototype.forEach.call(links, function(link) {
            if (link.getAttribute('href') === '#' + id) {
                link.setAttribute('aria-current', 'page');
                if (navCurrent) navCurrent.textContent = link.textContent.trim();
            } else link.removeAttribute('aria-current');
        });
        if (scroll) {
            if (compact && navOpen) {
                var wasInMenu = nav && nav.contains(document.activeElement);
                setNavOpen(false);
                if (wasInMenu && navButton) navButton.focus({preventScroll:true});
            }
            content.scrollIntoView({block:'start',behavior:'auto'});
        }
    }
    wrap.classList.add('desheelabs-enhanced');
    wrap.addEventListener('click', function(event) {
        var link = event.target.closest('a[href^="#desheelabs-"]');
        if (!link || !wrap.contains(link) || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        var id = link.hash.slice(1);
        if (!Object.prototype.hasOwnProperty.call(pageMap, id)) return;
        event.preventDefault();
        if (id !== currentPage) window.history.pushState(null, '', '#' + id);
        selectPage(id, true);
    });
    function restorePage() { selectPage(window.location.hash.slice(1), false); }
    window.addEventListener('popstate', restorePage);
    window.addEventListener('hashchange', restorePage);
    // Save redirects should reopen the selected feature panel; settings remain one form.
    var ref = form.querySelector('input[name="_wp_http_referer"]');
    form.addEventListener('submit', function() {
        if (ref && currentPage) ref.value = ref.value.split('#')[0] + '#' + currentPage;
    });
    restorePage();
}());
