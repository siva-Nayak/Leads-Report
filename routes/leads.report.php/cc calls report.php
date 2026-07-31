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
        'Anjali',

        'Kafeel',
        'Kiran',
        'Sravani',
    ];

    $agentStatuses = [
        'Anitha' => 'Present',
        'Sneha' => 'Present',
        'Sumona' => 'Present',
        'Tazeem' => 'Present',
        'Tripti' => 'Present',
        'Rekha' => 'Present',
        'Durga' => 'Present',
        'Anjali' => 'Present',

        'Kafeel' => 'Present',
        'Kiran' => 'Present',
        'Sravani' => 'Present',
    ];

    $rows = [
        [
            'description' => 'Total Calls Done',
            'icon' => 'phone',
            'color' => 'blue',
            'values' => [227, 190, 91, 166, 122, 136, 116, 178, 0, 0, 0, 0],
        ],
        [
            'description' => 'Total Calls Answered',
            'icon' => 'answer',
            'color' => 'green',
            'values' => [122, 77, 63, 70, 84, 70, 70, 85, 0, 0, 0, 0],
        ],
        [
            'description' => 'Total Installation Request',
            'icon' => 'tools',
            'color' => 'orange',
            'values' => [1, 0, 0, 2, 1, 0, 4, 2, 0, 0, 0, 0],
        ],
        [
            'description' => 'Total Issues Reported',
            'icon' => 'warning',
            'color' => 'red',
            'values' => [2, 1, 0, 1, 2, 3, 2, 0, 0, 0, 0, 0],
        ],
        [
            'description' => 'Total Reviews Collected',
            'icon' => 'star',
            'color' => 'purple',
            'values' => [3, 3, 3, 4, 4, 4, 3, 3, 0, 0, 0, 0],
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
