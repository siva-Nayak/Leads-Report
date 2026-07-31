<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\BsdManagementRecord;
use App\Services\BsdSpreadsheetReader;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class BsdManagementController extends Controller
{
    private array $sampleHeaders = [
        'Date',
        'Complaint Type',
        'Incident Aging',
        'Repeat Count',
        'BSD Vendor',
        'Brand',
        'BSD Vendor ID',
        'CASE_ID',
        'Client Order ID',
        'Product',
        'Purchase Date',
        'First Name',
        'State',
        'City',
        'Mobile Number',
        'Service Promise Date',
        'Partner Acknowledged On',
        'Ageing',
        'Dependency',
        'Call Status',
        'Closure Date',
        'Issue Details',
        'Replacement Status',
        'Brand Comments',
        'Bucket',
        '5SC',
        'Contact',
    ];

    private array $editableFields = [
        'mobile_number' => 'Mobile Number',
        'dependency' => 'Dependency',
        'call_status' => 'Call Status',
        'closure_date' => 'Closure Date',
        'brand_comments' => 'Brand Comments',
        'contact' => 'Contact',
    ];

    public function index(Request $request)
    {
        $records = $this->filteredRecords($request)
            ->orderByDesc('uploaded_at')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('bsd-management.index', [
            'records' => $records,
            'editableFields' => $this->editableFields,
        ]);
    }

    public function upload(Request $request, BsdSpreadsheetReader $reader)
    {
        $request->validate([
            'upload_file' => ['required', 'file', 'mimes:csv,txt,xlsx,xlsm'],
        ]);

        $file = $request->file('upload_file');

        try {
            $containsHeaders = $reader->containsBsdHeaders($file);
        } catch (\RuntimeException $exception) {
            return back()->withErrors(['upload_file' => $exception->getMessage()]);
        }

        if (! $containsHeaders) {
            return back()->withErrors(['upload_file' => 'The uploaded file does not contain BSD headers.']);
        }

        $imported = 0;
        $uploadedAt = now();

        foreach ($reader->normalizedRecords($file, $uploadedAt) as $record) {
            BsdManagementRecord::updateOrCreate(['case_id' => $record['case_id']], $record);
            $imported++;
        }

        return back()->with('success', "{$imported} BSD records imported successfully.");
    }

    public function update(Request $request, BsdManagementRecord $bsdManagementRecord)
    {
        $data = $request->validate([
            'dependency' => ['nullable', 'string', 'max:255'],
            'call_status' => ['nullable', 'string', 'max:255'],
            'closure_date' => ['nullable', 'date'],
            'brand_comments' => ['nullable', 'string'],
            'contact' => ['nullable', 'string', 'max:255'],
            'mobile_number' => ['nullable', 'string', 'max:30'],
        ]);

        $changes = [];
        foreach ($this->editableFields as $field => $label) {
            $newValue = $data[$field] ?? null;
            $oldValue = $bsdManagementRecord->{$field};

            if ($field === 'closure_date') {
                $oldValue = optional($oldValue)->toDateString();
            }

            if ((string) $oldValue !== (string) $newValue) {
                $changes[$field] = $newValue;
                AuditLog::create([
                    'order_id' => $bsdManagementRecord->case_id,
                    'old_reason' => "{$label}: " . ($oldValue ?? ''),
                    'new_reason' => "{$label}: " . ($newValue ?? ''),
                    'updated_by' => auth()->user()->email ?? 'system',
                    'updated_at' => now(),
                ]);
            }
        }

        if ($changes !== []) {
            if (array_key_exists('mobile_number', $changes)) {
                $changes['mobile_phone'] = $changes['mobile_number'];
            }

            $bsdManagementRecord->update($changes);
        }

        return back()->with('success', 'BSD record updated successfully.');
    }

    public function data(Request $request)
    {
        $latestUpload = $this->latestUploadTime();
        $records = $this->latestUploadedRecords($request, $latestUpload)
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        return view('bsd-data.index', [
            'records' => $records,
            'latestUpload' => $latestUpload,
            'states' => $this->latestUploadValues('state', $latestUpload),
            'owners' => $this->latestUploadValues('owner', $latestUpload),
        ]);
    }

    public function dataDownload(Request $request)
    {
        $latestUpload = $this->latestUploadTime();
        $rows = $this->latestUploadedRecords($request, $latestUpload)->latest('id')->get();

        return $this->csvDownload($rows, 'bsd-data-latest.csv');
    }

    public function updateMobileNumber(Request $request)
    {
        $data = $request->validate([
            'order_id' => ['required', 'string', 'max:80'],
            'mobile_number' => ['required', 'string', 'max:30'],
        ]);

        $records = BsdManagementRecord::where('client_order_id', $data['order_id'])
            ->orWhere('case_id', $data['order_id'])
            ->get();

        if ($records->isEmpty()) {
            return back()->withErrors(['order_id' => 'No BSD record found for this Order ID or CASE_ID.']);
        }

        foreach ($records as $record) {
            $oldValue = $record->mobile_number ?: $record->mobile_phone;

            $record->update([
                'mobile_number' => $data['mobile_number'],
                'mobile_phone' => $data['mobile_number'],
            ]);

            if ((string) $oldValue !== (string) $data['mobile_number']) {
                AuditLog::create([
                    'order_id' => $record->client_order_id ?: $record->case_id,
                    'old_reason' => 'Mobile Number: ' . ($oldValue ?? ''),
                    'new_reason' => 'Mobile Number: ' . $data['mobile_number'],
                    'updated_by' => auth()->user()->email ?? 'system',
                    'updated_at' => now(),
                ]);
            }
        }

        return back()->with('success', 'Mobile number updated successfully.');
    }

    public function download(Request $request)
    {
        $rows = $this->filteredRecords($request)
            ->orderByDesc('uploaded_at')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        return $this->csvDownload($rows, 'bsd-management-records.csv');
    }

    private function csvDownload($rows, string $filename)
    {
        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Date', 'Complaint Type', 'Incident Aging', 'Repeat Count', 'BSD Vendor', 'Brand', 'BSD Vendor ID',
                'CASE_ID', 'Client Order ID', 'Product', 'Purchase Date', 'First Name', 'State', 'City',
                'Mobile Number', 'Service Promise Date', 'Partner Acknowledged On', 'Ageing', 'Owner',
                'Dependency', 'Call Status', 'Closure Date', 'Issue Details', 'Replacement Status',
                'Brand Comments', 'Bucket', '5SC', 'Contact',
            ]);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    optional($row->date)->format('d-M-Y'),
                    $row->complaint_type,
                    $row->incident_aging,
                    $row->repeat_count,
                    $row->bsd_vendor,
                    $row->brand,
                    $row->bsd_vendor_id,
                    $row->case_id,
                    $row->client_order_id,
                    $row->product,
                    optional($row->purchase_date)->format('d-M-Y'),
                    $row->first_name,
                    $row->state,
                    $row->city,
                    $row->mobile_number ?: $row->mobile_phone,
                    optional($row->service_promise_date)->format('d-M-Y'),
                    optional($row->partner_acknowledged_on)->format('d-M-Y H:i'),
                    $row->ageing,
                    $row->owner,
                    $row->dependency,
                    $row->call_status,
                    optional($row->closure_date)->format('d-M-Y'),
                    $row->issue_details,
                    $row->replacement_status,
                    $row->brand_comments,
                    $row->bucket,
                    $row->five_sc,
                    $row->contact,
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function sample()
    {
        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, $this->sampleHeaders);
            fputcsv($handle, [
                '01-Jul-2026',
                'Installation Delay',
                '2',
                '0',
                'Vendor A',
                'Kinetiq',
                'BSD001',
                'CASE12345',
                'OD123456789',
                'Treadmill X1',
                '15-Jun-2026',
                'Rahul',
                'Tamil Nadu',
                'Chennai',
                '9876543210',
                '03-Jul-2026',
                '01-Jul-2026 10:30',
                '2',
                'Brand dependency',
                'Connected',
                '',
                'Customer reported delayed installation.',
                'Pending',
                'Waiting for brand confirmation',
                'Open',
                '5SC Chennai',
                'Reached',
            ]);

            fclose($handle);
        }, 'bsd-management-sample.csv', ['Content-Type' => 'text/csv']);
    }

    private function filteredRecords(Request $request)
    {
        return BsdManagementRecord::query()
            ->when($request->filled('date'), fn ($query) => $query->whereDate('date', $request->date))
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request) {
                $search = $request->search;
                $query->where('case_id', 'like', "%{$search}%")
                    ->orWhere('client_order_id', 'like', "%{$search}%")
                    ->orWhere('mobile_phone', 'like', "%{$search}%")
                    ->orWhere('mobile_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('state', 'like', "%{$search}%")
                    ->orWhere('owner', 'like', "%{$search}%");
            }));
    }

    private function latestUploadedRecords(Request $request, ?Carbon $latestUpload)
    {
        return $this->latestUploadScope(BsdManagementRecord::query(), $latestUpload)
            ->when($request->filled('date'), fn ($query) => $query->whereDate('date', $request->date))
            ->when($request->filled('state'), fn ($query) => $query->where('state', $request->state))
            ->when($request->filled('owner'), fn ($query) => $query->where('owner', $request->owner))
            ->when($request->filled('case_id'), fn ($query) => $query->where('case_id', 'like', '%' . $request->case_id . '%'))
            ->when($request->filled('client_order_id'), fn ($query) => $query->where('client_order_id', 'like', '%' . $request->client_order_id . '%'));
    }

    private function latestUploadValues(string $column, ?Carbon $latestUpload): Collection
    {
        return $this->latestUploadScope(BsdManagementRecord::query(), $latestUpload)
            ->whereNotNull($column)
            ->where($column, '!=', '')
            ->distinct()
            ->orderBy($column)
            ->pluck($column);
    }

    private function latestUploadScope($query, ?Carbon $latestUpload)
    {
        if (! $latestUpload) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where(function ($query) use ($latestUpload) {
            $query->where('uploaded_at', $latestUpload->toDateTimeString())
                ->orWhere(function ($query) use ($latestUpload) {
                    $query->whereNull('uploaded_at')
                        ->where('created_at', $latestUpload->toDateTimeString());
                })
                ->orWhere(function ($query) use ($latestUpload) {
                    $query->whereNull('uploaded_at')
                        ->where('updated_at', $latestUpload->toDateTimeString());
                });
        });
    }

    private function latestUploadTime(): ?Carbon
    {
        $uploadedAt = BsdManagementRecord::whereNotNull('uploaded_at')->max('uploaded_at');

        if ($uploadedAt) {
            return Carbon::parse($uploadedAt);
        }

        $record = BsdManagementRecord::query()
            ->latest('updated_at')
            ->latest('created_at')
            ->first(['created_at', 'updated_at']);

        if (! $record) {
            return null;
        }

        return Carbon::parse($record->updated_at ?: $record->created_at);
    }

}
