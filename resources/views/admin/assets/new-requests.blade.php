{{--
    New requests panel for the dashboard.

    Everything here is computed for the signed-in account through
    NotificationService, so the count and the unread dots are this user's own -
    never a shared flag. That is the whole point: one account reading a request
    must not clear it for anybody else.
--}}
@php
    $__service = app(\App\Services\NotificationService::class);
    $__user = auth()->user();
    $__unreadItems = $__user
        ? $__service->forUser($__user)->where('read', false)->values()
        : collect();
@endphp

@if ($__unreadItems->isNotEmpty())
    <div class="new-requests">
        <style>
            .new-requests { margin-top: 16px; color: #122418; }
            .new-requests .nr-panel { overflow: hidden; border: 1px solid #DCE7D8; border-radius: 16px; background: #FFFDF8; box-shadow: 0 1px 2px rgba(15, 30, 19, .04), 0 12px 28px -24px rgba(15, 30, 19, .3); }
            .new-requests .nr-head { display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 12px 20px; padding: 18px 20px 15px; border-bottom: 1px solid #EDF1E7; }
            .new-requests .nr-kicker { margin: 0 0 5px; color: #A8853A; font-size: 10.5px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
            .new-requests .nr-title { margin: 0; color: #122418; font-family: "Fraunces", Georgia, serif; font-size: 19px; font-weight: 600; letter-spacing: -.01em; line-height: 1.2; }
            .new-requests .nr-subtitle { margin: 4px 0 0; color: #8CA08D; font-size: 12px; }
            .new-requests .nr-head__actions { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; }
            .new-requests .nr-count { display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px; border: 1px solid rgba(168, 87, 74, .35); border-radius: 999px; background: rgba(168, 87, 74, .08); color: #A8574A; font-size: 10.5px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; white-space: nowrap; }
            .new-requests .nr-count::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: #A8574A; }
            .new-requests .nr-viewall { display: inline-flex; align-items: center; gap: 3px; height: 32px; padding: 0 13px; border: 1px solid #DCE7D8; border-radius: 999px; background: #FFFDF8; color: #1F3D2B; font-size: 12px; font-weight: 600; text-decoration: none; transition: border-color .2s ease, background .2s ease, color .2s ease; }
            .new-requests .nr-viewall:hover { border-color: #B9CDB8; background: #F7F4EA; color: #122418; text-decoration: none; }
            .new-requests .nr-viewall .material-icons { font-size: 15px; transition: transform .2s ease; }
            .new-requests .nr-viewall:hover .material-icons { transform: translateX(2px); }

            /* !important on layout props: guards against theme rules that style generic lists */
            .new-requests ul.nr-list { position: static !important; display: block !important; float: none !important; width: auto; margin: 0 !important; padding: 0 !important; list-style: none !important; }
            .new-requests ul.nr-list > li { position: static !important; display: block !important; width: auto; margin: 0 !important; padding: 0 !important; }
            .new-requests .nr-item { display: grid; grid-template-columns: auto minmax(0, 1fr) auto auto; align-items: center; column-gap: 14px; padding: 13px 20px; border-bottom: 1px solid #EDF1E7; color: inherit; text-decoration: none; transition: background .2s ease; }
            .new-requests .nr-item:hover { background: #FAF8F0; color: inherit; text-decoration: none; }
            .new-requests ul.nr-list > li:last-child .nr-item { border-bottom: 0; }

            .new-requests .nr-item__icon { display: grid; width: 38px; height: 38px; place-items: center; border-radius: 11px; background: #F1F5EC; color: #4F7D5C; font-size: 19px; transition: transform .3s cubic-bezier(.22, 1, .36, 1); }
            .new-requests .nr-item:hover .nr-item__icon { transform: scale(1.05); }
            .new-requests .nr-item__body { min-width: 0; }
            .new-requests .nr-item__top { display: flex; align-items: center; flex-wrap: wrap; gap: 6px 8px; }
            .new-requests .nr-item__label { color: #122418; font-size: 13px; font-weight: 700; }
            .new-requests .nr-item__ref { padding: 2px 7px; border: 1px solid #DCE7D8; border-radius: 5px; background: #FFFDF8; color: #6B8F71; font-family: SFMono-Regular, Menlo, Consolas, monospace; font-size: 10.5px; letter-spacing: .02em; }
            .new-requests .nr-item__new { padding: 2px 7px; border-radius: 999px; background: rgba(168, 87, 74, .1); color: #A8574A; font-size: 9.5px; font-weight: 700; letter-spacing: .09em; text-transform: uppercase; }
            .new-requests .nr-item__meta { display: flex; align-items: center; flex-wrap: wrap; gap: 5px; margin-top: 3px; color: #6B8F71; font-size: 12px; }
            .new-requests .nr-item__name { color: #3F5645; font-weight: 600; }
            .new-requests .nr-item__sep { color: #B9CDB8; }
            .new-requests .nr-item__status { color: #8CA08D; }
            .new-requests .nr-item__time { color: #8CA08D; font-size: 11.5px; font-variant-numeric: tabular-nums; white-space: nowrap; }
            .new-requests .nr-item__arrow { color: #C3D2C4; font-size: 18px; transition: transform .2s ease, color .2s ease; }
            .new-requests .nr-item:hover .nr-item__arrow { color: #6B8F71; transform: translateX(2px); }

            @media (max-width: 575.98px) {
                .new-requests .nr-head__actions { width: 100%; justify-content: space-between; }
                .new-requests .nr-item { grid-template-columns: auto minmax(0, 1fr) auto; row-gap: 4px; padding: 13px 16px; }
                .new-requests .nr-item__time { grid-column: 2; grid-row: 2; margin-top: 0; }
                .new-requests .nr-item__arrow { grid-column: 3; grid-row: 1 / span 2; }
                .new-requests .nr-item__status { display: none; }
            }
        </style>

        <section class="nr-panel" aria-labelledby="new-requests-title">
            <header class="nr-head">
                <div>
                    <p class="nr-kicker">Your queue</p>
                    <h2 class="nr-title" id="new-requests-title">New requests</h2>
                    <p class="nr-subtitle">Unread items for your account only.</p>
                </div>
                <div class="nr-head__actions">
                    <span class="nr-count">{{ $__unreadItems->count() }} unread</span>
                    <a href="{{ route('notifications.index') }}" class="nr-viewall">
                        View all
                        <i class="material-icons" aria-hidden="true">arrow_forward</i>
                    </a>
                </div>
            </header>

            <ul class="nr-list">
                @foreach ($__unreadItems as $item)
                    <li>
                        <a href="{{ $item->openUrl }}" class="nr-item">
                            <span class="material-icons nr-item__icon" aria-hidden="true">{{ $item->icon() }}</span>

                            <span class="nr-item__body">
                                <span class="nr-item__top">
                                    <span class="nr-item__label">{{ $item->label() }}</span>
                                    <span class="nr-item__ref">{{ $item->requestId }}</span>
                                    @if (! $item->read)
                                        <span class="nr-item__new">New</span>
                                    @endif
                                </span>
                                <span class="nr-item__meta">
                                    <span class="nr-item__name">{{ $item->fullname }}</span>
                                    @if ($item->department)
                                        <span class="nr-item__sep" aria-hidden="true">·</span>
                                        <span>{{ $item->department }}</span>
                                    @endif
                                    @if ($item->statusLabel())
                                        <span class="nr-item__sep" aria-hidden="true">·</span>
                                        <span class="nr-item__status">{{ $item->statusLabel() }}</span>
                                    @endif
                                </span>
                            </span>

                            <span class="nr-item__time">{{ $item->timeAgo() }}</span>
                            <i class="material-icons nr-item__arrow" aria-hidden="true">chevron_right</i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
@endif
