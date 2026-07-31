<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\BsdManagementRecord;
use App\Models\ComparisonReport;
use App\Models\LowRating;
use App\Models\Review;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalComplaints = Complaint::count();
        $resolvedComplaints = Complaint::whereIn('status', ['Resolved', 'Closed'])->count();
        $dashboardRows = $this->moduleRows($request->input('search'));

        return view('dashboard', [
            'metrics' => [
                'total_complaints' => $totalComplaints,
                'total_reviews' => Review::where('is_historical_resolved', false)->count(),
                'total_low_ratings' => LowRating::where('status', '!=', 'Resolved')->count(),
                'total_resolved_cases' => $resolvedComplaints,
                'total_open_cases' => Complaint::whereIn('status', ['Open', 'In Progress'])->count(),
            ],
            'dashboardRows' => $dashboardRows,
            'recentComplaints' => Complaint::latest()->limit(5)->get(),
            'lowRatings' => LowRating::with('complaint')->where('status', '!=', 'Resolved')->latest()->limit(5)->get(),
            'searchResults' => $request->filled('search') ? $dashboardRows : collect(),
        ]);
    }

    public function download(Request $request)
    {
        $rows = $this->moduleRows($request->input('search'))->all();

        return $this->csv('dashboard-data.csv', $rows);
    }

    private function moduleRows(?string $term = null)
    {
        $term = trim((string) $term);
        $matches = collect();

        $complaints = $this->matchingComplaints($term)
            ->latest()
            ->get();

        foreach ($complaints as $complaint) {
            $matches->push($this->row('Complaint Management', $complaint));
        }

        Review::with('complaint')
            ->where('is_historical_resolved', false)
            ->when($term !== '', fn ($query) => $query->where(function ($query) use ($term) {
                $query->where('order_id', 'like', "%{$term}%")
                    ->orWhereHas('complaint', fn ($complaint) => $complaint
                        ->where('customer_name', 'like', "%{$term}%")
                        ->orWhere('product_name', 'like', "%{$term}%"));
            }))
            ->latest()
            ->get()
            ->each(fn ($review) => $matches->push([
                'module' => 'Reviews',
                'order_id' => $review->order_id,
                'customer_name' => $review->complaint->customer_name ?? '',
                'product_name' => $review->complaint->product_name ?? '',
                'rating' => $review->rating,
                'complaint_reason' => $review->complaint_reason,
                'status' => $review->complaint->status ?? 'Active',
            ]));

        LowRating::with('complaint')
            ->where('status', '!=', 'Resolved')
            ->when($term !== '', fn ($query) => $query->where(function ($query) use ($term) {
                $query->where('order_id', 'like', "%{$term}%")
                    ->orWhereHas('complaint', fn ($complaint) => $complaint
                        ->where('customer_name', 'like', "%{$term}%")
                        ->orWhere('product_name', 'like', "%{$term}%"));
            }))
            ->latest()
            ->get()
            ->each(fn ($lowRating) => $matches->push([
                'module' => 'Low Rating',
                'order_id' => $lowRating->order_id,
                'customer_name' => $lowRating->complaint->customer_name ?? '',
                'product_name' => $lowRating->complaint->product_name ?? '',
                'rating' => $lowRating->current_rating,
                'complaint_reason' => $lowRating->complaint_reason,
                'status' => $lowRating->status,
            ]));

        ComparisonReport::when($term !== '', fn ($query) => $query->where(function ($query) use ($term) {
                $query->where('order_id', 'like', "%{$term}%")
                    ->orWhere('customer_name', 'like', "%{$term}%")
                    ->orWhere('product_name', 'like', "%{$term}%");
            }))
            ->whereDoesntHave('resolvedLowRating')
            ->latest()
            ->get()
            ->each(fn ($report) => $matches->push([
                'module' => 'Reports',
                'order_id' => $report->order_id,
                'customer_name' => $report->customer_name,
                'product_name' => $report->product_name,
                'rating' => $report->new_rating,
                'complaint_reason' => Complaint::where('order_id', $report->order_id)->value('complaint_reason'),
                'status' => $report->difference > 0 ? 'Improved' : 'No Change',
            ]));

        BsdManagementRecord::when($term !== '', fn ($query) => $query->where(function ($query) use ($term) {
                $query->where('case_id', 'like', "%{$term}%")
                    ->orWhere('client_order_id', 'like', "%{$term}%")
                    ->orWhere('first_name', 'like', "%{$term}%")
                    ->orWhere('mobile_phone', 'like', "%{$term}%")
                    ->orWhere('mobile_number', 'like', "%{$term}%")
                    ->orWhere('state', 'like', "%{$term}%")
                    ->orWhere('owner', 'like', "%{$term}%");
            }))
            ->orderByDesc('uploaded_at')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get()
            ->each(fn ($record) => $matches->push([
                'module' => 'BSD Management',
                'order_id' => $record->case_id,
                'customer_name' => $record->first_name,
                'product_name' => $record->product,
                'rating' => '',
                'complaint_reason' => $record->issue_details,
                'status' => $record->call_status ?: ($record->dependency ?: 'Open'),
            ]));

        return $matches;
    }

    private function matchingComplaints(string $term)
    {
        return Complaint::query()
            ->when($term !== '', fn ($query) => $query->where(function ($query) use ($term) {
                $query->where('order_id', 'like', "%{$term}%")
                    ->orWhere('customer_name', 'like', "%{$term}%")
                    ->orWhere('product_name', 'like', "%{$term}%");
            }));
    }

    private function row(string $module, Complaint $complaint): array
    {
        return [
            'module' => $module,
            'order_id' => $complaint->order_id,
            'customer_name' => $complaint->customer_name,
            'product_name' => $complaint->product_name,
            'rating' => $complaint->rating,
            'complaint_reason' => $complaint->complaint_reason ?: $complaint->complaint_description,
            'status' => $complaint->status,
        ];
    }

    private function csv(string $filename, array $rows)
    {
        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Module', 'Order ID', 'Customer Name', 'Product Name', 'Rating', 'Complaint Reason', 'Status']);
            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row['module'] ?? '',
                    $row['order_id'] ?? '',
                    $row['customer_name'] ?? '',
                    $row['product_name'] ?? '',
                    $row['rating'] ?? '',
                    $row['complaint_reason'] ?? '',
                    $row['status'] ?? '',
                ]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
