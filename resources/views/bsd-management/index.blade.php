<x-layouts.app title="BSD Complaint & State Allocation">
    <section class="card">
        <h2>Upload BSD CSV / Excel</h2>
        <form class="grid-form" method="POST" action="{{ route('bsd-management.upload') }}" enctype="multipart/form-data">
            @csrf
            <label>BSD File
                <input type="file" name="upload_file" accept=".csv,.txt,.xlsx,.xlsm" required>
            </label>
            <div class="actions">
                <button type="submit">Upload</button>
                <a class="button ghost" href="{{ route('bsd-management.sample') }}">Sample CSV</a>
                <a class="button ghost" href="{{ route('bsd-management.download', request()->only(['date', 'search'])) }}">Download CSV</a>
            </div>
        </form>
    </section>

    <section class="card" style="margin-top: 16px;">
        <h2>Accepted Header Row</h2>
        <div style="overflow-x: auto;">
            <table style="min-width: 2200px;">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Complaint Type</th>
                        <th>Incident Aging</th>
                        <th>Repeat Count</th>
                        <th>BSD Vendor</th>
                        <th>Brand</th>
                        <th>BSD Vendor ID</th>
                        <th>CASE_ID</th>
                        <th>Client Order ID</th>
                        <th>Product</th>
                        <th>Purchase Date</th>
                        <th>First Name</th>
                        <th>State</th>
                        <th>City</th>
                        <th>Mobile Number</th>
                        <th>Service Promise Date</th>
                        <th>Partner Acknowledged On</th>
                        <th>Ageing</th>
                        <th>Dependency</th>
                        <th>Call Status</th>
                        <th>Closure Date</th>
                        <th>Issue Details</th>
                        <th>Replacement Status</th>
                        <th>Brand Comments</th>
                        <th>Bucket</th>
                        <th>5SC</th>
                        <th>Contact</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>01-Jul-2026</td>
                        <td>Installation Delay</td>
                        <td>2</td>
                        <td>0</td>
                        <td>Vendor A</td>
                        <td>Kinetiq</td>
                        <td>BSD001</td>
                        <td>CASE12345</td>
                        <td>OD123456789</td>
                        <td>Treadmill X1</td>
                        <td>15-Jun-2026</td>
                        <td>Rahul</td>
                        <td>Tamil Nadu</td>
                        <td>Chennai</td>
                        <td>9876543210</td>
                        <td>03-Jul-2026</td>
                        <td>01-Jul-2026 10:30</td>
                        <td>2</td>
                        <td>Brand dependency</td>
                        <td>Connected</td>
                        <td></td>
                        <td>Customer reported delayed installation.</td>
                        <td>Pending</td>
                        <td>Waiting for brand confirmation</td>
                        <td>Open</td>
                        <td>5SC Chennai</td>
                        <td>Reached</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="card" style="margin-top: 16px;">
        <h2>Search and Date Filter</h2>
        <form class="grid-form" method="GET" action="{{ route('bsd-management.index') }}">
            <label>Date
                <input type="date" name="date" value="{{ request('date') }}">
            </label>
            <label class="span-2">CASE_ID, Client Order ID, Mobile Number, Customer Name, State, or Owner
                <input name="search" value="{{ request('search') }}">
            </label>
            <div class="actions">
                <button type="submit">Search</button>
                <a class="button ghost" href="{{ route('bsd-management.index') }}">Clear</a>
            </div>
        </form>
    </section>

    <section class="card" style="margin-top: 16px;">
        <h2>BSD Management Records</h2>
        <div style="overflow-x: auto;">
            <table style="min-width: 2600px;">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Complaint Type</th>
                        <th>Incident Aging</th>
                        <th>Repeat Count</th>
                        <th>BSD Vendor</th>
                        <th>Brand</th>
                        <th>BSD Vendor ID</th>
                        <th>CASE_ID</th>
                        <th>Client Order ID</th>
                        <th>Product</th>
                        <th>Purchase Date</th>
                        <th>First Name</th>
                        <th>State</th>
                        <th>City</th>
                        <th>Mobile Number</th>
                        <th>Service Promise Date</th>
                        <th>Partner Acknowledged On</th>
                        <th>Ageing</th>
                        <th>Owner</th>
                        <th>Dependency</th>
                        <th>Call Status</th>
                        <th>Closure Date</th>
                        <th>Issue Details</th>
                        <th>Replacement Status</th>
                        <th>Brand Comments</th>
                        <th>Bucket</th>
                        <th>5SC</th>
                        <th>Contact</th>
                        <th>Update</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $record)
                        <tr>
                            <td>{{ optional($record->date)->format('d-M-Y') }}</td>
                            <td>{{ $record->complaint_type }}</td>
                            <td>{{ $record->incident_aging }}</td>
                            <td>{{ $record->repeat_count }}</td>
                            <td>{{ $record->bsd_vendor }}</td>
                            <td>{{ $record->brand }}</td>
                            <td>{{ $record->bsd_vendor_id }}</td>
                            <td>{{ $record->case_id }}</td>
                            <td>{{ $record->client_order_id }}</td>
                            <td>{{ $record->product }}</td>
                            <td>{{ optional($record->purchase_date)->format('d-M-Y') }}</td>
                            <td>{{ $record->first_name }}</td>
                            <td>{{ $record->state }}</td>
                            <td>{{ $record->city }}</td>
                            <td><input form="bsd-update-{{ $record->id }}" name="mobile_number" value="{{ $record->mobile_number ?: $record->mobile_phone }}"></td>
                            <td>{{ optional($record->service_promise_date)->format('d-M-Y') }}</td>
                            <td>{{ optional($record->partner_acknowledged_on)->format('d-M-Y H:i') }}</td>
                            <td>{{ $record->ageing }}</td>
                            <td><span class="badge">{{ $record->owner ?: 'Unassigned' }}</span></td>
                            <td><input form="bsd-update-{{ $record->id }}" name="dependency" value="{{ $record->dependency }}"></td>
                            <td><input form="bsd-update-{{ $record->id }}" name="call_status" value="{{ $record->call_status }}"></td>
                            <td><input form="bsd-update-{{ $record->id }}" type="date" name="closure_date" value="{{ optional($record->closure_date)->toDateString() }}"></td>
                            <td>{{ $record->issue_details }}</td>
                            <td>{{ $record->replacement_status }}</td>
                            <td><textarea form="bsd-update-{{ $record->id }}" name="brand_comments">{{ $record->brand_comments }}</textarea></td>
                            <td>{{ $record->bucket }}</td>
                            <td>{{ $record->five_sc }}</td>
                            <td><input form="bsd-update-{{ $record->id }}" name="contact" value="{{ $record->contact }}"></td>
                            <td>
                                <form id="bsd-update-{{ $record->id }}" method="POST" action="{{ route('bsd-management.update', $record) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit">Update</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="29" class="muted">No BSD records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $records->links() }}</div>
    </section>
</x-layouts.app>
