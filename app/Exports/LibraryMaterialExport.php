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

class LibraryMaterialExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithEvents, WithColumnFormatting
{

    private $headings = [
        'Accession No.', 
        'Call No.', 
        'ISBN / ISSN',
        'Title',
        'Edition',
        'Volume',
        'Authors',
        'Publisher',
        'Date of Publication',
        'Place of Publication',
        'No. of Copies',
        'Category',
        'Material Type',
        'Sublocation',
    ];

    private $headings_amya = [
        'Accession No.', 
        'Call No.', 
        'ISBN / ISSN',
        'Title',
        'Edition',
        'Volume',
        'Authors',
        'Publisher',
        'Date of Publication',
        'Place of Publication',
        'No. of Copies',
        'Department',
        'Category',
        'Material Type',
        'Sublocation',
    ];

    /**
    * @return \Illuminate\Support\Collection
    */

    public function collection()
    {
        $sort = session('sort_by');
        $order = session('order_by');

        if($sort == null && $order == null){
            $sort_by = 'book_date_added';
            $order_by = 'asc';
        }else{
            if($sort == 0){$sort_by = 'book_date_added';}
            if($sort == 1){$sort_by = 'book_accession';}
            if($sort == 2){$sort_by = 'book_isbn';}
            if($sort == 3){$sort_by = 'book_title';}
            if($sort == 4){$sort_by = 'book_publisher';}
            if($sort == 5){$sort_by = 'book_date_published';}
            if($sort == 6){$sort_by = 'book_city_published';}
            if($sort == 7){$sort_by = 'cat_name';}
            if($sort == 8){$sort_by = 'mat_name';}
            if($sort == 9){$sort_by = 'subloc_name';}
            if($sort == 10){$sort_by = 'dep_name';}

            if($order == 0){$order_by = 'asc';}
            if($order == 1){$order_by = 'desc';}
        }


        $get_all_library_materials = DB::table('book_location')
        ->where('book_location.school_id','=',session('school_id'))
        ->where('bl_datedeleted','=',null)
        ->where('bl_status','=',1)
        ->join('book','book.book_id','=','book_location.book_id')
        ->join('category','category.cat_id','=','book_location.cat_id')
        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
        ->join('material_type','material_type.mat_id','=','book_location.mat_id')
        ->leftjoin('department','department.dep_id','=','book.dep_id')
        ->select('book_location.*', 'book.*', 'category.*','sublocation.*','material_type.*','department.*', 'book_location.book_accession as book_acc','book_location.book_call_num as book_call','book_location.bl_quantity as total_copies','bl_status as book_authors','book.dep_id as department', 'book.dep_id as dep')
        ->orderBy($sort_by, $order_by)
        ->groupBy('book_location.book_id')
        ->get();

        foreach($get_all_library_materials as $key => $value){
            $all_authors = DB::table('book_author')
            ->where('book_id','=',$value->book_id)
            ->pluck('ba_name')
            ->toArray();

            $get_all_library_materials[$key]->book_authors = substr(array_to_string(array_unique($all_authors)), 1);
        }

        foreach($get_all_library_materials as $key => $value){
            $all_acc = DB::table('book_location')
            ->where('book_id','=',$value->book_id)
            ->where('bl_datedeleted','=',null)
            ->where('book_location.school_id','=',session('school_id'))
            ->pluck('book_accession')
            ->toArray();

            $get_all_library_materials[$key]->book_acc = substr(array_to_string(array_unique($all_acc)), 1);
        }

        foreach($get_all_library_materials as $key => $value){
            $get_all_library_materials[$key]->total_copies = get_total_avail_copies($value->book_id);
        }

        foreach($get_all_library_materials as $key => $value){
            $all_book_call = DB::table('book_location')
            ->where('book_id','=',$value->book_id)
            ->where('bl_datedeleted','=',null)
            ->where('book_location.school_id','=',session('school_id'))
            ->pluck('book_call_num')
            ->toArray();

            $get_all_library_materials[$key]->book_call = substr(array_to_string(array_unique($all_book_call)), 1);
        }

        if(session('school_id') == 6){
            foreach($get_all_library_materials as $key => $value){
                $dep_list = [];
                if(json_decode($value->dep) != []){
                    foreach(json_decode($value->dep) as $dep){
                              array_push($dep_list, get_dept_details($dep)->dep_name);
                         }
                }
              
    
               $get_all_library_materials[$key]->department = substr(array_to_string(array_unique($dep_list)), 1);
            }
        }

        if($sort_by == 'dep_name' && $order_by == 'asc'){
            $get_all_library_materials = $get_all_library_materials->sortBy('department');
        }elseif($sort_by == 'dep_name' && $order_by == 'desc'){
            $get_all_library_materials = $get_all_library_materials->sortByDesc('department');
        }else{
            $get_all_library_materials = $get_all_library_materials;
        }
    
        

    //    $name_list = array();
       
    //    for($i = 0; $i < 100; $i++){
    //         array_push($name_list, array( "mat_name" => $mat_type , "subloc_name" => $subloc ));
    // }

        return collect($get_all_library_materials);

    }

    public function map($get_all_library_materials): array
    {
        
            if(session('school_id') != 6){
                return [
                $get_all_library_materials->book_acc,
                $get_all_library_materials->book_call,
                $get_all_library_materials->book_isbn,
                $get_all_library_materials->book_title,
                $get_all_library_materials->book_edition,
                $get_all_library_materials->book_volume,
                $get_all_library_materials->book_authors,
                $get_all_library_materials->book_publisher,
                $get_all_library_materials->book_date_published,
                $get_all_library_materials->book_city_published,
                $get_all_library_materials->total_copies,
                $get_all_library_materials->cat_name,
                $get_all_library_materials->mat_name,
                $get_all_library_materials->subloc_name,
            ];
           
            }else{
                return [
                $get_all_library_materials->book_acc,
                $get_all_library_materials->book_call,
                $get_all_library_materials->book_isbn,
                $get_all_library_materials->book_title,
                $get_all_library_materials->book_edition,
                $get_all_library_materials->book_volume,
                $get_all_library_materials->book_authors,
                $get_all_library_materials->book_publisher,
                $get_all_library_materials->book_date_published,
                $get_all_library_materials->book_city_published,
                $get_all_library_materials->total_copies,
                $get_all_library_materials->department,
                $get_all_library_materials->cat_name,
                $get_all_library_materials->mat_name,
                $get_all_library_materials->subloc_name,
            ];
            }
       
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
        if(session('school_id') != 6){
            return $this->headings;
        }else{
            return $this->headings_amya;
        }
    
        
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