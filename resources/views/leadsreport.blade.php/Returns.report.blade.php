<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Returns Report</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #eef2f7;
            color: #000000;
            font-family: Arial, Helvetica, sans-serif;
        }

        .page {
            padding: 6px;
        }

        .toolbar {
            width: min(1448px, 100%);
            margin: 0 auto 8px;
            display: flex;
            justify-content: flex-end;
        }

        .save-button {
            min-height: 34px;
            border: 1px solid #0b8f54;
            border-radius: 6px;
            padding: 7px 14px;
            background: #0f9f5f;
            color: #ffffff;
            font-weight: 800;
            cursor: pointer;
        }

        .save-button:hover {
            background: #0b8f54;
        }

        .status {
            width: min(1448px, 100%);
            margin: 0 auto 8px;
            padding: 9px 12px;
            border: 1px solid #bce8ce;
            border-radius: 6px;
            background: #e8fff3;
            color: #087143;
            font-weight: 700;
        }

        .error-list {
            width: min(1448px, 100%);
            margin: 0 auto 8px;
            padding: 9px 28px;
            border: 1px solid #fecdd3;
            border-radius: 6px;
            background: #fff1f2;
            color: #be123c;
            font-weight: 700;
        }

        .reports-grid {
            width: min(1448px, 100%);
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .report-card {
            overflow: hidden;
            border: 1px solid #cfd6df;
            border-radius: 10px 10px 4px 4px;
            background: #ffffff;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.10);
        }

        .card-title {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 47px;
            margin: 0;
            background: #1f2b3d;
            color: #ffffff;
            font-size: 16px;
            font-weight: 800;
            line-height: 1.2;
            text-align: center;
        }

        .title-input {
            width: min(280px, 80%);
            border: 1px solid transparent;
            border-radius: 5px;
            padding: 4px 6px;
            background: transparent;
            color: #ffffff;
            font: inherit;
            font-weight: 800;
            text-align: center;
        }

        .title-input:focus {
            border-color: rgba(255, 255, 255, 0.7);
            outline: 2px solid rgba(255, 255, 255, 0.15);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th,
        td {
            border-right: 1px solid #cfd6df;
            border-bottom: 1px solid #cfd6df;
            padding: 0;
            font-size: 12px;
            vertical-align: middle;
        }

        th:last-child,
        td:last-child {
            border-right: 0;
        }

        thead th {
            height: 36px;
            background: #3a4657;
            color: #ffffff;
            font-weight: 800;
            text-align: center;
        }

        tbody td {
            height: 37px;
            background: #ffffff;
        }

        tbody tr.total-row td {
            background: #f4f6f9;
            font-weight: 800;
        }

        .status-cell {
            display: grid;
            grid-template-columns: 30px 1fr;
            align-items: center;
            min-height: 37px;
        }

        .icon-slot {
            display: flex;
            align-items: center;
            justify-content: center;
            color: #000000;
        }

        .icon-slot svg {
            width: 14px;
            height: 14px;
            fill: currentColor;
            stroke: currentColor;
        }

        .text-input,
        .count-input {
            width: 100%;
            min-height: 32px;
            border: 1px solid transparent;
            border-radius: 5px;
            background: #ffffff;
            color: #000000;
            font: inherit;
        }

        .text-input {
            padding: 4px 8px;
            text-align: left;
        }

        .count-input {
            padding: 4px 6px;
            text-align: center;
        }

        .text-input:focus,
        .count-input:focus {
            border-color: #5b6ee1;
            outline: 2px solid rgba(91, 110, 225, 0.16);
        }

        .count-input[type="number"] {
            appearance: textfield;
        }

        .count-input[type="number"]::-webkit-inner-spin-button,
        .count-input[type="number"]::-webkit-outer-spin-button {
            margin: 0;
            appearance: none;
        }

        .total-row .text-input,
        .total-row .count-input {
            background: #f4f6f9;
            font-weight: 800;
        }

        .status-column {
            width: 78%;
        }

        .count-column {
            width: 22%;
        }

        @media (max-width: 900px) {
            .reports-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <form method="POST" action="{{ route('returns.report.update') }}">
            @csrf

            <div class="toolbar">
                <button class="save-button" type="submit">Save Changes</button>
            </div>

            @if (session('status'))
                <div class="status">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <ul class="error-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <div class="reports-grid">
                @foreach ($sections as $sectionIndex => $section)
                    <section class="report-card">
                        <h2 class="card-title">
                            <span aria-hidden="true">&#8634;</span>
                            <input class="title-input" name="sections[{{ $sectionIndex }}][title]" value="{{ $section['title'] }}" aria-label="Report title">
                        </h2>

                        <table>
                            <colgroup>
                                <col class="status-column">
                                <col class="count-column">
                            </colgroup>
                            <thead>
                                <tr>
                                    <th>Status</th>
                                    <th>Count</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($section['rows'] as $rowIndex => $row)
                                    <tr class="{{ !empty($row['is_total']) ? 'total-row' : '' }}">
                                        <td>
                                            <div class="status-cell">
                                                <span class="icon-slot" aria-hidden="true">
                                                    @switch($row['icon'] ?? '')
                                                        @case('diag')
                                                            <svg viewBox="0 0 24 24"><path d="M7 2h2v5a3 3 0 0 0 6 0V2h2v5a5 5 0 0 1-4 4.9V15a3 3 0 0 0 6 0v-2h2v2a5 5 0 0 1-10 0v-3.1A5 5 0 0 1 7 7V2Z"/></svg>
                                                            @break
                                                        @case('bag')
                                                            <svg viewBox="0 0 24 24"><path d="M7 7V6a5 5 0 0 1 10 0v1h3v13H4V7h3Zm2 0h6V6a3 3 0 0 0-6 0v1Z"/></svg>
                                                            @break
                                                        @case('check')
                                                            <svg viewBox="0 0 24 24"><path d="M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18Zm-1 12.4-3.3-3.3 1.4-1.4 1.9 1.9 4-4 1.4 1.4-5.4 5.4Z"/></svg>
                                                            @break
                                                        @case('clock')
                                                            <svg viewBox="0 0 24 24"><path d="M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18Zm1 5v4.2l3 3-1.4 1.4L11 13V8h2Z"/></svg>
                                                            @break
                                                        @case('truck')
                                                            <svg viewBox="0 0 24 24"><path d="M3 5h12v4h3l3 4v5h-2.2a3 3 0 0 1-5.6 0H9.8a3 3 0 0 1-5.6 0H3V5Zm13 6v3h3l-2.2-3H16ZM7 19a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm9 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"/></svg>
                                                            @break
                                                        @case('tech')
                                                            <svg viewBox="0 0 24 24"><path d="M9 11a4 4 0 1 1 6 0 6 6 0 0 1 4 5.7V19H5v-2.3A6 6 0 0 1 9 11Zm-5 8h16v2H4v-2Zm8-9a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z"/></svg>
                                                            @break
                                                        @case('box')
                                                            <svg viewBox="0 0 24 24"><path d="m12 3 9 4-9 4-9-4 9-4Zm-8 6.2 7 3.1V21l-7-3.5V9.2Zm16 0v8.3L13 21v-8.7l7-3.1Z"/></svg>
                                                            @break
                                                        @case('route')
                                                            <svg viewBox="0 0 24 24"><path d="M7 5a3 3 0 1 1 2.8 4H9v2h6a4 4 0 0 1 0 8h-.8a3 3 0 1 1 0-2h.8a2 2 0 0 0 0-4H9a2 2 0 0 1-2-2V9.8A3 3 0 0 1 7 5Zm0 2a1 1 0 1 0 2 0 1 1 0 0 0-2 0Zm10 11a1 1 0 1 0 2 0 1 1 0 0 0-2 0Z"/></svg>
                                                            @break
                                                    @endswitch
                                                </span>
                                                <input type="hidden" name="sections[{{ $sectionIndex }}][rows][{{ $rowIndex }}][icon]" value="{{ $row['icon'] ?? '' }}">
                                                @if (!empty($row['is_total']))
                                                    <input type="hidden" name="sections[{{ $sectionIndex }}][rows][{{ $rowIndex }}][is_total]" value="1">
                                                @endif
                                                <input class="text-input" name="sections[{{ $sectionIndex }}][rows][{{ $rowIndex }}][status]" value="{{ $row['status'] }}" aria-label="Status">
                                            </div>
                                        </td>
                                        <td>
                                            <input class="count-input" type="number" min="0" name="sections[{{ $sectionIndex }}][rows][{{ $rowIndex }}][count]" value="{{ $row['count'] }}" aria-label="Count">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </section>
                @endforeach
            </div>
        </form>
    </main>
</body>
</html>
