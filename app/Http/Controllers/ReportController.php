<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\Staff;
use App\Services\ReportService;
use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use ZipArchive;

class ReportController extends Controller
{
    public function __construct(private ReportService $reportService) {}

    public function index(Request $request): View
    {
        $barbershopId = $this->resolveBarbershopId($request);

        $staffList = Staff::query()
            ->forBarbershop($barbershopId)
            ->orderBy('name')
            ->get(['id', 'name']);

        $serviceList = Service::query()
            ->forBarbershop($barbershopId)
            ->orderBy('service_name')
            ->get(['id', 'service_name']);

        return view('report.index', compact('staffList', 'serviceList'));
    }

    public function getData(Request $request): JsonResponse
    {
        $barbershopId = $this->resolveBarbershopId($request);
        $dateFrom = $this->normalizeDateInput(
            $request->input('date_from'),
            Carbon::now()->startOfMonth()->toDateString()
        );
        $dateTo = $this->normalizeDateInput(
            $request->input('date_to'),
            Carbon::now()->toDateString()
        );
        if ($dateFrom > $dateTo) {
            [$dateFrom, $dateTo] = [$dateTo, $dateFrom];
        }
        $groupBy  = $request->input('group_by', 'day');
        $filters  = [
            'status'   => $request->input('status'),
            'staff_id' => $request->input('staff_id'),
        ];

        return response()->json([
            'kpi'                 => $this->reportService->getKpiStats($barbershopId, $dateFrom, $dateTo, filters: $filters),
            'revenue_trend'       => $this->reportService->getRevenueTrend($barbershopId, $dateFrom, $dateTo, $groupBy, filters: $filters),
            'booking_status'      => $this->reportService->getBookingStatusDistribution($barbershopId, $dateFrom, $dateTo, filters: $filters),
            'top_services'        => $this->reportService->getTopServices($barbershopId, $dateFrom, $dateTo, filters: $filters),
            'staff_performance'   => $this->reportService->getStaffPerformance($barbershopId, $dateFrom, $dateTo, filters: $filters),
            'customer_growth'     => $this->reportService->getCustomerGrowth($barbershopId, $dateFrom, $dateTo, $groupBy),
            'payment_methods'     => $this->reportService->getPaymentMethodDistribution($barbershopId, $dateFrom, $dateTo, filters: $filters),
            'revenue_by_service'  => $this->reportService->getRevenueByService($barbershopId, $dateFrom, $dateTo, filters: $filters),
            'hourly_distribution' => $this->reportService->getHourlyDistribution($barbershopId, $dateFrom, $dateTo, filters: $filters),
        ]);
    }

    public function export(Request $request): Response
    {
        $barbershopId = $this->resolveBarbershopId($request);
        $dateFrom = $this->normalizeDateInput(
            $request->input('date_from'),
            Carbon::now()->startOfMonth()->toDateString()
        );
        $dateTo = $this->normalizeDateInput(
            $request->input('date_to'),
            Carbon::now()->toDateString()
        );
        if ($dateFrom > $dateTo) {
            [$dateFrom, $dateTo] = [$dateTo, $dateFrom];
        }

        $filters = [
            'date_from' => $dateFrom,
            'date_to'   => $dateTo,
            'status'    => $request->input('status'),
            'staff_id'  => $request->input('staff_id'),
        ];

        $headers = [
            'Kode Booking', 'Tanggal', 'Waktu', 'Nama Customer', 'No. HP',
            'Kapster', 'Layanan', 'Status Booking', 'Status Bayar', 'Metode Bayar',
            'Subtotal (Rp)', 'Diskon (Rp)', 'Total (Rp)',
        ];

        $rows = $this->reportService->getExportData($barbershopId, $filters);
        $filename = 'laporan-booking-' . $dateFrom . '-sd-' . $dateTo . '.xlsx';

        return response($this->buildXlsx($headers, $rows), 200, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    /** @param array<int, string> $headers @param array<int, array<int, mixed>> $rows */
    private function buildXlsx(array $headers, array $rows): string
    {
        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';

        $sheetXml .= '<row r="1">';
        foreach ($headers as $ci => $h) {
            $sheetXml .= '<c r="' . $this->col($ci) . '1" t="inlineStr" s="1"><is><t>' . htmlspecialchars($h, ENT_XML1) . '</t></is></c>';
        }
        $sheetXml .= '</row>';

        foreach ($rows as $ri => $row) {
            $rn = $ri + 2;
            $sheetXml .= '<row r="' . $rn . '">';
            foreach (array_values($row) as $ci => $val) {
                $cell = $this->col($ci) . $rn;
                if (is_numeric($val)) {
                    $sheetXml .= '<c r="' . $cell . '"><v>' . $val . '</v></c>';
                } else {
                    $sheetXml .= '<c r="' . $cell . '" t="inlineStr"><is><t>' . htmlspecialchars((string) $val, ENT_XML1) . '</t></is></c>';
                }
            }
            $sheetXml .= '</row>';
        }
        $sheetXml .= '</sheetData></worksheet>';

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts>'
            . '<fills><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill></fills>'
            . '<borders><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0"/></cellXfs>'
            . '</styleSheet>';

        $wbXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Laporan Booking" sheetId="1" r:id="rId1"/></sheets></workbook>';

        $wbRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $rootRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $ct = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';

        $tmp = tempnam(sys_get_temp_dir(), 'xlsx_');
        $zip = new ZipArchive();
        $zip->open($tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', $ct);
        $zip->addFromString('_rels/.rels', $rootRels);
        $zip->addFromString('xl/workbook.xml', $wbXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRels);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->close();

        $content = (string) file_get_contents($tmp);
        unlink($tmp);

        return $content;
    }

    private function col(int $index): string
    {
        $letter = '';
        for ($i = $index + 1; $i > 0; $i = (int) (($i - 1) / 26)) {
            $letter = chr(65 + ($i - 1) % 26) . $letter;
        }
        return $letter;
    }

    private function resolveBarbershopId(Request $request): int
    {
        $userBarbershopId = (int) ($request->user()->barbershop_id ?? 0);
        if ($userBarbershopId > 0) {
            return $userBarbershopId;
        }

        $fallbackId = (int) (Booking::query()->orderByDesc('id')->value('barbershop_id') ?? 1);

        return $fallbackId > 0 ? $fallbackId : 1;
    }

    private function normalizeDateInput(mixed $input, string $default): string
    {
        if (!is_string($input) || trim($input) === '') {
            return $default;
        }

        $value = trim($input);
        $formats = ['Y-m-d', 'd-M-Y', 'd/m/Y', 'd-m-Y'];

        foreach ($formats as $format) {
            try {
                return Carbon::createFromFormat($format, $value)->toDateString();
            } catch (InvalidFormatException) {
                // Try next supported date format.
            }
        }

        try {
            return Carbon::parse($value)->toDateString();
        } catch (\Throwable) {
            return $default;
        }
    }
}
