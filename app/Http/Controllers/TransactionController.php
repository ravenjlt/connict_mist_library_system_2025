<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use RealRashid\SweetAlert\Facades\Alert;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Http;
use Validator;
use Storage;
use Response;
use DateTime;
use DatePeriod;
use DateInterval;
use App\Traits\EmailNotifications;

class TransactionController extends Controller
{
    use EmailNotifications;
    // public function transaction()
    // {

    //     session()->put('active_sidebar', 2);
    //     session()->forget('stud_id');

    //     $book = [];
    //     $stud_info = [];
    //     // $list_book = [];

    //     // session()->forget('list_book', $list_book);

    //     return view('transaction.library_transaction', compact('stud_info', 'book'));
    // }


    public function transaction()
    {
        session()->put('active_sidebar', 2);
        session()->forget('stud_id');
        session()->forget('reserve_id');


        $book = [];
        $stud_info = [];
        // $list_book = [];

        // session()->forget('list_book', $list_book);

        if (session('search_book') != null) {
            $search_data = session('search_book');
            if (session('school_id') != 6) {
                $book1 = DB::table('book_location')
                    ->join('book', 'book.book_id', '=', 'book_location.book_id')
                    ->where('book_isbn', 'LIKE', '%' . $search_data . '%')
                    ->where('book_location.school_id', '=', session('school_id'))
                    ->where('book_status', '=', 1)
                    // ->where('book_accession','!=',null)
                    ->get();

                $book2 = DB::table('book_location')
                    ->join('book', 'book.book_id', '=', 'book_location.book_id')
                    ->where('book_title', 'LIKE', '%' . $search_data . '%')
                    ->where('book_location.school_id', '=', session('school_id'))
                    ->where('book_status', '=', 1)
                    // ->where('book_accession','!=',null)
                    ->get();

                $book3 = DB::table('book_location')
                    ->join('book', 'book.book_id', '=', 'book_location.book_id')
                    ->where('book_call_num', 'LIKE', '%' . $search_data . '%')
                    ->where('book_location.school_id', '=', session('school_id'))
                    ->where('book_status', '=', 1)
                    // ->where('book_accession','!=',null)
                    ->get();

                $book4 = DB::table('book_location')
                    ->join('book', 'book.book_id', '=', 'book_location.book_id')
                    ->where('book_accession', 'LIKE', '%' . $search_data . '%')
                    ->where('book_location.school_id', '=', session('school_id'))
                    ->where('book_status', '=', 1)
                    // ->where('book_accession','!=',null)
                    ->get();

                $merged1 = $book1->merge($book2);
                $merged = $merged1->merge($book3);
                $merged2 = $merged->merge($book4);
                $book = $merged2->all();

            }
            // else { //for amya only
            //     $book = DB::table('book_location')
            //         ->join('book', 'book.book_id', '=', 'book_location.book_id')
            //         ->where('book_accession', 'LIKE', '%' . $search_data . '%')
            //         ->where('book_location.school_id', '=', session('school_id'))
            //         ->where('book_status', '=', 1)
            //         ->get();

            // }

            if (count($book) == 0) {
                Toastr::error('No Records Found', 'Error');
                return redirect()->back();
            } else {
                $stud_info = [];
                return view('transaction.library_transaction', compact('book', 'stud_info'));
            }
        } else {
            return view('transaction.library_transaction', compact('stud_info', 'book'));
        }


    }

    public function transaction_notify()
    {

        session()->put('active_sidebar', 3);

        $return_today = DB::table('borrow')
            ->join('student', 'student.stud_id', '=', 'borrow.stud_id')
            ->where('student.school_id', '=', session('school_id'))
            ->whereDate('datetime_returned', '=', date('Y-m-d'))
            ->where('bor_status', '0')
            ->pluck('bor_id')->toArray();

        session()->put('search_info_return', 0);
        session()->put('return_date', date('Y-m-d'));

        return view('transaction.notify', compact('return_today'));
    }

    public function search_student(request $request)
    {
        $search_data = $request->search_stud_number;
        $stud_info_id = DB::table('student')
            ->where('stud_number', 'LIKE', '%' . $search_data . '%')
            ->where('stud_status', '=', 1)
            ->where('student.school_id', '=', session('school_id'))
            ->get();

        $stud_info_surname = DB::table('student')
            ->where('stud_lastname', 'LIKE', '%' . $search_data . '%')
            ->where('stud_status', '=', 1)
            ->where('student.school_id', '=', session('school_id'))
            ->get();

        if (count($stud_info_id) == 0 && count($stud_info_surname) > 0) {
            $stud_info = $stud_info_surname;
        } else if (count($stud_info_id) > 0 && count($stud_info_surname) == 0) {
            $stud_info = $stud_info_id;
        } else if (count($stud_info_id) > 0 && count($stud_info_surname) > 0) {
            if ($stud_info_surname == $stud_info_id) {
                $stud_info = $stud_info_id;
            } else {
                $merged_app = $stud_info_id->merge($stud_info_surname);
                $stud_info = array_unique($merged_app->all());
            }
        } else if (count($stud_info_id) == 0 && count($stud_info_surname) == 0) {
            $stud_info = [];
        }

        if (count($stud_info) == 0) {
            Toastr::error('No Records Found', 'Error');
            return redirect()->back();
        } else {
            session()->forget('stud_id');

            $book = [];
            return view('transaction.library_transaction', compact('stud_info', 'book'));
        }


    }

    public function selected_student($stud_id)
    {
        session()->put('active_sidebar', 2);
        session()->put('stud_id', b_decode($stud_id));

        $stud_info = [];
        $book = [];
        return view('transaction.library_transaction', compact('stud_info', 'book'));
    }

    public function add_new_student(request $request)
    {
        session()->put('active_sidebar', 2);

        $is_existing = DB::table('student')
            ->where('stud_number', '=', $request->stud_num)
            ->where('school_id', '=', session('school_id'))
            ->first();

        if ($is_existing) {
            Toastr::error('Student already exist', 'Error');
            session()->put('student_number', null);
            return redirect()->back();
        } else {
            $student = DB::table('student')
                ->insertGetId([
                    "stud_number" => $request->stud_num,
                    "stud_firstname" => $request->fname,
                    "stud_lastname" => $request->lname,
                    "school_id" => session('school_id'),
                    "stud_mobile_num" => (int) $request->mobile_num,
                    "stud_email" => $request->email,
                    "stud_status" => 1,
                ]);

            session()->put('stud_id', $student);

            $stud_info = [];
            $book = [];
            Toastr::success('Data added successfully!', 'Success');
            return view('transaction.library_transaction', compact('stud_info', 'book'));
        }
    }

    public function search_book(request $request)
    {
        $search_data = $request->search_book;
        session()->put('active_sidebar', 2);


        if (session('school_id') != 6) {
            $book1 = DB::table('book_location')
                ->join('book', 'book.book_id', '=', 'book_location.book_id')
                ->where('book_isbn', 'LIKE', '%' . $search_data . '%')
                ->where('book_location.school_id', '=', session('school_id'))
                ->where('book_status', '=', 1)
                // ->where('book_accession','!=',null)
                ->get();

            $book2 = DB::table('book_location')
                ->join('book', 'book.book_id', '=', 'book_location.book_id')
                ->where('book_title', 'LIKE', '%' . $search_data . '%')
                ->where('book_location.school_id', '=', session('school_id'))
                ->where('book_status', '=', 1)
                // ->where('book_accession','!=',null)
                ->get();

            $book3 = DB::table('book_location')
                ->join('book', 'book.book_id', '=', 'book_location.book_id')
                ->where('book_call_num', 'LIKE', '%' . $search_data . '%')
                ->where('book_location.school_id', '=', session('school_id'))
                ->where('book_status', '=', 1)
                // ->where('book_accession','!=',null)
                ->get();

            $book4 = DB::table('book_location')
                ->join('book', 'book.book_id', '=', 'book_location.book_id')
                ->where('book_accession', 'LIKE', '%' . $search_data . '%')
                ->where('book_location.school_id', '=', session('school_id'))
                ->where('book_status', '=', 1)
                // ->where('book_accession','!=',null)
                ->get();

            $merged1 = $book1->merge($book2);
            $merged = $merged1->merge($book3);
            $merged2 = $merged->merge($book4);
            $book = $merged2->all();

            // $ids = array_column($book, 'bl_id');
            // $ids = array_unique($ids);
            // $book = array_filter($book, function ($key, $value) use ($ids) {
            //     return in_array($value, array_keys($ids));
            // }, ARRAY_FILTER_USE_BOTH);


        } else { //for amya only
            $book = DB::table('book_location')
                ->join('book', 'book.book_id', '=', 'book_location.book_id')
                ->where('book_accession', 'LIKE', '%' . $search_data . '%')
                ->where('book_location.school_id', '=', session('school_id'))
                ->where('book_status', '=', 1)
                ->get();

        }

        if (count($book) == 0) {
            Toastr::error('No Records Found', 'Error');
            return redirect()->back();
        } else {
            $stud_info = [];
            return view('transaction.library_transaction', compact('book', 'stud_info'));
        }
    }

    public function add_to_list($book_id)
    {
        //$book_id == bl_id
        if (session('school_id', '=', 6)) {
            $cat_array = [];
            if (session('list_book') != null) {
                foreach (session('list_book') as $book) {
                    array_push($cat_array, get_copy_details($book)->cat_id);
                }
            }

            //get book category
            $book_category = get_copy_details(b_decode($book_id))->cat_id;

            if(session('school_abbr') != 'MIST'){
                if (in_array($book_category, $cat_array)) {
                    Toastr::error('Only 1 Item Per Category Per Transaction Only.', 'Limit Reached!');
                } else {
                    session()->push('list_book', b_decode($book_id));
                    session()->put('active_sidebar', 2);
                }
            }else{
               session()->push('list_book', b_decode($book_id));
                session()->put('active_sidebar', 2); 
            }
        } else {
            session()->push('list_book', b_decode($book_id));
            session()->put('active_sidebar', 2);
        }

        $stud_info = [];
        $book = [];
        return view('transaction.library_transaction', compact('stud_info', 'book'));
    }

    public function remove_from_list($book_id)
    {
        if (session('list_book') != null) {
            $list = array_unique(session('list_book'));
        } else {
            $list = [];
        }

        $list_book = [];

        foreach ($list as $li) {
            array_push($list_book, $li);
        }

        for ($i = 0; $i < count($list_book); $i++) {
            if ($list_book[$i] == b_decode($book_id)) {
                unset($list_book[$i]);
            }
        }
        $new = [];
        foreach ($list_book as $li) {
            array_push($new, $li);
        }

        if ($list_book == null) {
            session()->put('list_book', null);
        } else {
            session()->put('list_book', $list_book);
        }
        session()->put('active_sidebar', 2);

        $stud_info = [];
        $book = [];
        return view('transaction.library_transaction', compact('stud_info', 'book'));
    }

    public function save_borrowed_books(request $request)
    {
        $time = ' ' . date('h:i:s');

        $stud_id = DB::table('student')
            ->where('stud_id', '=', session('stud_id'))
            ->where('stud_status', '=', 1)
            ->first();

        $bor_id = DB::table('borrow')
            ->insertGetId([
                'stud_id' => $stud_id->stud_id,
                'datetime_borrowed' => $request->date_issued . $time,
                'bor_borrow_remarks' => $request->remarks,
                'datetime_returned' => $request->date_return . $time,
                'bor_status' => 0,
            ]);

        $i = 0;
        foreach (array_unique(session('list_book')) as $bl_id) {
            $get_bor_id = DB::table('borrow_book_connect')
                ->insert([
                    'bor_id' => $bor_id,
                    // 'bl_id' => get_book_details($book_id)->bl_id,get_copy_details
                    // 'bl_id' => get_copy_details($book_id)->bl_id,
                    'bl_id' => $bl_id,
                    'bb_qty' => 1,
                ]);

            $bl_details = DB::table('book_location')
                ->where('bl_id', '=', $bl_id)
                ->first();

            DB::table('book_location')
                ->where('bl_id', '=', $bl_id)
                ->update([
                    'bl_available_quantity' => (int) $bl_details->bl_available_quantity - 1,
                ]);
            $i = $i + 1;
        }
        Toastr::success('Materials has been successfully checked out!', 'Success');
        return redirect()->action([TransactionController::class, 'reset']);
    }

    public function reset()
    {
        $book = [];
        $stud_info = [];
        $list_book = [];
        session()->forget('stud_id');
        session()->forget('list_book');
        session()->put('active_sidebar', 2);

        return view('transaction.library_transaction', compact('book', 'stud_info'));
    }

    public function list_transaction_borrow()
    {

        if (session('search_data') != null) {
            session()->put('search_info', 1);
            session()->put('active_sidebar', 2);
            $search_data = session('search_data');
            session()->put('filter', 5);

            $details = DB::table('book')
                ->join('book_location', 'book_location.book_id', '=', 'book.book_id')
                ->join('borrow_book_connect', 'borrow_book_connect.bl_id', '=', 'book_location.bl_id')
                ->join('borrow', 'borrow.bor_id', '=', 'borrow_book_connect.bor_id')
                ->where('book_location.school_id', '=', session('school_id'))
                ->where('book_isbn', 'LIKE', '%' . $search_data . '%')
                ->orWhere('book_accession', 'LIKE', '%' . $search_data . '%')
                ->where('book_status', '=', 1)
                ->pluck('borrow.bor_id')->toArray();

            $details = array_unique($details);
            return view('transaction.list_transaction', compact('details'));



        } else {
            session()->put('search_info', 0);
            session()->put('active_sidebar', 2);

            $borrowed_today = DB::table('borrow')
                ->join('student', 'student.stud_id', '=', 'borrow.stud_id')
                ->whereDate('datetime_borrowed', '=', date('Y-m-d'))
                ->where('student.school_id', '=', session('school_id'))
                ->where('bor_status', '=', 0)
                ->pluck('bor_id')->toArray();

            $details = [];
            return view('transaction.list_transaction', compact('details', 'borrowed_today'));
        }
    }

    public function transaction_details($bor_id)
    {
        $borrow_id = b_decode($bor_id);

        $details = DB::table('borrow_book_connect')
            ->where('borrow_book_connect.bor_id', '=', $borrow_id)
            ->join('borrow', 'borrow.bor_id', '=', 'borrow_book_connect.bor_id')
            ->join('book_location', 'book_location.bl_id', '=', 'borrow_book_connect.bl_id')
            ->join('student', 'student.stud_id', '=', 'borrow.stud_id')
            ->where('student.school_id', '=', session('school_id'))
            ->where('bor_status', '=', 0)
            ->groupBy('borrow_book_connect.bor_id')
            ->first();

        $history_details = DB::table('borrow_book_connect')
            ->where('borrow_book_connect.bor_id', '=', $borrow_id)
            ->leftjoin('borrow', 'borrow.bor_id', '=', 'borrow_book_connect.bor_id')
            ->join('book_location', 'book_location.bl_id', '=', 'borrow_book_connect.bl_id')
            ->join('student', 'student.stud_id', '=', 'borrow.stud_id')
            // ->leftjoin('penalties','penalties.school_id','=','student.school_id')
            // ->leftjoin('borrow_penalty','borrow_penalty.pen_id','=','penalties.pen_id')
            ->where('student.school_id', '=', session('school_id'))
            ->where('bor_status', '=', 1)
            ->groupBy('borrow_book_connect.bor_id')
            ->first();

        $book = [];
        $stud_info = [];

        return view('transaction.view_transaction', compact('details', 'book', 'stud_info', 'history_details'));
    }

    public function search_borrowed_books(request $request)
    {

        session()->put('search_info', 1);
        session()->put('active_sidebar', 2);
        $search_data = $request->search_data;
        $search_data1 = $request->search_data1;
        $mat_id = $request->mat_type_id;
        $subloc_id = $request->sublocation_id;
        $bor_date = $request->bor_date;
        $ret_date = $request->ret_date;
        $filter = $request->filter;
        

        if ($filter == 0) {
            $details1 = DB::table('borrow')
                ->join('student', 'student.stud_id', '=', 'borrow.stud_id')
                ->where('student.school_id', '=', session('school_id'))
                ->where('stud_number', 'LIKE', '%' . $search_data . '%')
                ->where('bor_status', '=', 0)
                ->orderBy('stud_lastname', 'asc')
                ->get();

            $details2 = DB::table('borrow')
                ->join('student', 'student.stud_id', '=', 'borrow.stud_id')
                ->where('student.school_id', '=', session('school_id'))
                ->where('stud_lastname', 'LIKE', '%' . $search_data . '%')
                ->where('bor_status', '=', 0)
                ->orderBy('stud_lastname', 'asc')
                ->get();

            $merged = $details1->merge($details2);
            $details = $merged->all();

            $ids = array_column($details, 'bor_id');
            $ids = array_unique($ids);
            $details = array_filter($details, function ($key, $value) use ($ids) {
                return in_array($value, array_keys($ids));
            }, ARRAY_FILTER_USE_BOTH);

            session()->put('filter', 0);

            return view('transaction.list_transaction', compact('details'));
        }

        if ($filter == 1) { //material type
            $details = DB::table('borrow')
                ->join('student', 'student.stud_id', '=', 'borrow.stud_id')
                ->join('borrow_book_connect', 'borrow_book_connect.bor_id', '=', 'borrow.bor_id')
                ->join('book_location', 'book_location.bl_id', '=', 'borrow_book_connect.bl_id')
                ->where('book_location.school_id', '=', session('school_id'))
                ->where('mat_id', '=', $mat_id)
                ->where('bor_status', '=', 0)
                ->pluck('borrow.bor_id')->toArray();

            $details = array_unique($details);

            session()->put('filter', 1);

            return view('transaction.list_transaction', compact('details'));
        }
        if ($filter == 2) { //Sublocation
            $details = DB::table('borrow')
                ->join('student', 'student.stud_id', '=', 'borrow.stud_id')
                ->join('borrow_book_connect', 'borrow_book_connect.bor_id', '=', 'borrow.bor_id')
                ->join('book_location', 'book_location.bl_id', '=', 'borrow_book_connect.bl_id')
                ->where('book_location.school_id', '=', session('school_id'))
                ->where('subloc_id', '=', $subloc_id)
                ->where('bor_status', '=', 0)
                ->pluck('borrow.bor_id')->toArray();

            $details = array_unique($details);

            session()->put('filter', 2);

            return view('transaction.list_transaction', compact('details'));
        }
        if ($filter == 3) { //borrowed date
            $details = DB::table('borrow')
                ->join('student', 'student.stud_id', '=', 'borrow.stud_id')
                ->where('student.school_id', '=', session('school_id'))
                ->whereDate('datetime_borrowed', '=', $bor_date)
                ->where('bor_status', '=', 0)
                ->pluck('borrow.bor_id')->toArray();

            // $details = array_unique($details1);

            session()->put('filter', 3);

            return view('transaction.list_transaction', compact('details'));
        }
        if ($filter == 4) { //return date
            $details = DB::table('borrow')
                ->join('student', 'student.stud_id', '=', 'borrow.stud_id')
                ->where('student.school_id', '=', session('school_id'))
                ->whereDate('datetime_returned', '=', $ret_date)
                ->where('bor_status', '=', 0)
                ->pluck('borrow.bor_id')->toArray();

            // $details = array_unique($details1);

            session()->put('filter', 4);

            return view('transaction.list_transaction', compact('details'));
        }

        if ($filter == 5) { //book isbn / title
            $details1 = DB::table('book')
                ->join('book_location', 'book_location.book_id', '=', 'book.book_id')
                ->join('borrow_book_connect', 'borrow_book_connect.bl_id', '=', 'book_location.bl_id')
                ->join('borrow', 'borrow.bor_id', '=', 'borrow_book_connect.bor_id')
                ->where('book_location.school_id', '=', session('school_id'))
                ->where('book_isbn', 'LIKE', '%' . $search_data1 . '%')
                ->orWhere('book_title', 'LIKE', '%' . $search_data1 . '%')
                ->where('book_status', '=', 1)
                ->pluck('borrow.bor_id')->toArray();

            $details = array_unique($details1);


            session()->put('filter', 5);

            return view('transaction.list_transaction', compact('details'));
        }

        if ($filter == 6) { //All
            $all_transactions = DB::table('borrow')
                ->join('student', 'student.stud_id', '=', 'borrow.stud_id')
                ->where('student.school_id', '=', session('school_id'))
                ->where('bor_status', '=', 0)
                ->pluck('bor_id')->toArray();

            session()->put('filter', 6);

            return view('transaction.list_transaction', compact('all_transactions'));
        }
    }

    public function clear_search()
    {
        session()->forget('info');
        return redirect()->action([TransactionController::class, 'list_transaction_borrow']);
    }

    public function return_selected(request $request)
    {
        //bb_status = 0 = default/unreturned
        //1 = returned
        if ($request->returned_items != null) {
            for ($i = 0; $i < count($request->returned_items); $i++) {
                DB::table('borrow_book_connect')
                    ->join('book_location', 'book_location.bl_id', '=', 'borrow_book_connect.bl_id')
                    ->where('bb_id', '=', $request->returned_items[$i])
                    ->update([
                        'bb_status' => 1,
                        'book_location.bl_available_quantity' => 'book_location.bl_available_quantity' . 'borrow_book_connect.book_qty',
                    ]);
            }
        }

        return redirect()->back();
    }

    public function close()
    {
        $book = [];
        $stud_info = [];

        session()->put('active_sidebar', 2);
        session()->forget('search_book');
        return view('transaction.library_transaction', compact('book', 'stud_info'));
    }

    public function search_delayed(request $request)
    {

        session()->put('search_info_return', 1);
        session()->put('active_sidebar', 3);

        $ret_date = $request->ret_date;

        $details = DB::table('borrow')
            ->join('student', 'student.stud_id', '=', 'borrow.stud_id')
            ->whereDate('datetime_returned', '=', $ret_date)
            ->where('bor_status', '=', 0)
            ->where('student.school_id', '=', session('school_id'))
            ->pluck('borrow.bor_id')->toArray();

        session()->put('filter', 1);

        session()->put('return_date', $ret_date);

        $return_today = [];

        return view('transaction.notify', compact('details', 'return_today'));
    }

    public function send_bulk_notification()
    {

        if (session('return_date') == null) {
            $ret_date = date('Y-m-d');
        } else {
            $ret_date = date('Y-m-d', strtotime(session('return_date')));
        }

        $book_holder = DB::table('student')
            ->join('borrow', 'borrow.stud_id', '=', 'student.stud_id')
            ->where('stud_status', '=', 1)
            ->where('bor_status', '=', 0)
            ->whereDate('datetime_returned', '=', date('Y-m-d', strtotime($ret_date)))
            ->get();


        $total_notified = count($book_holder);

        foreach ($book_holder as $notify) {
            $return_today_notice = session('school_abbr') . ' Library: Mr./Ms. ' . $notify->stud_lastname . ', Your borrowed items from the library are due today. Kindly return them as soon as possible to avoid overdue fines. ';
            $return_overdue_notice = session('school_abbr') . ' Library: Mr./Ms. ' . $notify->stud_lastname . ', Your borrowed items from the library are overdue. Kindly return them as soon as possible and settle the overdue charges. ';

            if ($ret_date == date('Y-m-d') && $notify->bor_status == 0) {

                if ($notify->stud_email <> '') {
                    $this->sendEmail("Returning of Library Items", $return_today_notice, $notify->stud_email, session('school_abbr') . "- LIBRARY", "connict_online");
                }

            } else if ($ret_date > date('Y-m-d') && $notify->bor_status == 0) {
                $return_reminder = session('school_abbr') . ' Library: Mr./Ms. ' . $notify->stud_lastname . ', Your borrowed items from the library are due on ' . date('F d, Y (l)', strtotime($notify->datetime_returned)) . ' . Kindly return them as scheduled to avoid overdue fines. ';

                if ($notify->stud_email <> '') {
                    $this->sendEmail("Returning of Library Items", $return_reminder, $notify->stud_email, session('school_abbr') . "- LIBRARY", "connict_online");
                }

            } else if ($ret_date < date('Y-m-d') && $notify->bor_status == 0) {

                if ($notify->stud_email <> '') {
                    $this->sendEmail("Returning of Library Items", $return_overdue_notice, $notify->stud_email, session('school_abbr') . "- LIBRARY", "connict_online");
                }
            }

        }
        Toastr::success('Notifications has been sent successfully!', 'Success');
        return redirect()->action([TransactionController::class, 'transaction_notify']);
    }

    public function send_individial_notification($bor_id)
    {

        $book_holder = DB::table('student')
            ->join('borrow', 'borrow.stud_id', '=', 'student.stud_id')
            ->where('bor_id', '=', b_decode($bor_id))
            ->where('stud_status', '=', 1)
            ->where('bor_status', '=', 0)
            ->first();

        $ret_date = date('Y-m-d', strtotime($book_holder->datetime_returned));


        $return_today_notice = session('school_abbr') . ' Library: Mr./Ms. ' . $book_holder->stud_lastname . ', Your borrowed items from the library are due today. Kindly return them as soon as possible to avoid overdue fines. ';
        $return_overdue_notice = session('school_abbr') . ' Library: Mr./Ms. ' . $book_holder->stud_lastname . ', Your borrowed items from the library are overdue. Kindly return them as soon as possible and settle the overdue charges. ';

        if ($ret_date == date('Y-m-d') && $book_holder->bor_status == 0) {
            if ($book_holder->stud_email <> '') {
                $this->sendEmail("Returning of Library Items", $return_today_notice, $book_holder->stud_email, session('school_abbr') . "- LIBRARY", "connict_online");
            }

        } else if ($ret_date > date('Y-m-d') && $book_holder->bor_status == 0) {
            $return_reminder = session('school_abbr') . ' Library: Mr./Ms. ' . $book_holder->stud_lastname . ', Your borrowed items from the library are due on ' . date('F d, Y (l)', strtotime($book_holder->datetime_returned)) . ' . Kindly return them as scheduled to avoid overdue fines. ';

            if ($book_holder->stud_email <> '') {
                $this->sendEmail("Returning of Library Items", $return_reminder, $book_holder->stud_email, session('school_abbr') . "- LIBRARY", "connict_online");
            }

        } else if ($ret_date < date('Y-m-d') && $book_holder->bor_status == 0) {

            if ($book_holder->stud_email <> '') {
                $this->sendEmail("Returning of Library Items", $return_overdue_notice, $book_holder->stud_email, session('school_abbr') . "- LIBRARY", "connict_online");
            }
        }


        Toastr::success('Notification has been sent successfully!', 'Success');
        return redirect()->back();
    }

    public function return_borrowed(request $request)
    {

        $bor_id = $request->bor_id;

        $details = DB::table('borrow')
            ->where('bor_id', '=', $bor_id)
            ->first();

        $books = DB::table('borrow_book_connect')
            ->where('bor_id', '=', $bor_id)
            ->pluck('bl_id')->toArray();

        if (date('Y-m-d', strtotime($details->datetime_returned)) <= date('Y-m-d') || date('Y-m-d') <= date('Y-m-d', strtotime($details->datetime_returned))) {
            DB::table('borrow')
                ->where('bor_id', '=', $bor_id)
                ->update([
                    'bor_returned_remarks' => $request->return_remarks,
                    'bor_status' => 1,
                    'bor_modifiedby' => session('usr_id'),
                    'bor_date_modified' => date('Y-m-d H:i:s'),
                    'bor_actual_returndate' => date('Y-m-d H:i:s'),
                ]);

            DB::table('borrow_book_connect')
                ->where('bor_id', '=', $bor_id)
                ->update([
                    'bb_status' => 1,
                ]);

            foreach ($books as $book) {
                $bl = DB::table('book_location')
                    ->where('bl_id', '=', $book)
                    ->first();

                DB::table('book_location')
                    ->where('bl_id', '=', $book)
                    ->update([
                        'bl_available_quantity' => $bl->bl_available_quantity + 1,
                    ]);
            }

            if ($request->fine != 0 || $request->add_fee != null) {
                DB::table('borrow_penalty')
                    ->insert([
                        'bor_id' => $bor_id,
                        'pen_id' => $request->fine,
                        'bp_add_fee' => $request->add_fee,
                        'bp_add_fee_desc' => $request->fee_desc,
                        'bp_status' => 0, //unpaid
                    ]);
            }

        }

        $has_penalty = DB::table('borrow_penalty')
            ->where('bor_id', '=', $bor_id)
            ->get();

        Toastr::success('Return transaction has been recorded successfully', 'Success');

        if (count($has_penalty) > 0) {
            session()->put('active_sidebar', 4);
            return redirect()->action([TransactionController::class, 'circulation_history']);
        } else {
            session()->put('active_sidebar', 2);
            return redirect()->action([TransactionController::class, 'list_transaction_borrow']);
        }

        //return redirect()->action([TransactionController::class,'circulation_history']); 

    }

    //History
    public function circulation_history()
    {
        session()->put('active_sidebar', 4);
        session()->put('search_info', 0);
        session()->put('view_all_is_clicked', 0);
        session()->put('book_history', 0);
        session()->forget('keyword');

        $returned_today = DB::table('borrow')
            ->join('student', 'student.stud_id', '=', 'borrow.stud_id')
            ->where('student.school_id', '=', session('school_id'))
            ->where('bor_status', '=', 1)
            ->whereDate('bor_actual_returndate', '=', date('Y-m-d'))
            ->pluck('bor_id')->toArray();

        return view('transaction.history', compact('returned_today'));
    }

    public function search_history(request $request)
    {
        session()->put('active_sidebar', 4);
        session()->put('search_info', 1);
        session()->put('view_all_is_clicked', 0);
        session()->put('keyword', $request->search_data);

        $keyword = $request->search_data;

        $book1 = DB::table('book')
            ->join('book_location', 'book_location.book_id', '=', 'book.book_id')
            ->where('book_status', '=', 1)
            ->where('book_isbn', 'LIKE', '%' . $keyword . '%')
            ->get();

        $book2 = DB::table('book')
            ->join('book_location', 'book_location.book_id', '=', 'book.book_id')
            ->where('book_status', '=', 1)
            ->where('book_title', 'LIKE', '%' . $keyword . '%')
            ->get();

        $book3 = DB::table('book')
            ->join('book_location', 'book_location.book_id', '=', 'book.book_id')
            ->where('book_status', '=', 1)
            ->where('book_accession', 'LIKE', '%' . $keyword . '%')
            ->get();


        $merged = $book1->merge($book2);
        $merged2 = $merged->merge($book3);
        $book = $merged2->all();

        $ids = array_column($book, 'book_id');
        $ids = array_unique($ids);
        $book = array_filter($book, function ($key, $value) use ($ids) {
            return in_array($value, array_keys($ids));
        }, ARRAY_FILTER_USE_BOTH);

        if (count($book) == 0) {
            Toastr::error('No Records Found', 'Error');
            return redirect()->back();
        } else {
            $returned_today = [];
            return view('transaction.history', compact('book', 'returned_today'));
        }
    }

    public function view_all_history()
    {
        session()->put('active_sidebar', 4);
        session()->put('view_all_is_clicked', 1);

        $all_history = DB::table('borrow')
            ->join('student', 'student.stud_id', '=', 'borrow.stud_id')
            ->join('borrow_book_connect', 'borrow_book_connect.bor_id', '=', 'borrow.bor_id')
            ->join('book_location', 'book_location.bl_id', '=', 'borrow_book_connect.bl_id')
            ->where('student.school_id', '=', session('school_id'))
            ->where('book_location.book_id', '!=', 0)
            ->where('bor_status', '=', 1)
            ->pluck('borrow.bor_id')->toArray();

        $returned_today = [];

        return view('transaction.history', compact('returned_today', 'all_history'));
    }

    public function view_history_per_book($book_id)
    {
        session()->put('active_sidebar', 4);
        session()->put('view_all_is_clicked', 0);
        session()->put('book_history', 1);

        $borrower = DB::table('borrow')
            ->join('borrow_book_connect', 'borrow_book_connect.bor_id', '=', 'borrow.bor_id')
            ->join('book_location', 'book_location.bl_id', '=', 'borrow_book_connect.bl_id')
            ->where('book_id', '=', b_decode($book_id))
            ->where('bor_status', '=', 1)
            ->orderBy('bor_actual_returndate', 'desc')
            ->pluck('borrow.bor_id')->toArray();

        $book1 = DB::table('book')
            ->join('book_location', 'book_location.book_id', '=', 'book.book_id')
            ->where('book_isbn', 'LIKE', '%' . session('keyword') . '%')
            ->get();

        $book2 = DB::table('book')
            ->join('book_location', 'book_location.book_id', '=', 'book.book_id')
            ->where('book_title', 'LIKE', '%' . session('keyword') . '%')
            ->get();

        $merged = $book1->merge($book2);
        $book = $merged->all();

        $ids = array_column($book, 'book_id');
        $ids = array_unique($ids);
        $book = array_filter($book, function ($key, $value) use ($ids) {
            return in_array($value, array_keys($ids));
        }, ARRAY_FILTER_USE_BOTH);

        $book_id = b_decode($book_id);

        $returned_today = [];

        return view('transaction.history', compact('borrower', 'returned_today', 'book', 'book_id'));
    }

    public function update_return_date(request $request)
    {
        DB::table('borrow')
            ->where('bor_id', '=', $request->update_bor_id)
            ->update([
                'datetime_returned' => $request->new_return_date,
                'bor_modifiedby' => session('usr_id'),
                'bor_date_modified' => DB::raw('CURRENT_TIMESTAMP'),
            ]);

        Toastr::success('Data Updated Successfully!', 'Success');
        return redirect()->back();

    }

    public function update_renew(request $request)
    {
        $time = ' ' . date('h:i:s');

        DB::table('borrow')
            ->where('bor_id', '=', $request->renew_bor_id)
            ->update([
                'is_renewed' => 1,
                'datetime_renewed' => date('Y-m-d') . $time,
                'datetime_returned' => $request->renew_return_date . $time,
                'bor_modifiedby' => session('usr_id'),
                'bor_date_modified' => DB::raw('CURRENT_TIMESTAMP'),
            ]);

        Toastr::success('Data Updated Successfully!', 'Success');
        return redirect()->action([TransactionController::class, 'list_transaction_borrow']);

    }

    //sims
    private $other_URL = 'https://stcast.edu.ph/api/elib/';
    private $other_URL_1 = 'https://infinit-edu.com/api/elib/';

    //lms
    private $other_URL_2 = 'https://www.infinit-lms.com/api/sims/get_users_data_library';

    function generate_receipt_for_printing($bor_id)
    {

        $penalty = DB::table('borrow_penalty')
            ->leftjoin('penalties', 'penalties.pen_id', '=', 'borrow_penalty.pen_id')
            ->join('borrow', 'borrow.bor_id', '=', 'borrow_penalty.bor_id')
            ->join('student', 'student.stud_id', 'borrow.stud_id')
            ->join('borrow_book_connect', 'borrow_book_connect.bor_id', 'borrow.bor_id')
            ->join('book_location', 'book_location.bl_id', '=', 'borrow_book_connect.bl_id')
            ->join('book', 'book.book_id', '=', 'book_location.book_id')
            ->where('borrow_penalty.bor_id', '=', b_decode($bor_id))
            ->where('penalties.school_id', '=', session('school_id'))
            ->first();

        if (check_connection(session('school_id')) == 1) { //connected to sims
            $myURL = ($this->other_URL) . 'all';

            $LMSresponses_json = Http::withHeaders([
                'st' => 'vstecs0075',
                'at' => 'watchingthecloudsgoby',
            ])
                ->post(
                    $myURL,
                    [
                        'school_id' => session('school_id'),
                        'search_val' => $penalty->stud_number
                    ]
                );
        } else if (check_connection(session('school_id')) == 2) { //connected to lms
            $ac = DB::table('school')
                ->where('school_id', '=', session('school_id'))
                ->pluck('schools_access_code')
                ->first();

            $myURL = $this->other_URL_2;
            $LMSresponses_json = Http::post($myURL, [
                'ac' => $ac,
                'search_val' => $penalty->stud_number
            ]);
        }

        $list_from_sims = json_decode($LMSresponses_json, true);

        $yr_level = "";
        foreach ($list_from_sims['details'] as $list) {
            if ($list['student_id'] == $penalty->stud_number && $list['lastname'] == $penalty->stud_lastname) {
                $yr_level = $list['title'];
            }
        }


        return view('print.print_receipt', compact('penalty', 'yr_level'));
    }

    function update_penalty_payment($bor_id)
    {
        DB::table('borrow_penalty')
            ->where('bor_id', '=', b_decode($bor_id))
            ->update([
                'bp_status' => 1,
            ]);

        Toastr::Success('Data Updated Successfully!', 'Success');
        return redirect()->back();
    }

    function overdue_list_for_printing()
    {
        return view('print.print_penalty_report');
    }

    public function scannedQr(request $request)
    {
        session()->put('search_book', $request->search_book);

        $response = [
            'details' => $request->search_book,
        ];

        return response($response, 200);
    }

    public function scannedQr_checkin(request $request)
    {
        session()->put('search_data', $request->search_data);

        $response = [
            'details' => $request->search_data,
        ];

        return response($response, 200);
    }

    public function remove_filter()
    {
        session()->forget('search_data');
        return redirect()->action([TransactionController::class, 'list_transaction_borrow']);
    }
}