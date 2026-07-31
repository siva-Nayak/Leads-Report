<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use ZipArchive;

class SpreadsheetReader
{
    public function rows(UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());

        if ($extension === 'csv') {
            return $this->csvRows($file->getRealPath());
        }

        if (in_array($extension, ['xlsx', 'xlsm'], true)) {
            return $this->xlsxRows($file->getRealPath());
        }

        return [];
    }

    public function normalizedRecords(UploadedFile $file): array
    {
        $rows = array_values(array_filter($this->rows($file), fn ($row) => count(array_filter($row, fn ($value) => trim((string) $value) !== '')) > 0));

        if ($rows === []) {
            return [];
        }

        $headerIndex = $this->headerIndex($rows);
        $headers = $headerIndex !== null ? array_map(fn ($value) => $this->key($value), $rows[$headerIndex]) : [];
        $dataRows = $headerIndex !== null ? array_slice($rows, $headerIndex + 1) : $rows;

        return array_values(array_filter(array_map(function ($row) use ($headers) {
            $record = [
                'order_id' => $this->value($row, $headers, ['order_id', 'order', 'order_number', 'order_no'], [0]),
                'customer_name' => $this->value($row, $headers, ['customer_name', 'customer', 'name'], [1]),
                'product_name' => $this->value($row, $headers, ['product_name', 'product', 'item'], [2]),
                'rating' => $this->rating($this->value($row, $headers, ['rating', 'stars', 'review_rating'], [4])),
                'review_text' => $this->value($row, $headers, ['review_text', 'review', 'comments', 'review_comment'], [5]),
                'complaint_reason' => $this->value($row, $headers, ['complaint_reason', 'complaint', 'reason', 'complaint_reason_text'], [6]),
            ];

            if ($record['order_id'] === '') {
                $record['order_id'] = $this->firstMeaningfulValue($row);
            }

            return $record['order_id'] !== '' ? $record : null;
        }, $dataRows)));
    }

    private function csvRows(string $path): array
    {
        $rows = [];
        $handle = fopen($path, 'r');

        if (! $handle) {
            return [];
        }

        while (($row = fgetcsv($handle)) !== false) {
            $rows[] = array_map(fn ($value) => trim((string) $value), $row);
        }

        fclose($handle);

        return $rows;
    }

    private function xlsxRows(string $path): array
    {
        if (! class_exists(ZipArchive::class)) {
            return [];
        }

        $zip = new ZipArchive();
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
            if (count(array_intersect($keys, ['order_id', 'order', 'customer_name', 'product_name', 'rating'])) >= 2) {
                return $index;
            }
        }

        return null;
    }

    private function value(array $row, array $headers, array $keys, array $fallbackIndexes): string
    {
        foreach ($keys as $key) {
            $index = array_search($key, $headers, true);
            if ($index !== false && isset($row[$index]) && trim((string) $row[$index]) !== '') {
                return trim((string) $row[$index]);
            }
        }

        foreach ($fallbackIndexes as $index) {
            if (isset($row[$index]) && trim((string) $row[$index]) !== '') {
                return trim((string) $row[$index]);
            }
        }

        return '';
    }

    private function key(string $value): string
    {
        return trim(preg_replace('/_+/', '_', preg_replace('/[^a-z0-9]+/', '_', strtolower($value))), '_');
    }

    private function rating(string $value): ?int
    {
        preg_match('/[1-5]/', $value, $match);

        return isset($match[0]) ? (int) $match[0] : null;
    }

    private function firstMeaningfulValue(array $row): string
    {
        foreach ($row as $value) {
            $value = trim((string) $value);
            if ($value !== '') {
                return $value;
            }
        }

        return '';
    }
}
