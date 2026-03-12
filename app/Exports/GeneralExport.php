<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;


class GeneralExport implements FromCollection, WithHeadings, WithStyles, WithEvents     
{
    protected $collection;
    protected $headings;
    protected $columnLen;


    public function __construct($collection, $headings)
    {
        $this->collection = $collection;
        $this->headings = $headings;
        $this->columnLen = count($headings);
    }

    public function collection()
    {
        return $this->collection;
    }

    public function headings(): array
    {
        return $this->headings;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text.
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'd4d4d8'], 
                ],
        
            ],
        ];
    }

     /**
     * @return array
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $lastColumn = 'A';

                for ($i = 0; $i < $this->columnLen; $i++) {
                    $lastColumn++;
                }

                $lastColumn = chr(ord($lastColumn) - 1);
                
                $lastColumnHeader = $lastColumn . '1';
                $sheet->getStyle("A1:$lastColumnHeader")->applyFromArray([
                    'font' => ['bold' => true],
                ]);

                // Apply borders to the table
                $styleArray = [
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '000000'],
                        ],
                    ],
                ];

                $sheet->getStyle("A1:$lastColumn" . $sheet->getHighestRow())->applyFromArray($styleArray);

                foreach (range('A', $lastColumn) as $columnID) {
                    $sheet->getColumnDimension($columnID)->setAutoSize(true);
                }
            },
        ];
    }
}
