/**
 * Status filter for the request dashboards.
 *
 * The dashboards already have a search box (List.js), month/year filters and
 * pagination. This adds the missing piece: a "Status" drop-down under the
 * search box on every table that has a Status column.
 *
 * It only HIDES rows (with the row-filtered-out class); it never removes or
 * rewrites them, so search, sorting, the month/year filters and the live
 * refresh keep working. table-pagination.js skips rows hidden this way when
 * it counts pages.
 */
(function () {
    'use strict';

    var HIDE = 'row-filtered-out';
    var chosen = {};          // remembers the selected status per table across live refreshes
    var watched = new WeakMap();

    function injectStyles() {
        if (document.getElementById('request-filter-styles')) return;
        var style = document.createElement('style');
        style.id = 'request-filter-styles';
        style.textContent =
            '.' + HIDE + '{display:none!important}' +
            '.status-filter{display:flex;align-items:center;flex-wrap:wrap;gap:.5rem;margin-top:.75rem}' +
            '.status-filter .form-control{width:auto;min-width:9rem;max-width:100%}' +
            '.status-filter__count{font-size:.75rem}';
        document.head.appendChild(style);
    }

    function statusColumn(table) {
        var heads = table.querySelectorAll('thead th');
        for (var i = 0; i < heads.length; i++) {
            if (/^\s*status\s*$/i.test(heads[i].textContent)) return i;
        }
        return -1;
    }

    function dataRows(table) {
        var rows = [];
        Array.prototype.forEach.call(table.querySelectorAll('tbody > tr'), function (row) {
            // "no records" placeholder rows span every column
            if (row.children.length === 1 && row.children[0].hasAttribute('colspan')) return;
            rows.push(row);
        });
        return rows;
    }

    function statusOf(row, index) {
        var cell = row.children[index];
        if (!cell) return '';

        var copy = cell.cloneNode(true);
        Array.prototype.forEach.call(copy.querySelectorAll('.material-icons, script, style'), function (n) {
            n.parentNode.removeChild(n);
        });

        return copy.textContent.replace(/\s+/g, ' ').trim();
    }

    function keyFor(container, table) {
        var pane = container.closest('.tab-pane');
        return (pane && pane.id ? pane.id : '') + '|' + (table.id || '');
    }

    function setup(container) {
        var table = container.querySelector('table.table');
        var header = container.querySelector('.card-header');
        if (!table || !header) return;
        if (table.hasAttribute('data-no-filter')) return;

        var index = statusColumn(table);
        if (index < 0) return;

        var wrap = header.querySelector('.status-filter');
        if (!wrap) {
            wrap = document.createElement('div');
            wrap.className = 'status-filter';
            wrap.innerHTML =
                '<span class="text-50 small">Status</span>' +
                '<select class="form-control form-control-sm js-status-filter" aria-label="Filter by status"></select>' +
                '<small class="status-filter__count text-50"></small>';
            header.appendChild(wrap);

            wrap.querySelector('select').addEventListener('change', function () {
                chosen[keyFor(container, table)] = this.value;
                apply(container, table, index, wrap, true);
            });
        }

        // Rows can be replaced by the live refresh: rebuild the options and re-apply the filter.
        if (!watched.has(table) && window.MutationObserver) {
            watched.set(table, true);
            new MutationObserver(function () {
                var current = container.querySelector('.status-filter');
                if (current) apply(container, table, index, current, false);
            }).observe(table, { childList: true, subtree: true });
        }

        apply(container, table, index, wrap, false);
    }

    function apply(container, table, index, wrap, resetPage) {
        var select = wrap.querySelector('select');
        var rows = dataRows(table);
        var key = keyFor(container, table);

        // Options = the statuses that exist right now
        var seen = [];
        rows.forEach(function (row) {
            var text = statusOf(row, index);
            if (text && seen.indexOf(text) === -1) seen.push(text);
        });
        seen.sort();

        var wanted = chosen[key] || '';
        // While searching, List.js removes non-matching rows, so keep the chosen status in the list
        if (wanted && seen.indexOf(wanted) === -1) seen.push(wanted);
        seen.sort();

        var signature = seen.join('|');
        if (select.getAttribute('data-options') !== signature) {
            select.innerHTML = '<option value="">All statuses</option>' + seen.map(function (text) {
                var option = document.createElement('option');
                option.value = text;
                option.textContent = text;
                return option.outerHTML;
            }).join('');
            select.setAttribute('data-options', signature);
        }
        select.value = wanted;

        var shown = 0;
        rows.forEach(function (row) {
            var hide = wanted !== '' && statusOf(row, index) !== wanted;
            row.classList.toggle(HIDE, hide);
            if (!hide) shown++;
        });

        var count = wrap.querySelector('.status-filter__count');
        if (count) {
            count.textContent = wanted ? shown + ' of ' + rows.length + ' shown' : '';
        }

        if (typeof window.refreshTablePagination === 'function') {
            window.refreshTablePagination(table, resetPage);
        }
    }

    function scan(root) {
        var scope = root || document;
        var containers = [];
        if (scope.matches && scope.matches('[data-toggle="lists"]')) containers.push(scope);
        if (scope.querySelectorAll) {
            Array.prototype.forEach.call(scope.querySelectorAll('[data-toggle="lists"]'), function (c) { containers.push(c); });
        }
        containers.forEach(setup);
    }

    function boot() {
        injectStyles();
        scan(document);

        if (!window.MutationObserver) return;

        // Tables swapped in by the live refresh get their filter again
        new MutationObserver(function (mutations) {
            mutations.forEach(function (mutation) {
                Array.prototype.forEach.call(mutation.addedNodes, function (node) {
                    if (node.nodeType === 1) scan(node);
                });
            });
        }).observe(document.body, { childList: true, subtree: true });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
