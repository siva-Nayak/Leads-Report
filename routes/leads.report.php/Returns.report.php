<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

Route::get('/returns-report', function () {
    $report = returnsReportData();

    return view()->file(
        resource_path('views/leadsreport.blade.php/Returns.report.blade.php'),
        ['sections' => $report['sections']]
    );
})->name('returns.report');

Route::post('/returns-report', function (Request $request) {
    $validated = $request->validate([
        'sections' => ['required', 'array', 'min:1'],
        'sections.*.title' => ['required', 'string', 'max:100'],
        'sections.*.rows' => ['required', 'array', 'min:1'],
        'sections.*.rows.*.status' => ['required', 'string', 'max:150'],
        'sections.*.rows.*.count' => ['required', 'integer', 'min:0'],
        'sections.*.rows.*.icon' => ['nullable', 'string', 'max:20'],
        'sections.*.rows.*.is_total' => ['nullable'],
    ]);

    $sections = array_map(function ($section) {
        return [
            'title' => $section['title'],
            'rows' => array_map(function ($row) {
                return [
                    'icon' => $row['icon'] ?? '',
                    'status' => $row['status'],
                    'count' => (int) $row['count'],
                    'is_total' => isset($row['is_total']),
                ];
            }, $section['rows']),
        ];
    }, $validated['sections']);

    $path = storage_path('app/returns-report.json');

    File::ensureDirectoryExists(dirname($path));
    File::put($path, json_encode(['sections' => $sections], JSON_PRETTY_PRINT));

    return redirect()
        ->route('returns.report')
        ->with('status', 'Returns report saved.');
})->name('returns.report.update');

if (! function_exists('returnsReportData')) {
    function returnsReportData(): array
    {
        $path = storage_path('app/returns-report.json');

        if (File::exists($path)) {
            $stored = json_decode(File::get($path), true);

            if (is_array($stored) && isset($stored['sections']) && is_array($stored['sections'])) {
                return $stored;
            }
        }

        return [
            'sections' => [
                [
                    'title' => 'Sneha Returns Overview',
                    'rows' => [
                        ['icon' => 'diag', 'status' => 'Diagnosis', 'count' => 0, 'is_total' => false],
                        ['icon' => 'bag', 'status' => 'Ready for Pick Up', 'count' => 0, 'is_total' => false],
                        ['icon' => 'check', 'status' => 'Return Resolved', 'count' => 0, 'is_total' => false],
                        ['icon' => 'clock', 'status' => 'Awaiting Portal Pick Up (AZ/FK)', 'count' => 0, 'is_total' => false],
                        ['icon' => 'truck', 'status' => 'Logistic Pick Up (Delhivery)', 'count' => 0, 'is_total' => false],
                        ['icon' => 'tech', 'status' => 'Technician Pick Up', 'count' => 0, 'is_total' => false],
                        ['icon' => 'box', 'status' => 'Product Picked Up', 'count' => 0, 'is_total' => false],
                        ['icon' => 'route', 'status' => 'In Transit to Seller', 'count' => 0, 'is_total' => false],
                        ['icon' => 'route', 'status' => 'Pickup Arranged', 'count' => 0, 'is_total' => false],
                        ['icon' => '', 'status' => 'Total Closed Return', 'count' => 0, 'is_total' => true],
                        ['icon' => '', 'status' => 'Total Created Return', 'count' => 0, 'is_total' => true],
                    ],
                ],
                [
                    'title' => 'Sumona Returns Overview',
                    'rows' => [
                        ['icon' => 'diag', 'status' => 'Diagnosis', 'count' => 0, 'is_total' => false],
                        ['icon' => 'bag', 'status' => 'Ready for Pick Up', 'count' => 0, 'is_total' => false],
                        ['icon' => 'check', 'status' => 'Return Resolved', 'count' => 0, 'is_total' => false],
                        ['icon' => 'clock', 'status' => 'Awaiting Portal Pick Up (AZ/FK)', 'count' => 0, 'is_total' => false],
                        ['icon' => 'truck', 'status' => 'Logistic Pick Up (Delhivery)', 'count' => 0, 'is_total' => false],
                        ['icon' => 'tech', 'status' => 'Technician Pick Up', 'count' => 0, 'is_total' => false],
                        ['icon' => 'box', 'status' => 'Product Picked Up', 'count' => 0, 'is_total' => false],
                        ['icon' => 'route', 'status' => 'In Transit to Seller', 'count' => 0, 'is_total' => false],
                        ['icon' => 'route', 'status' => 'Pickup Arranged', 'count' => 0, 'is_total' => false],
                        ['icon' => '', 'status' => 'Total Closed Return', 'count' => 0, 'is_total' => true],
                        ['icon' => '', 'status' => 'Total Created Return', 'count' => 0, 'is_total' => true],
                    ],
                ],
            ],
        ];
    }
}
