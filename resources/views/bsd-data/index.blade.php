<x-layouts.app title="BSD Data">
    <style>
        .bsd-toolbar {
            padding: 14px 16px;
        }

        .bsd-toolbar h2,
        .bsd-table-card h2 {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .bsd-filter-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(150px, 1fr)) auto;
            gap: 10px;
            align-items: end;
        }

        .bsd-filter-grid label {
            font-size: 12px;
        }

        .bsd-filter-grid input,
        .bsd-filter-grid select {
            min-height: 38px;
            padding: 8px 10px;
            border-radius: 7px;
            font-size: 13px;
        }

        .bsd-actions {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
            flex-wrap: wrap;
        }

        .bsd-actions button,
        .bsd-actions .button {
            min-height: 38px;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 13px;
            white-space: nowrap;
        }

        .bsd-meta {
            display: flex;
            gap: 12px;
            align-items: center;
            justify-content: space-between;
            margin-top: 12px;
            color: var(--muted);
            font-size: 13px;
        }

        .bsd-table-card {
            padding: 14px 16px;
        }

        .bsd-table-head {
            display: flex;
            gap: 12px;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .bsd-table-wrap {
            overflow: auto;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #fff;
        }

        .bsd-table {
            min-width: 2850px;
            font-size: 13px;
        }

        .bsd-table th,
        .bsd-table td {
            padding: 10px 12px;
            vertical-align: middle;
            border-bottom-color: #eef2f6;
        }

        .bsd-table th {
            position: sticky;
            top: 0;
            z-index: 1;
            background: #f8fafc;
            color: #475569;
            font-size: 11px;
            letter-spacing: 0;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .bsd-table tbody tr:hover {
            background: #f8fbff;
        }

        .bsd-table .wrap {
            max-width: 170px;
            white-space: normal;
            overflow-wrap: anywhere;
            line-height: 1.3;
        }

        .bsd-table .nowrap {
            white-space: nowrap;
        }

        .bsd-table input,
        .bsd-table textarea {
            min-width: 110px;
            min-height: 34px;
            padding: 7px 9px;
            border-radius: 7px;
            font-size: 13px;
        }

        .bsd-table textarea {
            min-height: 38px;
            max-height: 80px;
        }

        .bsd-table .button,
        .bsd-table button {
            min-height: 34px;
            padding: 7px 11px;
            border-radius: 8px;
            font-size: 13px;
        }

        .bsd-chip {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 4px 8px;
            background: #eef2ff;
            color: #3730a3;
            font-size: 12px;
            line-height: 1;
            white-space: nowrap;
        }

        .bsd-pager {
            display: flex;
            gap: 12px;
            align-items: center;
            justify-content: space-between;
            margin: 12px 0;
            color: var(--muted);
            font-size: 13px;
        }

        .bsd-page-actions {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .bsd-page-link,
        .bsd-page-disabled {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 36px;
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid var(--line);
            background: #eef2ff;
            color: #312e81;
            font-size: 13px;
        }

        .bsd-page-link:hover {
            background: #e0e7ff;
        }

        .bsd-page-disabled {
            background: #f8fafc;
            color: #94a3b8;
        }

        @media (max-width: 1100px) {
            .bsd-filter-grid {
                grid-template-columns: repeat(2, minmax(180px, 1fr));
            }

            .bsd-actions {
                justify-content: flex-start;
            }
        }

        @media (max-width: 640px) {
            .bsd-filter-grid {
                grid-template-columns: 1fr;
            }

            .bsd-table-head,
            .bsd-pager,
            .bsd-meta {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    @php
        $showingText = $records->total() > 0
            ? 'Showing ' . $records->firstItem() . '-' . $records->lastItem() . ' of ' . $records->total() . ' records'
            : 'No records found';
    @endphp

    <section class="card bsd-toolbar">
        <h2>Filters</h2>
        <form class="bsd-filter-grid" method="GET" action="{{ route('bsd-data.index') }}">
            <label>Date
                <input type="date" name="date" value="{{ request('date') }}">
            </label>
            <label>State
                <select name="state">
                    <option value="">All States</option>
                    @foreach($states as $state)
                        <option value="{{ $state }}" @selected(request('state') === $state)>{{ $state }}</option>
                    @endforeach
                </select>
            </label>
            <label>Owner
                <select name="owner">
                    <option value="">All Owners</option>
                    @foreach($owners as $owner)
                        <option value="{{ $owner }}" @selected(request('owner') === $owner)>{{ $owner }}</option>
                    @endforeach
                </select>
            </label>
            <label>CASE_ID
                <input name="case_id" value="{{ request('case_id') }}">
            </label>
            <label>Client Order ID
                <input name="client_order_id" value="{{ request('client_order_id') }}">
            </label>
            <div class="bsd-actions">
                <button type="submit">Search</button>
                <a class="button ghost" href="{{ route('bsd-data.index') }}">Clear</a>
                <a class="button ghost" href="{{ route('bsd-data.download', request()->only(['date', 'state', 'owner', 'case_id', 'client_order_id'])) }}">Download CSV</a>
                <button type="button" onclick="document.getElementById('mobile-dialog').showModal()">Update Mobile Number</button>
            </div>
        </form>
        <div class="bsd-meta">
            <span>Latest upload: {{ $latestUpload ? $latestUpload->format('d-M-Y H:i') : 'No BSD upload found' }}</span>
            <span>{{ $showingText }}</span>
        </div>
    </section>

    <dialog id="mobile-dialog" style="border: 1px solid var(--line); border-radius: 8px; padding: 0; width: min(440px, calc(100% - 32px));">
        <section class="card" style="border: 0;">
            <h2>Update Mobile Number</h2>
            <form class="grid-form" method="POST" action="{{ route('bsd-data.mobile-number') }}">
                @csrf
                <label>Order ID / CASE_ID
                    <input name="order_id" required>
                </label>
                <label>Mobile Number
                    <input name="mobile_number" required>
                </label>
                <div class="actions">
                    <button type="submit">Save</button>
                    <button class="ghost" type="button" onclick="document.getElementById('mobile-dialog').close()">Cancel</button>
                </div>
            </form>
        </section>
    </dialog>

    <section class="card bsd-table-card" style="margin-top: 16px;">
        <div class="bsd-table-head">
            <h2>Latest BSD Data</h2>
            <span class="bsd-chip">{{ $showingText }}</span>
        </div>

        <div class="bsd-pager">
            <span>Page {{ $records->currentPage() }} of {{ $records->lastPage() }}</span>
            <div class="bsd-page-actions">
                @if($records->onFirstPage())
                    <span class="bsd-page-disabled">Previous Page</span>
                @else
                    <a class="bsd-page-link" href="{{ $records->previousPageUrl() }}">Previous Page</a>
                @endif

                @if($records->hasMorePages())
                    <a class="bsd-page-link" href="{{ $records->nextPageUrl() }}">Next Page</a>
                @else
                    <span class="bsd-page-disabled">Next Page</span>
                @endif
            </div>
        </div>

        <div class="bsd-table-wrap">
            <table class="bsd-table">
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
                            <td class="nowrap">{{ optional($record->date)->format('d-M-Y') }}</td>
                            <td class="wrap">{{ $record->complaint_type }}</td>
                            <td>{{ $record->incident_aging }}</td>
                            <td>{{ $record->repeat_count }}</td>
                            <td class="nowrap">{{ $record->bsd_vendor }}</td>
                            <td class="nowrap">{{ $record->brand }}</td>
                            <td class="nowrap">{{ $record->bsd_vendor_id }}</td>
                            <td class="wrap">{{ $record->case_id }}</td>
                            <td class="nowrap">{{ $record->client_order_id }}</td>
                            <td class="nowrap">{{ $record->product }}</td>
                            <td class="nowrap">{{ optional($record->purchase_date)->format('d-M-Y') }}</td>
                            <td class="nowrap">{{ $record->first_name }}</td>
                            <td class="wrap">{{ $record->state }}</td>
                            <td class="nowrap">{{ $record->city }}</td>
                            <td><input form="bsd-data-update-{{ $record->id }}" name="mobile_number" value="{{ $record->mobile_number ?: $record->mobile_phone }}"></td>
                            <td class="nowrap">{{ optional($record->service_promise_date)->format('d-M-Y') }}</td>
                            <td class="nowrap">{{ optional($record->partner_acknowledged_on)->format('d-M-Y H:i') }}</td>
                            <td>{{ $record->ageing }}</td>
                            <td><span class="bsd-chip">{{ $record->owner ?: 'Unassigned' }}</span></td>
                            <td><input form="bsd-data-update-{{ $record->id }}" name="dependency" value="{{ $record->dependency }}"></td>
                            <td><input form="bsd-data-update-{{ $record->id }}" name="call_status" value="{{ $record->call_status }}"></td>
                            <td><input form="bsd-data-update-{{ $record->id }}" type="date" name="closure_date" value="{{ optional($record->closure_date)->toDateString() }}"></td>
                            <td class="wrap">{{ $record->issue_details }}</td>
                            <td class="wrap">{{ $record->replacement_status }}</td>
                            <td><textarea form="bsd-data-update-{{ $record->id }}" name="brand_comments">{{ $record->brand_comments }}</textarea></td>
                            <td class="nowrap">{{ $record->bucket }}</td>
                            <td class="nowrap">{{ $record->five_sc }}</td>
                            <td><input form="bsd-data-update-{{ $record->id }}" name="contact" value="{{ $record->contact }}"></td>
                            <td>
                                <form id="bsd-data-update-{{ $record->id }}" method="POST" action="{{ route('bsd-management.update', $record) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit">Update</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="29" class="muted">No BSD data found for the latest upload.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bsd-pager">
            <span>Page {{ $records->currentPage() }} of {{ $records->lastPage() }}</span>
            <div class="bsd-page-actions">
                @if($records->onFirstPage())
                    <span class="bsd-page-disabled">Previous Page</span>
                @else
                    <a class="bsd-page-link" href="{{ $records->previousPageUrl() }}">Previous Page</a>
                @endif

                @if($records->hasMorePages())
                    <a class="bsd-page-link" href="{{ $records->nextPageUrl() }}">Next Page</a>
                @else
                    <span class="bsd-page-disabled">Next Page</span>
                @endif
            </div>
        </div>
    </section>
</x-layouts.app>
