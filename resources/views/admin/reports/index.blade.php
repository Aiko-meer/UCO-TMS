@include ('admin.assets.headers')

@php
    $currentYear = (int) now()->year;
    $query = request()->query();
    $statusCards = [
        'pending'      => ['material-icons', 'schedule', 'bg-warning', 'text-dark'],
        'in_progress'  => ['material-icons', 'autorenew', 'bg-info', 'text-white'],
        'for_approval' => ['material-icons', 'verified_user', 'bg-accent', 'text-dark'],
        'completed'    => ['material-icons', 'check_circle', 'bg-success', 'text-white'],
        'rejected'     => ['material-icons', 'block', 'bg-danger', 'text-white'],
    ];
@endphp

<body class="layout-app layout-sticky-subnav ">

    <div class="preloader">
        <div class="sk-chase">
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
        </div>
    </div>

    <div class="mdk-drawer-layout js-mdk-drawer-layout"
        data-push
        data-responsive-width="992px">
        <div class="mdk-drawer-layout__content page-content">

            <!-- Header -->
            @include ('admin.assets.headnavbar')
            <!-- // END Header -->

            <div class="border-bottom-2 py-32pt position-relative z-1">
                <div class="container-fluid page__container d-flex flex-column flex-md-row align-items-center text-center text-sm-left">
                    <div class="flex d-flex flex-column flex-sm-row align-items-center mb-24pt mb-md-0">

                        <div class="mb-24pt mb-sm-0 mr-sm-24pt">
                            <h2 class="mb-0">Audit Reports</h2>

                            <ol class="breadcrumb p-0 m-0">
                                <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Home</a></li>
                                <li class="breadcrumb-item">Reports</li>
                                <li class="breadcrumb-item active">Request Audit</li>
                            </ol>
                        </div>
                    </div>

                    <div class="row" role="tablist">
                        <div class="col-auto border-left">
                            <a href="{{ route('reports.print', array_merge($query, ['auto' => 1])) }}"
                                target="_blank"
                                class="btn btn-outline-primary d-inline-flex align-items-center">
                                <i class="material-icons mr-2">print</i> Print
                            </a>
                        </div>
                        <div class="col-auto border-left">
                            <a href="{{ route('reports.export', $query) }}"
                                class="btn btn-accent d-inline-flex align-items-center">
                                <i class="material-icons mr-2">file_download</i> Export Excel
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            <div class="container-fluid page__container">
                <div class="page-section">

                    <div class="page-separator">
                        <div class="page-separator__text">Filters</div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <form method="GET"
                                action="{{ route('reports.index') }}">
                                <div class="row align-items-end">

                                    <div class="col-lg-3 col-md-6 mb-16pt mb-lg-0">
                                        <div class="form-group mb-0">
                                            <label for="report-form">Type of form</label>
                                            <select name="form"
                                                id="report-form"
                                                class="form-control custom-select">
                                                <option value="all" @selected($filters['form'] === 'all')>All forms</option>
                                                @foreach ($forms as $key => $meta)
                                                <option value="{{ $key }}" @selected($filters['form'] === $key)>{{ $meta['label'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-6 mb-16pt mb-lg-0">
                                        <div class="form-group mb-0">
                                            <label for="report-status">Status</label>
                                            <select name="status"
                                                id="report-status"
                                                class="form-control custom-select">
                                                <option value="">All statuses</option>
                                                @foreach ($statuses as $key => $meta)
                                                <option value="{{ $key }}" @selected($filters['status'] === $key)>{{ $meta['label'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-4 mb-16pt mb-lg-0">
                                        <div class="form-group mb-0">
                                            <label for="report-month">Month</label>
                                            <select name="month"
                                                id="report-month"
                                                class="form-control custom-select">
                                                <option value="">All months</option>
                                                @foreach (range(1, 12) as $month)
                                                <option value="{{ $month }}" @selected($filters['month'] === $month)>
                                                    {{ \Carbon\Carbon::create(2000, $month, 1)->format('F') }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-4 mb-16pt mb-lg-0">
                                        <div class="form-group mb-0">
                                            <label for="report-year">Year</label>
                                            <select name="year"
                                                id="report-year"
                                                class="form-control custom-select">
                                                <option value="">All years</option>
                                                @foreach ($yearOptions as $year)
                                                <option value="{{ $year }}" @selected($filters['year'] === $year)>{{ $year }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-4 d-flex">
                                        <button type="submit"
                                            class="btn btn-primary mr-8pt">
                                            Apply filters
                                        </button>
                                        <a href="{{ route('reports.index') }}"
                                            class="btn btn-light">Reset</a>
                                    </div>

                                </div>

                                <small class="text-50 d-block mt-16pt">
                                    Month and year are matched against the date each request was received.
                                    Leave them on “All” to include every record.
                                </small>
                            </form>
                        </div>
                    </div>

                    <div class="page-separator mt-32pt">
                        <div class="page-separator__text">Summary</div>
                    </div>

                    <div class="row card-group-row mb-8pt">
                        <div class="col-6 col-md-4 col-xl-2 card-group-row__col">
                            <div class="card card-group-row__card h-100">
                                <div class="card-body d-flex align-items-center">
                                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center mr-12pt bg-primary"
                                        style="width: 38px; height: 38px;">
                                        <i class="material-icons text-white" style="font-size: 20px;">description</i>
                                    </span>
                                    <div>
                                        <span class="h3 mb-0 d-block">{{ number_format($total) }}</span>
                                        <small class="text-50">Total records</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @foreach ($statusCards as $statusKey => [$iconClass, $icon, $colorClass, $iconColor])
                        <div class="col-6 col-md-4 col-xl-2 card-group-row__col">
                            <div class="card card-group-row__card h-100">
                                <div class="card-body d-flex align-items-center">
                                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center mr-12pt {{ $colorClass }}"
                                        style="width: 38px; height: 38px;">
                                        <i class="{{ $iconClass }} {{ $iconColor }}" style="font-size: 20px;">{{ $icon }}</i>
                                    </span>
                                    <div>
                                        <span class="h3 mb-0 d-block">{{ number_format($statusTotals[$statusKey] ?? 0) }}</span>
                                        <small class="text-50">{{ $statuses[$statusKey]['label'] }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="d-flex flex-wrap align-items-center mb-16pt">
                        <span class="text-50 small mr-8pt">By form:</span>
                        @foreach ($forms as $key => $meta)
                        <span class="badge badge-soft mr-8pt mb-4pt">{{ $meta['label'] }} · {{ number_format($formTotals[$key] ?? 0) }}</span>
                        @endforeach
                    </div>

                    <div class="page-separator">
                        <div class="page-separator__text">Report</div>
                    </div>

                    <div class="card">
                        <div class="card-header d-flex flex-wrap align-items-center">
                            <div class="flex">
                                <strong>Request audit records</strong>
                                <div class="text-50 small mt-4pt">
                                    {{ $formLabel }} · {{ $periodLabel }}
                                    @if ($filters['status'])
                                    · {{ $statuses[$filters['status']]['label'] }}
                                    @endif
                                </div>
                            </div>
                            <span class="badge badge-soft">{{ number_format($total) }} found</span>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-borderless thead-border-less mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 42px;">#</th>
                                        <th>Form</th>
                                        <th>Reference</th>
                                        <th>Requestor</th>
                                        <th>Department / Program</th>
                                        <th>Details</th>
                                        <th>Date requested</th>
                                        <th>Date needed</th>
                                        <th>Status</th>
                                        <th>Handled by</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($rows as $index => $row)
                                    <tr>
                                        <td class="text-50">{{ ($rows->firstItem() ?? 1) + $index }}</td>
                                        <td><span class="badge badge-soft">{{ $row['form'] }}</span></td>
                                        <td><strong>{{ $row['reference'] ?: '—' }}</strong></td>
                                        <td>
                                            <div>{{ $row['requestor'] ?: '—' }}</div>
                                            <small class="text-50">{{ $row['email'] }}</small>
                                        </td>
                                        <td>{{ $row['unit'] ?: '—' }}</td>
                                        <td style="max-width: 280px;">{{ \Illuminate\Support\Str::limit($row['details'] ?: '—', 80) }}</td>
                                        <td>{{ $row['requested_at']?->format('M d, Y') ?? '—' }}</td>
                                        <td>{{ $row['needed_on'] ?: '—' }}</td>
                                        <td><span class="badge badge-{{ $row['status_badge'] }}">{{ $row['status'] }}</span></td>
                                        <td>{{ $row['handled_by'] ?: '—' }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="10" class="text-center py-32pt text-50">
                                            No requests match these filters.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="card-footer d-flex flex-wrap align-items-center">
                            <small class="text-50 mr-auto">
                                @if ($rows->total() > 0)
                                Showing {{ $rows->firstItem() }}–{{ $rows->lastItem() }} of {{ number_format($rows->total()) }}
                                @else
                                No records to show
                                @endif
                            </small>

                            @if ($rows->hasPages())
                            <nav aria-label="Report pages">
                                <ul class="pagination pagination-xsm m-0">
                                    <li class="page-item {{ $rows->onFirstPage() ? 'disabled' : '' }}">
                                        <a class="page-link" href="{{ $rows->previousPageUrl() ?: '#' }}">Prev</a>
                                    </li>

                                    @foreach ($rows->getUrlRange(max(1, $rows->currentPage() - 2), min($rows->lastPage(), $rows->currentPage() + 2)) as $page => $url)
                                    <li class="page-item {{ $page === $rows->currentPage() ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                    </li>
                                    @endforeach

                                    <li class="page-item {{ $rows->hasMorePages() ? '' : 'disabled' }}">
                                        <a class="page-link" href="{{ $rows->nextPageUrl() ?: '#' }}">Next</a>
                                    </li>
                                </ul>
                            </nav>
                            @endif
                        </div>
                    </div>

                </div>
            </div>

        </div>
        <!-- // END drawer-layout__content -->

        <!-- drawer -->
        @include ('admin.assets.sidebar')
        <!-- // END drawer -->
    </div>
    <!-- // END drawer-layout -->

    <!-- App Settings FAB -->
    @include ('admin.assets.footer')
</body>

</html>
