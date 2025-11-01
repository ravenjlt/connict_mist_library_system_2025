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

class StudentPenaltyExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithEvents, WithColumnFormatting
{

    private $headings = [
        'Student Number', 
        'Student Name',
        'Fine Description',
        'Fine Amount',
    ];

    /**
    * @return \Illuminate\Support\Collection
    */

    public function collection()
    {
        $stud_penalties = DB::table('borrow_penalty')
        ->where('bp_status', '=', 0)
        ->where('student.school_id','=',session('school_id'))
        ->join('penalties','penalties.pen_id','=','borrow_penalty.pen_id')
        ->join('borrow','borrow.bor_id','=','borrow_penalty.bor_id')
        ->join('student','student.stud_id','=','borrow.stud_id')
        ->get();

    //    $name_list = array();
       
    //    for($i = 0; $i < 100; $i++){
    //         array_push($name_list, array( "mat_name" => $mat_type , "subloc_name" => $subloc ));
    // }

        return collect($stud_penalties);

    }

    public function map($stud_penalties): array
    {
        return [
            $stud_penalties->stud_number,
            $stud_penalties->stud_firstname. ' ' .$stud_penalties->stud_lastname,
            $stud_penalties->pen_name.','.$stud_penalties->bp_add_fee_desc,
            $stud_penalties->pen_amount * (get_days_past_due($stud_penalties->bor_id) + (int)$stud_penalties->bp_add_fee),
       ];
    }

    public function columnFormats(): array
    {
        return [
            'E' => NumberFormat::FORMAT_TEXT,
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