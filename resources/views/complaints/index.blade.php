<x-layouts.app title="Complaint Management">
    <section class="card">
        <h2>Upload CSV / Excel</h2>
        <form class="grid-form" method="POST" action="{{ route('complaints.upload') }}" enctype="multipart/form-data">
            @csrf
            <label>BSD Fitness Solutions File
                <input type="file" name="upload_file" accept=".csv,.txt,.xlsx,.xlsm" required>
            </label>
            <button type="submit">Upload</button>
            <a class="button ghost" href="{{ route('complaints.download') }}">Download CSV</a>
        </form>
    </section>

    <section class="card" style="margin-top: 16px;">
        <h2>Manual Complaint Creation</h2>
        <form class="grid-form" method="POST" action="{{ route('complaints.store') }}">
            @csrf
            <label>Order ID
                <input name="order_id" value="{{ old('order_id') }}" required>
            </label>
            <label class="span-2">Complaint Reason
                <textarea name="complaint_reason" required>{{ old('complaint_reason') }}</textarea>
            </label>
            <label class="span-2">Remarks
                <textarea name="remarks">{{ old('remarks') }}</textarea>
            </label>
            <button type="submit">Add Complaint</button>
        </form>
    </section>

    <section class="card" style="margin-top: 16px;">
        <h2>Search and Filter</h2>
        <form class="grid-form" method="GET" action="{{ route('complaints.index') }}">
            <label>Search by Order ID
                <input name="order_id" value="{{ request('order_id') }}">
            </label>
            <label>Filter by Status
                <select name="status">
                    <option value="">All</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </label>
            <div class="actions">
                <button type="submit">Search</button>
                <a class="button ghost" href="{{ route('complaints.index') }}">Clear</a>
            </div>
        </form>
    </section>

    @if($tracking)
        <section class="card" style="margin-top: 16px;">
            <h2>Global Order Tracking</h2>
            <p><strong>Order ID:</strong> {{ $tracking['complaint']->order_id }}</p>
            <p><strong>Customer Name:</strong> {{ $tracking['complaint']->customer_name ?? '-' }}</p>
            <p><strong>Product Name:</strong> {{ $tracking['complaint']->product_name ?? '-' }}</p>
            <p><strong>Current Rating:</strong> {{ $tracking['complaint']->rating ?? '-' }}</p>
            <p><strong>Complaint Reason:</strong> {{ $tracking['complaint']->complaint_reason ?? '-' }}</p>
            <p><strong>Status:</strong> {{ $tracking['complaint']->status }}</p>
            <p><strong>Available In:</strong> {{ implode(', ', $tracking['available']) }}</p>
        </section>
    @endif

    <section class="card" style="margin-top: 16px;">
        <h2>Complaints</h2>
        <table>
            <thead>
                <tr><th>Order</th><th>Customer</th><th>Product</th><th>Rating</th><th>Reason</th><th>Status</th><th>Update</th></tr>
            </thead>
            <tbody>
                @forelse($complaints as $complaint)
                    <tr>
                        <td>{{ $complaint->order_id }}</td>
                        <td>{{ $complaint->customer_name ?? '-' }}</td>
                        <td>{{ $complaint->product_name ?? '-' }}</td>
                        <td>{{ $complaint->rating ?? '-' }}</td>
                        <td>
                            <form method="POST" action="{{ route('complaints.reason', $complaint) }}">
                                @csrf
                                @method('PATCH')
                                <textarea name="complaint_reason" required>{{ $complaint->complaint_reason ?: $complaint->complaint_description }}</textarea>
                                <button type="submit" style="margin-top: 8px;">Update Reason</button>
                            </form>
                        </td>
                        <td><span class="badge warn">{{ $complaint->status }}</span></td>
                        <td>
                            <form method="POST" action="{{ route('complaints.status', $complaint) }}">
                                @csrf
                                @method('PATCH')
                                <select name="status">
                                    @foreach($statuses as $status)
                                        <option value="{{ $status }}" @selected($complaint->status === $status)>{{ $status }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" style="margin-top: 8px;">Update Status</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted">No complaints found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $complaints->links() }}</div>
    </section>
</x-layouts.app>
