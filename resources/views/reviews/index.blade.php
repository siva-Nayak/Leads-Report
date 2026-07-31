<x-layouts.app title="Customer Reviews">
    <section class="card">
        <h2>Search Reviews</h2>
        <form class="grid-form" method="GET" action="{{ route('reviews.index') }}">
            <label>Order ID, Customer Name, or Product Name
                <input name="search" value="{{ request('search') }}">
            </label>
            <div class="actions">
                <button type="submit">Search</button>
                <a class="button ghost" href="{{ route('reviews.index') }}">Clear</a>
                <a class="button ghost" href="{{ route('reviews.download', request()->only('search')) }}">Download CSV</a>
            </div>
        </form>
    </section>

    <section class="card" style="margin-top: 16px;">
        <h2>Add Review</h2>
        <form class="grid-form" method="POST" action="{{ route('reviews.store') }}">
            @csrf
            <label>Customer Name
                <input name="customer_name" value="{{ old('customer_name') }}" required>
            </label>
            <label>Mobile
                <input name="mobile" value="{{ old('mobile') }}">
            </label>
            <label>Order ID
                <input name="order_id" value="{{ old('order_id') }}" required>
            </label>
            <label>Product Name
                <input name="product_name" value="{{ old('product_name') }}" required>
            </label>
            <label>Rating
                <select name="rating" required>
                    @for($rating = 5; $rating >= 1; $rating--)
                        <option value="{{ $rating }}">{{ $rating }}</option>
                    @endfor
                </select>
            </label>
            <label class="span-2">Review Text
                <textarea name="review_comment">{{ old('review_comment') }}</textarea>
            </label>
            <button type="submit">Add Review</button>
        </form>
    </section>

    <section class="card" style="margin-top: 16px;">
        <h2>Reviews</h2>
        <table>
            <thead>
                <tr><th>Order ID</th><th>Customer</th><th>Product</th><th>Rating</th><th>Review Text</th><th>Complaint Reason</th><th>Created Date</th></tr>
            </thead>
            <tbody>
                @forelse($reviews as $review)
                    <tr>
                        <td>{{ $review->order_id }}</td>
                        <td>{{ $review->complaint->customer_name ?? $review->order->customer->customer_name ?? '-' }}</td>
                        <td>{{ $review->complaint->product_name ?? $review->order->product_name ?? '-' }}</td>
                        <td><span class="badge {{ $review->rating <= 3 ? 'danger' : 'ok' }}">{{ $review->rating }}/5</span></td>
                        <td>{{ $review->review_text ?: $review->review_comment ?: '-' }}</td>
                        <td>{{ $review->complaint_reason ?: '-' }}</td>
                        <td>{{ optional($review->created_at)->format('d-m-Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted">No reviews found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $reviews->links() }}</div>
    </section>
</x-layouts.app>
