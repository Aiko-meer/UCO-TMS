{{-- Request history: loads on click so the dashboards stay light. Needs $requestId. --}}
<section class="mt-3 pt-3 border-top" data-request-history data-url="{{ route('requests.history', $requestId) }}">
    <button type="button" class="btn btn-sm btn-outline-secondary js-load-history">
        <i class="material-icons align-middle" style="font-size:16px;">history</i> View history
    </button>
    <ol class="list-unstyled small mt-2 mb-0 d-none js-history-list"></ol>
</section>

@once
<script>
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.js-load-history');
        if (!btn) { return; }

        var box = btn.closest('[data-request-history]');
        var list = box.querySelector('.js-history-list');

        if (!list.classList.contains('d-none')) {      // second click hides it again
            list.classList.add('d-none');
            return;
        }

        btn.disabled = true;
        fetch(box.dataset.url, {
            headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'},
            credentials: 'same-origin'
        })
            .then(function (r) { return r.ok ? r.json() : Promise.reject(); })
            .then(function (data) {
                list.textContent = '';
                if (!data.history.length) {
                    list.textContent = 'No history recorded yet.';
                }
                data.history.forEach(function (h) {
                    var li = document.createElement('li');
                    li.className = 'mb-1';
                    li.textContent = h.when + ' \u2014 ' + h.text + ' \u2014 ' + h.by;   // textContent: never HTML
                    list.appendChild(li);
                });
                list.classList.remove('d-none');
            })
            .catch(function () {
                list.textContent = 'Could not load the history.';
                list.classList.remove('d-none');
            })
            .finally(function () { btn.disabled = false; });
    });
</script>
@endonce
