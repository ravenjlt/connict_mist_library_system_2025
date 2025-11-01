<?php
    
    function get_location(){
        $location = DB::table('location')
        ->where('loc_status','=', 1)
        ->where('school_id','=',session('school_id'))
        ->select('loc_id as id','loc_name as name')
        ->get();

        return $location;
    }

    function get_material_type(){
        $material = DB::table('material_type')
        ->where('mat_status','=', 1)
        ->where('school_id','=',session('school_id'))
        ->select('mat_id as id','mat_name as name')
        ->get();

        return $material;
    }

    function get_sublocation(){
        $sublocation = DB::table('sublocation')
        ->where('school_id','=',session('school_id'))
        ->where('subloc_status','=',1)
        ->select('subloc_id as id','subloc_name as name','loc_id as loc_id')
        ->get();

        return $sublocation;
    }

    function get_category(){
        $cat = DB::table('category')
        ->where('cat_status','=',1)
        ->where('school_id','=',session('school_id'))
        ->select('cat_id as id','cat_name as name')
        ->get();

        return $cat;
    }

    function get_department(){
        $dep = DB::table('department')
        ->where('dep_status','=',1)
        ->where('school_id','=',session('school_id'))
        ->select('dep_id as id','dep_name as name')
        ->get();

        return $dep;
    }

    //sublocation list per location
    function get_sublocation_per_location(){
        $sublocation = DB::table('sublocation')
        ->where('school_id','=',session('school_id'))
        ->where('subloc_status','=',1)
        // ->where('loc_id','=',session('loc_id'))
        ->select('subloc_id as id','subloc_name as name')
        ->get();

        return $sublocation;
    }

    function get_filter(){
        $filter = DB::table('filter')
        ->get();

        return $filter;
    }

    function get_specific_filter($id){
        $filter = DB::table('filter')
        ->where('filter_id','=',$id)
        ->first();

        return $filter;
    }

    function get_school_abbr($school_id){
        $school_abbr = DB::table('school')
            ->where('school_id','=',$school_id)
            ->where('school_status','=',1)
            ->select('school_abbr')
            ->first();

            $abbr = $school_abbr->school_abbr;

        return $abbr;
    }

    function get_school_locations($school_id){
        $locations = DB::table('location')
        ->where('school_id','=',$school_id)
        ->where('loc_status','=',1)
        ->get();

        return $locations;
    }
    
    function random_converter( $title, $id ){
        $count = md5($title.$id).$id;
        return $count;
    }

    function b_encode($page_id, $add_info){
        if ( is_array($page_id) ) {
            return $page_id;
        }
        
        $str = str_rot13($page_id).'@@@'.str_rot13(session('usr_id').session('acc_id')).'@@@'.str_rot13($add_info);
        $output = base64_encode($str);
        return strrev($output);
    }

    // $trans_id = b_decode($trans_id_enc)[0];
    function b_decode($pizza){
        if ( is_array($pizza) ) {
            return $pizza;
        }

        $str  = base64_decode(strrev($pizza));
        $pieces = explode("@@@", $str);
        return str_rot13($pieces[0]);
    }
    
    function get_authors($book_id){
        $authors = DB::table('book_author')
        ->where('book_id','=',$book_id)
        ->get();

        return $authors;
    }

    function get_editors($book_id){
        $editors = DB::table('book_editor')
        ->where('book_id','=',$book_id)
        ->get();

        return $editors;
    }

    function get_subject($book_id){
        $subjects = DB::table('book_subject')
        ->where('book_id','=',$book_id)
        ->get();

        return $subjects;
    }

    function get_id($table_name, $col_name ,$data){
        $id = DB::table($table_name)
        ->where($table_name.'.school_id','=',session('school_id'))
        ->where($col_name,'=',$data)
        ->first();

        return $id;
    }

    function get_student_details($stud_id){
        $details = DB::table('student')
        ->where('stud_id','=',$stud_id)
        ->first();

        return $details;
    }

    function get_book_details($book_id){
        $details = DB::table('book_location')
        ->join('book','book.book_id','=','book_location.book_id')
        ->where('book.book_id','=',$book_id)
        ->first();

        return $details;

    }

    function get_copy_details($bl_id){
        $details = DB::table('book_location')
        ->join('book','book.book_id','=','book_location.book_id')
        ->where('book_location.bl_id','=',$bl_id)
        ->where('school_id','=',session('school_id'))
        ->first();

        return $details;

    }

    function get_number_borrowed_books($bor_id){
        $count = DB::table('borrow_book_connect')
        ->where('bor_id','=',$bor_id)
        ->get();

        $total = 0;

        foreach($count as $c){
            $total += $c->bb_qty;
        }

        return $total;
    }

    function get_borrowed_books_details($stud_id){
        $borrowed_books = DB::table('borrow_book_connect')
        ->where('borrow.stud_id','=',$stud_id)
        ->where('bb_status','=',0)
        ->join('book_location','book_location.bl_id','=','borrow_book_connect.bl_id')
        ->join('book','book.book_id','=','book_location.book_id')
        ->join('borrow','borrow.bor_id','=','borrow_book_connect.bor_id')
        ->get();

        return $borrowed_books;
    }

    function get_isbn($bor_id){
        $isbn = DB::table('borrow_book_connect')
        ->join('borrow','borrow.bor_id','=','borrow_book_connect.bor_id')
        ->join('book_location','book_location.bl_id','=','borrow_book_connect.bl_id')
        ->join('book','book.book_id','=','book_location.book_id')
        // ->where('bor_status','=',0)
        ->where('borrow.bor_id','=',$bor_id)
        ->get();

        return $isbn;
    }

    function get_borrowed_material_type($book_id){
        $mat_type = DB::table('book_location')
        ->join('material_type','material_type.mat_id','=','book_location.mat_id')
        ->where('book_id','=',$book_id)
        ->first();

        return $mat_type;
    }

    function get_borrowed_category($book_id){
        $cat_name = DB::table('book_location')
        ->join('category','category.cat_id','=','book_location.cat_id')
        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
        ->where('book_id','=',$book_id)
        ->first();

        return $cat_name;
    }

    function get_borrowed_sublocation($book_id){
        $sublocation = DB::table('book_location')
        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
        ->where('book_id','=',$book_id)
        ->first();

        return $sublocation;
    }

    function has_unreturned($stud_id){
        $unreturned = DB::table('borrow_book_connect')
        ->join('borrow','borrow.bor_id','=','borrow_book_connect.bor_id')
        ->join('book_location','book_location.bl_id','=','borrow_book_connect.bl_id')
        ->join('book','book.book_id','=','book_location.book_id')
        ->where('bor_status','=',0)
        ->where('borrow.stud_id','=',$stud_id)
        ->get();

        return $unreturned;
    }

    //specific student
    function get_student_borrowed_books($bor_id){
        $borrowed_books = DB::table('borrow_book_connect')
        ->join('book_location','book_location.bl_id','=','borrow_book_connect.bl_id')
        ->join('book','book.book_id','=','book_location.book_id')
        ->join('borrow','borrow.bor_id','=','borrow_book_connect.bor_id')
        ->join('student','student.stud_id','=','borrow.stud_id')
        ->join('school','school.school_id','=','student.school_id')
        ->where('borrow.bor_id','=',$bor_id)
        ->where('book_location.school_id','=',session('school_id'))
        ->first();

        return $borrowed_books;
    }

    function get_book_borrower($book_id){
        $book_holder = DB::table('borrow_book_connect')
        ->join('book_location','book_location.bl_id','=','borrow_book_connect.bl_id')
        ->join('book','book.book_id','=','book_location.book_id')
        ->join('borrow','borrow.bor_id','=','borrow_book_connect.bor_id')
        ->join('student','student.stud_id','=','borrow.stud_id')
        ->where('bor_status','=',0)
        ->first();

        return $book_holder;
    }

    function get_days_past_due($bor_id){
        $date1 = DB::table('borrow')
        ->where('bor_id','=', $bor_id)
        ->first();

        if($date1->bor_actual_returndate != null){
            $currentDate = date('Y-m-d', strtotime($date1->bor_actual_returndate));
        }else{
            $currentDate = date('Y-m-d');
        }
        $return = date('Y-m-d', strtotime('+1 day', strtotime($date1->datetime_returned)));

        $date = [];
        $count = 0;

        $startStamp = strtotime($return); //scheduled return
        $endStamp   = strtotime($currentDate);
      
        if( $endStamp > $startStamp ){
            while( $endStamp >= $startStamp ){
                array_push($date, date( 'l', $startStamp ));
                $startStamp = strtotime( '+1 day', $startStamp );
            }
        }
       // $date = array_slice($date, 1 ,-1);
        // $date = array_slice($date, -1);
        foreach($date as $day){
            if($day == "Monday" || $day == "Tuesday" || $day == "Wednesday" || $day == "Thursday" || $day == "Friday" || $day == "Saturday"){
                $count = $count + 1;
            }
        }

        return $count;
    }

    function get_loan_period($borrowed, $returned){
        $count = strtotime($returned) - strtotime($borrowed);
        $days = floor($count / (24 * 60 * 60 ));

        return $days;
    }

    function get_all_borrowed_dates(){
        $borrowed_dates = DB::table('borrow')
        ->where('bor_status','=',0)
        ->get();

        $date = [];
        foreach($borrowed_dates as $bor_date){
            array_push($date, date('Y-m-d', strtotime($bor_date->datetime_borrowed)));
        }

        return array_unique(Arr::sort($date));;
    }

    function get_all_returned_dates(){
        $returned_dates = DB::table('borrow')
        ->where('bor_status','=',0)
        ->join('student','student.stud_id','=','borrow.stud_id')
        ->where('student.school_id','=',session('school_id'))
        ->get();

        $date = [];
      foreach($returned_dates as $bor_date){
            array_push($date, date('Y-m-d', strtotime($bor_date->datetime_returned)));
        }

        return array_unique(Arr::sort($date));;
    }

    // function total_resources(){ //includes copies
    //     $total_books = DB::table('book')
    //     ->join('book_location','book_location.book_id','=','book.book_id')
    //     ->where('book_location.school_id','=',session('school_id'))
    //     ->where('book_location.book_id','!=',0)
    //     ->where('bl_status','=',1)
    //     ->where('bl_datedeleted','=',null)
    //     ->get();

    //     $copies = 0;
    //     foreach($total_books as $copy){
    //         $copies += $copy->bl_quantity;
    //     }

    //     return $copies;
    // }
    
    function total_resources(){ //includes copies
        $total_books = DB::table('book_location')
        // ->join('book_location','book_location.book_id','=','book.book_id')
        ->where('book_location.school_id','=',1)
        ->where('book_location.book_id','!=',0)
        ->where('bl_status','=',1)
        //->where('bl_datedeleted','=',null)
        ->get();


        $copies = 0;
        foreach($total_books as $copy){
            $copies += $copy->bl_quantity;
        }

        return $copies;
    }

    // function total_resources_title_only(){ //titles only
    //     $total_books = DB::table('book_location')
    //     ->where('book_location.school_id','=',session('school_id'))
    //     ->where('book_location.book_id','!=',0)
    //     ->where('bl_datedeleted','=',null)
    //     ->groupBy('book_location.book_id')
    //     ->get();

    //     return $total_books;
    // }
    
    function total_resources_title_only(){ //titles only
        $total_books = DB::table('book_location')
        ->where('book_location.school_id','=',session('school_id'))
        ->where('book_location.book_id','!=',0)
        // ->where('bl_datedeleted','=',null)
        ->groupBy('book_location.book_id')
        ->get();

        return $total_books;
    }

    function total_borrowed_resources(){
        $total_books = DB::table('book')
        ->join('book_location','book_location.book_id','=','book.book_id')
        ->where('book_status','=',1)
        ->where('book_location.school_id','=',session('school_id'))
        ->count();

        return $total_books;
    }

    function get_details($bl_id){
        $books = DB::table('book_location')
        ->join('book','book.book_id','=','book_location.book_id')
        ->join('material_type','material_type.mat_id','=','book_location.mat_id')
        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
        ->where('book_location.bl_id','=',$bl_id)
        ->first();

        return $books;
    }

    function total_unreturned(){
        $unreturned = DB::table('borrow_book_connect')
        ->join('borrow','borrow.bor_id','=','borrow_book_connect.bor_id')
        ->join('book_location','book_location.bl_id','=','borrow_book_connect.bl_id')
        ->where('book_location.school_id','=',session('school_id'))
        ->where('bb_status','=',0)
        ->where('bor_status','=',0)
        ->count();
        return $unreturned;
    }

    function total_return_today(){
        $today = DB::table('borrow')
        ->join('student','student.stud_id','=','borrow.stud_id')
        ->where('bor_status','=',1)
        ->where('student.school_id','=',session('school_id'))
        ->whereDate('bor_actual_returndate','=',date('Y-m-d'))
        ->count();

        return $today;
    }

    function total_registered_students(){
        $registered = DB::table('student')
        ->where('school_id','=',session('school_id'))
        ->where('stud_status','=',1)
        ->count();

        return $registered;
    }

    function get_all_fines(){
        $fines = DB::table('penalties')
        ->where('pen_status','=',1)
        ->where('school_id','=',session('school_id'))
        ->get();

        return $fines;
    }

    function get_all_unreturned(){
        $count = DB::table('borrow_book_connect')
        ->where('bb_status','=',0)
        ->count();

        return $count;
    }

    function get_total_material($mat_id){
        $count = DB::table('book_location')
        ->where('bl_status','=',1)
        ->where('mat_id','=',$mat_id)
        ->where('school_id','=',session('school_id'))
        ->count();

        return $count;
    }

    function get_material($mat_id){
        $mat = DB::table('material_type')
        ->where('mat_status','=',1)
        ->where('mat_id','=',$mat_id)
        ->first();

        $name = $mat->mat_name;

        return $name;
    }

    function get_quarter($from, $to){
        $quarter_total = DB::table('borrow')
        ->join('borrow_book_connect','borrow_book_connect.bor_id','=','borrow.bor_id')
        ->join('student','student.stud_id','=','borrow.stud_id')
        ->where('student.school_id','=',session('school_id'))
        ->whereMonth('datetime_borrowed','<=',$to)
        ->whereMonth('datetime_borrowed','>=',$from)
        ->whereYear('datetime_borrowed','=',date('Y'))
        ->count();

        return $quarter_total;
    }
    
    function get_school_list(){
        $school = DB::table('school')
        ->where('school_status','=',1)
        ->get();

        return $school;
    }

    function get_num_copies($book_id){
        $book_copies = DB::table('book_location')
        ->where('book_id','=',$book_id)
        ->leftjoin('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
        ->get();

        return $book_copies;
    }

    function get_total_copies($book_id){
        $copies = DB::table('book_location')
        ->where('book_id','=',$book_id)
        ->where('bl_status','=',1)
        ->pluck('bl_quantity')->toArray();

        return array_sum($copies);
    }

    function get_total_avail_copies($book_id){
        $copies = DB::table('book_location')
        ->where('book_id','=',$book_id)
        ->pluck('bl_available_quantity')->toArray();

        return array_sum($copies);
    }

    function check_existing_student($id){
        $student_exist = 0;
        $student = DB::table('student')
        ->where('stud_number','=',$id)
        ->get();

        if(count($student) > 0){
            $student_exist = 1;
        }else{
            $student_exist = 0;
        }

        return $student_exist;
    }

    //check if school is connected to sims/lms
    function check_connection($school_id){
        $is_connected = DB::table('school')
        ->where('school_id','=',$school_id)
        ->pluck('connected_to_sims')
        ->first();

        return $is_connected;
    }

    function log_api($startdate, $enddate, $other_URL){
        $other_URL = 'https://www.infinit-lms.com/api/library/';

        $schools_access_code= DB::table('school')
        ->where('school_id','=', session('school_id'))
        ->pluck('schools_access_code')
        ->first();
        
        $myURL = $other_URL.'get_outside_rooms';
        $LMSresponses_json = Http::post( $myURL, [
            'sc' => $schools_access_code,
            'romDesignation' =>  1,
        ]);
    
        if(session('school_id') == 10){ //cada
            $romId = 16;
        }else if(session('school_id') == 1){ //infinit
            $romId = 11;
        }else if(session('school_id') == 9){ //letran
            $romId = 87;
        }else if(session('school_id') == 6){ //amya
            $romId = 0;
        }
    
        $LMSresponse = json_decode( $LMSresponses_json,true );
    
        $myURL = $other_URL.'get_room_history';
        $LMSresponses_json1 = Http::post( $myURL, [
            'sc' => $schools_access_code,
            'romID' => $romId,
            'D1' =>  $startdate,
            'D2' =>  $enddate,
        ]);

        $library_logs = json_decode( $LMSresponses_json1, true);

        return $library_logs;
    }

    //for amya only
    function get_all_call_number($book_id){
        $call_num = DB::table('book_location')
        ->where('book_id','=',$book_id)
        ->where('book_call_num','!=',null)
        ->where('bl_status','=',1)
        ->where('school_id','=',session('school_id'))
        ->select('book_call_num')
        ->orderBy('book_call_num', 'asc')
        ->pluck('book_call_num')->toArray();

        return array_unique($call_num);
    }

    function is_renewed($bor_id){
        $renewed = DB::table('borrow')
        ->where('bor_id','=',$bor_id)
        ->where('is_renewed','=',1)
        ->count();

        return $renewed;
    }

    function get_penalty_details($bor_id){
        $penalty = DB::table('borrow_penalty')
        ->leftjoin('penalties','penalties.pen_id','=','borrow_penalty.pen_id')
        ->where('bor_id','=',$bor_id)
        ->where('penalties.school_id','=',session('school_id'))
        ->first();

        return $penalty;
    }

    function get_total_fines($bor_id){
        $fines = DB::table('borrow_penalty')
        ->leftjoin('penalties','penalties.pen_id','=','borrow_penalty.pen_id')
        ->where('bor_id','=',$bor_id)
        ->where('penalties.school_id','=',session('school_id'))
        ->first();

       $total = ($fines->pen_amount * get_days_past_due($bor_id)) + $fines->bp_add_fee;

        return $total;
    }

    function check_subscription($or_id){
        $or = DB::table('online_resources')
        ->where('school_id','=',session('school_id'))
        ->first();

        if($or->is_open_access == 1){
            $type = 'Open Access';
        }else{
            $type = 'Subscribed';
        }

        return $type;
    }

    function get_all_open_access(){
        $oa = DB::table('online_resources')
        ->where('school_id','=',session('school_id'))
        ->where('is_open_access','=',1)
        ->where('or_status','=',1)
        ->get();

        return $oa;
    }

    function get_all_subscribed(){
        $sd = DB::table('online_resources')
        ->where('school_id','=',session('school_id'))
        ->where('is_open_access','=',0)
        ->where('or_status','=',1)
        ->get();

        return $sd;
    }

    //student print all
    function generate_qr($student_access_code){
        $qrdata = QrCode::size(230)->generate($student_access_code);

        return $qrdata;
    }

    //generate unique code for book
    function generate_book_qr(){ 
        $characters = '0123456789abcdefghijklmnopqrstuvwxyz';
        $string = '';

        for ($i = 0; $i < 32; $i++) {
            $string .= $characters[mt_rand(0, strlen($characters) - 1)];
        }

        return $string;
    }

    //print all qr for book
    function generate_qr_book($bl_access_code){
        $qrdata = QrCode::size(230)->generate($bl_access_code);

        return $qrdata;
    }

    function get_all_library_fines(){
        $penalty_report = DB::table('borrow')
        ->join('student','student.stud_id','=','borrow.stud_id')
        ->join('borrow_book_connect','borrow_book_connect.bor_id','=','borrow.bor_id')
        ->join('book_location','book_location.bl_id','=','borrow_book_connect.bl_id')
        ->join('borrow_penalty','borrow_penalty.bor_id','=','borrow.bor_id')
        ->where('student.school_id','=',session('school_id'))
        ->where('book_location.book_id','!=',0)
        ->where('bor_status','=',1)
        ->where('bp_status','=',0)
        ->get();

        return $penalty_report;
    }

    function array_to_string($array){
        $string = "";
        foreach ($array as $key => $value) { 
            if($value != null){
                $string .= ",$value"; 
            }
        } 


        return $string;
    }
    
    function get_dept_details($dep_id){
        $department = DB::table('department')
        ->where('dep_id','=',$dep_id)
        ->first();

        return $department;
    }


?>