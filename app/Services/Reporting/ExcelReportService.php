<?php

namespace App\Services\Reporting;

use App\Models\Attendance;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExcelReportService
{
    /**
     * Build an .xlsx file for the given attendances and return the temp file path.
     */
    public function build(Collection $attendances, string $title = 'Rekap Kehadiran', ?string $period = null): string
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Kehadiran');

        $company = config('app.name');
        $sheet->setCellValue('A1', $company);
        $sheet->setCellValue('A2', $title);
        $sheet->setCellValue('A3', $period ?? now()->translatedFormat('d F Y'));
        $sheet->setCellValue('A4', 'Dibuat: ' . now()->translatedFormat('d/m/Y H:i') . ' WITA');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        $headers = ['ID Karyawan', 'Nama', 'Departemen', 'Shift', 'Tanggal', 'Masuk', 'Keluar', 'Terlambat (menit)', 'Status', 'Jarak (m)'];
        $row = 6;
        $col = 'A';
        foreach ($headers as $h) {
            $sheet->setCellValue($col . $row, $h);
            $col++;
        }
        $sheet->getStyle("A{$row}:J{$row}")->getFont()->setBold(true);
        $sheet->getStyle("A{$row}:J{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF642F3B');
        $sheet->getStyle("A{$row}:J{$row}")->getFont()->getColor()->setARGB('FFFFFFFF');

        $r = $row + 1;
        foreach ($attendances as $a) {
            $sheet->setCellValue("A{$r}", $a->employee?->employee_number);
            $sheet->setCellValue("B{$r}", $a->employee?->full_name);
            $sheet->setCellValue("C{$r}", $a->employee?->department?->department_name);
            $sheet->setCellValue("D{$r}", $a->schedule?->shift?->shift_name);
            $sheet->setCellValue("E{$r}", $a->work_date?->translatedFormat('d/m/Y'));
            $sheet->setCellValue("F{$r}", $a->check_in_at?->format('H:i') ?? '-');
            $sheet->setCellValue("G{$r}", $a->check_out_at?->format('H:i') ?? '-');
            $sheet->setCellValue("H{$r}", $a->late_minutes);
            $sheet->setCellValue("I{$r}", $a->attendance_status?->label());
            $sheet->setCellValue("J{$r}", round($a->check_in_distance_meters ?? 0));
            $r++;
        }

        $lastRow = max($row, $r - 1);
        $sheet->getStyle("A{$row}:J{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle("A6:J{$lastRow}")->applyFromArray([
            'borders' => ['bottom' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D8B99D']]],
        ]);

        foreach (range('A', 'J') as $c) {
            $sheet->getColumnDimension($c)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $tmp = tempnam(sys_get_temp_dir(), 'rh_xlsx_') . '.xlsx';
        $writer->save($tmp);

        return $tmp;
    }
}