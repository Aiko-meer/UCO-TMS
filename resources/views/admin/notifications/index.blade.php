@include ('admin.assets.headers')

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

            <!-- <div class="sk-bounce">
    <div class="sk-bounce-dot"></div>
    <div class="sk-bounce-dot"></div>
  </div> -->

            <!-- More spinner examples at https://github.com/tobiasahlin/SpinKit/blob/master/examples.html -->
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
                                <h2 class="mb-0">New Requests</h2>
                                <ol class="breadcrumb p-0 m-0">
                                    <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Home</a></li>
                                    <li class="breadcrumb-item active">Notifications</li>
                                </ol>
                            </div>
                        </div>

                        <div class="ml-auto d-flex align-items-center">
                            @if ($unread > 0)
                                <span class="badge badge-accent mr-2">{{ $unread }} unread</span>
                                <button type="button" id="whatsnew-mark-all" class="btn btn-outline-secondary btn-sm">
                                    Mark all as read
                                </button>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="container-fluid page__container">
                    <div class="page-section">

                        <style>
                            /* Compact category dropdown. Self-contained so the theme's
                               generic .btn / anchor / summary rules never touch it. */
                            .notif-filterbar { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 16px; }

                            .notif-filter { position: relative; }
                            .notif-filter > summary { display: inline-flex; align-items: center; gap: 8px; height: 38px; padding: 0 12px 0 14px; border: 1px solid #DCE7D8; border-radius: 999px; background: #FFFDF8; color: #122418; font-size: 12.5px; font-weight: 600; line-height: 1; cursor: pointer; user-select: none; list-style: none; box-shadow: 0 1px 2px rgba(15, 30, 19, .04); transition: background .18s ease, border-color .18s ease, box-shadow .18s ease; }
                            .notif-filter > summary::-webkit-details-marker { display: none; }
                            .notif-filter > summary:hover { border-color: #B9CDB8; background: #F7F4EA; }
                            .notif-filter > summary:focus-visible { outline: 2px solid #4F7D5C; outline-offset: 2px; }
                            .notif-filter[open] > summary { border-color: #B9CDB8; background: #F7F4EA; box-shadow: 0 0 0 3px rgba(107, 143, 113, .16); }
                            .notif-filter__caption { color: #8CA08D; font-size: 9.5px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; }
                            .notif-filter__icon { font-size: 16px; color: #6B8F71; }
                            .notif-filter__value { max-width: 22ch; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
                            .notif-filter__count { display: inline-flex; align-items: center; justify-content: center; min-width: 20px; height: 18px; padding: 0 6px; border-radius: 999px; background: #F1F5EC; color: #6B8F71; font-size: 10.5px; font-weight: 700; font-variant-numeric: tabular-nums; }
                            .notif-filter__chevron { font-size: 18px; color: #8CA08D; transition: transform .2s ease; }
                            .notif-filter[open] .notif-filter__chevron { transform: rotate(180deg); }

                            .notif-filter__panel { position: absolute; top: calc(100% + 6px); left: 0; z-index: 1050; width: 290px; max-width: calc(100vw - 48px); max-height: min(420px, 70vh); overflow-y: auto; padding: 6px; border: 1px solid #DCE7D8; border-radius: 14px; background: #FFFDF8; box-shadow: 0 18px 40px -18px rgba(15, 30, 19, .4), 0 2px 6px rgba(15, 30, 19, .06); animation: nf-drop .18s cubic-bezier(.22, 1, .36, 1); }
                            @keyframes nf-drop { from { opacity: 0; transform: translateY(-4px); } }

                            .notif-filter__item { display: grid; grid-template-columns: auto minmax(0, 1fr) auto auto; align-items: center; column-gap: 10px; padding: 8px 10px; border-radius: 9px; color: #3F5645; font-size: 12.5px; font-weight: 600; text-decoration: none; transition: background .15s ease, color .15s ease; }
                            .notif-filter__item:hover { background: #F7F4EA; color: #122418; text-decoration: none; }
                            .notif-filter__item:focus-visible { outline: 2px solid #4F7D5C; outline-offset: -2px; }
                            .notif-filter__item .material-icons { font-size: 16px; color: #8CA08D; }
                            .notif-filter__num { min-width: 20px; padding: 0 6px; height: 18px; display: inline-flex; align-items: center; justify-content: center; border-radius: 999px; background: #F1F5EC; color: #6B8F71; font-size: 10.5px; font-weight: 700; font-variant-numeric: tabular-nums; }
                            .notif-filter__check { visibility: hidden; color: #4F7D5C; }
                            .notif-filter__item.is-active { background: #F1F5EC; color: #122418; }
                            .notif-filter__item.is-active .notif-filter__check { visibility: visible; }
                            .notif-filter__item.is-empty { color: #9AAE9D; }
                            .notif-filter__item.is-empty .notif-filter__num { background: #F6F8F2; color: #A9BBA9; }

                            @media (max-width: 575.98px) {
                                .notif-filter { width: 100%; }
                                .notif-filter > summary { width: 100%; justify-content: space-between; }
                                .notif-filter__value { flex: 1 1 auto; text-align: left; }
                                .notif-filter__panel { width: 100%; }
                            }
                        </style>

                        @php
                            $activeFilter = $activeType !== null ? $types->firstWhere('key', $activeType) : null;
                        @endphp

                        <div class="notif-filterbar">
                            <details class="notif-filter" id="notifFilterMenu">
                                <summary>
                                    <span class="notif-filter__caption">Filter</span>
                                    <span class="material-icons notif-filter__icon" aria-hidden="true">{{ $activeFilter['icon'] ?? 'apps' }}</span>
                                    <span class="notif-filter__value">{{ $activeFilter ? $activeFilter['short'] : 'All requests' }}</span>
                                    <span class="notif-filter__count">{{ $activeFilter ? $activeFilter['count'] : $allCount }}</span>
                                    <span class="material-icons notif-filter__chevron" aria-hidden="true">expand_more</span>
                                </summary>

                                <nav class="notif-filter__panel" aria-label="Filter notifications by category">
                                    <a href="{{ route('notifications.index') }}"
                                       class="notif-filter__item {{ $activeType === null ? 'is-active' : '' }}"
                                       @if ($activeType === null) aria-current="page" @endif>
                                        <span class="material-icons" aria-hidden="true">apps</span>
                                        <span>All requests</span>
                                        <span class="notif-filter__num">{{ $allCount }}</span>
                                        <span class="material-icons notif-filter__check" aria-hidden="true">check</span>
                                    </a>
                                    @foreach ($types as $type)
                                        <a href="{{ route('notifications.index', ['type' => $type['key']]) }}"
                                           class="notif-filter__item {{ $activeType === $type['key'] ? 'is-active' : '' }} {{ $type['count'] === 0 && $activeType !== $type['key'] ? 'is-empty' : '' }}"
                                           @if ($activeType === $type['key']) aria-current="page" @endif>
                                            <span class="material-icons" aria-hidden="true">{{ $type['icon'] }}</span>
                                            <span>{{ $type['short'] }}</span>
                                            <span class="notif-filter__num">{{ $type['count'] }}</span>
                                            <span class="material-icons notif-filter__check" aria-hidden="true">check</span>
                                        </a>
                                    @endforeach
                                </nav>
                            </details>
                        </div>

                        <script>
                            // Dropdown closes on outside click or Escape; each option is a plain link.
                            (function () {
                                var menu = document.getElementById('notifFilterMenu');
                                if (!menu) return;
                                document.addEventListener('click', function (event) {
                                    if (menu.open && !menu.contains(event.target)) menu.open = false;
                                });
                                document.addEventListener('keydown', function (event) {
                                    if (event.key === 'Escape') menu.open = false;
                                });
                            })();
                        </script>

                        <div class="card">
                            <div class="card-header">
                                <strong>{{ $total }} request{{ $total === 1 ? '' : 's' }}</strong>
                            </div>

                            <div class="list-group list-group-flush">
                                @forelse ($items as $item)
                                    <a href="{{ $item->openUrl }}"
                                       data-notif-key="{{ $item->key }}"
                                       class="list-group-item list-group-item-action d-flex align-items-center {{ $item->read ? '' : 'unread' }}">
                                        <span class="avatar avatar-sm mr-3">
                                            <span class="avatar-title rounded-circle bg-light">
                                                <i class="material-icons text-{{ $item->type === 'softcopy' ? 'warning' : ($item->type === 'trademark' ? 'success' : 'accent') }}">{{ $item->icon() }}</i>
                                            </span>
                                        </span>

                                        <span class="flex d-flex flex-column">
                                            <span class="font-weight-bold">{{ $item->fullname }}</span>
                                            <small class="text-muted">
                                                {{ $item->label() }}
                                                @if ($item->department) &middot; {{ $item->department }} @endif
                                                @if ($item->requestId) &middot; #{{ $item->requestId }} @endif
                                            </small>
                                        </span>

                                        <span class="ml-auto d-flex align-items-center">
                                            @if ($item->statusLabel())
                                                <span class="badge badge-soft-secondary mr-3">{{ $item->statusLabel() }}</span>
                                            @endif
                                            <small class="text-black-50 mr-2">{{ $item->timeAgo() }}</small>
                                            @unless ($item->read)
                                                <span class="unread-indicator bg-accent" title="Unread"></span>
                                            @endunless
                                        </span>
                                    </a>
                                @empty
                                    <div class="list-group-item text-center text-muted py-48pt">
                                        <i class="material-icons font-size-32pt d-block mb-2">notifications_off</i>
                                        <p class="mb-0">Nothing new right now.</p>
                                    </div>
                                @endforelse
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