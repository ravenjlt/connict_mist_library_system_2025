<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use RealRashid\SweetAlert\Facades\Alert;
use Validator;
use Storage;
use Response;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Http;

class LogsController extends Controller
{
    private $other_URL = 'https://www.infinit-lms.com/api/library/';
    
    public function view_logs(request $request){

        header('Content-Type','application/json');
        $library_logs = log_api(date('Y-m-d'), date('Y-m-d'), ($this->other_URL));

        return view('logs.logs_table', compact('library_logs'));
    }

    public function admin_view_logs(request $request){
        session()->put('active_sidebar', 16);

        session()->forget('filtered_logs');
        session()->forget('startdate');
        session()->forget('enddate');
    
        $library_logs = log_api(date('Y-m-d'), date('Y-m-d'), ($this->other_URL));

        //qraType[1] = checkin
        //qraType[0] = checkout

        foreach($library_logs['location_details'] as $logs){

            $student_id = DB::table('student')
            ->where('stud_number','=',$logs['usrUserName'])
            ->pluck('stud_id')
            ->first();
            
            $record = DB::table('visitor_logs')
            ->where('stud_id','=',$student_id)
            ->where('visit_date','=',$logs['qraDate'])
            ->where('visit_type','=', $logs['qraType'])
            ->where('school_id','=',session('school_id'))
            ->first();

            if($record == null){
                DB::table('visitor_logs')
                ->insert([
                    'stud_id' => $student_id,
                    'visit_date' => $logs['qraDate'],
                    'visit_type' => $logs['qraType'],
                    'school_id' => session('school_id')
                ]);
            }
        }
    
        return view('library.admin_view_logs', compact('library_logs'));
    }

    function dashboard(){
        return view('logs.logs_dashboard');
    }

    function filter_logs(request $request){
        session()->put('active_sidebar', 16);
        $startdate = $request->date_from; 
        $enddate = $request->date_to;
        
       if(($request->date_to < $request->date_from) || $request->date_to == null || $request->date_from == null){
            Toastr::error('Invalid Date','Invalid Date');
            return redirect()->back();
       }else{
            session()->put('filtered_logs', 1);
            session()->put('startdate', $startdate);
            session()->put('enddate', $enddate);

            $library_logs = log_api($startdate, $enddate, ($this->other_URL));

        return view('library.admin_view_logs', compact('library_logs'));
       }
    }

    function generate_logs_for_printing(){
        if(session('filtered_logs') == 1){ //filtered
            $library_logs = log_api(session('startdate'),session('enddate'), ($this->other_URL));
        }else{ //no filter
            $library_logs = log_api(date('Y-m-d'), date('Y-m-d'), ($this->other_URL));
        }

        $log_dates = [];
        foreach($library_logs['location_details'] as $logs){
            array_push($log_dates, date('Y-m-d',strtotime($logs['qraDate'])));
        }
        $dates = array_unique($log_dates);
        
        usort($dates, function ($a, $b) {
            return strtotime($a) - strtotime($b);
        });
        
        return view('print.print_log_report', compact('library_logs','dates'));
    }
}

