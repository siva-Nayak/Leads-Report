<?php

use Illuminate\Support\Facades\Route;

Route::get('/leads-report', function () {
    $reportDate = 'June - 18';
    $rows = [
        [
            's_no' => 4,
            'cs_executive' => 'Anitha',
            'total_calls_made' => 24,
            'connected_calls' => 20,
            'leads_generated' => 4,
            'leads_converted' => 4,
            'treadmill_orders' => 4,
            'elliptical_orders' => 0,
            'massager_orders' => 0,
            'Accessories_orders' => 0,
            'total_orders' => 4,
            'orders_revenue' => 66515,
        ],
        [
            's_no' => 2,
            'cs_executive' => 'Rizwana',
            'total_calls_made' => 23,
            'connected_calls' => 17,
            'leads_generated' => 3,
            'leads_converted' => 3,
            'treadmill_orders' => 3,
            'elliptical_orders' => 0,
            'massager_orders' => 0,
            'Accessories_orders' => 0,
            'total_orders' => 3,
            'orders_revenue' => 90481,
        ],
    ];

    $total = leadsReportTotals($rows);

    return view()->file(
        resource_path('views/leadsreport.blade.php/leads.report.blade.php'),
        compact('reportDate', 'rows', 'total')
    );
})->name('leads.report');

function leadsReportTotals(array $rows): array
{
    return [
        'total_calls_made' => collect($rows)->sum('total_calls_made'),
        'connected_calls' => collect($rows)->sum('connected_calls'),
        'leads_generated' => collect($rows)->sum('leads_generated'),
        'leads_converted' => collect($rows)->sum('leads_converted'),
        'treadmill_orders' => collect($rows)->sum('treadmill_orders'),
        'elliptical_orders' => collect($rows)->sum('elliptical_orders'),
        'massager_orders' => collect($rows)->sum('massager_orders'),
        'Accessories_orders' => collect($rows)->sum('Accessories_orders'),
        'total_orders' => collect($rows)->sum('total_orders'),
        'orders_revenue' => collect($rows)->sum('orders_revenue'),
    ];
}
