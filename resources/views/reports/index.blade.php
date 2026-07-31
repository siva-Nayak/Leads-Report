<x-layouts.app title="Reports">
    <section class="card">
        <h2>Comparison Report</h2>
        <form class="grid-form" method="POST" action="{{ route('reports.compare') }}" enctype="multipart/form-data">
            @csrf
            <label>Original Rating File
                <input type="file" name="old_file" accept=".csv,.txt,.xlsx,.xlsm" required>
            </label>
            <label>Updated Rating File
                <input type="file" name="new_file" accept=".csv,.txt,.xlsx,.xlsm" required>
            </label>
            <button type="submit">Compare</button>
        </form>
    </section>

    <section class="card" style="margin-top: 16px;">
        <h2>Search Reports</h2>
        <form class="grid-form" method="GET" action="{{ route('reports.index') }}">
            <label>Order ID, Customer Name, or Product Name
                <input name="search" value="{{ request('search') }}">
            </label>
            <div class="actions">
                <button type="submit">Search</button>
                <a class="button ghost" href="{{ route('reports.index') }}">Clear</a>
                <a class="button ghost" href="{{ route('reports.download', array_merge(request()->only('search'), ['format' => 'csv'])) }}">Download CSV</a>
                <a class="button ghost" href="{{ route('reports.download', array_merge(request()->only('search'), ['format' => 'excel'])) }}">Download Excel</a>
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

    <div class="grid metrics" style="margin-top: 16px;">
        @foreach([
            'Total Records Compared' => $summary['total'],
            'Improved Ratings Count' => $summary['improved'],
            'No Change Count' => $summary['no_change'],
            'Rating Improvement Percentage' => $summary['improvement_percentage'] . '%',
        ] as $label => $value)
            <section class="card">
                <div class="metric-label">{{ $label }}</div>
                <div class="metric-value">{{ $value }}</div>
            </section>
        @endforeach
    </div>

    <section class="card" style="margin-top: 16px;">
        <h2>Before vs After Comparison</h2>
        <table>
            <thead>
                <tr><th>Order ID</th><th>Customer</th><th>Product</th><th>Old Rating</th><th>New Rating</th><th>Graph</th><th>Complaint Reason</th><th>Summary</th></tr>
            </thead>
            <tbody>
                @forelse($reports as $report)
                    @php
                        $oldWidth = max(0, min(100, ((int) $report->old_rating) * 20));
                        $newWidth = max(0, min(100, ((int) $report->new_rating) * 20));
                        $reason = \App\Models\Complaint::where('order_id', $report->order_id)->value('complaint_reason');
                    @endphp
                    <tr>
                        <td>{{ $report->order_id }}</td>
                        <td>{{ $report->customer_name ?? '-' }}</td>
                        <td>{{ $report->product_name ?? '-' }}</td>
                        <td>{{ $report->old_rating ?? '-' }}</td>
                        <td>{{ $report->new_rating ?? '-' }}</td>
                        <td>
                            <div style="background:#eef2f7;height:8px;margin-bottom:4px;"><div style="background:#ef4444;height:8px;width:{{ $oldWidth }}%;"></div></div>
                            <div style="background:#eef2f7;height:8px;"><div style="background:#16a34a;height:8px;width:{{ $newWidth }}%;"></div></div>
                        </td>
                        <td>{{ $reason ?: '-' }}</td>
                        <td>{{ $report->difference > 0 ? 'Improved by ' . $report->difference : 'No change' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="muted">No comparison reports found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $reports->links() }}</div>
    </section>
</x-layouts.app>
