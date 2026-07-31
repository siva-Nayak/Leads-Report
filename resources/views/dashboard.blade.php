<x-layouts.app title="Dashboard">
    <div class="grid metrics">
        @foreach([
            'Total Complaints' => $metrics['total_complaints'],
            'Total Reviews' => $metrics['total_reviews'],
            'Total Low Ratings' => $metrics['total_low_ratings'],
            'Total Resolved Cases' => $metrics['total_resolved_cases'],
            'Total Open Cases' => $metrics['total_open_cases'],
        ] as $label => $value)
            <section class="card">
                <div class="metric-label">{{ $label }}</div>
                <div class="metric-value">{{ $value }}</div>
            </section>
        @endforeach
    </div>

    <section class="card" style="margin-top: 16px;">
        <h2>Global Search</h2>
        <form class="grid-form" method="GET" action="{{ route('dashboard') }}">
            <label>Order ID, CASE_ID, Customer Name, Product Name, Mobile Number, State, or Owner
                <input name="search" value="{{ request('search') }}">
            </label>
            <div class="actions">
                <button type="submit">Search</button>
                <a class="button ghost" href="{{ route('dashboard') }}">Clear</a>
                <a class="button ghost" href="{{ route('dashboard.download', request()->only('search')) }}">Download CSV</a>
            </div>
        </form>
    </section>

    @if(request('search'))
        <section class="card" style="margin-top: 16px;">
            <h2>Search Results</h2>
            <table>
                <thead>
                    <tr><th>Module</th><th>Order ID</th><th>Customer</th><th>Product</th><th>Rating</th><th>Complaint Reason</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse($searchResults as $row)
                        <tr>
                            <td>{{ $row['module'] }}</td>
                            <td>{{ $row['order_id'] }}</td>
                            <td>{{ $row['customer_name'] }}</td>
                            <td>{{ $row['product_name'] }}</td>
                            <td>{{ $row['rating'] }}</td>
                            <td>{{ $row['complaint_reason'] }}</td>
                            <td>{{ $row['status'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="muted">No matching records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @endif

    <div class="grid two" style="margin-top: 16px;">
        <section class="card">
            <h2>Recent Complaints</h2>
            <table>
                <thead>
                    <tr><th>Order</th><th>Customer</th><th>Product</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse($recentComplaints as $complaint)
                        <tr>
                            <td>{{ $complaint->order_id }}</td>
                            <td>{{ $complaint->customer_name ?? '-' }}</td>
                            <td>{{ $complaint->product_name ?? '-' }}</td>
                            <td><span class="badge warn">{{ $complaint->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="muted">No complaints yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <section class="card">
            <h2>Low Rating Customers</h2>
            <table>
                <thead>
                    <tr><th>Order</th><th>Customer</th><th>Rating</th></tr>
                </thead>
                <tbody>
                    @forelse($lowRatings as $lowRating)
                        <tr>
                            <td>{{ $lowRating->order_id }}</td>
                            <td>{{ $lowRating->complaint->customer_name ?? '-' }}</td>
                            <td><span class="badge danger">{{ $lowRating->current_rating }}/5</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="muted">No low ratings found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>

    <section class="card" style="margin-top: 16px;">
        <h2>Dashboard Data</h2>
        <table>
            <thead>
                <tr><th>Module</th><th>Order ID</th><th>Customer</th><th>Product</th><th>Rating</th><th>Complaint Reason</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($dashboardRows as $row)
                    <tr>
                        <td>{{ $row['module'] }}</td>
                        <td>{{ $row['order_id'] }}</td>
                        <td>{{ $row['customer_name'] }}</td>
                        <td>{{ $row['product_name'] }}</td>
                        <td>{{ $row['rating'] }}</td>
                        <td>{{ $row['complaint_reason'] }}</td>
                        <td>{{ $row['status'] }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted">No dashboard records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-layouts.app>
