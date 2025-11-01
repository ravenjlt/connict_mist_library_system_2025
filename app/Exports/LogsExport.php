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

class LogsExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithEvents, WithColumnFormatting
{

    private $headings = [
        'Date',
        'ID Number', 
        'Name', 
        'Time',
    ];

    /**
    * @return \Illuminate\Support\Collection
    */
    private $other_URL = 'https://www.infinit-lms.com/api/library/';
    public function collection()
    {

        $get_all_logs = log_api(session('startdate') ? session('startdate') : date('Y-m-d'), session('enddate') ? session('enddate') : date('Y-m-d'), $this->other_URL);
    //    $name_list = array();
       
    //    for($i = 0; $i < 100; $i++){
    //         array_push($name_list, array( "mat_name" => $mat_type , "subloc_name" => $subloc ));
    // }

       $logs = array();
       
       foreach(array_reverse($get_all_logs['location_details']) as $log){
            if($log['qraType'] == 1){
                array_push($logs, array( "date" => $log['qraDate'] , "student_id" => $log['usrUserName'], "name" => $log['name'], "time" => $log['qraDate'] ));
            }
        }

        return collect($logs);
    }

    public function map($logs): array
    {
        return [
            date('F d, Y', strtotime($logs['date'])),
            $logs['student_id'],
            $logs['name'],
            date('h:i a', strtotime($logs['time']))
       ];
    }

    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_TEXT,
            'F' => NumberFormat::FORMAT_TEXT,
            'C' => NumberFormat::FORMAT_NUMBER,
            'G' => NumberFormat::FORMAT_TEXT,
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