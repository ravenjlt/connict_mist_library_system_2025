<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;

use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

use DB;

class TemplateExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithEvents, WithColumnFormatting
{

    private $headings = [
        'Accession No.', 
        'Call Number',
        'ISBN / ISSN', 
        'Title',
        'Edition',
        'Introduction',
        'Publisher',
        'Date of Publication',
        'Place of Publication',
        'Quantity',
        'Author 1',
        'Author 2',
        'Author 3',
        'Author 4',
        'Author 5',
        'Author 6',
        'Author 7',
        'Author 8',
        'Author 9',
        'Author 10',
        'Editor 1',
        'Editor 2',
        'Editor 3',
        'Material Type',
        'Category',
        'Sublocation'
    ];

    /**
    * @return \Illuminate\Support\Collection
    */

    public function collection()
    {
        $mat_type = DB::table('material_type')
        ->where('mat_status', '=', 1)
        ->where('mat_id','=',session('material_type'))
        ->where('school_id','=',session('school_id'))
        ->pluck('mat_name')->first();

        $category = DB::table('category')
        ->where('cat_status', '=', 1)
        ->where('cat_id','=',session('category'))
        ->where('school_id','=',session('school_id'))
        ->pluck('cat_name')->first();

        $subloc = DB::table('sublocation')
        ->where('subloc_status', '=', 1)
        ->where('subloc_id','=',session('sublocation'))
        ->where('school_id','=',session('school_id'))
        ->pluck('subloc_name')->first();

       $name_list = array();
       
       for($i = 0; $i < 100; $i++){
            array_push($name_list, array( "mat_name" => $mat_type , "cat_name" => $category , "subloc_name" => $subloc ));
    }

        return collect($name_list);

    }

    public function map($name_list): array
    {
        return [
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            $name_list['mat_name'],
            $name_list['cat_name'],
            $name_list['subloc_name'],
       ];
    }

    public function columnFormats(): array
    {
        return [
            'H' => NumberFormat::FORMAT_TEXT,
        ];
    }

     
    public function startCell(): string
    {
        return 'A1';
    }    

    public function startRow(): string
    {
        return 'A2';
    }
    
    
    public function headings() : array
    {
    
        return $this->headings;
    }    
    
    public function registerEvents() : array
    {
        return [
            AfterSheet::class    => function(AfterSheet $event) {
    
                $event->sheet->setCellValue('A2', 'Current Term:'); 
                $event->sheet->getDelegate()->setCellValue('B2', $current_terms);
    
    
                $cellRange = 'A4:E4'; // All headers
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setSize(14);
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->getColor()
                       ->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_WHITE);
                $event->sheet->getDelegate()->getStyle($cellRange)->getFill()
                       ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                       ->getStartColor()->setARGB('FF17a2b8');
                $event->sheet->setAutoFilter($cellRange);


            },
        ];
    }   

}