@php
    $overviewYear = $year ?? (int) now()->year;
    $overviewYears = $availableYears ?? [$overviewYear];
    $overviewStatuses = [
        'in_progress' => ['label' => 'In Progress', 'color' => '#4F7D5C', 'icon' => 'autorenew'],
        'for_approval' => ['label' => 'For Approval', 'color' => '#C9A24B', 'icon' => 'check'],
        'pending' => ['label' => 'Pending', 'color' => '#B08968', 'icon' => 'schedule'],
        'rejected' => ['label' => 'Rejected', 'color' => '#A8574A', 'icon' => 'cancel'],
    ];
    $completedColor = '#1F3D2B';
    // Completed work is not a workflow state of the table columns, but it is
    // part of the activity snapshot, so the cards get their own fifth entry.
    // Icon must exist in the bundled Material Icons font (task_alt does not).
    $overviewCards = $overviewStatuses + [
        'completed' => ['label' => 'Completed', 'color' => $completedColor, 'icon' => 'done_all'],
    ];
    $overviewServices = [
        'socmed' => ['label' => 'Social Media', 'detail' => 'Socmed request information', 'icon' => 'share', 'color' => '#4F7D5C'],
        'layout' => ['label' => 'Layout', 'detail' => 'Publication · Layout', 'icon' => 'view_quilt', 'color' => '#5E8C74'],
        'production' => ['label' => 'Production', 'detail' => 'Publication · Production', 'icon' => 'print', 'color' => '#7E8C55'],
        'uzpr' => ['label' => 'UZ PR', 'detail' => 'Publication · UZ PR', 'icon' => 'record_voice_over', 'color' => '#A8853A'],
        'uzpost' => ['label' => 'UZ POST', 'detail' => 'Publication · UZ POST', 'icon' => 'post_add', 'color' => '#8C6E4F'],
        'trademark' => ['label' => 'Trademark', 'detail' => 'Trademark request', 'icon' => 'local_offer', 'color' => '#6B8F71'],
        'softcopy' => ['label' => 'Soft Copy', 'detail' => 'Soft copy request', 'icon' => 'description', 'color' => '#7B8C6F'],
        'photo' => ['label' => 'Photo & Video', 'detail' => 'Photo / video request', 'icon' => 'photo_camera', 'color' => '#5B7B84'],
    ];
    $overviewActiveTotal = $requestStatusSummary['in_progress']
        + $requestStatusSummary['for_approval']
        + $requestStatusSummary['pending']
        + $requestStatusSummary['rejected'];
    $overviewChartTotal = $overviewActiveTotal + $requestStatusSummary['completed'];
    $overviewOffset = 0;
    $completedPercentage = $overviewChartTotal > 0 ? ($requestStatusSummary['completed'] / $overviewChartTotal) * 100 : 0;

    // Column totals for the services table footer.
    $overviewColumnTotals = array_fill_keys(array_merge(array_keys($overviewStatuses), ['completed', 'total']), 0);
    foreach ($overviewServices as $serviceKey => $service) {
        $serviceCounts = $requestTypeSummary[$serviceKey] ?? [];
        foreach ($overviewColumnTotals as $column => $columnValue) {
            $overviewColumnTotals[$column] += (int) ($serviceCounts[$column] ?? 0);
        }
    }
@endphp

<style>
    .request-overview {
        --ink: #122418;
        --muted: #6B8F71;
        --faint: #8CA08D;
        --line: #DCE7D8;
        --line-soft: #EDF1E7;
        --surface: #FFFDF8;
        --soft: #F7F4EA;
        --gold: #A8853A;
        --ease: cubic-bezier(.22, 1, .36, 1);
        color: var(--ink);
    }

    /* ---------- Motion ---------- */
    @keyframes ro-rise { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
    @keyframes ro-grow { from { width: 0; } }
    @keyframes ro-draw { from { stroke-dasharray: 0 100; } }
    @keyframes ro-fade { from { opacity: 0; } to { opacity: 1; } }
    @keyframes ro-spin { to { transform: rotate(360deg); } }

    .request-overview .anim { animation: ro-rise .55s var(--ease) both; animation-delay: calc(var(--i, 0) * 70ms); }

    /* ---------- Toolbar ---------- */
    .request-overview .ro-toolbar { display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 14px 20px; margin-bottom: 18px; }
    .request-overview .ro-toolbar__heading { min-width: 0; }
    .request-overview .ro-kicker { margin: 0 0 6px; color: var(--gold); font-size: 10.5px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
    .request-overview .ro-title { margin: 0; color: var(--ink); font-family: "Fraunces", Georgia, serif; font-size: 22px; font-weight: 600; letter-spacing: -.01em; line-height: 1.15; }
    .request-overview .ro-subtitle { margin: 5px 0 0; color: var(--muted); font-size: 13px; }
    .request-overview .ro-toolbar__actions { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; }

    .request-overview .ro-year { display: inline-flex; align-items: center; gap: 8px; margin: 0; }
    .request-overview .ro-year__label { margin: 0; color: var(--faint); font-size: 10.5px; font-weight: 700; letter-spacing: .11em; text-transform: uppercase; }
    .request-overview .ro-year__select { height: 36px; padding: 0 36px 0 14px; border: 1px solid var(--line); border-radius: 999px; background-color: var(--surface); background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' fill='none' stroke='%236B8F71' stroke-width='1.6' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; background-size: 11px 8px; color: var(--ink); font-size: 13px; font-weight: 600; font-variant-numeric: tabular-nums; appearance: none; -webkit-appearance: none; cursor: pointer; transition: border-color .2s ease, box-shadow .2s ease; }
    .request-overview .ro-year__select:hover { border-color: #B9CDB8; }
    .request-overview .ro-year__select:focus { outline: none; border-color: var(--muted); box-shadow: 0 0 0 3px rgba(107, 143, 113, .18); }

    .request-overview .ro-total { display: inline-flex; align-items: baseline; gap: 8px; padding: 8px 16px; border: 1px solid var(--line); border-radius: 12px; background: var(--surface); }
    .request-overview .ro-total__value { color: var(--ink); font-family: "Fraunces", Georgia, serif; font-size: 20px; font-weight: 600; line-height: 1; font-variant-numeric: tabular-nums; }
    .request-overview .ro-total__label { color: var(--faint); font-size: 10.5px; font-weight: 700; letter-spacing: .09em; text-transform: uppercase; }

    /* ---------- Status cards ---------- */
    .request-overview .ro-stats { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 16px; margin-bottom: 16px; }
    .request-overview .ro-stat { position: relative; overflow: hidden; padding: 18px 18px 16px; border: 1px solid var(--line); border-radius: 16px; background: var(--surface); box-shadow: 0 1px 2px rgba(15, 30, 19, .04), 0 12px 28px -22px rgba(15, 30, 19, .35); transition: transform .25s var(--ease), box-shadow .25s var(--ease), border-color .25s var(--ease); }
    .request-overview .ro-stat::before { content: ''; position: absolute; inset: 0 auto 0 0; width: 3px; background: var(--status-color); }
    .request-overview .ro-stat:hover { transform: translateY(-2px); border-color: color-mix(in srgb, var(--status-color) 32%, var(--line)); box-shadow: 0 16px 32px -20px color-mix(in srgb, var(--status-color) 42%, transparent); }
    .request-overview .ro-stat__top { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
    .request-overview .ro-stat__label { margin: 0; color: var(--muted); font-size: 11px; font-weight: 700; letter-spacing: .09em; text-transform: uppercase; }
    .request-overview .ro-stat__count { margin: 8px 0 0; color: var(--ink); font-family: "Fraunces", Georgia, serif; font-size: clamp(28px, 3vw, 34px); font-weight: 600; line-height: 1; font-variant-numeric: tabular-nums; }
    .request-overview .ro-stat__icon { display: grid; width: 38px; height: 38px; flex: 0 0 auto; place-items: center; border-radius: 11px; background: color-mix(in srgb, var(--status-color) 12%, white); color: var(--status-color); font-size: 20px; transition: transform .4s var(--ease); }
    .request-overview .ro-stat:hover .ro-stat__icon { transform: rotate(-8deg) scale(1.06); }
    .request-overview .ro-stat.is-active .ro-stat__icon.spin { animation: ro-spin 3s linear infinite; }
    .request-overview .ro-stat__meta { display: flex; justify-content: space-between; gap: 8px; margin-top: 16px; color: var(--faint); font-size: 11.5px; }
    .request-overview .ro-stat__track { height: 4px; margin-top: 8px; overflow: hidden; border-radius: 10px; background: var(--line-soft); }
    .request-overview .ro-stat__fill { width: var(--status-percent); height: 100%; border-radius: inherit; background: var(--status-color); animation: ro-grow 1s var(--ease) both; animation-delay: calc(var(--i, 0) * 70ms + 250ms); }

    /* ---------- Panels ---------- */
    .request-overview .ro-panels { display: grid; grid-template-columns: minmax(0, 4fr) minmax(0, 8fr); gap: 16px; align-items: stretch; }
    .request-overview .ro-panel { display: flex; flex-direction: column; min-width: 0; overflow: hidden; border: 1px solid var(--line); border-radius: 16px; background: var(--surface); box-shadow: 0 1px 2px rgba(15, 30, 19, .04), 0 12px 28px -24px rgba(15, 30, 19, .3); }
    .request-overview .ro-panel__head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; padding: 18px 20px 14px; border-bottom: 1px solid var(--line-soft); }
    .request-overview .ro-panel__title { margin: 0; color: var(--ink); font-size: 14.5px; font-weight: 700; letter-spacing: -.005em; }
    .request-overview .ro-panel__subtitle { margin: 3px 0 0; color: var(--faint); font-size: 12px; }

    /* ---------- Donut ---------- */
    .request-overview .ro-dist-body { display: flex; flex: 1 1 auto; flex-wrap: wrap; align-content: center; align-items: center; justify-content: center; gap: 18px 24px; padding: 24px 20px; }
    .request-overview .ro-donut { position: relative; width: clamp(148px, 19vw, 184px); aspect-ratio: 1; flex: 0 0 auto; }
    .request-overview .ro-donut svg { display: block; width: 100%; height: 100%; transform: rotate(-90deg); }
    .request-overview .ro-donut circle { fill: none; stroke-width: 5; transition: stroke-width .2s ease, opacity .2s ease; }
    .request-overview .ro-donut circle.segment { animation: ro-draw 1.1s var(--ease) both; animation-delay: calc(var(--i, 0) * 120ms + 300ms); cursor: pointer; }
    .request-overview .ro-donut svg:hover circle.segment { opacity: .45; }
    .request-overview .ro-donut svg circle.segment:hover { opacity: 1; stroke-width: 6; }
    .request-overview .ro-donut-center { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; flex-direction: column; pointer-events: none; animation: ro-fade .8s ease .5s both; }
    .request-overview .ro-donut-center strong { color: var(--ink); font-family: "Fraunces", Georgia, serif; font-size: clamp(26px, 3vw, 32px); font-weight: 600; line-height: 1; font-variant-numeric: tabular-nums; }
    .request-overview .ro-donut-center span { margin-top: 6px; color: var(--faint); font-size: 10.5px; font-weight: 700; letter-spacing: .09em; text-transform: uppercase; }

    /* !important on layout props: guards against theme rules that style generic lists/legends */
    .request-overview ul.ro-legend { position: static !important; display: block !important; float: none !important; flex: 1 1 190px; width: auto; min-width: 176px; max-width: 100%; margin: 0 !important; padding: 0 !important; list-style: none !important; }
    .request-overview ul.ro-legend > li { position: static !important; display: grid !important; grid-template-columns: auto minmax(0, 1fr) auto 3rem; align-items: center; column-gap: 10px; width: auto; margin: 0 !important; padding: 8px 10px; border-radius: 8px; font-size: 12.5px; transition: background .2s ease; animation: ro-rise .5s var(--ease) both; animation-delay: calc(var(--i, 0) * 70ms + 400ms); }
    .request-overview ul.ro-legend > li:hover { background: var(--soft); }
    .request-overview .ro-legend-dot { width: 9px; height: 9px; border-radius: 50%; background: var(--legend-color); }
    .request-overview .ro-legend-label { min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: #5E7461; }
    .request-overview .ro-legend-value { color: var(--ink); font-weight: 700; text-align: right; font-variant-numeric: tabular-nums; }
    .request-overview .ro-legend-percent { color: var(--faint); font-size: 11.5px; text-align: right; font-variant-numeric: tabular-nums; }

    /* ---------- Services table ---------- */
    /* Table is laid out on fixed percentages so it always fills the panel
       width - no horizontal scrollbar at any desktop size. */
    .request-overview .ro-tablewrap { overflow-x: auto; }
    .request-overview .ro-table { width: 100%; table-layout: fixed; margin: 0; border-collapse: collapse; }
    .request-overview .ro-table .ro-col-service { width: 27%; }
    .request-overview .ro-table .ro-col-num { width: 12.1666%; }
    .request-overview .ro-table th { padding: 10px 3px; border-bottom: 1px solid var(--line); background: var(--soft); color: var(--faint); font-size: 9px; font-weight: 700; letter-spacing: .03em; line-height: 1.35; text-align: center; text-transform: uppercase; white-space: normal; }
    .request-overview .ro-table th:first-child { padding-left: 18px; padding-right: 10px; text-align: left; letter-spacing: .08em; }
    .request-overview .ro-table td { padding: 10px 4px; border-bottom: 1px solid var(--line-soft); font-size: 13px; text-align: center; vertical-align: middle; }
    .request-overview .ro-table td:first-child { padding-left: 18px; padding-right: 10px; text-align: left; }
    .request-overview .ro-table tbody tr { transition: background .2s ease; animation: ro-rise .5s var(--ease) both; animation-delay: calc(var(--i, 0) * 45ms + 350ms); }
    .request-overview .ro-table tbody tr:hover { background: #FAF8F0; }

    .request-overview .ro-service { display: flex; align-items: center; gap: 10px; }
    .request-overview .ro-service__icon { display: grid; width: 30px; height: 30px; flex: 0 0 auto; place-items: center; border-radius: 9px; background: color-mix(in srgb, var(--service-color) 11%, white); color: var(--service-color); font-size: 17px; }
    .request-overview .ro-service__text { min-width: 0; overflow: hidden; }
    .request-overview .ro-service__name { display: block; overflow: hidden; color: var(--ink); font-size: 12.5px; font-weight: 600; text-overflow: ellipsis; white-space: nowrap; }
    .request-overview .ro-service__detail { display: block; overflow: hidden; margin-top: 1px; color: var(--faint); font-size: 10.5px; text-overflow: ellipsis; white-space: nowrap; }

    .request-overview .ro-num { font-size: 13px; font-variant-numeric: tabular-nums; }
    .request-overview .ro-num.is-set { color: var(--ink); font-weight: 700; }
    .request-overview .ro-num.is-zero { color: #C3D2C4; }
    .request-overview .ro-num--total { color: var(--ink); font-weight: 700; }

    .request-overview .ro-table tfoot td { padding: 11px 4px; border-top: 1px solid var(--line); border-bottom: 0; background: var(--soft); font-size: 12.5px; text-align: center; }
    .request-overview .ro-table tfoot td:first-child { padding-left: 18px; padding-right: 10px; color: var(--muted); font-size: 10.5px; font-weight: 700; letter-spacing: .06em; text-align: left; text-transform: uppercase; }
    .request-overview .ro-table tfoot .ro-num { color: var(--ink); font-weight: 700; }
    .request-overview .ro-table tfoot .ro-num.is-zero { color: #B9CDB8; font-weight: 600; }

    .request-overview .ro-empty { margin: 0; padding: 34px 24px; color: var(--muted); font-size: 12.5px; text-align: center; }

    /* ---------- Responsive ---------- */
    @media (max-width: 1199.98px) {
        .request-overview .ro-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .request-overview .ro-panels { grid-template-columns: 1fr; }
    }
    /* In the two-column layout the service detail would only be clipped,
       so it is dropped there and kept when the table has the full width. */
    @media (min-width: 1200px) {
        .request-overview .ro-service__detail { display: none; }
    }
    @media (max-width: 575.98px) {
        .request-overview .ro-toolbar__actions { width: 100%; }
        .request-overview .ro-year { flex: 1 1 auto; }
        .request-overview .ro-year__select { flex: 1 1 auto; }
        .request-overview .ro-total { flex: 1 1 100%; justify-content: space-between; }

        /* Table turns into one card per service on phones, so nothing scrolls sideways */
        .request-overview .ro-table thead { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); }
        .request-overview .ro-table,
        .request-overview .ro-table tbody,
        .request-overview .ro-table tfoot { display: block; }
        .request-overview .ro-table tbody tr,
        .request-overview .ro-table tfoot tr { display: grid; grid-template-columns: 1fr 1fr; gap: 8px 16px; padding: 14px 18px; border-bottom: 1px solid var(--line); }
        .request-overview .ro-table tbody td,
        .request-overview .ro-table tfoot td { display: flex; align-items: center; justify-content: space-between; padding: 0; border: 0; background: transparent; text-align: left; }
        .request-overview .ro-table tbody td:first-child,
        .request-overview .ro-table tfoot td:first-child { grid-column: 1 / -1; padding: 0 0 4px; }
        .request-overview .ro-table tbody td.ro-num--total,
        .request-overview .ro-table tfoot td.ro-num--total { grid-column: 1 / -1; margin-top: 4px; padding-top: 10px; border-top: 1px dashed var(--line); }
        .request-overview .ro-table td[data-label]::before { content: attr(data-label); color: var(--faint); font-size: 11.5px; }
        .request-overview .ro-table tfoot tr { border-bottom: 0; }
    }

    /* ---------- Accessibility / fallbacks ---------- */
    @media (prefers-reduced-motion: reduce) {
        .request-overview *, .request-overview *::before { animation: none !important; transition: none !important; }
    }
    @supports not (background: color-mix(in srgb, red 10%, white)) {
        .request-overview .ro-stat__icon,
        .request-overview .ro-service__icon { background: #F1F5EC; }
    }
</style>

<div class="request-overview">
    <div class="ro-toolbar anim" style="--i: 0">
        <div class="ro-toolbar__heading">
            <p class="ro-kicker">Operational snapshot</p>
            <h2 class="ro-title">Request activity</h2>
            <p class="ro-subtitle">Totals for {{ $overviewYear }} across all {{ count($overviewServices) }} service lines.</p>
        </div>
        <div class="ro-toolbar__actions">
            <form class="ro-year" method="GET" action="{{ route('admin.home') }}">
                <label class="ro-year__label" for="overviewYear">Year</label>
                <select class="ro-year__select" id="overviewYear" name="year" onchange="this.form.submit()" aria-label="Filter dashboard by year">
                    @foreach ($overviewYears as $overviewYearOption)
                        <option value="{{ $overviewYearOption }}" @selected($overviewYearOption === $overviewYear)>{{ $overviewYearOption }}</option>
                    @endforeach
                </select>
                <noscript><button type="submit" class="btn btn-sm btn-outline-primary">Apply</button></noscript>
            </form>
            <div class="ro-total">
                <span class="ro-total__value" data-count="{{ $requestGrandTotal }}">{{ number_format($requestGrandTotal) }}</span>
                <span class="ro-total__label">Total requests</span>
            </div>
        </div>
    </div>

    <div class="ro-stats">
        @foreach ($overviewCards as $status => $meta)
            @php
                $count = $requestStatusSummary[$status];
                $percentage = $requestGrandTotal > 0 ? round(($count / $requestGrandTotal) * 100, 1) : 0;
            @endphp
            <article class="ro-stat anim {{ $status === 'in_progress' && $count > 0 ? 'is-active' : '' }}" style="--status-color: {{ $meta['color'] }}; --i: {{ $loop->iteration }}">
                <div class="ro-stat__top">
                    <div>
                        <p class="ro-stat__label">{{ $meta['label'] }}</p>
                        <p class="ro-stat__count" data-count="{{ $count }}">{{ number_format($count) }}</p>
                    </div>
                    <span class="material-icons ro-stat__icon {{ $status === 'in_progress' ? 'spin' : '' }}" aria-hidden="true">{{ $meta['icon'] }}</span>
                </div>
                <div class="ro-stat__meta">
                    <span>{{ $percentage }}% of total</span>
                    <span>{{ $count === 1 ? '1 request' : $count . ' requests' }}</span>
                </div>
                <div class="ro-stat__track" role="progressbar" aria-label="{{ $meta['label'] }} share of requests" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="ro-stat__fill" style="--status-percent: {{ $percentage }}%"></div>
                </div>
            </article>
        @endforeach
    </div>

    <div class="ro-panels">
        <section class="ro-panel anim" style="--i: 5" aria-labelledby="request-distribution-title">
            <header class="ro-panel__head">
                <div>
                    <h3 class="ro-panel__title" id="request-distribution-title">Status distribution</h3>
                    <p class="ro-panel__subtitle">Share of every request, completed included</p>
                </div>
            </header>
            @if ($overviewChartTotal > 0)
                <div class="ro-dist-body">
                    <div class="ro-donut">
                        <svg viewBox="0 0 42 42" role="img" aria-label="Request status distribution: {{ $requestStatusSummary['in_progress'] }} in progress, {{ $requestStatusSummary['for_approval'] }} for approval, {{ $requestStatusSummary['pending'] }} pending, {{ $requestStatusSummary['rejected'] }} rejected, {{ $requestStatusSummary['completed'] }} completed">
                            <circle cx="21" cy="21" r="15.9155" pathLength="100" stroke="#EDF1E7"></circle>
                            @foreach ($overviewStatuses as $status => $meta)
                                @php $percentage = ($requestStatusSummary[$status] / $overviewChartTotal) * 100; @endphp
                                @if ($percentage > 0)
                                    <circle class="segment" style="--i: {{ $loop->index }}" cx="21" cy="21" r="15.9155" pathLength="100" stroke="{{ $meta['color'] }}" stroke-dasharray="{{ $percentage }} {{ 100 - $percentage }}" stroke-dashoffset="{{ -$overviewOffset }}"><title>{{ $meta['label'] }}: {{ $requestStatusSummary[$status] }}</title></circle>
                                    @php $overviewOffset += $percentage; @endphp
                                @endif
                            @endforeach
                            @if ($completedPercentage > 0)
                                <circle class="segment" style="--i: 4" cx="21" cy="21" r="15.9155" pathLength="100" stroke="{{ $completedColor }}" stroke-dasharray="{{ $completedPercentage }} {{ 100 - $completedPercentage }}" stroke-dashoffset="{{ -$overviewOffset }}"><title>Approved / Completed: {{ $requestStatusSummary['completed'] }}</title></circle>
                            @endif
                        </svg>
                        <div class="ro-donut-center">
                            <strong data-count="{{ $overviewChartTotal }}">{{ number_format($overviewChartTotal) }}</strong>
                            <span>Total requests</span>
                        </div>
                    </div>
                    <ul class="ro-legend">
                        @foreach ($overviewStatuses as $status => $meta)
                            <li style="--legend-color: {{ $meta['color'] }}; --i: {{ $loop->index }}">
                                <span class="ro-legend-dot" aria-hidden="true"></span>
                                <span class="ro-legend-label">{{ $meta['label'] }}</span>
                                <span class="ro-legend-value">{{ $requestStatusSummary[$status] }}</span>
                                <span class="ro-legend-percent">{{ round(($requestStatusSummary[$status] / $overviewChartTotal) * 100, 1) }}%</span>
                            </li>
                        @endforeach
                        <li style="--legend-color: {{ $completedColor }}; --i: 4">
                            <span class="ro-legend-dot" aria-hidden="true"></span>
                            <span class="ro-legend-label">Approved / Completed</span>
                            <span class="ro-legend-value">{{ $requestStatusSummary['completed'] }}</span>
                            <span class="ro-legend-percent">{{ round($completedPercentage, 1) }}%</span>
                        </li>
                    </ul>
                </div>
            @else
                <p class="ro-empty">No requests recorded for {{ $overviewYear }} yet.</p>
            @endif
        </section>

        <section class="ro-panel anim" style="--i: 6" aria-labelledby="request-breakdown-title">
            <header class="ro-panel__head">
                <div>
                    <h3 class="ro-panel__title" id="request-breakdown-title">Requests by service</h3>
                    <p class="ro-panel__subtitle">Publication requests are separated by specification</p>
                </div>
            </header>
            <div class="ro-tablewrap">
                <table class="ro-table">
                    <colgroup>
                        <col class="ro-col-service">
                        <col span="6" class="ro-col-num">
                    </colgroup>
                    <thead>
                        <tr>
                            <th scope="col">Service</th>
                            @foreach ($overviewStatuses as $meta)
                                <th scope="col">{{ $meta['label'] }}</th>
                            @endforeach
                            <th scope="col">Completed</th>
                            <th scope="col">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($overviewServices as $key => $service)
                            @php $counts = $requestTypeSummary[$key]; @endphp
                            <tr style="--i: {{ $loop->index }}">
                                <td>
                                    <span class="ro-service">
                                        <span class="material-icons ro-service__icon" style="--service-color: {{ $service['color'] }}" aria-hidden="true">{{ $service['icon'] }}</span>
                                        <span class="ro-service__text">
                                            <span class="ro-service__name">{{ $service['label'] }}</span>
                                            <span class="ro-service__detail">{{ $service['detail'] }}</span>
                                        </span>
                                    </span>
                                </td>
                                @foreach ($overviewStatuses as $status => $meta)
                                    <td data-label="{{ $meta['label'] }}"><span class="ro-num {{ $counts[$status] > 0 ? 'is-set' : 'is-zero' }}">{{ $counts[$status] }}</span></td>
                                @endforeach
                                <td data-label="Completed"><span class="ro-num {{ $counts['completed'] > 0 ? 'is-set' : 'is-zero' }}">{{ $counts['completed'] }}</span></td>
                                <td class="ro-num ro-num--total" data-label="Total">{{ $counts['total'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>All services</td>
                            @foreach ($overviewStatuses as $status => $meta)
                                <td data-label="{{ $meta['label'] }}"><span class="ro-num {{ $overviewColumnTotals[$status] > 0 ? 'is-set' : 'is-zero' }}">{{ $overviewColumnTotals[$status] }}</span></td>
                            @endforeach
                            <td data-label="Completed"><span class="ro-num {{ $overviewColumnTotals['completed'] > 0 ? 'is-set' : 'is-zero' }}">{{ $overviewColumnTotals['completed'] }}</span></td>
                            <td class="ro-num ro-num--total" data-label="Total">{{ $overviewColumnTotals['total'] }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>
    </div>
</div>

<script>
    // Count-up for the numbers. The server-rendered value stays in place if JS or motion is off.
    (function () {
        var root = document.currentScript.previousElementSibling;
        if (!root) return;

        var els = root.querySelectorAll('[data-count]');

        els.forEach(function (el) {
            var target = parseInt(el.dataset.count, 10);
            if (!isNaN(target)) el.dataset.final = target.toLocaleString();
        });

        function settle() {
            els.forEach(function (el) {
                if (el.dataset.final) el.textContent = el.dataset.final;
            });
        }

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || document.hidden) {
            settle();
            return;
        }

        els.forEach(function (el) {
            var target = parseInt(el.dataset.count, 10);
            if (!target || isNaN(target)) return;
            var duration = 900, start = null;
            el.textContent = '0';
            function tick(ts) {
                if (start === null) start = ts;
                var p = Math.min((ts - start) / duration, 1);
                var eased = 1 - Math.pow(1 - p, 4);
                el.textContent = Math.round(target * eased).toLocaleString();
                if (p < 1) requestAnimationFrame(tick);
            }
            requestAnimationFrame(tick);
        });

        // If animation frames are throttled (background tab), make sure the
        // real values still appear.
        window.setTimeout(settle, 1200);
    })();
</script>
