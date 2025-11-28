<?php

namespace App\Services;

use App\Livewire\Page\RekapAbsensi\Index as RekapAbsen;
use App\Models\Divisi;
use App\Models\HariLibur;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Exception;
use InvalidArgumentException;

class ExportService
{
    protected $attendanceService;

    protected $indexService;

    public function __construct(RekapAbsen $indexService)
    {
        $this->indexService = $indexService;
    }

    const ATTENDANCE_CATEGORIES = [
        'PRESENT' => ['1', '2', '10', '11'],
        'LEAVE' => ['3', '4', '5', '7'],
        'ABSENT' => ['8'],
        'HOLIDAY' => ['6'],
        'WEEKEND_ABSENT' => ['9']
    ];

    const ATTENDANCE_CODES = [
        '1' => ['code' => 'A', 'label' => 'Hadir', 'color' => 'C8E6C9'],
        '2' => ['code' => 'T', 'label' => 'Tugas Luar', 'color' => 'C8E6C9'],
        '3' => ['code' => 'S', 'label' => 'Sakit', 'color' => 'FFF9C4'],
        '4' => ['code' => 'I', 'label' => 'Izin', 'color' => 'FFCDD2'],
        '5' => ['code' => 'C', 'label' => 'Cuti', 'color' => 'B3E5FC'],
        '6' => ['code' => 'L', 'label' => 'Libur', 'color' => 'EF3232'],
        '7' => ['code' => 'E', 'label' => 'Gangguan Sistem', 'color' => 'B3E5FC'],
        '8' => ['code' => 'LL', 'label' => 'Lainnya', 'color' => 'F8BBD0'],
        '9' => ['code' => 'WN', 'label' => 'Weekend', 'color' => 'E0E0E0'],
        '10' => ['code' => 'R', 'label' => 'Remote', 'color' => 'FFFFFF'],
        '11' => ['code' => 'W', 'label' => 'WFH', 'color' => 'FFF9C4']
    ];

    public function exportToExcel(Request $request)
    {
        try {
            $filters = $this->indexService->extractAndValidateFilters($request);

            $employeesList = $this->indexService->getEmployeesWithAttendance(
                $filters['year'],
                $filters['month'],
                $filters['employee_id'],
                $filters['department']
            );

            if ($employeesList->isEmpty()) {
                return response()->json(['error' => 'No data to export'], 400);
            }

            $attendanceSummary = $this->indexService->calculateAttendanceSummary($employeesList);
            $employeeAttendanceSummary = $this->indexService->calculateEmployeeSummary($employeesList, $filters['year'], $filters['month']);
            $attendanceList = $this->indexService->generateAttendanceList($employeesList);

            // Create spreadsheet
            $spreadsheet = new Spreadsheet();

            // Create sheets
            $this->createSummarySheet($spreadsheet, $attendanceSummary, $employeeAttendanceSummary, $filters['month'], $filters['year']);
            $this->createDetailSheet($spreadsheet, $attendanceList, $filters['month'], $filters['year']);
            $this->createCalendarSheet($spreadsheet, $employeesList, $filters['month'], $filters['year']);
            $this->createHorizontalCalendarInSummary($spreadsheet, $employeesList, $filters['month'], $filters['year']);

            $spreadsheet->setActiveSheetIndex(0);

            // Generate filename
            $fileName = 'Rekap_Absensi_' . Carbon::createFromDate($filters['year'], $filters['month'], 1)->format('Y_m') . '.xlsx';

            // Clean output buffer
            if (ob_get_length()) ob_end_clean();

            // Set headers
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $fileName . '"');
            header('Cache-Control: max-age=0');
            header('Pragma: public');

            // Write and output
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
            exit;
        } catch (Exception $e) {
            Log::error('Error exporting to Excel: ' . $e->getMessage());
            return response()->json([
                'error' => 'Export gagal. Silakan coba lagi.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create horizontal calendar in summary sheet
     */
    private function createHorizontalCalendarInSummary($spreadsheet, $employeesList, $selectedMonth, $selectedYear)
    {
        try {
            $sheet = $spreadsheet->getSheet(0);
            $startRow = $sheet->getHighestRow() + 3;
            $targetDate = Carbon::createFromDate($selectedYear, $selectedMonth, 1);
            $daysInMonth = $targetDate->daysInMonth;

            // Title
            $sheet->setCellValue("A$startRow", "Kalender Absensi");
            $sheet->mergeCells("A$startRow:AO$startRow");
            $sheet->getStyle("A$startRow")->getFont()->setBold(true)->setSize(14);
            $sheet->getStyle("A$startRow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Headers
            $startRow += 1;
            $sheet->setCellValue("A$startRow", "No");
            $sheet->setCellValue("B$startRow", "Nama");

            // Date headers (dynamic based on month)
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $colIndex = $day + 2;
                $colLetter = Coordinate::stringFromColumnIndex($colIndex);
                $sheet->setCellValue("$colLetter$startRow", str_pad($day, 2, '0', STR_PAD_LEFT));
                $sheet->getColumnDimension($colLetter)->setWidth(5);
            }

            // Summary headers
            $summaryStartCol = $daysInMonth + 3;
            $rekapHeaders = ['Libur', 'Hadir', 'Cuti', 'Sakit', 'Izin', 'Alpha'];
            foreach ($rekapHeaders as $i => $label) {
                $col = Coordinate::stringFromColumnIndex($summaryStartCol + $i);
                $sheet->setCellValue("$col$startRow", $label);
                $sheet->getColumnDimension($col)->setWidth(8);
            }

            // Employee data
            $rowIndex = $startRow + 1;
            foreach ($employeesList as $i => $employee) {
                $sheet->setCellValue("A$rowIndex", $i + 1);
                $sheet->setCellValue("B$rowIndex", $employee->nama_karyawan);

                $attendanceByDay = $this->prepareAttendanceByDay($employee, $selectedYear, $selectedMonth);
                $totals = $this->fillDailyAttendance($sheet, $attendanceByDay, $rowIndex, $daysInMonth, $selectedYear, $selectedMonth);
                $this->fillSummaryTotals($sheet, $totals, $rowIndex, $summaryStartCol);

                $rowIndex++;
            }

            // Apply styling
            $range = "A$startRow:AO" . ($rowIndex - 1);
            $sheet->getStyle($range)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            $sheet->getStyle($range)->getAlignment()->setWrapText(true);

            // Add legend
            $this->addAttendanceLegend($sheet, $rowIndex + 2);
        } catch (Exception $e) {
            Log::error('Error creating horizontal calendar: ' . $e->getMessage());
        }
    }

    // Function to check if date is holiday
    private function isHoliday($date)
    {
        $holidays = $this->getHolidaysForMonth($date);
        return $holidays->contains('tanggal', $date);
    }

    /**
     * Get holiday info with caching
     */
    private function getHolidayInfo($date)
    {
        $holidays = $this->getHolidaysForMonth($date);
        return $holidays->where('tanggal', $date)->first();
    }

    /**
     * Get holidays for specific month with caching
     */
    private function getHolidaysForMonth($date)
    {
        $dateObj = Carbon::parse($date);
        $cacheKey = 'holidays_' . $dateObj->year . '_' . $dateObj->month;

        return Cache::remember($cacheKey, 3600, function () use ($dateObj) {
            return HariLibur::whereYear('tanggal', $dateObj->year)
                ->whereMonth('tanggal', $dateObj->month)
                ->get();
        });
    }

    /**
     * Prepare attendance data by day for an employee
     */
    private function prepareAttendanceByDay($employee, $selectedYear, $selectedMonth): array
    {
        $attendanceByDay = [];

        foreach ($employee->rekapAbsens as $absen) {
            $day = Carbon::parse($absen->tanggal)->day;
            $code = self::ATTENDANCE_CODES[$absen->kategori_absensi_id]['code'] ?? '-';
            $attendanceByDay[$day] = $code;
        }

        // Handle holidays and weekends
        $targetDate = Carbon::createFromDate($selectedYear, $selectedMonth, 1);
        $daysInMonth = $targetDate->daysInMonth;

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = Carbon::createFromDate($selectedYear, $selectedMonth, $day);

            if (!isset($attendanceByDay[$day])) {
                if ($this->isHoliday($date->format('Y-m-d'))) {
                    $attendanceByDay[$day] = 'L';
                } elseif ($date->isWeekend()) {
                    $attendanceByDay[$day] = 'WN';
                } else {
                    $attendanceByDay[$day] = '-';
                }
            }
        }

        return $attendanceByDay;
    }

    /**
     * Fill daily attendance data in sheet
     */
    private function fillDailyAttendance($sheet, $attendanceByDay, $rowIndex, $daysInMonth, $selectedYear, $selectedMonth): array
    {
        $totals = ['H' => 0, 'C' => 0, 'S' => 0, 'I' => 0, 'L' => 0, 'X' => 0, 'WN' => 0];

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $colIndex = $day + 2;
            $colLetter = Coordinate::stringFromColumnIndex($colIndex);

            $status = $attendanceByDay[$day] ?? '-';
            $sheet->setCellValue("$colLetter$rowIndex", $status);

            // Count totals
            if (isset($totals[$status])) {
                $totals[$status]++;
            }

            // Apply color styling
            $this->applyCellStyling($sheet, "$colLetter$rowIndex", $status);
        }

        return $totals;
    }

    /**
     * Apply cell styling based on attendance status
     */
    private function applyCellStyling($sheet, $cellAddress, $status): void
    {
        $cell = $sheet->getStyle($cellAddress);
        $colors = [
            'H' => 'C8E6C9', // Green for present
            'C' => 'FFF9C4', // Yellow for leave
            'S' => 'FFCDD2', // Light red for sick
            'I' => 'B3E5FC', // Blue for permission
            'L' => 'EF3232', // Red for holiday
            'X' => 'F8BBD0', // Pink for absent
            'WN' => 'E0E0E0'  // Gray for weekend
        ];

        if (isset($colors[$status])) {
            $cell->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB($colors[$status]);
        }

        $cell->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    }

    /**
     * Fill summary totals in sheet
     */
    private function fillSummaryTotals($sheet, $totals, $rowIndex, $summaryStartCol): void
    {
        $summaryData = [
            $totals['L'], // Libur
            $totals['H'], // Hadir
            $totals['C'], // Cuti
            $totals['S'], // Sakit
            $totals['I'], // Izin
            $totals['X']  // Alpha
        ];

        foreach ($summaryData as $i => $value) {
            $col = Coordinate::stringFromColumnIndex($summaryStartCol + $i);
            $sheet->setCellValue("$col$rowIndex", $value);
        }
    }

    /**
     * Add attendance legend to sheet
     */
    private function addAttendanceLegend($sheet, $startRow): void
    {
        $sheet->setCellValue("A$startRow", "Keterangan Kode Absensi:");
        $sheet->getStyle("A$startRow")->getFont()->setBold(true)->setSize(12);

        $legends = [
            'A : Hadir',
            'T : Tugas Luar',
            'R : Remote',
            'W : WFH',
            'C : Cuti',
            'S : Sakit',
            'I : Izin',
            'L : Libur (hari libur nasional)',
            'WN : Akhir pekan (Sabtu/Minggu tanpa absensi)',
            'X : Alpha (tanpa keterangan)',
            '- : Tidak ada data'
        ];

        $row = $startRow + 1;
        foreach ($legends as $legend) {
            $sheet->setCellValue("A$row", $legend);
            $row++;
        }
    }

    /**
     * Create Summary Sheet with improved structure
     */
    private function createSummarySheet($spreadsheet, $attendanceSummary, $employeeAttendanceSummary, $selectedMonth, $selectedYear)
    {
        try {
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Ringkasan');

            // Header
            $monthName = Carbon::createFromDate($selectedYear, $selectedMonth, 1)->locale('id')->isoFormat('MMMM YYYY');
            $sheet->setCellValue('A1', 'REKAP ABSENSI BULANAN');
            $sheet->setCellValue('A2', 'Periode: ' . $monthName);
            $sheet->setCellValue('A3', 'Tanggal Export: ' . Carbon::now()->format('d/m/Y H:i:s'));

            // Style header
            $sheet->mergeCells('A1:G1');
            $this->styleHeader($sheet, 'A1', 16);

            // Summary section
            $this->createSummarySection($sheet, $attendanceSummary);

            // Employee summary table
            $this->createEmployeeSummaryTable($sheet, $employeeAttendanceSummary);

            // Auto-size columns
            foreach (range('A', 'H') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
        } catch (Exception $e) {
            Log::error('Error creating summary sheet: ' . $e->getMessage());
        }
    }

    /**
     * Create summary section in summary sheet
     */
    private function createSummarySection($sheet, $attendanceSummary): void
    {
        $sheet->setCellValue('A5', 'RINGKASAN KESELURUHAN');
        $this->styleHeader($sheet, 'A5', 14);

        $summaryData = [
            ['Total Karyawan', $attendanceSummary['total_employees']],
            ['Total Hadir', $attendanceSummary['hadir']],
            ['Total Izin', $attendanceSummary['izin']],
            ['Total Alpha', $attendanceSummary['alpha']]
        ];

        $col = 'A';
        foreach ($summaryData as $data) {
            $sheet->setCellValue($col . '7', $data[0]);
            $sheet->setCellValue(++$col . '7', $data[1]);
            $col++;
        }

        // Style summary row
        $sheet->getStyle('A7:H7')->getFont()->setBold(true);
        $sheet->getStyle('A7:H7')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E3F2FD');
    }

    /**
     * Create employee summary table
     */
    private function createEmployeeSummaryTable($sheet, $employeeAttendanceSummary): void
    {
        $row = 10;
        $sheet->setCellValue('A' . $row, 'RINGKASAN PER KARYAWAN');
        $this->styleHeader($sheet, 'A' . $row, 14);

        // Table headers
        $row += 2;
        $headers = ['Nama Karyawan', 'Departemen', 'Hadir', 'Izin', 'Alpha', 'Libur', 'Persentase Kehadiran'];
        $this->createTableHeaders($sheet, $headers, $row);

        // Table data
        $row++;
        foreach ($employeeAttendanceSummary as $empSummary) {
            $this->fillEmployeeRow($sheet, $empSummary, $row);
            $row++;
        }

        // Add borders to table
        $tableRange = 'A12:G' . ($row - 1);
        $sheet->getStyle($tableRange)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
    }

    /**
     * Fill employee row data
     */
    private function fillEmployeeRow($sheet, $empSummary, $row): void
    {
        $data = [
            $empSummary['name'],
            $empSummary['department'],
            $empSummary['hadir'],
            $empSummary['izin'],
            $empSummary['alpha'],
            $empSummary['libur'],
            number_format($empSummary['attendance_percentage'], 2) . '%'
        ];

        $col = 'A';
        foreach ($data as $value) {
            $sheet->setCellValue($col . $row, $value);
            $col++;
        }
    }

    /**
     * Create table headers
     */
    private function createTableHeaders($sheet, $headers, $row): void
    {
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . $row, $header);
            $col++;
        }

        $headerRange = 'A' . $row . ':G' . $row;
        $sheet->getStyle($headerRange)->getFont()->setBold(true);
        $sheet->getStyle($headerRange)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('BBDEFB');
    }

    /**
     * Style header cells
     */
    private function styleHeader($sheet, $cell, $fontSize): void
    {
        $sheet->getStyle($cell)->getFont()->setBold(true)->setSize($fontSize);
        $sheet->getStyle($cell)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    }

    /**
     * Create Detail Sheet with improved error handling
     */
    private function createDetailSheet($spreadsheet, $attendanceList, $selectedMonth, $selectedYear)
    {
        try {
            $spreadsheet->createSheet();
            $sheet = $spreadsheet->getSheet(1);
            $sheet->setTitle('Detail Absensi');

            // Header
            $monthName = Carbon::createFromDate($selectedYear, $selectedMonth, 1)->locale('id')->isoFormat('MMMM YYYY');
            $sheet->setCellValue('A1', 'DETAIL ABSENSI BULANAN');
            $sheet->setCellValue('A2', 'Periode: ' . $monthName);

            // Style header
            $sheet->mergeCells('A1:E1');
            $this->styleHeader($sheet, 'A1', 16);

            // Table headers
            $headers = ['Tanggal', 'Nama Karyawan', 'Departemen', 'Status', 'Keterangan'];
            $this->createTableHeaders($sheet, $headers, 4);

            // Fill data
            $row = 5;
            foreach ($attendanceList as $attendance) {
                $this->fillAttendanceDetailRow($sheet, $attendance, $row);
                $row++;
            }

            // Add borders and styling
            $tableRange = 'A4:E' . ($row - 1);
            $sheet->getStyle($tableRange)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // Auto-size columns
            foreach (range('A', 'E') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
        } catch (Exception $e) {
            Log::error('Error creating detail sheet: ' . $e->getMessage());
        }
    }

    /**
     * Fill attendance detail row
     */
    private function fillAttendanceDetailRow($sheet, $attendance, $row): void
    {
        $data = [
            $attendance['date'],
            $attendance['employee_name'],
            $attendance['department'],
            $attendance['status'],
            '' // Keterangan - bisa ditambahkan jika diperlukan
        ];

        $col = 'A';
        foreach ($data as $value) {
            $sheet->setCellValue($col . $row, $value);
            $col++;
        }
    }

    /**
     * Create Calendar Sheet with improved layout
     */
    private function createCalendarSheet($spreadsheet, $employeesList, $selectedMonth, $selectedYear)
    {
        try {
            $spreadsheet->createSheet();
            $sheet = $spreadsheet->getSheet(2);
            $sheet->setTitle('Calendar View');

            $targetDate = Carbon::createFromDate($selectedYear, $selectedMonth, 1);
            $monthName = $targetDate->locale('id')->isoFormat('MMMM YYYY');

            // Header
            $sheet->setCellValue('A1', 'KALENDER ABSENSI - ' . $monthName);
            $sheet->mergeCells('A1:H1');
            $this->styleHeader($sheet, 'A1', 16);

            // Days of week headers
            $daysOfWeek = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
            $this->createCalendarHeaders($sheet, $daysOfWeek);

            // Generate and fill calendar data
            $calendarData = $this->indexService->generateCalendarData($targetDate, $employeesList);
            $this->fillCalendarData($sheet, $calendarData);
        } catch (Exception $e) {
            Log::error('Error creating calendar sheet: ' . $e->getMessage());
        }
    }

    /**
     * Create calendar headers
     */
    private function createCalendarHeaders($sheet, $daysOfWeek): void
    {
        $row = 3;
        $col = 'A';
        foreach ($daysOfWeek as $day) {
            $sheet->setCellValue($col . $row, $day);
            $sheet->getStyle($col . $row)->getFont()->setBold(true);
            $sheet->getStyle($col . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E3F2FD');
            $sheet->getColumnDimension($col)->setWidth(15);
            $col++;
        }
    }

    /**
     * Fill calendar data
     */
    private function fillCalendarData($sheet, $calendarData): void
    {
        $row = 4;
        foreach ($calendarData as $week) {
            $col = 'A';
            foreach ($week as $day) {
                $cellValue = $this->formatCalendarDayCell($day);
                $sheet->setCellValue($col . $row, $cellValue);

                $this->styleCalendarCell($sheet, $col . $row, $day);
                $col++;
            }
            $row++;
        }

        // Add borders to calendar
        $calendarRange = 'A3:G' . ($row - 1);
        $sheet->getStyle($calendarRange)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
    }

    /**
     * Format calendar day cell content
     */
    private function formatCalendarDayCell($day): string
    {
        $cellValue = $day['day'];
        if (isset($day['summary'])) {
            $summary = $day['summary'];
            $cellValue .= "\nH:" . $summary['hadir'] .
                " I:" . $summary['izin'] .
                " A:" . $summary['alpha'];
        }
        return $cellValue;
    }

    /**
     * Style calendar cell
     */
    private function styleCalendarCell($sheet, $cellAddress, $day): void
    {
        $sheet->getStyle($cellAddress)->getAlignment()->setWrapText(true);
        $sheet->getRowDimension(substr($cellAddress, 1))->setRowHeight(50);

        if (!$day['is_current_month']) {
            $sheet->getStyle($cellAddress)->getFont()->getColor()->setRGB('CCCCCC');
        }

        if ($day['is_holiday']) {
            $sheet->getStyle($cellAddress)->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB('FFCDD2');
        } elseif ($day['is_weekend']) {
            $sheet->getStyle($cellAddress)->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB('F5F5F5');
        }
    }
}
