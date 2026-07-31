<?php

namespace Tests\Unit;

use App\Services\BsdSpreadsheetReader;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use PHPUnit\Framework\TestCase;
use ZipArchive;

class BsdSpreadsheetReaderTest extends TestCase
{
    public function test_it_reads_tab_separated_bsd_uploads_and_excel_serial_dates(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'bsd-upload-');
        file_put_contents($path, implode("\n", [
            implode("\t", [
                'Date', 'Complaint Type', 'Incident Aging', 'Repeat Count', 'BSD Vendor',
                'Brand', 'BSD Vendor ID', 'CASE_ID', 'Client Order ID', 'Product',
                'Purchase Date', 'First Name', 'State', 'City', 'Mobile Number',
                'Service Promise Date', 'Partner Acknowledged On', 'Ageing',
                'Dependency', 'Call Status',
            ]),
            implode("\t", [
                '29-Jun-26', 'INSTALLATION', '', '', 'BSD_FITNESS_SOLUTIONS',
                'XCi', '9002675725', 'FLBX-TEST', 'OD437718268920600100', 'CYCLE',
                '46028', '', 'West Bengal', 'Kolkata', '',
                '6/29/2026', '6/26/2026', '3', '', '',
            ]),
        ]));

        try {
            $file = new UploadedFile($path, 'bsd-upload.txt', 'text/plain', null, true);
            $reader = new BsdSpreadsheetReader;

            $this->assertTrue($reader->containsBsdHeaders($file));

            $records = $reader->normalizedRecords($file, Carbon::parse('2026-07-04 10:00:00'));

            $this->assertCount(1, $records);
            $this->assertSame('FLBX-TEST', $records[0]['case_id']);
            $this->assertSame('2026-01-06', $records[0]['purchase_date']);
            $this->assertSame('2026-06-29', $records[0]['service_promise_date']);
            $this->assertSame('Sumona', $records[0]['owner']);
        } finally {
            @unlink($path);
        }
    }

    public function test_it_reads_utf16_excel_tab_separated_uploads(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'bsd-upload-');
        $contents = implode("\r\n", [
            implode("\t", [
                'Date', 'Complaint Type', 'BSD Vendor', 'CASE_ID',
                'Client Order ID', 'Mobile Number',
            ]),
            implode("\t", [
                '04-Jul-2026', 'INSTALLATION', 'Vendor A', 'CASE-UTF16',
                'OD123456789', '9876543210',
            ]),
        ]);
        file_put_contents($path, "\xFF\xFE".mb_convert_encoding($contents, 'UTF-16LE', 'UTF-8'));

        try {
            $file = new UploadedFile($path, 'bsd-upload.txt', 'text/plain', null, true);
            $reader = new BsdSpreadsheetReader;

            $this->assertTrue($reader->containsBsdHeaders($file));
            $this->assertSame('CASE-UTF16', $reader->normalizedRecords($file)[0]['case_id']);
        } finally {
            @unlink($path);
        }
    }

    public function test_it_reads_xlsx_uploads(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'bsd-upload-');
        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::OVERWRITE);
        $zip->addFromString('xl/sharedStrings.xml', <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <si><t>Date</t></si><si><t>Complaint Type</t></si><si><t>BSD Vendor</t></si>
  <si><t>CASE_ID</t></si><si><t>Client Order ID</t></si><si><t>Mobile Number</t></si>
  <si><t>04-Jul-2026</t></si><si><t>INSTALLATION</t></si><si><t>Vendor A</t></si>
  <si><t>CASE-XLSX</t></si><si><t>OD123456789</t></si><si><t>9876543210</t></si>
</sst>
XML);
        $zip->addFromString('xl/worksheets/sheet1.xml', <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>
  <row r="1"><c r="A1" t="s"><v>0</v></c><c r="B1" t="s"><v>1</v></c><c r="C1" t="s"><v>2</v></c><c r="D1" t="s"><v>3</v></c><c r="E1" t="s"><v>4</v></c><c r="F1" t="s"><v>5</v></c></row>
  <row r="2"><c r="A2" t="s"><v>6</v></c><c r="B2" t="s"><v>7</v></c><c r="C2" t="s"><v>8</v></c><c r="D2" t="s"><v>9</v></c><c r="E2" t="s"><v>10</v></c><c r="F2" t="s"><v>11</v></c></row>
</sheetData></worksheet>
XML);
        $zip->close();

        try {
            $file = new UploadedFile($path, 'bsd-upload.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);
            $reader = new BsdSpreadsheetReader;

            $this->assertTrue($reader->containsBsdHeaders($file));
            $this->assertSame('CASE-XLSX', $reader->normalizedRecords($file)[0]['case_id']);
        } finally {
            @unlink($path);
        }
    }
}
