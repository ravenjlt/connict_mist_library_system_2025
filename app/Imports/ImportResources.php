<?php

namespace App\Imports;

use DB;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Brian2694\Toastr\Facades\Toastr;
use Carbon\Carbon;

class ImportResources implements ToCollection, WithStartRow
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

        foreach ($rows as $row) {
            if ($row[0] != null) {
                $get_book = DB::table('book')
                    ->where('book_title', '=', $row[3])
                    ->first();

                if ($get_book != null) {
                    // $existing_book = DB::table('book_location')
                    // ->where('book_id','=',$get_book->book_id)
                    // ->first();

                    DB::table('book_location')
                        ->insert([
                            'school_id' => session('school_id'),
                            'subloc_id' => get_id('sublocation', 'subloc_name', $row[25])->subloc_id,
                            'book_isbn' => $row[2],
                            'book_call_num' => $row[1],
                            'book_accession' => $row[0],
                            'book_id' => $get_book->book_id,
                            'cat_id' => get_id('category', 'cat_name', $row[24])->cat_id,
                            'mat_id' => get_id('material_type', 'mat_name', $row[23])->mat_id,
                            'bl_quantity' => 1,
                            'bl_status' => 1,
                            'bl_available_quantity' => 1,
                        ]);
                } else {
                    $book_id = DB::table('book')
                        ->insertGetId([
                            'book_title' => $row[3],
                            'book_intro' => $row[5],
                            'book_edition' => $row[4],
                            'book_publisher' => $row[6],
                            'book_city_published' => $row[8],
                            'book_date_published' => $row[7],
                            'book_status' => 1,
                            'book_date_added' => DB::raw('CURRENT_TIMESTAMP'),
                            'book_addedby' => session('usr_id')
                        ]);

                    DB::table('book_location')
                        ->insert([
                            'school_id' => session('school_id'),
                            'subloc_id' => get_id('sublocation', 'subloc_name', $row[25])->subloc_id,
                            'book_isbn' => $row[2],
                            'book_call_num' => $row[1],
                            'book_accession' => $row[0],
                            'book_id' => $book_id,
                            'cat_id' => get_id('category', 'cat_name', $row[24])->cat_id,
                            'mat_id' => get_id('material_type', 'mat_name', $row[23])->mat_id,
                            'bl_quantity' => 1,
                            'bl_status' => 1,
                            'bl_available_quantity' => 1,
                        ]);

                    $start_col_author = 10;
                    $end_col_author = 19;
                    $auth_array = [];

                    for ($i = $start_col_author; $i <= $end_col_author; $i++) {
                        if ($row[$i] != null) {
                            array_push($auth_array, $row[$i]);
                        }
                    }

                    if (count($auth_array) > 0) {
                        for ($i = 0; $i < count($auth_array); $i++) {
                            DB::table('book_author')
                                ->insert([
                                    'book_id' => $book_id,
                                    'ba_name' => $auth_array[$i]
                                ]);
                        }
                    }

                    $start_col_editor = 20;
                    $end_col_editor = 22;
                    $edit_array = [];

                    for ($i = $start_col_editor; $i <= $end_col_editor; $i++) {
                        if ($row[$i] != null) {
                            array_push($edit_array, $row[$i]);
                        }
                    }

                    if (count($edit_array) > 0) {
                        for ($i = 0; $i < count($edit_array); $i++) {
                            DB::table('book_editor')
                                ->insert([
                                    'book_id' => $book_id,
                                    'be_name' => $edit_array[$i]
                                ]);
                        }
                    }
                }
            }
        }

    }
}