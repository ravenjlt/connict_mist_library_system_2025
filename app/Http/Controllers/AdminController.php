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

class AdminController extends Controller
{
    public function admin_dashboard(){
      session()->put('active_sidebar', 1);

      session()->put('date_from', date('Y').'-01');
      session()->put('date_to', date('Y').'-12');

    //   $book_isbn = DB::table('book_location')
    //   ->where('school_id','=',13)
    //   ->where('bl_id','>=',13000)
    //   ->where('bl_id','<=',14000)
    //   ->pluck('book_isbn')
    //   ->toArray();

    // foreach($book_isbn as $isbn){
    //     $book_id = DB::table('book_location')
    //     ->where('book_isbn','=',$isbn)
    //     ->where('school_id','=',13)
    //     ->orderBy('book_id','asc')
    //     ->limit(1)
    //     ->first();

    //    DB::table('book_location')
    //    ->where('book_isbn','=',$isbn)
    //    ->where('school_id','=',13)
    //    ->update([
    //       'book_id' => $book_id->book_id
    //    ]);
    //   }

      // $book = DB::table('book')
      // ->get();

      // foreach($book as $id){
      //   DB::table('book')
      //   ->where('book_id','=',$id->book_id)
      //   ->update([
      //     'dep_id' => '["'. $id->dep_id .'"]'
      //   ]);
      // }

      // foreach($book as $id){
      //   if($id->dep_id == '[""]'){
      //     DB::table('book')
      //   ->where('book_id','=',$id->book_id)
      //   ->update([
      //     'dep_id' => "[]"
      //   ]);
      //   }
      // }


      $return_today = DB::table('borrow')
      ->join('student','student.stud_id','=','borrow.stud_id')
      ->where('student.school_id','=',session('school_id'))
      ->whereDate('datetime_returned','=',date('Y-m-d'))
      ->where('bor_status','=',0)
      ->pluck('bor_id')->toArray();

      return view('library.dashboard', compact('return_today'));
    }

    public function top_borrowers(request $request){

      if($request->date_from > $request->date_to){
        Toastr::error('Invalid Selected Dates','Invalid');
        session()->put('date_from', date('Y').'-01');
        session()->put('date_to', date('Y').'-12');
        return redirect()->back();
      } else{
        session()->put('date_from', $request->date_from);
        session()->put('date_to', $request->date_to);
  
        return redirect()->back();
      }
    }

    public function charts(){
      session()->put('active_sidebar', 13);

      $list = array( 
        array( "year" => "1st Quarter", "value" => get_quarter(1,3) ),
        array( "year" => "2nd Quarter", "value" => get_quarter(4,6) ),
        array( "year" => "3rd Quarter", "value" => get_quarter(7,9) ),
        array( "year" => "4th Quarter", "value" => get_quarter(10,12) )
      );

      $library_material = DB::table('material_type')
      ->where('school_id','=',session('school_id'))
      ->where('mat_status','=',1)
      ->pluck('mat_id')->toArray();

      $materials = [];

      foreach($library_material as $lib){
        array_push($materials, array( "type" => get_material($lib) , "total" => get_total_material($lib) ));
      }

        $top_bor = DB::table('borrow')
        ->join('student','student.stud_id','=','borrow.stud_id')
        ->where('student.school_id','=',session('school_id'))
        ->where('student.borrower_type','!=','faculty/staff')
        ->whereMonth('datetime_borrowed','>=',substr(session('date_from'), -2))
        ->whereMonth('datetime_borrowed','<=',substr(session('date_to'), -2))
        ->whereYear('datetime_borrowed','>=',substr(session('date_from'), 0, 4))
        ->whereYear('datetime_borrowed','<=',substr(session('date_to'), 0, 4))
        ->select('borrow.stud_id',DB::raw('count(borrow.stud_id) as count'),'stud_firstname','stud_lastname','stud_number')
        ->groupBy('borrow.stud_id')
        ->orderBy('count','desc')
        ->limit(10)
        ->get();

        $top_borrowers = [];

        foreach($top_bor as $top){
          array_push($top_borrowers, array( "student" => '('.$top->stud_number .') '. $top->stud_lastname , "total" => $top->count ));
        }

        // faculty
        $top_fac_bor = DB::table('borrow')
        ->join('student','student.stud_id','=','borrow.stud_id')
        ->where('student.school_id','=',session('school_id'))
        ->where('student.borrower_type','=','faculty/staff')
        ->whereMonth('datetime_borrowed','>=',substr(session('date_from'), -2))
        ->whereMonth('datetime_borrowed','<=',substr(session('date_to'), -2))
        ->whereYear('datetime_borrowed','>=',substr(session('date_from'), 0, 4))
        ->whereYear('datetime_borrowed','<=',substr(session('date_to'), 0, 4))
        ->select('borrow.stud_id',DB::raw('count(borrow.stud_id) as count'),'stud_firstname','stud_lastname','stud_number')
        ->groupBy('borrow.stud_id')
        ->orderBy('count','desc')
        ->limit(10)
        ->get();


        $top_faculty_borrowers = [];

        foreach($top_fac_bor as $top){
          array_push($top_faculty_borrowers, array( "faculty" => '('.$top->stud_number .') '. $top->stud_lastname , "total" => $top->count ));
        }

        //top borrowed books
        $top_bor_books = DB::table('borrow_book_connect')
        ->join('borrow','borrow.bor_id','=','borrow_book_connect.bor_id')
        ->join('book_location','book_location.bl_id','=','borrow_book_connect.bl_id')
        ->join('book','book.book_id','=','book_location.book_id')
        ->whereMonth('datetime_borrowed','>=',substr(session('date_from'), -2))
        ->whereMonth('datetime_borrowed','<=',substr(session('date_to'), -2))
        ->whereYear('datetime_borrowed','>=',substr(session('date_from'), 0, 4))
        ->whereYear('datetime_borrowed','<=',substr(session('date_to'), 0, 4))
        ->select('borrow_book_connect.bl_id',DB::raw('count(borrow_book_connect.bl_id) as count'),'book_accession','book_isbn')
        ->groupBy('borrow_book_connect.bl_id')
        ->orderBy('count','desc')
        ->limit(10)
        ->get();

        $top_borrowed_books = [];

        foreach($top_bor_books as $top){
          array_push($top_borrowed_books, array( "books" => '('.$top->book_accession .') '. $top->book_isbn , "total" => $top->count ));
        }


      return view('library.charts', compact('list','materials','top_borrowers', 'top_faculty_borrowers','top_borrowed_books'));
    }

    // manage school
    public function view_school(){
      session()->put('active_sidebar', 14);

      $school = DB::table('school')
      ->get();

      return view('superadmin.manage_school', compact('school'));
    }

    public function add_new_school(){
      session()->put('active_sidebar', 14);
      $type = 'add';

      return view('superadmin.add_new_school', compact('type'));
    }

    public function edit_existing_school($school_id){
      session()->put('active_sidebar', 14);
      $type = 'edit';

      $school = DB::table('school')
      ->where('school_id','=',b_decode($school_id))
      ->first();

      return view('superadmin.add_new_school', compact('type','school'));
    }

    public function save_new_school(request $request){
      session()->put('active_sidebar', 14);

      $school = DB::table('school')
      ->insertGetId([
          'school_name' => $request->new_school_name,
          'school_abbr' => $request->new_school_abbr,
          'schools_access_code' => $request->new_school_access_code,
          'school_status' => 1,
          'school_website' => 'http://e-library.infinit-edu.com/library/'.$request->new_school_abbr,
          'school_library_logs' => 'http://e-library.infinit-edu.com/login-form/logs/'.$request->new_school_abbr
      ]);

      if($request->hasFile('new_school_logo')){
        $file = $request->file('new_school_logo');
       
        $validator = Validator::make( 
            [
                'file' => $file,
                'extension' => strtolower($file->getClientOriginalExtension()),
            ],
            [
                'file' => 'required',
                'file' => 'max:1024', //1MB
                'extension' => 'required|in:jpg,png',
            ]
          );
        
        if ($validator->fails()) {
            session()->flash('errorMessage',  "Invalid File Extension or maximum size limit of 1MB reached!");
            return redirect()->back();
        }

        $file = $request->file('new_school_logo');
        $logo_filename = $request->new_school_abbr. '_logo.' . $file->getClientOriginalExtension();

         DB::table('school')
         ->where('school_id','=',$school)
         ->update([
            'school_logo'=>$logo_filename,
        ]);

        Storage::disk('publicfolder')->put('/images/logo/' . $logo_filename, fopen($request->file('new_school_logo'), 'r+'));
      }

      Toastr::success('Data successfully added!','Success');
      return redirect()->action([AdminController::class,'view_school']); 
    }

    public function save_changes_school(request $request){
      session()->put('active_sidebar', 14);

      $school = DB::table('school')
      ->where('school_id','=',$request->edit_school_id)
      ->update([
          'school_name' => $request->edit_school_name,
          'school_abbr' => $request->edit_school_abbr,
          'schools_access_code' => $request->edit_school_access_code,
          'school_status' => 1,
          'school_website' => 'http://e-library.infinit-edu.com/library/'.$request->new_school_abbr,
          'school_library_logs' => 'http://e-library.infinit-edu.com/login-form/logs/'.$request->new_school_abbr
      ]);

      if($request->hasFile('edit_school_logo')){
          $file = $request->file('edit_school_logo');

          $get_school = DB::table('school')
          ->where('school_id','=',$request->edit_school_id)
          ->first();
        
          $validator = Validator::make( 
              [
                  'file' => $file,
                  'extension' => strtolower($file->getClientOriginalExtension()),
              ],
              [
                  'file' => 'required',
                  'file' => 'max:1024', //1MB
                  'extension' => 'required|in:jpg,png',
              ]
            );
          
          if ($validator->fails()) {
              session()->flash('errorMessage',  "Invalid File Extension or maximum size limit of 1MB reached!");
              return redirect()->back();
          }

          $file = $request->file('edit_school_logo');
          $logo_filename = $get_school->school_abbr. '_logo.' . $file->getClientOriginalExtension();

          DB::table('school')
          ->where('school_id','=',$request->edit_school_id)
          ->update([
              'school_logo'=>$logo_filename,
          ]);

          Storage::disk('publicfolder')->put('/images/logo/' . $logo_filename, fopen($request->file('edit_school_logo'), 'r+'));
        }
        Toastr::success('Data successfully updated!','Success');
        return redirect()->action([AdminController::class,'view_school']); 
    }

    public function update_school_status($status, $id){

      if(b_decode($status) == 0){
          $updated_status = 1;
      }else{
          $updated_status = 0;
      }

      DB::table('school')
      ->where('school_id','=', b_decode($id))
      ->update([
          'school_status' => $updated_status,
      ]);

      Toastr::success('Data updated successfully','Success');
      return redirect()->back();
    }

    // manage users
    public function view_user(){
      session()->put('active_sidebar', 15);

      $users = DB::table('user')
      ->join('school','school.school_id','=','user.school_id')
      ->get();

      return view('superadmin.view_all_users', compact('users'));
    }

    public function add_new_user(){
      session()->put('active_sidebar', 15);
      $type = 'add';

      return view('superadmin.manage_all_users', compact('type'));
    }

    public function edit_existing_user($usr_id){
      session()->put('active_sidebar', 15);
      $type = 'edit';

      $user = DB::table('user')
      ->where('usr_id','=',b_decode($usr_id))
      ->first();

      return view('superadmin.manage_all_users', compact('type','user'));
    }

    public function save_new_user(request $request){
      session()->put('active_sidebar', 15);

      DB::table('user')
      ->insertGetId([
          'usr_first_name' => $request->new_user_fname,
          'usr_last_name' => $request->new_user_lname,
          'usr_middle_name' => $request->new_user_mname,
          'usr_ext_name' => $request->new_user_extname,
          'school_id' => $request->new_school_id,
          'usr_username' => $request->new_user_username,
          'usr_password' => hash( "sha256" , $request->new_user_username),
          'usr_gender' => $request->new_user_gender,
          'usr_access' => $request->new_user_access,
          'usr_email' => $request->new_user_email,
          'usr_status' => 1,
          'usr_mobile_num' => $request->new_user_contact,
          'usr_date_added' => DB::raw('CURRENT_TIMESTAMP'), 
          'usr_addedby' => session('usr_id'),
          'loc_id' => $request->new_school_id,
      ]);

      $get_school = DB::table('school')
      ->where('school_id','=',$request->new_school_id)
      ->first();

      $new_account = strtoupper($get_school->school_abbr).' Library: Your account has been created. Your temporary username and password is ' . $request->new_user_username;

      $this->sendEmail(strtoupper(session('school_abbr')) . ' Library', $new_account, $request->new_user_email, session('school_abbr') . "- LIBRARY", "connict_online");

      Toastr::success('Data successfully added!','Success');
      return redirect()->action([AdminController::class,'view_user']); 
    }

    public function save_changes_users(request $request){
      session()->put('active_sidebar', 14);

      $school = DB::table('user')
      ->where('usr_id','=',$request->edit_user_id)
      ->update([
          'usr_first_name' => $request->edit_user_fname,
          'usr_last_name' => $request->edit_user_lname,
          'usr_middle_name' => $request->edit_user_mname,
          'usr_ext_name' => $request->edit_user_extname,
          'school_id' => $request->edit_school_id,
          'usr_gender' => $request->edit_user_gender,
          'usr_access' => $request->edit_user_access,
          'usr_email' => $request->edit_user_email,
          'usr_status' => 1,
          'usr_mobile_num' => $request->edit_user_contact,
          'usr_date_modified' => DB::raw('CURRENT_TIMESTAMP'), 
          'usr_modifiedby' => session('usr_id'),
          'loc_id' => $request->edit_school_id,
      ]);

        Toastr::success('Data successfully updated!','Success');
        return redirect()->action([AdminController::class,'view_user']); 
    }

    public function update_user_status($status, $id){

        if(b_decode($status) == 0){
            $updated_status = 1;
        }else{
            $updated_status = 0;
        }

        DB::table('user')
        ->where('usr_id','=', b_decode($id))
        ->update([
            'usr_status' => $updated_status,
        ]);
        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }

    public function reset_user_login_credentials($id){

        $user = DB::table('user')
        ->where('usr_id','=',b_decode($id))
        ->first();

        DB::table('user')
        ->where('usr_id','=', b_decode($id))
        ->update([
            'usr_username' => $user->usr_username,
            'usr_password' => hash( "sha256" , $user->usr_username),
        ]);

        $reset_account = strtoupper(session('school_abbr')).' Library: Your login credentials has been reset. Your new temporary username and password is ' . $user->usr_username;
        $this->sendEmail(strtoupper(session('school_abbr')) . ' Library', $reset_account, $user->usr_email, session('school_abbr') . "- LIBRARY", "connict_online");

        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }
}
