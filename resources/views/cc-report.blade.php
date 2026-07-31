<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $reportTitle }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #eef3f8;
            color: #101827;
            font-family: Arial, Helvetica, sans-serif;
        }

        .page {
            width: 100%;
            padding: 0 0 18px;
        }

        .report-box {
            width: 100%;
            margin: 0 auto;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid #d6dce5;
            border-radius: 0 0 12px 12px;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.08);
        }

        .report-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            min-height: 70px;
            padding: 12px 18px;
            background: #ffffff;
            border-bottom: 1px solid #d6dce5;
        }

        .title-icon {
            width: 34px;
            height: 34px;
            color: #63db77;
            flex: 0 0 34px;
        }

        .report-title {
            width: min(430px, 100%);
            border: 1px solid transparent;
            border-radius: 6px;
            padding: 5px 8px;
            background: transparent;
            color: #111827;
            font: inherit;
            font-size: 30px;
            font-weight: 800;
            line-height: 1.2;
            text-align: center;
        }

        .report-title:focus,
        .header-input:focus,
        .status-select:focus,
        .description-input:focus,
        .count-input:focus {
            border-color: #2f6fe4;
            outline: 3px solid rgba(47, 111, 228, 0.16);
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 0;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th,
        td {
            border-right: 1px solid #d0d5dd;
            border-bottom: 1px solid #d0d5dd;
            padding: 0;
            vertical-align: middle;
        }

        th:last-child,
        td:last-child {
            border-right: 0;
        }

        thead th {
            height: 70px;
            background: #1f2b3d;
            color: #ffffff;
            font-size: 15px;
            font-weight: 800;
            text-align: center;
        }

        tbody td {
            height: 67px;
            background: #fbfbfc;
        }

        .description-column {
            width: 200px;
        }

        .agent-column {
            width: auto;
        }

        .header-input {
            width: 100%;
            min-height: 34px;
            border: 1px solid transparent;
            border-radius: 5px;
            padding: 5px 6px;
            background: transparent;
            color: #ffffff;
            font: inherit;
            font-weight: 800;
            text-align: center;
        }

        .agent-head {
            display: grid;
            gap: 3px;
            padding: 5px;
        }

        .status-select {
            width: 100%;
            min-height: 27px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 3px 20px 3px 5px;
            background: #ffffff;
            color: #111827;
            font: inherit;
            font-size: 12px;
            font-weight: 800;
            text-align: center;
        }

        .description-cell {
            display: grid;
            grid-template-columns: 58px 1fr;
            align-items: center;
            min-height: 67px;
            background: #ffffff;
        }

        .icon-box {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            margin: 0 auto;
            border-radius: 9px;
            color: #ffffff;
        }

        .icon-box svg {
            width: 21px;
            height: 21px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .color-blue {
            background: #2f6fe4;
        }

        .color-green {
            background: #16a34a;
        }

        .color-orange {
            background: #f59e0b;
        }

        .color-red {
            background: #ef4444;
        }

        .color-purple {
            background: #7c3aed;
        }

        .description-input,
        .count-input {
            width: 100%;
            min-height: 38px;
            border: 1px solid transparent;
            border-radius: 5px;
            background: transparent;
            color: #000000;
            font: inherit;
            font-size: 15px;
            font-weight: 700;
        }

        .description-input {
            padding: 7px 10px 7px 0;
            text-align: left;
        }

        .count-input {
            padding: 7px 6px;
            text-align: center;
        }

        .count-input[type="number"] {
            appearance: textfield;
        }

        .count-input[type="number"]::-webkit-inner-spin-button,
        .count-input[type="number"]::-webkit-outer-spin-button {
            margin: 0;
            appearance: none;
        }

        .muted-zero {
            color: #6b7280;
        }

        .metric-cell {
            position: relative;
        }

        .status-badge {
            display: none;
            align-items: center;
            justify-content: center;
            width: calc(100% - 12px);
            min-height: 38px;
            margin: 0 auto;
            color: #111827;
            font-size: 14px;
            font-weight: 800;
            text-align: center;
        }

        .is-off-duty .count-input {
            display: none;
        }

        .is-off-duty .status-badge {
            display: flex;
        }

        @media (max-width: 768px) {
            .report-header {
                min-height: 62px;
            }

            .report-title {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <section class="report-box">
            <form method="POST" action="{{ route('cc.calls.report.update') }}">
                @csrf

                <header class="report-header">
                    <svg class="title-icon" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.86 19.86 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.86 19.86 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.35 1.9.66 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.31 1.85.53 2.81.66A2 2 0 0 1 22 16.92z" fill="currentColor"></path>
                        <path d="M14 2.7a7 7 0 0 1 5.3 5.3M14 6.6a3 3 0 0 1 1.4 1.4" fill="none" stroke="white" stroke-width="1.8" stroke-linecap="round"></path>
                    </svg>
                    <input class="report-title" name="report_title" value="{{ $reportTitle }}" aria-label="Report title">
                </header>

                <div class="table-wrap">
                    <table>
                    <thead>
                        <tr>
                            <th class="description-column">
                                <input class="header-input" value="Description" aria-label="Description heading">
                            </th>
                            @foreach ($agents as $agentIndex => $agent)
                                <th class="agent-column">
                                    <div class="agent-head">
                                        <input class="header-input" name="agents[{{ $agentIndex }}]" value="{{ $agent }}" aria-label="Agent name">
                                        <select class="status-select" name="agent_statuses[{{ $agentIndex }}]" data-agent-index="{{ $agentIndex }}" aria-label="{{ $agent }} status">
                                            @foreach ($statusOptions as $statusOption)
                                                <option value="{{ $statusOption }}" @selected(($agentStatuses[$agent] ?? 'Present') === $statusOption)>
                                                    {{ $statusOption }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $rowIndex => $row)
                            <tr>
                                <td>
                                    <div class="description-cell">
                                        <span class="icon-box color-{{ $row['color'] }}" aria-hidden="true">
                                            @if ($row['icon'] === 'phone')
                                                <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.86 19.86 0 0 1 3.12 5.18 2 2 0 0 1 5.11 3h3a2 2 0 0 1 2 1.72c.13.96.35 1.9.66 2.81a2 2 0 0 1-.45 2.11L9.09 10.91a16 16 0 0 0 4 4l1.27-1.27a2 2 0 0 1 2.11-.45c.91.31 1.85.53 2.81.66A2 2 0 0 1 22 16.92z"></path></svg>
                                            @elseif ($row['icon'] === 'answer')
                                                <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.86 19.86 0 0 1 3.12 5.18 2 2 0 0 1 5.11 3h3a2 2 0 0 1 2 1.72"></path><path d="m14 8 2 2 4-5"></path></svg>
                                            @elseif ($row['icon'] === 'tools')
                                                <svg viewBox="0 0 24 24"><path d="m14.7 6.3 3 3"></path><path d="m5 19 6.3-6.3"></path><path d="m15 5 4 4-8.5 8.5a2.8 2.8 0 1 1-4-4L15 5z"></path><path d="m4 4 5 5"></path></svg>
                                            @elseif ($row['icon'] === 'warning')
                                                <svg viewBox="0 0 24 24"><path d="M12 4 2.8 20h18.4L12 4z"></path><path d="M12 9v4"></path><path d="M12 17h.01"></path></svg>
                                            @else
                                                <svg viewBox="0 0 24 24"><path d="m12 3 2.7 5.5 6 .9-4.3 4.2 1 6-5.4-2.8-5.4 2.8 1-6-4.3-4.2 6-.9L12 3z"></path></svg>
                                            @endif
                                        </span>
                                        <input class="description-input" name="rows[{{ $rowIndex }}][description]" value="{{ $row['description'] }}" aria-label="Description">
                                    </div>
                                </td>
                                @foreach ($row['values'] as $valueIndex => $value)
                                    @php
                                        $agentStatus = $agentStatuses[$agents[$valueIndex]] ?? 'Present';
                                    @endphp
                                    <td class="metric-cell {{ $agentStatus !== 'Present' ? 'is-off-duty' : '' }}" data-agent-index="{{ $valueIndex }}">
                                        <input
                                            class="count-input {{ $value == 0 ? 'muted-zero' : '' }}"
                                            type="number"
                                            min="0"
                                            name="rows[{{ $rowIndex }}][values][{{ $valueIndex }}]"
                                            value="{{ $value }}"
                                            aria-label="{{ $row['description'] }} for {{ $agents[$valueIndex] }}"
                                            @disabled($agentStatus !== 'Present')
                                        >
                                        <span class="status-badge" data-status-label>{{ $agentStatus }}</span>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </form>
        </section>
    </main>
    <script>
        function applyAgentStatus(agentIndex, status) {
            const cells = document.querySelectorAll(`.metric-cell[data-agent-index="${agentIndex}"]`);

            cells.forEach((cell) => {
                const input = cell.querySelector('.count-input');
                const label = cell.querySelector('[data-status-label]');

                cell.classList.toggle('is-off-duty', status !== 'Present');

                if (status !== 'Present') {
                    input.disabled = true;
                    input.required = false;
                    label.textContent = status;
                } else {
                    input.disabled = false;
                    label.textContent = '';
                }
            });
        }

        document.querySelectorAll('.status-select').forEach((select) => {
            applyAgentStatus(select.dataset.agentIndex, select.value);

            select.addEventListener('change', () => {
                applyAgentStatus(select.dataset.agentIndex, select.value);
            });
        });
    </script>
</body>
</html>
