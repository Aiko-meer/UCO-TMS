<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1">
    <title>Request Audit Report · UCO-TMS</title>

    <style>
        :root {
            --forest-950: #0B1F16;
            --forest-800: #1F3D2B;
            --forest-700: #2B5238;
            --forest-500: #4F7D5C;
            --forest-300: #8FAE92;
            --forest-100: #DCE7D8;
            --forest-50: #F1F5EC;
            --cream-100: #F7F4EA;
            --cream-300: #E4DCC8;
            --cream-50: #FBF9F2;
            --gold-600: #A9853A;
            --danger: #A8574A;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
        }

        body {
            padding: 18px 20px 44px;
            background: var(--cream-100);
            color: var(--forest-950);
            font-family: "Segoe UI", "Lato", Arial, sans-serif;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
            max-width: 1180px;
            margin: 0 auto 14px;
        }

        .toolbar .spacer {
            flex: 1;
        }

        .toolbar button,
        .toolbar a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 16px;
            border-radius: 9px;
            border: 1px solid var(--forest-300);
            background: #fff;
            color: var(--forest-700);
            font: inherit;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .toolbar button {
            border-color: var(--forest-800);
            background: var(--forest-800);
            color: #fff;
        }

        .toolbar button:hover,
        .toolbar a:hover {
            filter: brightness(.96);
        }

        .sheet {
            max-width: 1180px;
            margin: 0 auto;
            padding: 30px 34px 26px;
            background: #fff;
            box-shadow: 0 12px 44px rgba(11, 31, 22, .12);
        }

        .report-head {
            display: flex;
            align-items: center;
            gap: 20px;
            padding-bottom: 14px;
            border-bottom: 2px solid var(--forest-700);
        }

        .report-head .seal {
            width: 66px;
            height: 66px;
            object-fit: contain;
            flex: 0 0 auto;
        }

        .head-text {
            flex: 1;
            text-align: center;
        }

        .head-text .republic {
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: var(--forest-500);
        }

        .head-text h1 {
            margin: 3px 0 1px;
            font-size: 21px;
            font-weight: 700;
            letter-spacing: .03em;
        }

        .head-text h2 {
            margin: 0 0 7px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--forest-700);
        }

        .head-text .doc-title {
            display: inline-block;
            padding: 4px 14px;
            border-radius: 999px;
            background: var(--forest-50);
            color: var(--gold-600);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .meta {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px 22px;
            margin: 16px 0 18px;
            font-size: 11.5px;
        }

        .meta .k {
            display: block;
            margin-bottom: 1px;
            color: var(--forest-500);
            font-size: 8.5px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .meta .v {
            font-weight: 600;
            color: var(--forest-950);
        }

        table.report {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5px;
        }

        table.report thead th {
            padding: 7px 6px;
            background: var(--forest-700);
            color: #fff;
            font-size: 8px;
            font-weight: 700;
            letter-spacing: .07em;
            text-align: left;
            text-transform: uppercase;
            vertical-align: bottom;
        }

        table.report tbody td {
            padding: 6px;
            border-bottom: 1px solid var(--cream-300);
            color: var(--forest-950);
            vertical-align: top;
        }

        table.report tbody tr:nth-child(even) td {
            background: #FBFAF4;
        }

        table.report tbody td.num {
            color: var(--forest-500);
            text-align: right;
        }

        table.report .ref {
            font-weight: 700;
            white-space: nowrap;
        }

        table.report .muted {
            color: var(--forest-500);
        }

        .status {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 5px;
            font-size: 8px;
            font-weight: 700;
            letter-spacing: .05em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .status--pending { background: #F6EBCF; color: #8A6A24; }
        .status--in_progress { background: var(--forest-50); color: var(--forest-700); }
        .status--for_approval { background: #F2E7CB; color: var(--gold-600); }
        .status--completed { background: var(--forest-100); color: var(--forest-700); }
        .status--rejected { background: #F4DED9; color: var(--danger); }
        .status--unknown { background: var(--cream-300); color: var(--forest-700); }

        .empty {
            padding: 34px 10px;
            color: var(--forest-500);
            font-size: 11px;
            font-style: italic;
            text-align: center;
        }

        .summary {
            display: flex;
            flex-wrap: wrap;
            gap: 6px 18px;
            margin-top: 14px;
            padding-top: 10px;
            border-top: 1px solid var(--cream-300);
            font-size: 9.5px;
            color: var(--forest-700);
        }

        .summary strong {
            color: var(--forest-950);
        }

        .signatures {
            display: flex;
            justify-content: space-between;
            gap: 60px;
            margin-top: 54px;
            font-size: 10.5px;
        }

        .sig {
            flex: 1;
            max-width: 300px;
            text-align: center;
        }

        .sig .line {
            margin: 40px 0 4px;
            padding-top: 5px;
            border-top: 1px solid var(--forest-950);
        }

        .sig .role {
            color: var(--forest-500);
            font-size: 9.5px;
        }

        .report-foot {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-top: 28px;
            padding-top: 8px;
            border-top: 1px solid var(--cream-300);
            color: var(--forest-500);
            font-size: 8.5px;
        }

        @page {
            size: A4 landscape;
            margin: 9mm;
        }

        @media print {
            body {
                padding: 0;
                background: #fff;
            }

            .toolbar {
                display: none !important;
            }

            .sheet {
                max-width: none;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }

            table.report thead {
                display: table-header-group;
            }

            table.report tbody tr {
                page-break-inside: avoid;
            }

            .signatures {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>

    <div class="toolbar">
        <button type="button"
            onclick="window.print()">
            <svg width="15"
                height="15"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M6 9V2h12v7" />
                <rect x="6"
                    y="14"
                    width="12"
                    height="8"
                    rx="2"
                    fill="none" />
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
            </svg>
            Print / Save as PDF
        </button>
        <a href="{{ route('reports.index', request()->except('auto')) }}">Back to reports</a>
        <span class="spacer"></span>
        <span style="font-size: 11px; color: #6B8F71;">Tip: choose “Save as PDF” in the print dialog to keep a digital copy.</span>
    </div>

    <div class="sheet">

        <header class="report-head">
            <img class="seal"
                src="{{ asset('assets/images/uco-logo.png') }}"
                alt="University Communication Office seal">
            <div class="head-text">
                <div class="republic">Republic of the Philippines</div>
                <h1>UNIVERSIDAD DE ZAMBOANGA</h1>
                <h2>University Communication Office</h2>
                <div class="doc-title">Request Audit Report</div>
            </div>
            <img class="seal"
                src="{{ asset('assets/images/uz-logo.png') }}"
                alt="Universidad de Zamboanga seal">
        </header>

        <section class="meta">
            <div>
                <span class="k">Type of form</span>
                <span class="v">{{ $formLabel }}</span>
            </div>
            <div>
                <span class="k">Status</span>
                <span class="v">{{ $statusLabel }}</span>
            </div>
            <div>
                <span class="k">Period</span>
                <span class="v">{{ $periodLabel }}</span>
            </div>
            <div>
                <span class="k">Total records</span>
                <span class="v">{{ number_format($total) }}</span>
            </div>
            <div>
                <span class="k">Generated</span>
                <span class="v">{{ now()->format('M d, Y h:i A') }}</span>
            </div>
            <div>
                <span class="k">Generated by</span>
                <span class="v">{{ auth()->user()->fullname ?: 'System' }}</span>
            </div>
        </section>

        <table class="report">
            <colgroup>
                <col style="width: 4%;">
                <col style="width: 10%;">
                <col style="width: 8%;">
                <col style="width: 14%;">
                <col style="width: 12%;">
                <col style="width: 20%;">
                <col style="width: 9%;">
                <col style="width: 9%;">
                <col style="width: 8%;">
                <col style="width: 8%;">
            </colgroup>
            <thead>
                <tr>
                    <th>No.</th>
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
                    <td class="num">{{ $index + 1 }}</td>
                    <td>{{ $row['form'] }}</td>
                    <td class="ref">{{ $row['reference'] ?: '—' }}</td>
                    <td>
                        {{ $row['requestor'] ?: '—' }}
                        @if ($row['email'])
                        <div class="muted">{{ $row['email'] }}</div>
                        @endif
                    </td>
                    <td>{{ $row['unit'] ?: '—' }}</td>
                    <td>{{ $row['details'] ?: '—' }}</td>
                    <td>{{ $row['requested_at']?->format('M d, Y') ?? '—' }}</td>
                    <td>{{ $row['needed_on'] ?: '—' }}</td>
                    <td><span class="status status--{{ $row['status_key'] }}">{{ $row['status'] }}</span></td>
                    <td>{{ $row['handled_by'] ?: '—' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="10"
                        class="empty">No requests match the selected filters.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="summary">
            <span><strong>Total:</strong> {{ number_format($total) }}</span>
            @foreach ($statuses as $statusKey => $meta)
            <span><strong>{{ $meta['label'] }}:</strong> {{ number_format($statusTotals[$statusKey] ?? 0) }}</span>
            @endforeach
            <span><strong>Forms:</strong>
                @foreach ($forms as $key => $meta)
                {{ $meta['label'] }} ({{ number_format($formTotals[$key] ?? 0) }}){{ $loop->last ? '' : ' · ' }}
                @endforeach
            </span>
        </div>

        <div class="signatures">
            <div class="sig">
                <div class="line">{{ auth()->user()->fullname ?: '________________' }}</div>
                <div class="role">Prepared by · UCO-TMS Administrator</div>
            </div>
            <div class="sig">
                <div class="line">&nbsp;</div>
                <div class="role">Noted / Approved by</div>
            </div>
        </div>

        <footer class="report-foot">
            <span>UCO-TMS · Universidad de Zamboanga · University Communication Office</span>
            <span>Confidential — for internal audit use only.</span>
        </footer>

    </div>

    @if (request()->boolean('auto'))
    <script>
        window.addEventListener('load', function() {
            setTimeout(function() {
                window.print();
            }, 400);
        });
    </script>
    @endif

</body>

</html>
