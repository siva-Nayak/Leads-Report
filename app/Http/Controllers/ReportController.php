<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\ComparisonReport;
use App\Services\SpreadsheetReader;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $reports = ComparisonReport::with('resolvedLowRating')
            ->whereDoesntHave('resolvedLowRating')
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $reports->where(function ($query) use ($search) {
                $query->where('order_id', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('product_name', 'like', "%{$search}%");
            });
        }

        $allReports = (clone $reports)->get();
        $total = $allReports->count();
        $improved = $allReports->where('difference', '>', 0)->count();

        return view('reports.index', [
            'reports' => $reports->paginate(15)->withQueryString(),
            'summary' => [
                'total' => $total,
                'improved' => $improved,
                'no_change' => $allReports->where('difference', '=', 0)->count(),
                'improvement_percentage' => $total > 0 ? round(($improved / $total) * 100, 1) : 0,
            ],
            'tracking' => $request->filled('search') ? $this->tracking($request->search) : null,
        ]);
    }

    public function compare(Request $request, SpreadsheetReader $reader)
    {
        $request->validate([
            'old_file' => ['required', 'file', 'mimes:csv,txt,xlsx,xlsm'],
            'new_file' => ['required', 'file', 'mimes:csv,txt,xlsx,xlsm'],
        ]);

        $oldRows = collect($reader->normalizedRecords($request->file('old_file')))->keyBy('order_id');
        $newRows = collect($reader->normalizedRecords($request->file('new_file')))->keyBy('order_id');
        $generated = 0;

        foreach ($oldRows as $orderId => $oldRow) {
            if (! $newRows->has($orderId)) {
                continue;
            }

            if (\App\Models\LowRating::where('order_id', $orderId)->where('status', 'Resolved')->exists()) {
                continue;
            }

            $newRow = $newRows[$orderId];
            $oldRating = (int) ($oldRow['rating'] ?? 0);
            $newRating = (int) ($newRow['rating'] ?? 0);

            ComparisonReport::updateOrCreate(['order_id' => $orderId], [
                'order_id' => $orderId,
                'customer_name' => $newRow['customer_name'] ?: $oldRow['customer_name'],
                'product_name' => $newRow['product_name'] ?: $oldRow['product_name'],
                'old_file' => $request->file('old_file')->getClientOriginalName(),
                'new_file' => $request->file('new_file')->getClientOriginalName(),
                'old_rating' => $oldRating ?: null,
                'new_rating' => $newRating ?: null,
                'difference' => $newRating - $oldRating,
                'generated_date' => now(),
            ]);

            $generated++;
        }

        return back()->with('success', "{$generated} comparison records generated.");
    }

    public function download(Request $request)
    {
        $rows = ComparisonReport::whereDoesntHave('resolvedLowRating')
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request) {
                $search = $request->search;
                $query->where('order_id', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('product_name', 'like', "%{$search}%");
            }))
            ->latest()
            ->get();

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Order ID', 'Customer Name', 'Product Name', 'Old Rating', 'New Rating', 'Difference', 'Complaint Reason', 'Generated Date']);
            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->order_id,
                    $row->customer_name,
                    $row->product_name,
                    $row->old_rating,
                    $row->new_rating,
                    $row->difference,
                    Complaint::where('order_id', $row->order_id)->value('complaint_reason'),
                    $row->generated_date,
                ]);
            }
            fclose($handle);
        }, $request->get('format') === 'excel' ? 'comparison-report.xls' : 'comparison-report.csv', [
            'Content-Type' => $request->get('format') === 'excel' ? 'application/vnd.ms-excel' : 'text/csv',
        ]);
    }

    private function tracking(string $term): ?array
    {
        $complaint = Complaint::where('order_id', $term)
            ->orWhere('customer_name', 'like', "%{$term}%")
            ->orWhere('product_name', 'like', "%{$term}%")
            ->first();

        if (! $complaint) {
            return null;
        }

        $available = ['Complaint Management'];
        if (\App\Models\Review::where('order_id', $complaint->order_id)->where('is_historical_resolved', false)->exists()) {
            $available[] = 'Reviews';
        }
        if (\App\Models\LowRating::where('order_id', $complaint->order_id)->where('status', '!=', 'Resolved')->exists()) {
            $available[] = 'Low Rating';
        }
        if (ComparisonReport::where('order_id', $complaint->order_id)->exists()) {
            $available[] = 'Reports';
        }
        if (\App\Models\LowRating::where('order_id', $complaint->order_id)->where('status', 'Resolved')->exists()) {
            $available[] = 'Resolved Records';
        }

        return compact('complaint', 'available');
    }
}
