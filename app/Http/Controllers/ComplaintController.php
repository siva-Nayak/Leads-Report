<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Complaint;
use App\Models\ComparisonReport;
use App\Models\Customer;
use App\Models\LowRating;
use App\Models\Order;
use App\Models\Review;
use App\Services\SpreadsheetReader;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ComplaintController extends Controller
{
    private array $statuses = ['Open', 'In Progress', 'Resolved', 'Closed'];

    public function index(Request $request)
    {
        $query = Complaint::with('order.customer')->latest();

        if ($request->filled('order_id')) {
            $query->where('order_id', 'like', '%' . $request->order_id . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return view('complaints.index', [
            'complaints' => $query->paginate(10)->withQueryString(),
            'statuses' => $this->statuses,
            'tracking' => $request->filled('order_id') ? $this->tracking($request->order_id) : null,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'order_id' => ['required', 'string', 'max:80'],
            'complaint_reason' => ['required', 'string'],
            'remarks' => ['nullable', 'string'],
        ]);

        $this->ensureOrder($data['order_id']);

        $complaint = Complaint::updateOrCreate(['order_id' => $data['order_id']], [
            'order_id' => $data['order_id'],
            'complaint_reason' => $data['complaint_reason'],
            'complaint_description' => $data['complaint_reason'],
            'remarks' => $data['remarks'],
            'created_date' => now()->toDateString(),
            'status' => 'Open',
        ]);

        $this->syncComplaint($complaint);

        return back()->with('success', 'Complaint saved successfully.');
    }

    public function upload(Request $request, SpreadsheetReader $reader)
    {
        $request->validate([
            'upload_file' => ['required', 'file', 'mimes:csv,txt,xlsx,xlsm'],
        ]);

        $imported = 0;

        foreach ($reader->normalizedRecords($request->file('upload_file')) as $record) {
            $this->ensureOrder($record['order_id'], $record['customer_name'], $record['product_name']);

            $complaint = Complaint::updateOrCreate(['order_id' => $record['order_id']], [
                'customer_name' => $record['customer_name'],
                'product_name' => $record['product_name'],
                'rating' => $record['rating'],
                'review_text' => $record['review_text'],
                'complaint_reason' => $record['complaint_reason'],
                'complaint_description' => $record['complaint_reason'] ?: ($record['review_text'] ?: 'Imported complaint'),
                'upload_date' => now(),
                'created_date' => now()->toDateString(),
                'status' => in_array($record['rating'], [1, 2, 3], true) ? 'Open' : 'Resolved',
            ]);

            $this->syncComplaint($complaint);
            $imported++;
        }

        return back()->with('success', "{$imported} records imported successfully.");
    }

    public function download()
    {
        $rows = Complaint::latest()->get();

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Order ID', 'Customer Name', 'Product Name', 'Rating', 'Review Text', 'Complaint Reason', 'Remarks', 'Status', 'Created Date']);
            foreach ($rows as $row) {
                fputcsv($handle, [$row->order_id, $row->customer_name, $row->product_name, $row->rating, $row->review_text, $row->complaint_reason, $row->remarks, $row->status, $row->created_date]);
            }
            fclose($handle);
        }, 'complaints.csv', ['Content-Type' => 'text/csv']);
    }

    public function updateReason(Request $request, Complaint $complaint)
    {
        $data = $request->validate([
            'complaint_reason' => ['required', 'string'],
        ]);

        $oldReason = $complaint->complaint_reason;
        if ($oldReason === $data['complaint_reason']) {
            return back()->with('success', 'Complaint reason is already up to date.');
        }

        $complaint->update([
            'complaint_reason' => $data['complaint_reason'],
            'complaint_description' => $data['complaint_reason'],
        ]);

        AuditLog::create([
            'order_id' => $complaint->order_id,
            'old_reason' => $oldReason,
            'new_reason' => $data['complaint_reason'],
            'updated_by' => auth()->user()->email ?? 'system',
            'updated_at' => now(),
        ]);

        Review::where('order_id', $complaint->order_id)->update(['complaint_reason' => $data['complaint_reason']]);
        LowRating::where('order_id', $complaint->order_id)->update(['complaint_reason' => $data['complaint_reason']]);

        return back()->with('success', 'Complaint reason updated everywhere.');
    }

    public function updateStatus(Request $request, Complaint $complaint)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in($this->statuses)],
        ]);

        $oldStatus = $complaint->status;
        $complaint->update($data);

        if ($oldStatus !== $data['status']) {
            LowRating::where('order_id', $complaint->order_id)
                ->update(['status' => $data['status'] === 'Resolved' ? 'Resolved' : 'Open']);

            AuditLog::create([
                'order_id' => $complaint->order_id,
                'old_reason' => 'Status: ' . $oldStatus,
                'new_reason' => 'Status: ' . $data['status'],
                'updated_by' => auth()->user()->email ?? 'system',
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', 'Complaint status updated.');
    }

    private function syncComplaint(Complaint $complaint): void
    {
        if ($complaint->rating === null) {
            Review::where('order_id', $complaint->order_id)->update([
                'complaint_reason' => $complaint->complaint_reason,
            ]);
            LowRating::where('order_id', $complaint->order_id)->update([
                'complaint_reason' => $complaint->complaint_reason,
            ]);

            return;
        }

        $review = Review::firstOrNew(['order_id' => $complaint->order_id]);
        $review->fill([
            'complaint_id' => $complaint->complaint_id,
            'rating' => $complaint->rating ?: 0,
            'review_comment' => $complaint->review_text,
            'review_text' => $complaint->review_text,
            'complaint_reason' => $complaint->complaint_reason,
        ]);

        if (! $review->exists) {
            $review->is_historical_resolved = false;
        }

        $review->save();

        if (in_array((int) $complaint->rating, [1, 2, 3], true)) {
            if (LowRating::where('order_id', $complaint->order_id)->where('status', 'Resolved')->exists()) {
                return;
            }

            LowRating::updateOrCreate(['order_id' => $complaint->order_id], [
                'complaint_id' => $complaint->complaint_id,
                'current_rating' => $complaint->rating,
                'complaint_reason' => $complaint->complaint_reason,
                'status' => $complaint->status === 'Resolved' ? 'Resolved' : 'Open',
            ]);

            return;
        }

        LowRating::where('order_id', $complaint->order_id)
            ->where('status', '!=', 'Resolved')
            ->update(['status' => 'Resolved']);
    }

    private function ensureOrder(string $orderId, ?string $customerName = null, ?string $productName = null): void
    {
        $customer = Customer::firstOrCreate(
            ['customer_name' => $customerName ?: 'Unknown'],
            ['mobile' => null]
        );

        Order::updateOrCreate(
            ['order_id' => $orderId],
            ['customer_id' => $customer->customer_id, 'product_name' => $productName ?: 'Unknown']
        );
    }

    private function tracking(string $orderId): ?array
    {
        $complaint = Complaint::where('order_id', $orderId)->first();

        if (! $complaint) {
            return null;
        }

        $available = ['Complaint Management'];
        if (Review::where('order_id', $orderId)->where('is_historical_resolved', false)->exists()) {
            $available[] = 'Reviews';
        }
        if (LowRating::where('order_id', $orderId)->where('status', '!=', 'Resolved')->exists()) {
            $available[] = 'Low Rating';
        }
        if (ComparisonReport::where('order_id', $orderId)->exists()) {
            $available[] = 'Reports';
        }
        if (LowRating::where('order_id', $orderId)->where('status', 'Resolved')->exists()) {
            $available[] = 'Resolved Records';
        }

        return compact('complaint', 'available');
    }
}
