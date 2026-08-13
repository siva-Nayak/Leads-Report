<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/cc-calls-report', function () {
    $reportTitle = 'CC Calls Report - May 31';
    $statusOptions = ['Present', 'Leave', 'Comp Off', 'Week Off'];

    $agents = [
        'Anitha',
        'Sneha',
        'Sumona',
        'Tazeem',
        'Tripti',
        'Rekha',
        'Durga',
        'Kafeel',
        'Anjali',
        'sravani',

        'Hari',
        'Rizwana',
    ];

    $agentStatuses = [
        'Anitha' => 'Present',
        'Sneha' => 'Present',
        'Sumona' => 'Present',
        'Tazeem' => 'Present',
        'Tripti' => 'Present',
        'Rekha' => 'Present',
        'Durga' => 'Present',
        'Kafeel' => 'Present',
        'Anjali' => 'Present',
        'Sravani' => 'Present',

        'Hari' => 'Present',
        'Rizwana' => 'Present',

    ];

    $rows = [
        [
            'description' => 'Total Calls Done',
            'icon' => 'phone',
            'color' => 'blue',
            'values' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
        ],
        [
            'description' => 'Total Calls Answered',
            'icon' => 'answer',
            'color' => 'green',
            'values' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
        ],
        [
            'description' => 'Total Installation Request',
            'icon' => 'tools',
            'color' => 'orange',
            'values' => [0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0],
        ],
        [
            'description' => 'Total Issues Reported',
            'icon' => 'warning',
            'color' => 'red',
            'values' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
        ],
        [
            'description' => 'Total Reviews Collected',
            'icon' => 'star',
            'color' => 'purple',
            'values' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
        ],
    ];

    return view('cc-report', compact(
        'reportTitle',
        'statusOptions',
        'agents',
        'agentStatuses',
        'rows'
    ));
})->name('cc.calls.report');

Route::post('/cc-calls-report/update', function (Request $request) {
    $request->validate([
        'report_title' => ['nullable', 'string', 'max:300'],
        'agents' => ['nullable', 'array'],
        'agents.*' => ['nullable', 'string', 'max:150'],
        'agent_statuses' => ['nullable', 'array'],
        'agent_statuses.*' => ['nullable', 'in:Present,Leave,Comp Off,Week Off'],
        'rows' => ['nullable', 'array'],
        'rows.*.description' => ['nullable', 'string', 'max:255'],
        'rows.*.values' => ['nullable', 'array'],
        'rows.*.values.*' => ['nullable', 'integer', 'min:0'],
    ]);

    return back()->with('status', 'Saved Successfully');
})->name('cc.calls.report.update');
