<?php

namespace App\Libraries;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Csv;

class ExportService
{
    /**
     * Export data to Excel
     */
    public function exportToExcel($data, $filename, $headers = [])
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set headers
        if (empty($headers) && !empty($data)) {
            $headers = array_keys($data[0]);
        }

        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', ucwords(str_replace('_', ' ', $header)));
            $sheet->getStyle($col . '1')->getFont()->setBold(true);
            $col++;
        }

        // Set data
        $row = 2;
        foreach ($data as $item) {
            $col = 'A';
            foreach ($headers as $header) {
                $value = $item[$header] ?? '';
                $sheet->setCellValue($col . $row, $value);
                $col++;
            }
            $row++;
        }

        // Auto-size columns
        foreach (range('A', $col) as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        // Save to file
        $writer = new Xlsx($spreadsheet);
        $filepath = WRITEPATH . 'exports/' . $filename . '.xlsx';
        
        // Create exports directory if it doesn't exist
        if (!is_dir(WRITEPATH . 'exports')) {
            mkdir(WRITEPATH . 'exports', 0755, true);
        }

        $writer->save($filepath);

        return $filepath;
    }

    /**
     * Export data to CSV
     */
    public function exportToCsv($data, $filename, $headers = [])
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set headers
        if (empty($headers) && !empty($data)) {
            $headers = array_keys($data[0]);
        }

        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', ucwords(str_replace('_', ' ', $header)));
            $col++;
        }

        // Set data
        $row = 2;
        foreach ($data as $item) {
            $col = 'A';
            foreach ($headers as $header) {
                $value = $item[$header] ?? '';
                $sheet->setCellValue($col . $row, $value);
                $col++;
            }
            $row++;
        }

        // Save to file
        $writer = new Csv($spreadsheet);
        $filepath = WRITEPATH . 'exports/' . $filename . '.csv';
        
        // Create exports directory if it doesn't exist
        if (!is_dir(WRITEPATH . 'exports')) {
            mkdir(WRITEPATH . 'exports', 0755, true);
        }

        $writer->save($filepath);

        return $filepath;
    }

    /**
     * Export data to PDF (simple table format)
     */
    public function exportToPdf($data, $filename, $title = '', $headers = [])
    {
        // Using TCPDF
        $pdf = new \TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

        // Set document information
        $pdf->SetCreator('OCC System');
        $pdf->SetAuthor('OCC System');
        $pdf->SetTitle($title);

        // Remove default header/footer
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);

        // Add a page
        $pdf->AddPage();

        // Set font
        $pdf->SetFont('helvetica', 'B', 16);
        $pdf->Cell(0, 10, $title, 0, 1, 'C');
        $pdf->Ln(5);

        // Set headers
        if (empty($headers) && !empty($data)) {
            $headers = array_keys($data[0]);
        }

        // Create HTML table
        $html = '<table border="1" cellpadding="4">';
        $html .= '<thead><tr>';
        foreach ($headers as $header) {
            $html .= '<th><b>' . ucwords(str_replace('_', ' ', $header)) . '</b></th>';
        }
        $html .= '</tr></thead>';

        $html .= '<tbody>';
        foreach ($data as $item) {
            $html .= '<tr>';
            foreach ($headers as $header) {
                $value = $item[$header] ?? '';
                $html .= '<td>' . htmlspecialchars($value) . '</td>';
            }
            $html .= '</tr>';
        }
        $html .= '</tbody></table>';

        $pdf->SetFont('helvetica', '', 10);
        $pdf->writeHTML($html, true, false, true, false, '');

        // Save to file
        $filepath = WRITEPATH . 'exports/' . $filename . '.pdf';
        
        // Create exports directory if it doesn't exist
        if (!is_dir(WRITEPATH . 'exports')) {
            mkdir(WRITEPATH . 'exports', 0755, true);
        }

        $pdf->Output($filepath, 'F');

        return $filepath;
    }
}
