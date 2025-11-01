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


class MainController extends Controller
{
    // public function home($school_abbr){
    public function home(){
        $school_abbr = 'MIST';
        //school id
        session()->put('active_page', 1);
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
    
            session()->put('filter', 0);
            session()->put('info', "");
        }

        return view('index');
    }

    public function open_catalog(){

       // session()->put('school_id', 1);
        session()->put('active_page', 2);
        session()->forget('filter');
        session()->forget('info');
        
        $search_results = [];

        return view('index');
    }

    //about library
    public function about_library(){
        session()->put('active_page', 3);

        return view('index');
    }

    //contact
    public function contact_library(){
        session()->put('active_page', 4);

        return view('index');
    }

    public function search_library(request $request){

        /* filters
        1 = keyword
        2 = title
        3 = author
        4 = subject
        5 = accession no.

        advanced = 1 = advanced search
        advanced = 2 = basic
        */
  
        session()->put('active_page', 2);
        $filter = $request->filter;
        $info = $request->information;

        session()->put('filter', $filter);
        session()->put('info', $info);

        if(session('account_id') == null && session('usr_id') == null){
            return redirect()->back();
        }else{
            if($request->advanced == 0){
                //basic search keyword
                if($filter == 1){
                    $search_results1 = DB::table('book')
                    ->join('book_location','book_location.book_id','=','book.book_id')
                    ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                    ->where('book_status','=',1)
                    ->where('subloc_status','=',1)
                    ->where('bl_status','=',1)
                    ->where('sublocation.school_id','=',session('school_id'))
                    ->where('book_status','=',1)
                    ->where('book_title','LIKE','%'.$info.'%')
                    ->groupBy('book_location.book_id')
                    ->get();
    
                    $search_results2 = DB::table('book')
                    ->join('book_location','book_location.book_id','=','book.book_id')
                    ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                    ->where('book_status','=',1)
                    ->where('subloc_status','=',1)
                    ->where('bl_status','=',1)
                    ->where('sublocation.school_id','=',session('school_id'))
                    ->where('book_status','=',1)
                    ->where('book_intro','LIKE','%'.$info.'%')
                    ->groupBy('book_location.book_id')
                    ->get();
    
                    $merged = $search_results1->merge($search_results2);
                    $search_results = $merged->all();
    
                    $ids = array_column($search_results, 'book_id');
                    $ids = array_unique($ids);
                    $search_results = array_filter($search_results, function ($key, $value) use ($ids) {
                        return in_array($value, array_keys($ids));
                    }, ARRAY_FILTER_USE_BOTH);
    
                    return view('index', compact('search_results'));
    
                }else if($filter == 2){
                    $search_results = DB::table('book')
                    ->join('book_location','book_location.book_id','=','book.book_id')
                    ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                    ->where('book_status','=',1)
                    ->where('subloc_status','=',1)
                    ->where('bl_status','=',1)
                    ->where('book_location.school_id','=',session('school_id'))
                    ->where('book_status','=',1)
                    ->where('book_title','=',$info)
                    ->groupBy('book_location.book_id')
                    ->get();
                    return view('index', compact('search_results'));
                    
                }else if($filter == 3){
                    $search_results = DB::table('book')
                    ->join('book_location','book_location.book_id','=','book.book_id')
                    ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                    ->join('book_author','book_author.book_id','=','book.book_id')
                    ->where('book_status','=',1)
                    ->where('bl_status','=',1)
                    ->where('subloc_status','=',1)
                    ->where('book_location.school_id','=',session('school_id'))
                    ->where('book_status','=',1)
                    ->where('ba_name','LIKE','%'.$info.'%')
                    ->groupBy('book_location.book_id')
                    ->get();
                    return view('index', compact('search_results'));
    
                }else if($filter == 4){
                    $search_results = DB::table('book')
                    ->join('book_location','book_location.book_id','=','book.book_id')
                    ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                    ->join('book_subject','book_subject.book_id','=','book.book_id')
                    ->where('book_status','=',1)
                    ->where('bl_status','=',1)
                    ->where('subloc_status','=',1)
                    ->where('book_location.school_id','=',session('school_id'))
                    ->where('book_status','=',1)
                    ->where('bs_name','LIKE','%'.$info.'%')
                    ->groupBy('book_location.book_id')
                    ->get();
                    return view('index', compact('search_results'));
                }else if($filter == 5){
                    $search_results = DB::table('book')
                    ->join('book_location','book_location.book_id','=','book.book_id')
                    ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                    ->join('book_subject','book_subject.book_id','=','book.book_id')
                    ->where('book_status','=',1)
                    ->where('bl_status','=',1)
                    ->where('subloc_status','=',1)
                    ->where('book_location.school_id','=',session('school_id'))
                    ->where('book_status','=',1)
                    ->where('book_location.book_accession','LIKE','%'.$info.'%')
                    ->groupBy('book_location.book_id')
                    ->get();
                    return view('index', compact('search_results'));
                }else if($filter == 6){
                    $search_results = DB::table('book')
                    ->join('book_location','book_location.book_id','=','book.book_id')
                    ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                    ->join('book_subject','book_subject.book_id','=','book.book_id')
                    ->where('book_status','=',1)
                    ->where('bl_status','=',1)
                    ->where('subloc_status','=',1)
                    ->where('book_location.school_id','=',session('school_id'))
                    ->where('book_status','=',1)
                    ->where('book_location.book_call_num','LIKE','%'.$info.'%')
                    ->groupBy('book_location.book_id')
                    ->get();
                    return view('index', compact('search_results'));
                }
                //end basic search
            }else if($request->advanced == 1){
                //all material, all sublocation, all category
                if(($request->mat_id == 0) && ($request->sub_id == 0) && ($request->cat_id == 0)){   
                    if($filter == 1){
                        $search_results1 = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_title','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                        $search_results2 = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('book_intro','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                        $merged = $search_results1->merge($search_results2);
                        $search_results = $merged->all();
    
                        $ids = array_column($search_results, 'book_id');
                        $ids = array_unique($ids);
                        $search_results = array_filter($search_results, function ($key, $value) use ($ids) {
                            return in_array($value, array_keys($ids));
                        }, ARRAY_FILTER_USE_BOTH);
            
                    }else if($filter == 2){
                        $search_results = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('book_title','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                    }else if($filter == 3){
                        $search_results = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->join('book_author','book_author.book_id','=','book.book_id')
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('ba_name','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                    }else if($filter == 4){
                        $search_results = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('bs_name','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();

                    }else if($filter == 5){
                        $search_results = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('book_location.book_accession','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
                    } else if($filter == 6){
                        $search_results = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('book_location.book_call_num','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
                    }

                    //selected only material type
                }elseif(($request->mat_id != 0) && ($request->sub_id == 0) && ($request->cat_id == 0)){
                    if($filter == 1){
                        $search_results1 = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->join('location','location.loc_id','=','sublocation.loc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('book_title','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                        $search_results2 = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->join('location','location.loc_id','=','sublocation.loc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('book_intro','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                        $merged = $search_results1->merge($search_results2);
                        $search_results = $merged->all();
    
                        $ids = array_column($search_results, 'book_id');
                        $ids = array_unique($ids);
                        $search_results = array_filter($search_results, function ($key, $value) use ($ids) {
                            return in_array($value, array_keys($ids));
                        }, ARRAY_FILTER_USE_BOTH);
                
                    }else if($filter == 2){
                        $search_results = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->join('location','location.loc_id','=','sublocation.loc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('book_title','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
                    }else if($filter == 3){
                        $search_results = DB::table('book')
                        ->join('book_author','book_author.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('ba_name','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                    }else if($filter == 4){
                        $search_results = DB::table('book')
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('bs_name','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();

                    }else if($filter == 5){
                        $search_results = DB::table('book')
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('book_location.book_accession','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();

                    }else if($filter == 6){
                        $search_results = DB::table('book')
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('book_location.book_call_num','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
                    }
    
                    //category only
                }elseif(($request->mat_id == 0) && ($request->sub_id == 0) && ($request->cat_id != 0)){
                    if($filter == 1){
                        $search_results1 = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->join('location','location.loc_id','=','sublocation.loc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('book_title','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                        $search_results2 = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->join('location','location.loc_id','=','sublocation.loc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('book_intro','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                        $merged = $search_results1->merge($search_results2);
                        $search_results = $merged->all();
    
                        $ids = array_column($search_results, 'book_id');
                        $ids = array_unique($ids);
                        $search_results = array_filter($search_results, function ($key, $value) use ($ids) {
                            return in_array($value, array_keys($ids));
                        }, ARRAY_FILTER_USE_BOTH);
            
                    }else if($filter == 2){
                        $search_results = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->join('location','location.loc_id','=','sublocation.loc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('book_title','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                    }else if($filter == 3){
                        $search_results = DB::table('book')
                        ->join('book_author','book_author.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('ba_name','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                    }else if($filter == 4){
                        $search_results = DB::table('book')
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('bs_name','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
                    }else if($filter == 5){
                        $search_results = DB::table('book')
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('book_location.book_accession','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
                    }else if($filter == 6){
                        $search_results = DB::table('book')
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('book_location.book_call_num','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
                    }
    
                    //sublocation only
                }elseif(($request->mat_id == 0) && ($request->sub_id != 0) && ($request->cat_id == 0)){
                    if($filter == 1){
                        $search_results1 = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->join('location','location.loc_id','=','sublocation.loc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.subloc_id','=',$request->sub_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('book_title','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                        $search_results2 = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->join('location','location.loc_id','=','sublocation.loc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.subloc_id','=',$request->sub_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('book_intro','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                        $merged = $search_results1->merge($search_results2);
                        $search_results = $merged->all();
    
                        $ids = array_column($search_results, 'book_id');
                        $ids = array_unique($ids);
                        $search_results = array_filter($search_results, function ($key, $value) use ($ids) {
                            return in_array($value, array_keys($ids));
                        }, ARRAY_FILTER_USE_BOTH);
            
                    }else if($filter == 2){
                        $search_results = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->join('location','location.loc_id','=','sublocation.loc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.subloc_id','=',$request->sub_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('book_title','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                    }else if($filter == 3){
                        $search_results = DB::table('book')
                        ->join('book_author','book_author.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.subloc_id','=',$request->sub_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('ba_name','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                    }else if($filter == 4){
                        $search_results = DB::table('book')
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.subloc_id','=',$request->sub_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('bs_name','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
                    }else if($filter == 5){
                        $search_results = DB::table('book')
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.subloc_id','=',$request->sub_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('book_location.book_accession','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
                    }else if($filter == 6){
                        $search_results = DB::table('book')
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.subloc_id','=',$request->sub_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('book_location.book_call_num','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
                    }
    
                //material type and sublocation
                }elseif(($request->mat_id != 0) && ($request->sub_id != 0) && ($request->cat_id == 0)){
                    if($filter == 1){
                        $search_results1 = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->join('location','location.loc_id','=','sublocation.loc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.subloc_id','=',$request->sub_id)
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('book_title','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                        $search_results2 = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->join('location','location.loc_id','=','sublocation.loc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.subloc_id','=',$request->sub_id)
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('book_intro','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                        $merged = $search_results1->merge($search_results2);
                        $search_results = $merged->all();
    
                        $ids = array_column($search_results, 'book_id');
                        $ids = array_unique($ids);
                        $search_results = array_filter($search_results, function ($key, $value) use ($ids) {
                            return in_array($value, array_keys($ids));
                        }, ARRAY_FILTER_USE_BOTH);
            
                    }else if($filter == 2){
                        $search_results = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->join('location','location.loc_id','=','sublocation.loc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.subloc_id','=',$request->sub_id)
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('book_title','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                    }else if($filter == 3){
                        $search_results = DB::table('book')
                        ->join('book_author','book_author.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.subloc_id','=',$request->sub_id)
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('ba_name','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                    }else if($filter == 4){
                        $search_results = DB::table('book')
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.subloc_id','=',$request->sub_id)
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('bs_name','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
                    }else if($filter == 5){
                        $search_results = DB::table('book')
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.subloc_id','=',$request->sub_id)
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('book_location.book_accession','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
                    }else if($filter == 6){
                        $search_results = DB::table('book')
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.subloc_id','=',$request->sub_id)
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('book_location.book_call_num','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
                    }
    
                //material type and category
                }elseif(($request->mat_id != 0) && ($request->sub_id == 0) && ($request->cat_id != 0)){
                    if($filter == 1){
                        $search_results1 = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->join('location','location.loc_id','=','sublocation.loc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('book_title','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                        $search_results2 = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->join('location','location.loc_id','=','sublocation.loc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('book_intro','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                        $merged = $search_results1->merge($search_results2);
                        $search_results = $merged->all();
    
                        $ids = array_column($search_results, 'book_id');
                        $ids = array_unique($ids);
                        $search_results = array_filter($search_results, function ($key, $value) use ($ids) {
                            return in_array($value, array_keys($ids));
                        }, ARRAY_FILTER_USE_BOTH);
                
                    }else if($filter == 2){
                        $search_results = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->join('location','location.loc_id','=','sublocation.loc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('book_title','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                    }else if($filter == 3){
                        $search_results = DB::table('book')
                        ->join('book_author','book_author.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('ba_name','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                    }else if($filter == 4){
                        $search_results = DB::table('book')
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('bs_name','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();

                    }else if($filter == 5){
                        $search_results = DB::table('book')
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('book_location.book_accession','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();

                    } else if($filter == 6){
                        $search_results = DB::table('book')
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('book_location.book_call_num','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
                    } 
    
    
                //sublocation and category
                }elseif(($request->mat_id == 0) && ($request->sub_id != 0) && ($request->cat_id != 0)){
                    if($filter == 1){
                        $search_results1 = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->join('location','location.loc_id','=','sublocation.loc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_location.subloc_id','=',$request->subloc_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('book_title','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                        $search_results2 = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->join('location','location.loc_id','=','sublocation.loc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_location.subloc_id','=',$request->subloc_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('book_intro','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                        $merged = $search_results1->merge($search_results2);
                        $search_results = $merged->all();
    
                        $ids = array_column($search_results, 'book_id');
                        $ids = array_unique($ids);
                        $search_results = array_filter($search_results, function ($key, $value) use ($ids) {
                            return in_array($value, array_keys($ids));
                        }, ARRAY_FILTER_USE_BOTH);
            
                    }else if($filter == 2){
                        $search_results = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->join('location','location.loc_id','=','sublocation.loc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_location.subloc_id','=',$request->subloc_id)
                        ->where('book_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('book_title','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                    }else if($filter == 3){
                        $search_results = DB::table('book')
                        ->join('book_author','book_author.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_location.subloc_id','=',$request->subloc_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('ba_name','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                    }else if($filter == 4){
                        $search_results = DB::table('book')
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_location.subloc_id','=',$request->subloc_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('bs_name','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();

                    }else if($filter == 5){
                        $search_results = DB::table('book')
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_location.subloc_id','=',$request->subloc_id)
                        ->where('book_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('book_location.book_accession','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();

                    } else if($filter == 6){
                        $search_results = DB::table('book')
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_location.subloc_id','=',$request->subloc_id)
                        ->where('book_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('book_location.book_call_num','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
                    } 
    
                //selects all
                }elseif(($request->mat_id != 0) && ($request->sub_id != 0) && ($request->cat_id != 0)){
                    if($filter == 1){
                        $search_results1 = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->join('location','location.loc_id','=','sublocation.loc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_location.subloc_id','=',$request->subloc_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('book_title','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                        $search_results2 = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->join('location','location.loc_id','=','sublocation.loc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_location.subloc_id','=',$request->subloc_id)
                        ->where('book_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('book_intro','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                        $merged = $search_results1->merge($search_results2);
                        $search_results = $merged->all();
    
                        $ids = array_column($search_results, 'book_id');
                        $ids = array_unique($ids);
                        $search_results = array_filter($search_results, function ($key, $value) use ($ids) {
                            return in_array($value, array_keys($ids));
                        }, ARRAY_FILTER_USE_BOTH);
            
                    }else if($filter == 2){
                        $search_results = DB::table('book')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->join('location','location.loc_id','=','sublocation.loc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_location.subloc_id','=',$request->subloc_id)
                        ->where('book_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('book_title','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                    }else if($filter == 3){
                        $search_results = DB::table('book')
                        ->join('book_author','book_author.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_location.subloc_id','=',$request->subloc_id)
                        ->where('book_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('ba_name','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
    
                    }else if($filter == 4){
                        $search_results = DB::table('book')
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_location.subloc_id','=',$request->subloc_id)
                        ->where('book_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('bs_name','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();

                    } else if($filter == 5){
                        $search_results = DB::table('book')
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_location.subloc_id','=',$request->subloc_id)
                        ->where('book_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('book_location.book_accession','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();

                    } else if($filter == 6){
                        $search_results = DB::table('book')
                        ->join('book_subject','book_subject.book_id','=','book.book_id')
                        ->join('book_location','book_location.book_id','=','book.book_id')
                        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
                        ->where('book_location.school_id','=',session('school_id'))
                        ->where('book_location.cat_id','=',$request->cat_id)
                        ->where('book_location.mat_id','=',$request->mat_id)
                        ->where('book_location.subloc_id','=',$request->subloc_id)
                        ->where('book_status','=',1)
                        ->where('subloc_status','=',1)
                        ->where('bl_status','=',1)
                        ->where('book_location.book_call_num','LIKE','%'.$info.'%')
                        ->groupBy('book_location.book_id')
                        ->get();
                    } 
                }
            return view('index', compact('search_results'));
        }
        }


    }

    //online resources
    public function online_resources(){
        session()->put('active_page', 4);

        return view('index');
    }
}
