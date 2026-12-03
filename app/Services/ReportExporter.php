<?php

namespace App\Services;

use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExporter
{
    public function pdf(string $view, array $data, string $filename): \Illuminate\Http\Response
    {
        $opt = new Options;
        $opt->set('isRemoteEnabled', false);
        $opt->set('defaultFont', 'DejaVu Sans');
        $pdf = new Dompdf($opt);
        $pdf->loadHtml(view($view, $data)->render());
        $pdf->setPaper('A4');
        $pdf->render();

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    /**
     * @param  array<string, array{headers: array, rows: array, money?: array}>  $sheets
     */
    public function excel(array $sheets, string $filename, string $title): StreamedResponse
    {
        $book = new Spreadsheet;
        $book->getProperties()->setTitle($title)->setCreator(config('app.name'));
        $first = true;
        foreach ($sheets as $name => $sheet) {
            $ws = $first ? $book->getActiveSheet() : $book->createSheet();
            $first = false;
            $ws->setTitle(mb_substr($name, 0, 31));
            $ws->fromArray([$title.' — '.$name], null, 'A1');
            $ws->getStyle('A1')->getFont()->setBold(true)->setSize(13);
            $ws->fromArray($sheet['headers'], null, 'A3');
            $lastCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($sheet['headers']));
            $ws->getStyle("A3:{$lastCol}3")->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
            $ws->getStyle("A3:{$lastCol}3")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('4F46E5');
            $row = 4;
            foreach ($sheet['rows'] as $r) {
                $ws->fromArray(array_values($r), null, "A{$row}");
                if (! empty($r['__bold'] ?? false) || (isset($r[0]) && is_string($r[0]) && str_starts_with($r[0], 'TOTAL'))) {
                    $ws->getStyle("A{$row}:{$lastCol}{$row}")->getFont()->setBold(true);
                }
                $row++;
            }
            foreach ($sheet['money'] ?? [] as $col) {
                $ws->getStyle("{$col}4:{$col}{$row}")->getNumberFormat()->setFormatCode('"Rp" #,##0;[Red]-"Rp" #,##0');
            }
            foreach (range(1, count($sheet['headers'])) as $i) {
                $ws->getColumnDimension(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i))->setAutoSize(true);
            }
        }
        $book->setActiveSheetIndex(0);

        return response()->streamDownload(function () use ($book) {
            (new Xlsx($book))->save('php://output');
        }, $filename, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }
}
