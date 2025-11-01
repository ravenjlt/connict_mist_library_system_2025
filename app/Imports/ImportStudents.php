<?php

namespace App\Imports;
use DB;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Carbon\Carbon;

class ImportStudents implements ToCollection, WithStartRow
{
    
    /**
    * @param Collection $collection
    */

    public function startRow(): int
    {
        return 2;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) 
        {
            $existing_student = DB::table('student')
            ->where('stud_number','=',$row[0])
            ->where('school_id','=',session('school_id'))
            ->first();

            if($existing_student == null){
                DB::table('student')
                ->insert([
                    'stud_number' => $row[0],
                    'stud_firstname' => $row[1],
                    'stud_lastname' => $row[2],
                    'stud_mobile_num' => (int) $row[3],
                    'stud_email' => $row[4],
                    'school_id' => session('school_id'),
                    'stud_status' => 1,
                    'stud_addedby' => session('usr_id'),
                    'stud_date_added' => DB::raw('CURRENT_TIMESTAMP'),
                ]);
            }

        }
    }
}
