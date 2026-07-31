<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Complaint;
use App\Models\ComparisonReport;
use App\Models\Customer;
use App\Models\LowRating;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $reviews = Review::query()
            ->with('order.customer')
            ->where('is_historical_resolved', false)
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $reviews->where(function ($query) use ($search) {
                $query->where('reviews.order_id', 'like', "%{$search}%")
                    ->orWhereHas('order', fn ($order) => $order->where('product_name', 'like', "%{$search}%"))
                    ->orWhereHas('order.customer', fn ($customer) => $customer->where('customer_name', 'like', "%{$search}%"))
                    ->orWhereHas('complaint', fn ($complaint) => $complaint
                        ->where('customer_name', 'like', "%{$search}%")
                        ->orWhere('product_name', 'like', "%{$search}%"));
            });
        }

        return view('reviews.index', [
            'reviews' => $reviews->paginate(10)->withQueryString(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'mobile' => ['nullable', 'string', 'max:30'],
            'order_id' => ['required', 'string', 'max:80'],
            'product_name' => ['required', 'string', 'max:255'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'review_comment' => ['nullable', 'string'],
        ]);

        $customer = Customer::firstOrCreate(
            ['customer_name' => $data['customer_name'], 'mobile' => $data['mobile']],
            ['customer_name' => $data['customer_name'], 'mobile' => $data['mobile']]
        );

        Order::updateOrCreate(
            ['order_id' => $data['order_id']],
            ['customer_id' => $customer->customer_id, 'product_name' => $data['product_name']]
        );

        $complaint = Complaint::updateOrCreate(['order_id' => $data['order_id']], [
            'customer_name' => $data['customer_name'],
            'product_name' => $data['product_name'],
            'rating' => $data['rating'],
            'review_text' => $data['review_comment'],
            'complaint_reason' => Complaint::where('order_id', $data['order_id'])->value('complaint_reason') ?: 'Review follow-up',
            'complaint_description' => Complaint::where('order_id', $data['order_id'])->value('complaint_reason') ?: 'Review follow-up',
            'created_date' => now()->toDateString(),
            'status' => $data['rating'] <= 3 ? 'Open' : 'Resolved',
        ]);

        Review::updateOrCreate(['order_id' => $data['order_id']], [
            'complaint_id' => $complaint->complaint_id,
            'order_id' => $data['order_id'],
            'rating' => $data['rating'],
            'review_comment' => $data['review_comment'],
            'review_text' => $data['review_comment'],
            'complaint_reason' => $complaint->complaint_reason,
            'is_historical_resolved' => false,
        ]);

        if ($data['rating'] <= 3) {
            LowRating::updateOrCreate(['order_id' => $data['order_id']], [
                'complaint_id' => $complaint->complaint_id,
                'current_rating' => $data['rating'],
                'complaint_reason' => $complaint->complaint_reason,
                'status' => 'Open',
            ]);
        }

        return back()->with('success', 'Review added successfully.');
    }

    public function download(Request $request)
    {
        $reviews = Review::with('complaint')
            ->where('is_historical_resolved', false)
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request) {
                $search = $request->search;
                $query->where('reviews.order_id', 'like', "%{$search}%")
                    ->orWhereHas('complaint', fn ($complaint) => $complaint
                        ->where('customer_name', 'like', "%{$search}%")
                        ->orWhere('product_name', 'like', "%{$search}%"));
            }))
            ->latest()
            ->get();

        return response()->streamDownload(function () use ($reviews) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Order ID', 'Customer Name', 'Product Name', 'Rating', 'Review Text', 'Complaint Reason', 'Created Date']);
            foreach ($reviews as $review) {
                $complaint = Complaint::where('order_id', $review->order_id)->first();
                fputcsv($handle, [
                    $review->order_id,
                    $review->complaint->customer_name ?? $review->order->customer->customer_name ?? '',
                    $review->complaint->product_name ?? $review->order->product_name ?? '',
                    $review->rating,
                    $review->review_text ?: $review->review_comment,
                    $review->complaint_reason,
                    $review->created_at,
                ]);
            }
            fclose($handle);
        }, 'reviews.csv', ['Content-Type' => 'text/csv']);
    }

    public function lowRatings(Request $request)
    {
        $lowRatings = LowRating::with('complaint')->latest();

        if (! $request->boolean('include_resolved')) {
            $lowRatings->where('status', '!=', 'Resolved');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $lowRatings->where(function ($query) use ($search) {
                $query->where('order_id', 'like', "%{$search}%")
                    ->orWhereHas('complaint', fn ($complaint) => $complaint
                        ->where('customer_name', 'like', "%{$search}%")
                        ->orWhere('product_name', 'like', "%{$search}%"));
            });
        }

        return view('low-ratings', [
            'lowRatings' => $lowRatings->paginate(10)->withQueryString(),
            'tracking' => $request->filled('search') ? $this->tracking($request->search) : null,
        ]);
    }

    public function updateLowRating(Request $request, LowRating $lowRating)
    {
        $data = $request->validate([
            'current_rating' => ['required', 'integer', 'between:1,5'],
        ]);

        $oldRating = $lowRating->current_rating;
        $newRating = (int) $data['current_rating'];
        $status = $newRating <= 3 ? 'Open' : 'Resolved';

        $lowRating->update([
            'current_rating' => $newRating,
            'status' => $status,
        ]);

        Complaint::where('order_id', $lowRating->order_id)->update([
            'rating' => $newRating,
            'status' => $status,
        ]);

        if ($newRating > 3) {
            Review::where('order_id', $lowRating->order_id)->update([
                'rating' => $newRating,
                'is_historical_resolved' => true,
            ]);

            ComparisonReport::where('order_id', $lowRating->order_id)->delete();
        }

        AuditLog::create([
            'order_id' => $lowRating->order_id,
            'old_reason' => 'Rating: ' . $oldRating,
            'new_reason' => 'Rating: ' . $newRating,
            'updated_by' => auth()->user()->email ?? 'system',
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Rating updated and low-rating status synchronized.');
    }

    public function lowRatingsDownload(Request $request)
    {
        $rows = LowRating::with('complaint')
            ->when(! $request->boolean('include_resolved'), fn ($query) => $query->where('status', '!=', 'Resolved'))
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request) {
                $search = $request->search;
                $query->where('order_id', 'like', "%{$search}%")
                    ->orWhereHas('complaint', fn ($complaint) => $complaint
                        ->where('customer_name', 'like', "%{$search}%")
                        ->orWhere('product_name', 'like', "%{$search}%"));
            }))
            ->latest()
            ->get();

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Order ID', 'Customer Name', 'Product Name', 'Rating', 'Review', 'Complaint Reason', 'Status']);
            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->order_id,
                    $row->complaint->customer_name ?? '',
                    $row->complaint->product_name ?? '',
                    $row->current_rating,
                    $row->complaint->review_text ?? '',
                    $row->complaint_reason,
                    $row->status,
                ]);
            }
            fclose($handle);
        }, 'low-ratings.csv', ['Content-Type' => 'text/csv']);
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
        if (Review::where('order_id', $complaint->order_id)->where('is_historical_resolved', false)->exists()) {
            $available[] = 'Reviews';
        }
        if (LowRating::where('order_id', $complaint->order_id)->where('status', '!=', 'Resolved')->exists()) {
            $available[] = 'Low Rating';
        }
        if (ComparisonReport::where('order_id', $complaint->order_id)->exists()) {
            $available[] = 'Reports';
        }
        if (LowRating::where('order_id', $complaint->order_id)->where('status', 'Resolved')->exists()) {
            $available[] = 'Resolved Records';
        }

        return compact('complaint', 'available');
    }
}
