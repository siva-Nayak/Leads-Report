<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-11">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leads Report On {{ $reportDate }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #eef3f8;
            color: #111827;
            font-family: Arial, Helvetica, sans-serif;
        }

        .report-page {
            width: 100%;
            padding: 24px;
        }

        .report-box {
            width: min(1400px, 100%);
            margin: 0 auto;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid #d7dee8;
            border-radius: 8px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
        }

        .report-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            padding: 14px 16px;
            border-bottom: 1px solid #d7dee8;
        }

        .title-group {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            min-width: 0;
        }

        .title-group svg {
            width: 30px;
            height: 30px;
            flex: 0 0 30px;
            color: #6c5ce7;
        }

        .report-title {
            margin: 0;
            font-size: 24px;
            line-height: 1.2;
            font-weight: 800;
            color: #1f2933;
            letter-spacing: 0;
            white-space: nowrap;
        }

        .date-input {
            width: 139px;
            margin-left: 8px;
            padding: 5px 8px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font: inherit;
            font-weight: 800;
            color: #1f2933;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1034px;
            border-collapse: collapse;
            table-layout: fixed;
            background: #ffffff;
        }

        th,
        td {
            border-right: 1px solid #d9dde5;
            border-bottom: 1px solid #d9dde5;
            padding: 8px 6px;
            text-align: center;
            vertical-align: middle;
            font-size: 13px;
        }

        th:last-child,
        td:last-child {
            border-right: 0;
        }

        thead th {
            height: 52px;
            background: #1f2b3d;
            color: #ffffff;
            font-weight: 700;
            line-height: 1.25;
        }

        tbody td {
            height: 46px;
            background: #fbfcfe;
            color: #000000;
        }

        tfoot td {
            height: 42px;
            background: #dfe8f4;
            color: #000000;
            font-weight: 800;
        }

        .cell-input {
            width: 100%;
            min-height: 32px;
            border: 1px solid transparent;
            border-radius: 5px;
            padding: 5px 7px;
            background: #ffffff;
            color: #000000;
            text-align: center;
            font: inherit;
            font-weight: 700;
        }

        .cell-input:focus {
            border-color: #6c5ce7;
            outline: 2px solid rgba(108, 92, 231, 0.16);
        }

        .cell-input[type="number"] {
            appearance: textfield;
        }

        .cell-input[type="number"]::-webkit-inner-spin-button,
        .cell-input[type="number"]::-webkit-outer-spin-button {
            margin: 0;
            appearance: none;
        }

        .revenue,
        .revenue input {
            color: #0f9f5f;
            font-weight: 800;
        }

        .col-sno {
            width: 52px;
        }

        .col-name {
            width: 118px;
        }

        .col-number {
            width: 103px;
        }

        .col-revenue {
            width: 118px;
        }

        @media (max-width: 768px) {
            .report-page {
                padding: 12px;
            }

            .report-header {
                align-items: center;
                flex-direction: column;
            }

            .report-title {
                font-size: 20px;
                white-space: normal;
            }

            .date-input {
                width: 112px;
            }
        }
    </style>
</head>
<body>
    <main class="report-page">
        <section class="report-box">
            <div class="report-header">
                <div class="title-group">
                    <svg viewBox="0 0 40 40" aria-hidden="true" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 6v26h27" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M13 25l7-8 5 4 8-10" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <h1 class="report-title">
                        Leads Report On
                        <input class="date-input" value="{{ $reportDate }}" aria-label="Report date">
                    </h1>
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th class="col-sno">S.No</th>
                            <th class="col-name">CS<br>Executive</th>
                            <th class="col-number">Total Calls<br>Made</th>
                            <th class="col-number">Connected<br>Calls</th>
                            <th class="col-number">Leads<br>Generated</th>
                            <th class="col-number">Leads<br>Converted</th>
                            <th class="col-number">Treadmill<br>Orders</th>
                            <th class="col-number">Elliptical<br>Orders</th>
                            <th class="col-number">Massager<br>Orders</th>
                            <th class="col-number">Accessories<br>Orders</th>
                            <th class="col-number">Total<br>Orders</th>
                            <th class="col-revenue">Orders<br>Revenue</th>
                        </tr>
                    </thead>
                    <tbody id="reportBody">
                        @foreach ($rows as $index => $row)
                            <tr>
                                <td class="row-number">{{ $index + 1 }}</td>
                                <td>
                                    <input class="cell-input" value="{{ $row['cs_executive'] }}" aria-label="CS executive">
                                </td>
                                <td>
                                    <input class="cell-input total-field" type="number" min="0" name="rows[{{ $index }}][total_calls_made]" value="{{ $row['total_calls_made'] }}" aria-label="Total calls made">
                                </td>
                                <td>
                                    <input class="cell-input total-field" type="number" min="0" name="rows[{{ $index }}][connected_calls]" value="{{ $row['connected_calls'] }}" aria-label="Connected calls">
                                </td>
                                <td>
                                    <input class="cell-input total-field" type="number" min="0" name="rows[{{ $index }}][leads_generated]" value="{{ $row['leads_generated'] }}" aria-label="Leads generated">
                                </td>
                                <td>
                                    <input class="cell-input total-field" type="number" min="0" name="rows[{{ $index }}][leads_converted]" value="{{ $row['leads_converted'] }}" aria-label="Leads converted">
                                </td>
                                <td>
                                    <input class="cell-input total-field" type="number" min="0" name="rows[{{ $index }}][treadmill_orders]" value="{{ $row['treadmill_orders'] }}" aria-label="Treadmill orders">
                                </td>
                                <td>
                                    <input class="cell-input total-field" type="number" min="0" name="rows[{{ $index }}][elliptical_orders]" value="{{ $row['elliptical_orders'] }}" aria-label="Elliptical orders">
                                </td>
                                <td>
                                    <input class="cell-input total-field" type="number" min="0" name="rows[{{ $index }}][massager_orders]" value="{{ $row['massager_orders'] }}" aria-label="Massager orders">
                                </td>
                                <td>
                                    <input class="cell-input total-field" type="number" min="0" name="rows[{{ $index }}][Accessories_orders]" value="{{ $row['Accessories_orders'] }}" aria-label="Accessories orders">
                                </td>
                                <td>
                                    <input class="cell-input total-field" type="number" min="0" name="rows[{{ $index }}][total_orders]" value="{{ $row['total_orders'] }}" aria-label="Total orders">
                                </td>
                                <td class="revenue">
                                    <input class="cell-input total-field" type="number" min="0" name="rows[{{ $index }}][orders_revenue]" value="{{ $row['orders_revenue'] }}" aria-label="Orders revenue">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2">Total</td>
                            <td data-total="total_calls_made">{{ $total['total_calls_made'] }}</td>
                            <td data-total="connected_calls">{{ $total['connected_calls'] }}</td>
                            <td data-total="leads_generated">{{ $total['leads_generated'] }}</td>
                            <td data-total="leads_converted">{{ $total['leads_converted'] }}</td>
                            <td data-total="treadmill_orders">{{ $total['treadmill_orders'] }}</td>
                            <td data-total="elliptical_orders">{{ $total['elliptical_orders'] }}</td>
                            <td data-total="massager_orders">{{ $total['massager_orders'] }}</td>
                            <td data-total="Accessories_orders">{{ $total['Accessories_orders'] }}</td>
                            <td data-total="total_orders">{{ $total['total_orders'] }}</td>
                            <td class="revenue" data-total="orders_revenue">&#8377;{{ number_format($total['orders_revenue']) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>
    </main>

    <script>
        const body = document.getElementById('reportBody');
        const numericFields = [
            'total_calls_made',
            'connected_calls',
            'leads_generated',
            'leads_converted',
            'treadmill_orders',
            'elliptical_orders',
            'massager_orders',
            'Accessories_orders',
            'total_orders',
            'orders_revenue'
        ];

        function money(value) {
            return new Intl.NumberFormat('en-IN').format(value);
        }

        function recalculateTotals() {
            const totals = Object.fromEntries(numericFields.map((field) => [field, 0]));

            body.querySelectorAll('tr').forEach((row) => {
                numericFields.forEach((field) => {
                    const input = row.querySelector(`[name$="[${field}]"]`);
                    totals[field] += Number(input?.value || 0);
                });
            });

            numericFields.forEach((field) => {
                const totalCell = document.querySelector(`[data-total="${field}"]`);
                totalCell.innerHTML = field === 'orders_revenue' ? `&#8377;${money(totals[field])}` : totals[field];
            });
        }

        body.addEventListener('input', (event) => {
            if (event.target.classList.contains('total-field')) {
                recalculateTotals();
            }
        });

        recalculateTotals();
    </script>
</body>
</html>
