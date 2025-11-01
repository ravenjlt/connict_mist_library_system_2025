<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StudentPenaltyExport;

class ReportController extends Controller
{
    public function report(){
        session()->put('active_sidebar', 11);

        $stud_penalties = DB::table('borrow_penalty')
        ->where('bp_status', '=', 0)
        ->where('student.school_id','=',session('school_id'))
        ->join('penalties','penalties.pen_id','=','borrow_penalty.pen_id')
        ->join('borrow','borrow.bor_id','=','borrow_penalty.bor_id')
        ->join('student','student.stud_id','=','borrow.stud_id')
        ->get();

        return view('transaction.report',compact('stud_penalties'));
    }

    public function export_stud_penalties(){
        session()->put('active_sidebar', 11);
        $excel_title = 'StudentPenalties';
        $sheet_title1 = date('M d, Y');


        return Excel::download(new StudentPenaltyExport, $excel_title.' ('.$sheet_title1.') .xlsx');
    }
}
