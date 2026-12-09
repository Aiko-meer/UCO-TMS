/**
 * Action-column menus for tables.
 *
 * Bootstrap 4 renders .dropdown-menu inside .table-responsive, which scrolls
 * on both axes and therefore clips the absolutely positioned menu. Instead of
 * editing every table partial, any dropdown toggle inside a table gets its menu
 * temporarily moved to <body> and positioned with fixed coordinates while it
 * is open. Closing the menu puts it back where it came from, so pagination,
 * filtering, and inline item handlers (onclick / data-toggle="modal") keep
 * working exactly as before.
 */
(function () {
    'use strict';

    var TOGGLE_SELECTOR = '.table-responsive .dropdown > [data-toggle="dropdown"]';
    var MENU_CLASS = 'dropdown-menu';
    var portal = null;
    var active = null; // { menu, placeholder, toggle, dropdown }

    function getPortal() {
        if (!portal) {
            portal = document.createElement('div');
            portal.className = 'action-menu-portal';
            document.body.appendChild(portal);
        }
        return portal;
    }

    function resetMenuStyles(menu) {
        menu.removeAttribute('style');
        menu.classList.remove('show');
    }

    function position(menu, toggle) {
        var rect = toggle.getBoundingClientRect();
        var width = menu.offsetWidth;
        var height = menu.offsetHeight;
        var gap = 6;
        var margin = 8;
        var left = rect.right - width;
        var top = rect.bottom + gap;

        if (left < margin) {
            left = margin;
        }
        if (left + width > window.innerWidth - margin) {
            left = Math.max(margin, window.innerWidth - width - margin);
        }
        if (top + height > window.innerHeight - margin) {
            var above = rect.top - height - gap;
            top = above >= margin ? above : Math.max(margin, window.innerHeight - height - margin);
        }

        menu.style.position = 'fixed';
        menu.style.left = left + 'px';
        menu.style.top = top + 'px';
        menu.style.right = 'auto';
        menu.style.margin = '0';
        menu.style.maxHeight = Math.max(120, window.innerHeight - 2 * margin) + 'px';
        menu.style.overflowY = 'auto';
        menu.style.zIndex = '1060';
    }

    function open(toggle) {
        close();

        var dropdown = toggle.closest('.dropdown');
        if (!dropdown) {
            return;
        }

        var menu = dropdown.querySelector('.' + MENU_CLASS);
        if (!menu) {
            return;
        }

        // Leave a marker behind so the menu can be restored in place.
        var placeholder = document.createComment('action-menu');
        menu.parentNode.replaceChild(placeholder, menu);

        getPortal().appendChild(menu);
        menu.classList.add('show');
        position(menu, toggle);

        toggle.setAttribute('aria-expanded', 'true');
        active = { menu: menu, placeholder: placeholder, toggle: toggle, dropdown: dropdown };
    }

    function close() {
        if (!active) {
            return;
        }

        var menu = active.menu;
        resetMenuStyles(menu);
        if (active.placeholder && active.placeholder.parentNode) {
            active.placeholder.parentNode.replaceChild(menu, active.placeholder);
        }
        active.toggle.setAttribute('aria-expanded', 'false');
        active = null;
    }

    function toggleMenu(toggle) {
        if (active && active.toggle === toggle) {
            close();
            return;
        }
        open(toggle);
    }

    // Capture phase: run before Bootstrap's delegated data-api handler, which
    // would otherwise open the menu in its original (clipped) position.
    document.addEventListener('click', function (event) {
        var toggle = event.target.closest ? event.target.closest(TOGGLE_SELECTOR) : null;

        if (toggle) {
            event.preventDefault();
            event.stopPropagation();
            toggleMenu(toggle);
            return;
        }

        if (!active) {
            return;
        }

        if (active.menu.contains(event.target)) {
            return;
        }

        close();
    }, true);

    // Close after choosing an item. Submit buttons are left alone so moving the
    // form back into the table cannot cancel the submission.
    document.addEventListener('click', function (event) {
        if (!active || !active.menu.contains(event.target)) {
            return;
        }

        var item = event.target.closest ? event.target.closest('.dropdown-item') : null;
        if (!item) {
            return;
        }

        if ((item.getAttribute('type') || '').toLowerCase() === 'submit') {
            return;
        }

        setTimeout(close, 0);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && active) {
            var toggle = active.toggle;
            close();
            toggle.focus();
        }
    }, true);

    window.addEventListener('resize', close);

    // Typing in the table search box or dragging filters can hide the row the
    // menu was anchored to, so dismiss it instead of leaving it floating.
    document.addEventListener('input', close, true);

    window.addEventListener('scroll', function (event) {
        if (active && active.menu.contains(event.target)) {
            return;
        }
        close();
    }, true);
})();
