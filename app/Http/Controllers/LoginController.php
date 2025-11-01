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

class LoginController extends Controller
{
    public function login(){
        return view('main_frontend.sections.main_login');
    }

    public function logout(){
        $acc_abbrev = session('school_abbr');
        session()->flush();
        return redirect()->action([MainController::class, 'home'],  [$acc_abbrev]); 
    }

    //login from website dropdown admin
    public function validateLogin(request $request){

        $username = $request->username;
        $password = $request->password;
        $loc_id = session('school_id');

        $user= DB::table('user')
        ->where('usr_username','=', $username )
        ->where('school_id','=',session('school_id'))
        ->where('loc_id','=',$loc_id)
        ->where('usr_password','=', hash( "sha256" , $password ))
        ->where('usr_status','=',1)
        ->first();

        if($user) {
            // Add session variables
            $school_abbr = DB::table('school')
            ->where('school_id','=',session('school_id'))
            ->select('school_abbr','school_website','school_library_logs')
            ->first();
    
            $abbr = $school_abbr->school_abbr;

            session()->put('ln', $user->usr_last_name);
            session()->put('fn', $user->usr_first_name);
            session()->put('mn', $user->usr_middle_name);
            session()->put('username', $user->usr_username);
            session()->put('usr_access', $user->usr_access);
            session()->put('loc_id', $user->loc_id);
            session()->put('usr_id', $user->usr_id);
            session()->put('usr_school_id', $user->school_id);
            session()->put('school_abbr', $abbr);
            session()->put('usr_image', $user->usr_image);
            session()->put('return_stud_id', null);
            session()->put('website', $school_abbr->school_website);
            session()->put('logs', $school_abbr->school_library_logs);


            //first login
            $log_count = DB::table('logs')
            ->whereDate('log_date','=',date('Y-m-d'))
            ->where('school_id','=',$user->school_id)
            ->count();

            if($log_count == 1){
               // raven();
            }
  
            $log = DB::table('logs')  
                ->insertGetId([ 
                    'log_date' => Carbon::now(), 
                    'usr_id' => $user->usr_id,
                    'log_ip' => \Request::ip(),
                    'school_id' => $user->school_id
                ]); 
        
            return redirect()->action([AdminController::class, 'admin_dashboard']); 

        }else{
          Toastr::error('Invalid username or password','Error');
          return redirect()->back();
        }   
    }

    //visitor logs monitor
    public function login_logs($school_abbr){
        $school_id = DB::table('school')
        ->where('school_abbr','=', $school_abbr)
        ->where('school_status','=', 1)
        ->select('school_id','school_name','school_logo')
        ->first();

        if($school_id){
            session()->put('school_id', $school_id->school_id);
            session()->put('school_abbr', $school_abbr);
            session()->put('school_logo', $school_id->school_logo);
            session()->put('school_name', $school_id->school_name);
            session()->put('active_page', 1);

            $visitor_logs = DB::table('visitor_logs')
            ->join('student','student.stud_id','=','visitor_logs.stud_id')
            ->where('visitor_logs.school_id','=',)
            ->get();
            
        }

        return view('main_frontend.sections.main_login_logs');
    }

    private $other_URL = 'https://www.infinit-lms.com/api/library/';
    
    public function validate_login_logs(request $request){
        //usr_access = 1 = school library admin
        //usr_access = 2 = library assistant
        //usr_access = 3 = personnel

        $username = $request->username;
        $password = $request->password;
        $loc_id = session('school_id');

        $user= DB::table('user')
        ->where('usr_username','=', $username )
        ->where('school_id','=',session('school_id'))
        ->where('loc_id','=',$loc_id)
        ->where('usr_password','=', hash( "sha256" , $password ))
        ->where('usr_access','=',3)
        ->where('usr_status','=',1)
        ->first();

        if($user) {

            $school_abbr = DB::table('school')
            ->where('school_id','=',session('school_id'))
            ->select('school_abbr','school_logo','school_website','school_library_logs','school_id')
            ->first();
    
            $abbr = $school_abbr->school_abbr;

            session()->put('ln', $user->usr_last_name);
            session()->put('fn', $user->usr_first_name);
            session()->put('mn', $user->usr_middle_name);
            session()->put('username', $user->usr_username);
            session()->put('usr_access', $user->usr_access);
            session()->put('loc_id', $user->loc_id);
            session()->put('usr_id', $user->usr_id);
            session()->put('usr_school_id', $school_abbr->school_id);
            session()->put('school_abbr', $abbr);
            session()->put('usr_image', $user->usr_image);
            session()->put('return_stud_id', null);
            session()->put('school_logo', $school_abbr->school_logo);
            session()->put('website', $school_abbr->school_website);
            session()->put('logs', $school_abbr->school_library_logs);

            return view('logs.logs_dashboard');

        }else{
          Toastr::error('Invalid username or password','Error');
          return redirect()->back();
        }   
    }

    //login from website student
    public function validate_login_student(request $request){
        $id_number = $request->id_number;
        $lastname = $request->lastname;

        $loc_id = session('school_id');

        $student = DB::table('student')
        ->where('stud_number','=', $id_number )
        ->where('school_id','=',session('school_id'))
        ->where('stud_lastname','=',$lastname)
        ->where('stud_status','=',1)
        ->first();

        if($student) {
            // Add session variables

            session()->put('account_id', $student->stud_number);
            session()->put('usr_school_id', $student->school_id);
            session()->put('usr_access', 'student');

            $log_count = DB::table('student_logs')
            ->whereDate('st_log_date','=',date('Y-m-d'))
            ->where('school_id','=',$student->school_id)
            ->count();

            if($log_count == 1){
                //raven1();
            }

            $log = DB::table('student_logs')  
                ->insertGetId([ 
                    'st_log_date' => Carbon::now(), 
                    'stud_id' => $student->stud_id,
                    'st_log_ip' => \Request::ip(),
                    'school_id' => $student->school_id
                ]); 
            return redirect()->back();

        }else{
          Toastr::error('Invalid Login Credentials','Invalid');
          return redirect()->back();
        }   
    }

}


   



