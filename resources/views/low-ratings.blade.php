<x-layouts.app title="Low Rating Customers">
    <section class="card">
        <h2>Search Low Ratings</h2>
        <form class="grid-form" method="GET" action="{{ route('low-ratings') }}">
            <label>Order ID, Customer Name, or Product Name
                <input name="search" value="{{ request('search') }}">
            </label>
            <label>
                <input type="checkbox" name="include_resolved" value="1" @checked(request()->boolean('include_resolved'))>
                Include resolved records
            </label>
            <div class="actions">
                <button type="submit">Search</button>
                <a class="button ghost" href="{{ route('low-ratings') }}">Clear</a>
                <a class="button ghost" href="{{ route('low-ratings.download', request()->only('search', 'include_resolved')) }}">Download CSV</a>
            </div>
        </form>
    </section>

    @if($tracking)
        <section class="card" style="margin-top: 16px;">
            <h2>Global Order Tracking</h2>
            <p><strong>Order ID:</strong> {{ $tracking['complaint']->order_id }}</p>
            <p><strong>Customer Name:</strong> {{ $tracking['complaint']->customer_name ?? '-' }}</p>
            <p><strong>Current Rating:</strong> {{ $tracking['complaint']->rating ?? '-' }}</p>
            <p><strong>Complaint Reason:</strong> {{ $tracking['complaint']->complaint_reason ?? '-' }}</p>
            <p><strong>Available In:</strong> {{ implode(', ', $tracking['available']) }}</p>
            <p><strong>Status:</strong> {{ $tracking['complaint']->status }}</p>
        </section>
    @endif

    <section class="card" style="margin-top: 16px;">
        <h2>Ratings 3 or Below</h2>
        <table>
            <thead>
                <tr><th>Order ID</th><th>Customer</th><th>Product</th><th>Rating</th><th>Review</th><th>Complaint Reason</th><th>Status</th><th>Update Rating</th></tr>
            </thead>
            <tbody>
                @forelse($lowRatings as $lowRating)
                    <tr>
                        <td>{{ $lowRating->order_id }}</td>
                        <td>{{ $lowRating->complaint->customer_name ?? '-' }}</td>
                        <td>{{ $lowRating->complaint->product_name ?? '-' }}</td>
                        <td><span class="badge {{ $lowRating->current_rating <= 3 ? 'danger' : 'ok' }}">{{ $lowRating->current_rating }}/5</span></td>
                        <td>{{ $lowRating->complaint->review_text ?? '-' }}</td>
                        <td>{{ $lowRating->complaint_reason ?: '-' }}</td>
                        <td><span class="badge {{ $lowRating->status === 'Resolved' ? 'ok' : 'warn' }}">{{ $lowRating->status }}</span></td>
                        <td>
                            <form method="POST" action="{{ route('low-ratings.update', $lowRating) }}">
                                @csrf
                                @method('PATCH')
                                <select name="current_rating">
                                    @for($rating = 1; $rating <= 5; $rating++)
                                        <option value="{{ $rating }}" @selected((int) $lowRating->current_rating === $rating)>{{ $rating }}</option>
                                    @endfor
                                </select>
                                <button type="submit" style="margin-top: 8px;">Save</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="muted">No low rating customers found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $lowRatings->links() }}</div>
    </section>
</x-layouts.app>
