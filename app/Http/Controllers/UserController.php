<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use RealRashid\SweetAlert\Facades\Alert;
use Brian2694\Toastr\Facades\Toastr;
use Validator;
use Storage;
use Response;
use Illuminate\Support\Facades\Http;
use App\Traits\EmailNotifications;

class UserController extends Controller
{
    use EmailNotifications;

    public function manage_profile(){
        $user_data = DB::table('user')
        ->where('usr_id','=', session('usr_id'))
        ->first();

        session()->put('active_sidebar', 1);

        return view('user.profile', compact('user_data'));
    }

    public function update_basic_info(request $request){
        DB::table('user')
        ->where('usr_id','=', session('usr_id'))
        ->update([
            'usr_first_name' => $request->usr_first_name,
            'usr_last_name' => $request->usr_last_name,
            'usr_middle_name' => $request->usr_middle_name,
            'usr_ext_name' => $request->usr_ext_name,
            'usr_gender' => $request->usr_gender,
            'usr_email' => $request->usr_email,
            'usr_landline' => $request->usr_landline,
            'usr_mobile_num' => $request->usr_mobile_num,
        ]);
        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }

    public function update_username(request $request){

        $password = DB::table('user')
        ->where('usr_id','=',session('usr_id'))
        ->first();

        if(hash( "sha256" , $request->curr_password_for_username) == $password->usr_password){
            DB::table('user')
            ->where('usr_id','=', session('usr_id'))
            ->update([
                'usr_username' => $request->new_username,
            ]);
        }else{
            Toastr::error('Incorrect Password','Error');
        }
        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }

    public function update_password(request $request){

        $password = DB::table('user')
        ->where('usr_id','=',session('usr_id'))
        ->first();

        if(hash( "sha256" ,$request->curr_password) == $password->usr_password){
            if($request->new_password1 == $request->new_password2){
                DB::table('user')
                ->where('usr_id','=', session('usr_id'))
                ->update([
                    'usr_password' => hash( "sha256" , $request->new_password2 ),
                ]);

                Toastr::success('Data updated successfully','Success');
            }else{
                Toastr::error('Password does not match','Error');
            }
        }else{
            Toastr::error('Incorrect Old Password','Error');
        }
    
        return redirect()->back();
    }

    public function update_profile_picture(request $request){
        return redirect()->back();
    }

    //sims
    private $other_URL = 'https://stcast.edu.ph/api/elib/'; 
    private $other_URL_1 = 'https://infinit-edu.com/api/elib/';

    //sims faculty/staff
    // private $faculty_URL_1 = 'https://stcast.edu.ph/api/elib/teacher-details';
    // private $faculty_URL_2 = 'https://stcast.edu.ph/api/elib/allteachers';

    //lms
    private $other_URL_2 = 'https://www.infinit-lms.com/api/sims/get_users_data_library';


    //student
    public function student(){
        session()->put('active_sidebar', 8);

        $students = DB::table('student')
        ->where('school_id','=',session('school_id'))
       ->paginate(10);
       
        // $stud_numbers = DB::table('student')
        // ->where('school_id','=',session('school_id'))
        // ->pluck('stud_number')
        // ->toArray();

        // if(session('school_id') == 3){
        //     $myURL = ($this->other_URL).'student-details';
        // }else{
        //     $myURL = ($this->other_URL_1).'student-details';
        // }
        
        // $LMSresponses_json = Http::withHeaders([
        //         'st' => 'vstecs0075',
        //         'at' => 'watchingthecloudsgoby',
        //     ])
        //     ->post( $myURL, 
        //     [
        //         'school_id' => session('school_id'),
        //         'stud_numbers' => $stud_numbers
        //     ]
        // );

        // $student_details = json_decode( $LMSresponses_json,true );

        $book = [];
        $stud_info = [];
        $list_from_sims = [];


        return view('library.students',compact('students','book','stud_info','list_from_sims'));
    }

    public function library_registration(request $request){

        $value = $request->search_val;

        if(check_connection(session('school_id')) == 1){ //connected to sims
            if(session('school_id') == 3){
                $myURL = ($this->other_URL).'all';
                // $myURL_faculty = ($this->faculty_URL_2);
            }else{
                $myURL = ($this->other_URL_1).'all';
            }
            
            //student
            $LMSresponses_json = Http::withHeaders([
                    'st' => 'vstecs0075',
                    'at' => 'watchingthecloudsgoby',
                ])
            ->post( $myURL, 
                [
                    'school_id' => session('school_id'),
                    'search_val' => $value,
                ]
            );

            $list_from_sims = json_decode( $LMSresponses_json,true );

            //faculty
            // $faculty_data = Http::withHeaders([
            //     'st' => 'vstecs0075',
            //     'at' => 'watchingthecloudsgoby',
            // ])
            // ->post( $myURL_faculty, 
            //     [
            //         'school_id' => session('school_id'),
            //         'search_val' => $value,
            //     ]
            // );

            // $faculty_list_from_sims = json_decode($faculty_data,true );

        }else if(check_connection(session('school_id')) == 2){

            $ac = DB::table('school')
            ->where('school_id','=',session('school_id'))
            ->pluck('schools_access_code')
            ->first();

            $myURL = $this->other_URL_2;
            $LMSresponses_json1 = Http::post( $myURL, [
                'ac' => $ac,
                'search_val' => $value,
            ]);

            $list_from_sims = json_decode( $LMSresponses_json1,true );
        }

        $students = DB::table('student')
        ->where('school_id','=',session('school_id'))
        ->get();

        $book = [];
        $stud_info = [];

        return view('library.register_student', compact('list_from_sims','students','book','stud_info'));
    }

    public function add_new_student(request $request){
        $is_existing = DB::table('student')
        ->where('stud_number', '=', $request->stud_num)
        ->where('school_id','=',session('school_id'))
        ->first();
        
        $page = $_GET['page'] ?? session('current_page', 1);
        session()->put('current_page', $page);

        if($is_existing){
            Toastr::error('User already exist','Error');
            session()->put('student_number', null);
        }else{
            $student = DB::table('student')
            ->insertGetId([
                "stud_number" => $request->stud_num,
                "stud_firstname" => $request->fname,
                "stud_lastname" => $request->lname,
                "school_id" => session('school_id'),
                "stud_mobile_num" => (int) $request->mobile_num,
                "stud_email" => $request->email,
                "stud_status" => 1,
                'stud_addedby' => session('usr_id'),
                'stud_date_added' => DB::raw('CURRENT_TIMESTAMP'),
                'borrower_type' => $request->type,
                'borrower_program' => $request->program,
                'borrower_curr' => $request->curriculum,
                'borrower_level' => $request->level,
                'borrower_address' => $request->address,
                'borrower_sex' => $request->sex
            ]);
            session()->put('active_sidebar', 8);
            Toastr::success('Data added successfully!','Success');
        }
        
        return redirect()->back();
    }

    public function update_student_status($status, $id){


        if(b_decode($status) == 0){
            $updated_status = 1;
        }else{
            $updated_status = 0;
        }

        DB::table('student')
        ->where('stud_id','=', b_decode($id))
        ->update([
            'stud_status' => $updated_status,
            'stud_modifiedby' => session('usr_id'),
            'stud_date_modified' => DB::raw('CURRENT_TIMESTAMP'),
        ]);
        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }

    public function update_student_data(request $request){
        $page = $_GET['page'] ?? session('current_page', 1);
        session()->put('current_page', $page);
        
        DB::table('student')
        ->where('stud_id','=', b_decode($request->studid))
        ->update([
            'stud_number' => $request->studnum,
            'stud_firstname' => $request->studfname,
            'stud_lastname' => $request->studlname,
            'stud_mobile_num' => $request->studmobile,
            'stud_email' => $request->student_email,
            'borrower_sex' => $request->borrower_sex,
            'borrower_program' => $request->borrower_program,
            'borrower_curr' => $request->borrower_curr,
            'borrower_level' => $request->borrower_level,
            'borrower_address' => $request->borrower_address,
            'borrower_type' => $request->borrower_type,
            'stud_modifiedby' => session('usr_id'),
            'stud_date_modified' => DB::raw('CURRENT_TIMESTAMP'),
        ]);
        
        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }

    public function list_admin(){
        $user = DB::table('user')
        ->where('school_id','=',session('school_id'))
        ->get();

        session()->put('active_sidebar', 10);

        $book = [];
        $stud_info  = [];

        return view('user.user', compact('user','book','stud_info'));
    }

    public function update_admin_status($status, $id){

        session()->put('active_sidebar', 10);
        if(b_decode($status) == 0){
            $updated_status = 1;
        }else{
            $updated_status = 0;
        }

        DB::table('user')
        ->where('usr_id','=', b_decode($id))
        ->update([
            'usr_status' => $updated_status,
            'usr_modifiedby' => session('usr_id'),
            'usr_date_modified' => DB::raw('CURRENT_TIMESTAMP'),
        ]);
        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }

    public function add_new_admin(request $request){
        session()->put('active_sidebar', 10);

        $my_time = time();
        $time_ini1 = substr($my_time, strlen($my_time)-5, strlen($my_time));
        $time_ini2 = substr($time_ini1, 0, 5);
        $username = ($request->new_admin_lname).$time_ini2;
        $username = str_replace('-', '', $username);
        $username = str_replace(' ', '', $username);
        $username = str_replace('ñ', 'n', $username);
        $username = str_replace('Ñ', 'N', $username);

            $admin = DB::table('user')
            ->insert([
                "usr_first_name" => $request->new_admin_fname,
                "usr_last_name" => $request->new_admin_lname,
                "usr_middle_name" => $request->new_admin_mname,
                "usr_ext_name" => $request->new_admin_extname,
                "school_id" => session('school_id'),
                "loc_id" => session('school_id'),
                "usr_username" => $username,
                "usr_password" => hash( "sha256" , $username),
                "usr_gender" => $request->new_admin_gender,
                "usr_mobile_num" => (int) $request->new_admin_mobile,
                "usr_email" => $request->new_admin_email,
                "usr_access" => $request->new_admin_access,
                "usr_status" => 1,
                "usr_addedby" => session('usr_id'),
                "usr_date_added" => DB::raw('CURRENT_TIMESTAMP'),
            ]);

                if($request->new_admin_access == 1){
                    $new_account = strtoupper(session('school_abbr')) .' Library: Mr./Ms. '.  $request->new_admin_lname . ', your temporary username and password is ' .$username;
                } if($request->new_admin_access == 2){
                    $new_account = strtoupper(session('school_abbr')) .' Library: Mr./Ms. '.  $request->new_admin_lname . ', your temporary username and password is ' .$username;
                }else if($request->new_admin_access == 3){
                    $new_account = strtoupper(session('school_abbr')) .' Library: Mr./Ms. '.  $request->new_admin_lname . ', your temporary username and password is ' .$username;
                }

              //  $this->sendEmail('Admin Notification', $new_account, $request->new_admin_email, session('school_abbr') . "- LIBRARY", "connict_online");
                Toastr::success('Data added successfully','Success');
            return redirect()->back();
    }

    public function edit_admin_data(request $request){
        session()->put('active_sidebar', 10);
        $admin = DB::table('user')
        ->where('usr_id','=', b_decode($request->edit_admin_id))
        ->update([
            "usr_first_name" => $request->edit_admin_fname,
            "usr_last_name" => $request->edit_admin_lname,
            "usr_middle_name" => $request->edit_admin_mname,
            "usr_ext_name" => $request->edit_admin_extname,
            "usr_gender" => $request->edit_admin_gender,
            "usr_mobile_num" => (int) $request->edit_admin_mobile,
            "usr_email" => $request->edit_admin_email,
            "usr_access" => $request->edit_admin_access,
            "usr_status" => 1,
            "usr_modifiedby" => session('usr_id'),
            "usr_date_modified" => DB::raw('CURRENT_TIMESTAMP'),
        ]);
        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }

    public function reset_username($usr_id){
        $user = DB::table('user')
        ->where('usr_id','=',b_decode($usr_id))
        ->first();

        session()->put('active_sidebar', 10);

        $my_time = time();
        $time_ini1 = substr($my_time, strlen($my_time)-5, strlen($my_time));
        $time_ini2 = substr($time_ini1, 0, 5);
        $username = ($user->usr_last_name).$time_ini2;
        $username = str_replace('-', '', $username);
        $username = str_replace(' ', '', $username);
        $username = str_replace('ñ', 'n', $username);
        $username = str_replace('Ñ', 'N', $username);

        DB::table('user')
        ->where('usr_id','=',b_decode($usr_id))
        ->update([
            "usr_username" => $username,
            "usr_password" => hash( "sha256" , $username),
            "usr_modifiedby" => session('usr_id'),
            "usr_date_modified" => DB::raw('CURRENT_TIMESTAMP'),
        ]);


        $reset_account = session('school_abbr') .' Admin Notification: Mr./Ms. '.  $user->usr_last_name . ', your temporary username and password is ' .$username.  '. ';

        $this->sendEmail('Admin Notification', $reset_account, $user->usr_email, session('school_abbr') . "- LIBRARY", "connict_online");
        Toastr::success('Reset successfully','Success');
        return redirect()->back();
    }

    public function student_library_reg(){
        $page = $_GET['page'] ?? session('current_page', 1);
        session()->put('current_page', $page);
        
        session()->put('active_sidebar', 8);
        $book = [];
        $stud_info = [];

        $ac = DB::table('school')
        ->where('school_id','=',session('school_id'))
        ->pluck('schools_access_code')
        ->first();

        if(session('school_id') == 9){
            $myURL = $this->other_URL_2;
            $LMSresponses_json = Http::post( $myURL, [
                'ac' => $ac,
                'search_val' => 'letran',
            ]);

            $list_from_sims = json_decode($LMSresponses_json,true );
            // if(session('school_id') == 3){
            //     $myURL = ($this->other_URL).'all';
            // }else{
            //     $myURL = ($this->other_URL_1).'all';
            // }
            
            // $LMSresponses_json = Http::withHeaders([
            //         'st' => 'vstecs0075',
            //         'at' => 'watchingthecloudsgoby',
            //     ])
            // ->post( $myURL, 
            //     [
            //         'school_id' => session('school_id'),
            //         'search_val' => 'ST',
            //     ]
            // );

            // $list_from_sims = json_decode( $LMSresponses_json,true );

           

        }else if(session('school_id') == 10){
            $myURL = $this->other_URL_2;
            $LMSresponses_json = Http::post( $myURL, [
                'ac' => $ac,
                'search_val' => 'cada',
            ]);

            $list_from_sims = json_decode($LMSresponses_json,true );
        }else{
            $list_from_sims['details'] = [];
           // $faculty_list_from_sims['details'] = [];
        }



        return view('library.register_student', compact('list_from_sims','book','stud_info'));
    }

    public function save_new_student($student_id, $lastname){
        $page = $_GET['page'] ?? session('current_page', 1);
        session()->put('current_page', $page);
        
        if(check_connection(session('school_id')) == 1){ //connected to sims
            $myURL = ($this->other_URL).'all';

            $LMSresponses_json = Http::withHeaders([
                    'st' => 'vstecs0075',
                    'at' => 'watchingthecloudsgoby',
                ])
            ->post( $myURL, 
                [
                    'school_id' => session('school_id'),
                    'search_val' => b_decode($student_id)
                ]
            );
        }else if(check_connection(session('school_id')) == 2){ //connected to lms
            $ac = DB::table('school')
            ->where('school_id','=',session('school_id'))
            ->pluck('schools_access_code')
            ->first();

            $myURL = $this->other_URL_2;
            $LMSresponses_json = Http::post( $myURL, [
                'ac' => $ac,
                'search_val' => b_decode($student_id),
            ]);
        }

        $list_from_sims = json_decode( $LMSresponses_json,true );

        foreach($list_from_sims['details'] as $list){
            if(isset($list['email']) == true) {
                $email = $list['email'];
            }else{
                $email = "";
            }

            if(isset($list['sex']) == true) {
                $sex = $list['sex'];
            }else{
                $sex = "";
            }

            if(isset($list['curr']) == true) {
                $curr = $list['curr'];
            }else{
                $curr = "";
            }

            if(isset($list['address']) == true) {
                $address = $list['address'];
            }else{
                $address = "";
            }
            
            if($list['student_id'] == b_decode($student_id) && $list['lastname'] == b_decode($lastname)){
                DB::table('student')
                ->insert([
                    'stud_number' => b_decode($student_id),
                    'stud_firstname' => $list['firstname'],
                    'stud_lastname' => $list['lastname'],
                    'school_id' => session('school_id'),
                    'stud_mobile_num' => $list['contact_no'],
                    'stud_email' => $email,
                    'stud_status' => 1,
                    'stud_addedby' => session('usr_id'),
                    'stud_date_added' => DB::raw('CURRENT_TIMESTAMP'),
                    'student_access_code' => $list['students_access_code'],
                    'borrower_sex' => $sex,
                    'borrower_program' => $list['course_description'],
                    'borrower_curr' => $curr,
                    'borrower_level' => $list['title'],
                    'borrower_address' => $address,
                    'borrower_type' => 'Student'
                ]); 
            }
        }
        Toastr::success('Registered Successfully','Success');
        return redirect()->action([UserController::class,'student_library_reg']);
    }

    public function update_info_from_sims($id_number){

        if(check_connection(session('school_id')) == 1){ //connected to sims
            $myURL = ($this->other_URL).'all';

            $LMSresponses_json = Http::withHeaders([
                    'st' => 'vstecs0075',
                    'at' => 'watchingthecloudsgoby',
                ])
            ->post( $myURL, 
                [
                    'school_id' => session('school_id'),
                    'search_val' => b_decode($id_number)
                ]
            );

            $list_from_sims = json_decode( $LMSresponses_json,true );

            foreach($list_from_sims['details'] as $list){
                if($list['student_id'] == b_decode($id_number)){
                    DB::table('student')
                    ->where('stud_number','=',b_decode($id_number))
                    ->update([
                       'borrower_sex' => $list['sex'],
                       'borrower_program' => $list['course_description'],
                       'borrower_curr' => $list['curr'],
                       'borrower_level' => $list['title'],
                       'borrower_address' => $list['address'],
                       'stud_modifiedby' => session('usr_id'),
                       'stud_date_modified' => DB::raw('CURRENT_TIMESTAMP'),
                       'borrower_type' => 'Student'
                    ]); 
                }
            }

        }else if(check_connection(session('school_id')) == 2){ //connected to lms
            $ac = DB::table('school')
            ->where('school_id','=',session('school_id'))
            ->pluck('schools_access_code')
            ->first();

            // $myURL = $this->other_URL_2;
            // $LMSresponses_json = Http::post( $myURL, [
            //     'ac' => $ac,
            //     'search_val' => b_decode($student_id),
            // ]);

           // $list_from_sims = json_decode( $LMSresponses_json,true );

            // foreach($list_from_sims['details'] as $list){
            //     if($list['student_id'] == b_decode($id_number)){
            //         DB::table('student')
            //         ->where('stud_number','=',b_decode($id_number))
            //         ->update([
            //          //  'borrower_sex' => $list['sex'],
            //            'borrower_program' => $list['course_description'],
            //            //'borrower_curr' => $list['curr'],
            //            'borrower_level' => $list['title'],
            //          //  'borrower_address' => $list['address'],
            //            'stud_modifiedby' => session('usr_id'),
            //            'stud_date_modified' => DB::raw('CURRENT_TIMESTAMP'),
            //            'borrower_type' => 'Student'
            //         ]); 
            //     }
            // }
        } 

        Toastr::success('Data Updated Successfully','Success');
        return redirect()->back();
    }
     
}