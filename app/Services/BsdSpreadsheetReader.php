<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use ZipArchive;

class BsdSpreadsheetReader
{
    private array $owners = [
        'Sneha' => ['Maharashtra', 'Meghalaya', 'Uttarakhand'],
        'Rekha' => ['Andhra Pradesh', 'Jharkhand', 'Tripura', 'Mizoram', 'Puducherry'],
        'Sumona' => ['Goa', 'West Bengal', 'Assam', 'Nagaland'],
        'Rizwana' => ['Kerala', 'Odisha', 'Manipur'],
        'Tripti' => ['Rajasthan', 'Delhi', 'Haryana', 'Madhya Pradesh', 'Andaman & Nicobar', 'Daman & Diu'],
        'Tazeem' => ['Jammu & Kashmir', 'Uttar Pradesh'],
        'Anjali' => ['Karnataka', 'Chandigarh', 'Dadra & Nagar Haveli', 'Lakshadweep', 'Ladakh'],
        'Keerthana' => ['Tamil Nadu'],
        'Anitha' => ['Telangana', 'Gujarat', 'Chhattisgarh', 'Sikkim'],
        'Durga' => ['Punjab', 'Bihar', 'Himachal Pradesh', 'Arunachal Pradesh'],
    ];

    public function rows(UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());

        if (in_array($extension, ['csv', 'txt'], true)) {
            return $this->csvRows($file->getRealPath());
        }

        if (in_array($extension, ['xlsx', 'xlsm'], true)) {
            if (! class_exists(ZipArchive::class)) {
                throw new \RuntimeException('Excel uploads require the PHP ZIP extension.');
            }

            return $this->xlsxRows($file->getRealPath());
        }

        return [];
    }

    public function normalizedRecords(UploadedFile $file, ?Carbon $uploadedAt = null): array
    {
        $rows = $this->nonEmptyRows($this->rows($file));
        $headerIndex = $this->headerIndex($rows);

        if ($headerIndex === null) {
            return [];
        }

        $headers = array_map(fn ($value) => $this->key($value), $rows[$headerIndex]);
        $filename = $file->getClientOriginalName();
        $uploadedAt ??= now();

        return array_values(array_filter(array_map(
            fn ($row) => $this->recordFromRow($row, $headers, $filename, $uploadedAt),
            array_slice($rows, $headerIndex + 1)
        ), fn ($record) => $record['case_id'] !== ''));
    }

    public function containsBsdHeaders(UploadedFile $file): bool
    {
        return $this->headerIndex($this->nonEmptyRows($this->rows($file))) !== null;
    }

    private function nonEmptyRows(array $rows): array
    {
        return array_values(array_filter($rows, fn ($row) => count(array_filter($row, fn ($value) => trim((string) $value) !== '')) > 0));
    }

    private function csvRows(string $path): array
    {
        $rows = [];
        $contents = file_get_contents($path);

        if ($contents === false) {
            return [];
        }

        $contents = $this->utf8Contents($contents);
        $handle = fopen('php://temp', 'r+');
        fwrite($handle, $contents);
        rewind($handle);

        $delimiter = $this->delimiter($handle);

        while (($row = fgetcsv($handle, null, $delimiter)) !== false) {
            $rows[] = array_map(fn ($value) => trim((string) $value), $row);
        }

        fclose($handle);

        return $rows;
    }

    private function utf8Contents(string $contents): string
    {
        if (str_starts_with($contents, "\xEF\xBB\xBF")) {
            return substr($contents, 3);
        }

        if (str_starts_with($contents, "\xFF\xFE")) {
            return mb_convert_encoding(substr($contents, 2), 'UTF-8', 'UTF-16LE');
        }

        if (str_starts_with($contents, "\xFE\xFF")) {
            return mb_convert_encoding(substr($contents, 2), 'UTF-8', 'UTF-16BE');
        }

        $sample = substr($contents, 0, 200);
        $evenNulls = preg_match_all('/\x00(?=.)/s', $sample);
        $oddNulls = preg_match_all('/.(?=\x00)/s', $sample);

        if ($oddNulls > 5 || $evenNulls > 5) {
            $encoding = $oddNulls >= $evenNulls ? 'UTF-16LE' : 'UTF-16BE';

            return mb_convert_encoding($contents, 'UTF-8', $encoding);
        }

        return $contents;
    }

    private function delimiter($handle): string
    {
        $candidates = [',' => 0, "\t" => 0, ';' => 0, '|' => 0];
        $lines = [];

        while (count($lines) < 5 && ($line = fgets($handle)) !== false) {
            if (trim($line) !== '') {
                $lines[] = $line;
            }
        }

        rewind($handle);

        foreach ($lines as $line) {
            foreach (array_keys($candidates) as $delimiter) {
                $candidates[$delimiter] += max(0, count(str_getcsv($line, $delimiter)) - 1);
            }
        }

        $best = array_keys($candidates, max($candidates), true)[0];

        return $candidates[$best] > 0 ? $best : ',';
    }

    private function xlsxRows(string $path): array
    {
        $zip = new ZipArchive;
        if ($zip->open($path) !== true) {
            return [];
        }

        $sharedStrings = $this->sharedStrings($zip);
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if (! $sheetXml) {
            return [];
        }

        $sheet = simplexml_load_string($sheetXml);
        $rows = [];

        foreach ($sheet->sheetData->row as $row) {
            $values = [];
            foreach ($row->c as $cell) {
                $ref = (string) $cell['r'];
                $column = $this->columnIndex($ref);
                $values[$column] = $this->cellValue($cell, $sharedStrings);
            }

            if ($values !== []) {
                $max = max(array_keys($values));
                $rows[] = array_map(fn ($index) => $values[$index] ?? '', range(0, $max));
            }
        }

        return $rows;
    }

    private function sharedStrings(ZipArchive $zip): array
    {
        $xml = $zip->getFromName('xl/sharedStrings.xml');
        if (! $xml) {
            return [];
        }

        $strings = [];
        $shared = simplexml_load_string($xml);

        foreach ($shared->si as $item) {
            $parts = [];
            if (isset($item->t)) {
                $parts[] = (string) $item->t;
            }
            foreach ($item->r ?? [] as $run) {
                $parts[] = (string) $run->t;
            }
            $strings[] = trim(implode('', $parts));
        }

        return $strings;
    }

    private function cellValue($cell, array $sharedStrings): string
    {
        $type = (string) $cell['t'];

        if ($type === 's') {
            return $sharedStrings[(int) $cell->v] ?? '';
        }

        if ($type === 'inlineStr') {
            return trim((string) $cell->is->t);
        }

        return trim((string) $cell->v);
    }

    private function columnIndex(string $ref): int
    {
        $letters = preg_replace('/[^A-Z]/', '', strtoupper($ref));
        $index = 0;

        foreach (str_split($letters) as $letter) {
            $index = ($index * 26) + (ord($letter) - 64);
        }

        return max(0, $index - 1);
    }

    private function headerIndex(array $rows): ?int
    {
        foreach (array_slice($rows, 0, 10, true) as $index => $row) {
            $keys = array_map(fn ($value) => $this->key($value), $row);

            if (
                $this->hasAny($keys, ['case_id', 'caseid', 'case_number', 'case_no'])
                && $this->hasAny($keys, ['client_order_id', 'order_id', 'client_order_no', 'order_no'])
                && $this->hasAny($keys, ['complaint_type', 'bsd_vendor', 'mobile_number', 'mobile_phone', 'service_promise_date'])
            ) {
                return $index;
            }
        }

        return null;
    }

    private function recordFromRow(array $row, array $headers, string $filename, Carbon $uploadedAt): array
    {
        $state = $this->value($row, $headers, 'state');
        $mobileNumber = $this->valueAny($row, $headers, ['mobile_number', 'mobile_phone', 'mobile', 'phone']);

        return [
            'date' => $this->date($this->value($row, $headers, 'date')),
            'complaint_type' => $this->value($row, $headers, 'complaint_type'),
            'incident_aging' => $this->value($row, $headers, 'incident_aging'),
            'repeat_count' => $this->value($row, $headers, 'repeat_count'),
            'bsd_vendor' => $this->value($row, $headers, 'bsd_vendor'),
            'brand' => $this->value($row, $headers, 'brand'),
            'bsd_vendor_id' => $this->value($row, $headers, 'bsd_vendor_id'),
            'case_id' => $this->valueAny($row, $headers, ['case_id', 'caseid', 'case_number', 'case_no']),
            'client_order_id' => $this->valueAny($row, $headers, ['client_order_id', 'order_id', 'client_order_no', 'order_no']),
            'product' => $this->value($row, $headers, 'product'),
            'purchase_date' => $this->date($this->value($row, $headers, 'purchase_date')),
            'first_name' => $this->value($row, $headers, 'first_name'),
            'state' => $state,
            'city' => $this->value($row, $headers, 'city'),
            'mobile_phone' => $mobileNumber,
            'mobile_number' => $mobileNumber,
            'service_promise_date' => $this->date($this->value($row, $headers, 'service_promise_date')),
            'partner_acknowledged_on' => $this->dateTime($this->value($row, $headers, 'partner_acknowledged_on')),
            'ageing' => $this->value($row, $headers, 'ageing'),
            'owner' => $this->ownerForState($state),
            'dependency' => $this->value($row, $headers, 'dependency'),
            'call_status' => $this->value($row, $headers, 'call_status'),
            'closure_date' => $this->date($this->value($row, $headers, 'closure_date')),
            'issue_details' => $this->value($row, $headers, 'issue_details'),
            'replacement_status' => $this->value($row, $headers, 'replacement_status'),
            'brand_comments' => $this->value($row, $headers, 'brand_comments'),
            'bucket' => $this->value($row, $headers, 'bucket'),
            'five_sc' => $this->value($row, $headers, '5sc'),
            'contact' => $this->value($row, $headers, 'contact'),
            'uploaded_file' => $filename,
            'uploaded_at' => $uploadedAt,
        ];
    }

    private function value(array $row, array $headers, string $key): string
    {
        $index = array_search($key, $headers, true);

        return $index !== false && isset($row[$index]) ? trim((string) $row[$index]) : '';
    }

    private function valueAny(array $row, array $headers, array $keys): string
    {
        foreach ($keys as $key) {
            $value = $this->value($row, $headers, $key);

            if ($value !== '') {
                return $value;
            }
        }

        return '';
    }

    private function hasAny(array $headers, array $keys): bool
    {
        return count(array_intersect($headers, $keys)) > 0;
    }

    private function key(string $value): string
    {
        return trim(preg_replace('/_+/', '_', preg_replace('/[^a-z0-9]+/', '_', strtolower($value))), '_');
    }

    private function ownerForState(string $state): ?string
    {
        $state = strtolower(trim($state));

        foreach ($this->owners as $owner => $states) {
            foreach ($states as $mappedState) {
                if ($state === strtolower($mappedState)) {
                    return $owner;
                }
            }
        }

        return null;
    }

    private function date(string $value): ?string
    {
        $parsed = $this->parseDate($value);

        return $parsed?->toDateString();
    }

    private function dateTime(string $value): ?string
    {
        $parsed = $this->parseDate($value);

        return $parsed?->toDateTimeString();
    }

    private function parseDate(string $value): ?Carbon
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }

        if (is_numeric($value)) {
            $serial = (float) $value;

            if ($serial >= 1 && $serial <= 2958465) {
                $days = (int) floor($serial);
                $seconds = (int) round(($serial - $days) * 86400);

                return Carbon::create(1899, 12, 30)
                    ->addDays($days)
                    ->addSeconds($seconds)
                    ->startOfSecond();
            }
        }

        foreach (['d-M-Y', 'd-M-y', 'd/m/Y', 'd-m-Y', 'Y-m-d', 'm/d/Y', 'd-M-Y H:i', 'd/m/Y H:i'] as $format) {
            $date = \DateTimeImmutable::createFromFormat('!'.$format, $value);
            $errors = \DateTimeImmutable::getLastErrors();

            if (
                $date !== false
                && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))
            ) {
                return Carbon::instance($date)->startOfSecond();
            }
        }

        try {
            return Carbon::parse($value)->startOfSecond();
        } catch (\Throwable) {
            return null;
        }
    }
}
