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

class ResourcesController extends Controller
{
    public function get_books(){
        session()->put('active_sidebar', 5);
        session()->forget('material_type');
        session()->forget('sublocation');
        
        $page = $_GET['page'] ?? session('current_page', 1);
        session()->put('current_page', $page);

        $resources = DB::table('book_location')
        ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
        ->join('book','book.book_id','=','book_location.book_id')
        ->join('material_type','material_type.mat_id','=','book_location.mat_id')
        ->join('category','category.cat_id','=', 'book_location.cat_id')
        ->where('book_location.school_id','=',session('school_id'))
        ->groupBy('book_location.book_id')
        // ->get();
        ->paginate(10);

        session()->forget('filtered');
        session()->forget('filter_text');

        $copies = [];

        return view('library.manage_resources',compact('resources','copies'));
    }

    public function filter_resources(request $request){
        session()->put('active_sidebar', 5);
        session()->put('filtered', 1);
        session()->put('filter_text', $request->search_title);

        $resources = [];
        $copies = [];

        $keyword = $request->search_title;

        if($request->subloc_id == 0 && $request->mat_id == 0 && $request->cat_id == 0){
            $filtered_resources1 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_isbn','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources2 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_title','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources3 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_accession','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources4 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_call_num','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $merged  = array_merge($filtered_resources1, $filtered_resources2, $filtered_resources3, $filtered_resources4);
            $filtered_resources = array_unique($merged);
        

        }else if($request->subloc_id != 0 && $request->mat_id == 0 && $request->cat_id == 0){
            $filtered_resources1 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_location.subloc_id','=', $request->subloc_id)
            ->where('book_title','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources2 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_location.subloc_id','=', $request->subloc_id)
            ->where('book_isbn','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources3 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_accession','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources4 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_call_num','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $merged  = array_merge($filtered_resources1, $filtered_resources2, $filtered_resources3, $filtered_resources4);
            $filtered_resources = array_unique($merged);

        }else if($request->subloc_id == 0 && $request->mat_id != 0 && $request->cat_id == 0){
       
            $filtered_resources1 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_location.mat_id','=', $request->mat_id)
            ->where('book_title','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources2 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_location.mat_id','=', $request->mat_id)
            ->where('book_isbn','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources3 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_accession','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources4 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_call_num','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $merged  = array_merge($filtered_resources1, $filtered_resources2, $filtered_resources3, $filtered_resources4);
            $filtered_resources = array_unique($merged);

        }else if($request->subloc_id == 0 && $request->mat_id == 0 && $request->cat_id != 0){
       
            $filtered_resources1 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_location.cat_id','=', $request->cat_id)
            ->where('book_title','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources2 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_location.cat_id','=', $request->cat_id)
            ->where('book_isbn','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources3 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_accession','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources4 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_call_num','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $merged  = array_merge($filtered_resources1, $filtered_resources2, $filtered_resources3, $filtered_resources4);
            $filtered_resources = array_unique($merged);

        
        }else if($request->subloc_id != 0 && $request->mat_id != 0 && $request->cat_id == 0){
            $filtered_resources1 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_location.subloc_id','=', $request->subloc_id)
            ->where('book_location.mat_id','=', $request->mat_id)
            ->where('book_title','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources2 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_location.subloc_id','=', $request->subloc_id)
            ->where('book_location.mat_id','=', $request->mat_id)
            ->where('book_isbn','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources3 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_accession','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources4 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_call_num','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $merged  = array_merge($filtered_resources1, $filtered_resources2, $filtered_resources3, $filtered_resources4);
            $filtered_resources = array_unique($merged);
        
        }else if($request->subloc_id != 0 && $request->mat_id == 0 && $request->cat_id != 0){
            $filtered_resources1 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_location.subloc_id','=', $request->subloc_id)
            ->where('book_location.cat_id','=', $request->cat_id)
            ->where('book_title','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources2 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_location.subloc_id','=', $request->subloc_id)
            ->where('book_location.cat_id','=', $request->cat_id)
            ->where('book_isbn','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources3 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_accession','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources4 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_call_num','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $merged  = array_merge($filtered_resources1, $filtered_resources2, $filtered_resources3, $filtered_resources4);
            $filtered_resources = array_unique($merged);

        }else if($request->subloc_id == 0 && $request->mat_id != 0 && $request->cat_id != 0){
            $filtered_resources1 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_location.mat_id','=', $request->mat_id)
            ->where('book_location.cat_id','=', $request->cat_id)
            ->where('book_title','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources2 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_location.mat_id','=', $request->mat_id)
            ->where('book_location.cat_id','=', $request->cat_id)
            ->where('book_isbn','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources3 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_accession','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources4 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_call_num','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $merged  = array_merge($filtered_resources1, $filtered_resources2, $filtered_resources3, $filtered_resources4);
            $filtered_resources = array_unique($merged);

        }else if($request->subloc_id != 0 && $request->mat_id != 0 && $request->cat_id != 0){
            $filtered_resources1 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_location.mat_id','=', $request->mat_id)
            ->where('book_location.cat_id','=', $request->cat_id)
            ->where('book_location.subloc_id','=', $request->subloc_id)
            ->where('book_title','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources2 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_location.mat_id','=', $request->mat_id)
            ->where('book_location.cat_id','=', $request->cat_id)
            ->where('book_location.subloc_id','=', $request->subloc_id)
            ->where('book_isbn','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources3 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_accession','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $filtered_resources4 = DB::table('book_location')
            ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
            ->join('book','book.book_id','=','book_location.book_id')
            ->join('material_type','material_type.mat_id','=','book_location.mat_id')
            ->where('book_location.school_id','=',session('school_id'))
            ->where('book_call_num','LIKE','%'.$keyword.'%')
            ->groupBy('book_location.book_id')
            ->pluck('bl_id')->toArray();

            $merged  = array_merge($filtered_resources1, $filtered_resources2, $filtered_resources3, $filtered_resources4);
            $filtered_resources = array_unique($merged);
           
        }
            session()->put('filter', $filtered_resources);
            return view('library.manage_resources',compact('filtered_resources','resources','copies'));
    }

    public function add_new_resources(request $request){
        $sublocation = DB::table('sublocation')
        ->where('school_id','=',session('school_id'))
        ->where('subloc_status','=',1)
        ->get();

        $departments = DB::table('department')
        ->where('school_id','=',session('school_id'))
        ->where('dep_status','=',1)
        ->get();

        return view('library.add_resources',compact('sublocation','departments'));
    }

    //--------------SUBLOCATION----------------------
    public function sublocation(){
        session()->put('active_sidebar', 6);

        $sublocation = DB::table('sublocation')
        ->where('sublocation.school_id','=', session('school_id'))
        ->where('sublocation.loc_id','=',session('loc_id'))
        ->get();
        $book = [];
        $stud_info = [];

        return view('library.sublocation', compact('sublocation','book','stud_info'));
    }

    public function add_new_sublocation(request $request){
        DB::table('sublocation')
        ->insert([
            'subloc_name' => $request->sublocation_name,
            'school_id' => session('school_id'),
            'loc_id' => session('loc_id'),
            'subloc_status' => 1,
        ]);
        Toastr::success('Data added successfully','Success');
        return redirect()->back();
    }

    public function update_sublocation_data(request $request){
        DB::table('sublocation')
        ->where('subloc_id','=', b_decode($request->subloc_id))
        ->update([
            'subloc_name' => $request->subloc_name,
        ]);
        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }

    public function update_sublocation_status($status, $id){

        if(b_decode($status) == 0){
            $updated_status = 1;
        }else{
            $updated_status = 0;
        }

        DB::table('sublocation')
        ->where('subloc_id','=', b_decode($id))
        ->update([
            'subloc_status' => $updated_status,
        ]);
        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }

    //Material Type
    public function material_type(){
        session()->put('active_sidebar', 7);
        $book = [];
        $stud_info = [];

        $material_type = DB::table('material_type')
        ->where('school_id','=', session('school_id'))
        ->get();

        return view('library.material_type',compact('material_type','book','stud_info'));
    }

    public function add_new_material_type(request $request){
        DB::table('material_type')
        ->insert([
            'mat_name' => $request->material_type_name,
            'school_id' => session('school_id'),
            'mat_status' => 1,
        ]);
        Toastr::success('Data added successfully','Success');
        return redirect()->back();
    }

    public function update_material_type_data(request $request){
        DB::table('material_type')
        ->where('mat_id','=', b_decode($request->mat_id))
        ->where('school_id','=',session('school_id'))
        ->update([
            'mat_name' => $request->mat_name,
        ]);
        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }

    public function update_material_type_status($status, $id){

        if(b_decode($status) == 0){
            $updated_status = 1;
        }else{
            $updated_status = 0;
        }

        DB::table('material_type')
        ->where('mat_id','=', b_decode($id))
        ->update([
            'mat_status' => $updated_status,
        ]);
        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }

    //add resources
    public function save_new_resource(request $request){
        
        $page = $_GET['page'] ?? session('current_page', 1);
        session()->put('current_page', $page);


        $book_id = DB::table('book')
            ->insertGetId([
                'book_title' => $request->book_title,
                'book_intro' => $request->book_intro,
                'book_publisher' => $request->book_publisher,
                'book_city_published' => $request->book_place_published,
                'book_date_published' => $request->book_date_published,
                'book_date_added' => DB::raw('CURRENT_TIMESTAMP'), 
                'book_addedby' => session('usr_id'),
                'book_status' => 1,
                'book_edition' => $request->book_edition,
                'book_volume' =>  $request->book_volume,
                'dep_id' => json_encode($request->dep_id),
                'book_carrier_type' => $request->book_carrier_type,
                'book_additional_info' => $request->book_additional_info,
                'book_date_received' => $request->book_date_received,
                'book_copyright_year' => $request->book_copyright_year,
                'book_pages' => $request->book_pages
            ]);


            for($i = 0; $i < count($request->book_author); $i++){
                DB::table('book_author')
                ->insert([
                    'book_id' => $book_id,
                    'ba_name' => $request->book_author[$i]
                ]);
            }

            for($i = 0; $i < count($request->book_editor); $i++){
                DB::table('book_editor')
                ->insert([
                    'book_id' => $book_id,
                    'be_name' => $request->book_editor[$i]
                ]);
            }

            if(count($request->book_subjects) > 0){
                for($i = 0; $i < count($request->book_subjects); $i++){
                    DB::table('book_subject')
                    ->insert([
                        'book_id' => $book_id,
                        'bs_name' => $request->book_subjects[$i]
                    ]);
                }
            }

        //    if(session('school_id') == 6){
            for($i = 0; $i < count($request->num_copies); $i++){
                DB::table('book_location')
                ->insert([
                    'school_id' => session('school_id'),
                    'subloc_id' => $request->subloc_id[$i],
                    'book_isbn' => $request->book_isbn,
                    'book_id' => $book_id,
                    'mat_id' => $request->mat_id,
                    'cat_id' => $request->cat_id,
                    'bl_quantity' => $request->num_copies[$i] ? $request->num_copies[$i] : 1,
                    'bl_available_quantity' => $request->num_copies[$i] ? $request->num_copies[$i] : 1 ,
                    'bl_status' => 1,
                    'book_accession' => $request->book_accession[$i],
                    'book_call_num' => $request->call_number[$i],
                    'bl_copy_no' => $request->copy_no[$i],
                    'bl_volume' => $request->volume[$i],
                    'book_lccn' => $request->book_lccn
                ]);
            }
            // }else{
            //     for($i = 0; $i < count($request->num_copies); $i++){
            //         DB::table('book_location')
            //         ->insert([
            //             'school_id' => session('school_id'),
            //             'subloc_id' => $request->subloc_id[$i],
            //             'book_isbn' => $request->book_isbn,
            //             'book_id' => $book_id,
            //             'mat_id' => $request->mat_id,
            //             'cat_id' => $request->cat_id,
            //             'bl_quantity' => $request->num_copies[$i],
            //             'bl_available_quantity' => $request->num_copies[$i],
            //             'bl_status' => 1,
            //             'book_accession' => $request->book_accession[$i],
            //             'book_call_num' => $request->call_number[$i],
            //         ]);
            //     }
            // }

        Toastr::success('Data added successfully','Success');
        return redirect()->action([ResourcesController::class,'get_books']); 
    }

    public function view_resources($book_id){

        $resource_info = DB::table('book_location')
        ->where('book_location.book_id','=', b_decode($book_id))
        ->where('book_location.school_id','=',session('school_id'))
        ->leftjoin('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
        ->join('book','book.book_id','=','book_location.book_id')
        ->join('material_type','material_type.mat_id','=','book_location.mat_id')
        ->join('category','category.cat_id','=','book_location.cat_id')
        ->first();

        $departments = DB::table('department')
        ->where('school_id','=',session('school_id'))
        ->where('dep_status','=',1)
        ->get();

        $book = [];
        
        return view('library.view_resources', compact('resource_info','book','departments'));
    }

    public function save_edited_resources(request $request){
        if($request->authors != null){
            for ($i=0; $i < count($request->authors); $i++) {
                DB::table('book_author')
                ->where('ba_id','=',$request->authors[$i])
                ->delete();
            }
        }

        if($request->subjects != null){
            for ($i=0; $i < count($request->subjects); $i++) {
                DB::table('book_subject')
                ->where('bs_id','=',$request->subjects[$i])
                ->delete();
            }
        }

        if($request->editor != null){
            for ($i=0; $i < count($request->editor); $i++) {
                DB::table('book_editor')
                ->where('be_id','=',$request->editor[$i])
                ->delete();
            }
        }

        $book = DB::table('book')
        ->where('book_id','=',$request->book_id)
        ->first();

        if($book->dep_id != ""){
            $dep_list = json_decode($book->dep_id);
            if($request->department != null){
                foreach($request->department as $dep){
                    if(in_array($dep, $dep_list)){
                        if (($key = array_search($dep, $dep_list)) !== false) {
                            unset($dep_list[$key]);
                        }
                    }
                }
            }
            $reset_dep_list = array_values($dep_list);
    
         $merge_dep = [];
    
        if($request->dep_id != null){
            $merge_dep = array_values(array_merge($reset_dep_list, $request->dep_id));
         }else{
            $merge_dep = $reset_dep_list;
         }
        }else{
            $merge_dep = [];
        }

   

      if($request->book_subject != null){
        for($i = 0; $i < count($request->book_subject); $i++){
            DB::table('book_subject')
            ->insert([
                'book_id' => $request->book_id,
                'bs_name' => $request->book_subject[$i]
            ]);
        }
      }

      if($request->book_author != null){
        for($i = 0; $i < count($request->book_author); $i++){
            DB::table('book_author')
            ->insert([
                'book_id' => $request->book_id,
                'ba_name' => $request->book_author[$i]
            ]);
        }
      }

      if($request->book_editor != null){
        for($i = 0; $i < count($request->book_editor); $i++){
            DB::table('book_editor')
            ->insert([
                'book_id' => $request->book_id,
                'be_name' => $request->book_editor[$i]
            ]);
        }
      }  
        
        DB::table('book')
        ->where('book.book_id','=',$request->book_id)
        ->update([
            'book_title' => $request->book_title,
            'book_intro' => $request->book_intro,
            'book_publisher' => $request->book_publisher,
            'book_city_published' => $request->book_place_published,
            'book_date_published' => $request->book_date_published,
            'book_date_modified' => DB::raw('CURRENT_TIMESTAMP'), 
            'book_modifiedby' => session('usr_id'),
            'book_edition' => $request->book_edition,
            'dep_id' => json_encode($merge_dep),
            'book_volume' => $request->book_volume,
            'book_carrier_type' => $request->book_carrier_type,
            'book_additional_info' => $request->book_additional_info,
            'book_date_received' => $request->book_date_received,
            'book_copyright_year' => $request->book_copyright_year,
            'book_pages' => $request->book_pages
        ]);

        DB::table('book_location')
        ->where('book_id','=', $request->book_id)
        ->update([
            'school_id' => session('school_id'),
            // 'subloc_id' => $request->subloc_id,
            'book_isbn' => $request->book_isbn,
            'book_lccn' => $request->book_lccn,
            'book_id' => $request->book_id,
          //  'book_accession' => $request->book_acc,
            'mat_id' => $request->mat_id,
            'cat_id' => $request->cat_id,
           // 'bl_quantity' => $request->book_qty,
          //  'bl_available_quantity' => $request->book_qty,
           // 'book_call_num' => $request->book_call_num,
        ]);
        Toastr::success('Data updated successfully','Success');
        // return redirect()->action([ResourcesController::class,'get_books']); 
        return redirect()->action([ResourcesController::class, 'get_books'],['page' => session('current_page', 1)]);
    }

    public function penalties(){
        session()->put('active_sidebar', 9);

        $penalties = DB::table('penalties')
        ->where('school_id','=',session('school_id'))
        ->get();

        $book = [];
        $stud_info = [];
        return view('library.penalties',compact('book','stud_info','penalties'));
    }

    public function add_new_penalty(request $request){
        DB::table('penalties')
        ->insert([
            'pen_name' => $request->add_pen_name,
            'pen_amount' => $request->add_pen_amount,
            'school_id' => session('school_id'),
            'pen_addedby' => session('usr_id'),
            'pen_status' => 1,
            'pen_date_added' => DB::raw('CURRENT_TIMESTAMP'),
        ]);
        Toastr::success('Data added successfully','Success');
        return redirect()->back();
    }

    public function update_penalty_data(request $request){
        DB::table('penalties')
        ->where('pen_id','=', b_decode($request->edit_pen_id))
        ->update([
            'pen_name' => $request->edit_pen_name,
            'pen_amount' => $request->edit_pen_amount,
            'pen_modifiedby' => session('usr_id'),
            'pen_date_modified' => DB::raw('CURRENT_TIMESTAMP'),
        ]);
        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }

    public function update_penalty_status($status, $id){

        if(b_decode($status) == 0){
            $updated_status = 1;
        }else{
            $updated_status = 0;
        }

        DB::table('penalties')
        ->where('pen_id','=', b_decode($id))
        ->update([
            'pen_status' => $updated_status,
        ]);
        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }

    public function update_book_status($status, $id){


        if(b_decode($status) == 0){
            $updated_status = 1;
        }else{
            $updated_status = 0;
        }

        DB::table('book')
        ->where('book_id','=', b_decode($id))
        ->update([
            'book_status' => $updated_status,
            'book_modifiedby' => session('usr_id'),
            'book_date_modified' => DB::raw('CURRENT_TIMESTAMP'),
        ]);
        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }

    public function category(){
        session()->put('active_sidebar', 12);

        $category = DB::table('category')
        ->where('school_id','=', session('school_id'))
        ->get();

        $book = [];
        $stud_info = [];

        return view('library.category',compact('category','book','stud_info'));
    }
    
    public function add_new_category(request $request){
        DB::table('category')
        ->insert([
            'cat_name' => $request->new_category,
            'school_id' => session('school_id'),
            'cat_status' => 1,
        ]);
        Toastr::success('Data added successfully','Success');
        return redirect()->back();
    }

    public function update_category_data(request $request){
        DB::table('category')
        ->where('cat_id','=', b_decode($request->edit_cat_id))
        ->where('school_id','=',session('school_id'))
        ->update([
            'cat_name' => $request->edit_cat_name,
        ]);
        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }

    public function update_category_status($status, $id){

        if(b_decode($status) == 0){
            $updated_status = 1;
        }else{
            $updated_status = 0;
        }

        DB::table('category')
        ->where('cat_id','=', b_decode($id))
        ->update([
            'cat_status' => $updated_status,
        ]);
        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }

    public function view_copies($book_id){
        $copies = DB::table('book_location')
        ->where('book_location.book_id','=',b_decode($book_id))
        ->where('bl_status','=',1)
        ->join('book','book.book_id','=','book_location.book_id')
        ->join('sublocation','sublocation.subloc_id','=','book_location.subloc_id')
        ->get();

        $resources = DB::table('book_location')
        ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
        ->join('book','book.book_id','=','book_location.book_id')
        ->join('material_type','material_type.mat_id','=','book_location.mat_id')
        ->join('category','category.cat_id','=', 'book_location.cat_id')
        ->where('book_location.school_id','=',session('school_id'))
        ->groupBy('book_location.book_id')
        ->get();

        $filtered_resources = session('filter');

        return view('library.manage_resources', compact('copies','resources','filtered_resources'));
    }

    public function close(){
        session()->put('active_sidebar', 5);
        session()->forget('filter');
        return redirect()->action([ResourcesController::class,'get_books']); 
    }

    public function update_copy_status($status, $id){

        if(b_decode($status) == 0){
            $updated_status = 1;
        }else{
            $updated_status = 0;
        }

        DB::table('book_location')
        ->where('bl_id','=', b_decode($id))
        ->update([
            'bl_status' => $updated_status,
        ]);
        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }

    public function update_material_copy_data(request $request){
        
        $bl_details = DB::table('book_location')
        ->where('bl_id','=', b_decode($request->edit_bl_id))
        ->where('school_id','=',session('school_id'))
        ->first();

        $total_added_qty = $request->edit_qty - $bl_details->bl_quantity; //total added

        DB::table('book_location')
        ->where('bl_id','=', b_decode($request->edit_bl_id))
        ->where('school_id','=',session('school_id'))
        ->update([
            'book_accession' => $request->edit_bl_accession,
            'book_call_num' => $request->edit_bl_call_num,
            'bl_copy_no' => $request->edit_copy_no,
            'bl_quantity' => ($bl_details->bl_quantity + $total_added_qty),
            'bl_available_quantity' => ($bl_details->bl_available_quantity + $total_added_qty),
            'subloc_id' => $request->bl_subloc_id,
            'bl_volume' => $request->edit_bl_volume,
            'bl_datemodified' => DB::raw('CURRENT_TIMESTAMP'),
            'bl_modifiedby' => session('usr_id'),
        ]);
        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }

    public function add_new_copy(request $request){

        $book_details = DB::table('book_location')
        ->where('book_id','=',$request->add_book_id)
        ->first();

        DB::table('book_location')
        ->insert([
            'subloc_id' => $request->add_subloc_id,
            'school_id' => session('school_id'),
            'book_id' => $book_details->book_id,
            'book_isbn' => $book_details->book_isbn,
            'mat_id' => $book_details->mat_id,
            'cat_id' => $book_details->cat_id,
            'bl_quantity' => $request->add_qty ? $request->add_qty : 1 ,
            'bl_available_quantity' => $request->add_qty,
            'book_accession' => $request->add_bl_accession,
            'book_call_num' => $request->add_bl_call_num,
            'bl_volume' => $request->add_bl_volume,
            'bl_copy_no' => $request->add_copy_no ? $request->add_copy_no : '',
            'bl_status' => 1,
        ]);
        Toastr::success('Data added successfully','Success');
        return redirect()->back();
    }

    public function delete_copy($bl_id){
        $bl_id = b_decode($bl_id);

        $get_copy = DB::table('book_location')
        ->where('bl_id','=',$bl_id)
        ->first();

        $to_delete = DB::table('book_location')
        ->where('bl_id','=',$bl_id)
        ->update([
            'book_id' => 0,
            'book_isbn' => 'Deleted-'.$get_copy->book_isbn .'-'. $get_copy->book_id,
            'bl_deletedby' => session('usr_id'),
            'bl_datedeleted' => DB::raw('CURRENT_TIMESTAMP'),
        ]);

        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }

    public function delete_material($book_id){
        $book_id = b_decode($book_id);

        $get_book = DB::table('book')
        ->where('book_id','=',$book_id)
        ->first();

        DB::table('book')
        ->where('book_id','=',$book_id)
        ->update([
            'book_title' => 'Deleted-'.$get_book->book_title,
            'book_datedeleted' => DB::raw('CURRENT_TIMESTAMP'),
            'book_deletedby' => session('usr_id'),
        ]);

        $get_copy = DB::table('book_location')
        ->where('book_id','=',$book_id)
        ->get();

        if(count($get_copy) > 0){
            foreach($get_copy as $copy){
                DB::table('book_location')
                ->where('bl_id','=',$copy->bl_id)
                ->update([
                    'book_id' => 0,
                    'book_isbn' => 'Deleted-'.$copy->book_isbn .'-'. $copy->book_id,
                    'bl_deletedby' => session('usr_id'),
                    'bl_datedeleted' => DB::raw('CURRENT_TIMESTAMP'),
                ]);
            }
        }

        Toastr::success('Data updated successfully','Success');
        return redirect()->action([ResourcesController::class,'get_books']); 
    }

    public function department(){
        session()->put('active_sidebar', 18);

        $department = DB::table('department')
        ->where('school_id','=', session('school_id'))
        ->get();

        $book = [];
        $stud_info = [];

        return view('library.department',compact('department','book','stud_info'));
    }
    
    public function add_new_department(request $request){
        DB::table('department')
        ->insert([
            'dep_name' => $request->new_department,
            'school_id' => session('school_id'),
            'dep_status' => 1,
        ]);
        Toastr::success('Data added successfully','Success');
        return redirect()->back();
    }

    public function update_department_data(request $request){
        DB::table('department')
        ->where('dep_id','=', b_decode($request->dep_id))
        ->where('school_id','=',session('school_id'))
        ->update([
            'dep_name' => $request->dep_name,
        ]);
        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }

    public function update_department_status($status, $id){

        if(b_decode($status) == 0){
            $updated_status = 1;
        }else{
            $updated_status = 0;
        }

        DB::table('department')
        ->where('dep_id','=', b_decode($id))
        ->update([
            'dep_status' => $updated_status,
        ]);
        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }

    //online resource
    public function view_online_resources(){ 
        $online_resources = DB::table('online_resources')
        ->where('school_id','=',session('school_id'))
        ->get();

        $book = [];
        $stud_info = [];

       return view('library.online_resources', compact('online_resources','book','stud_info'));
    }

    public function add_new_online_resources(request $request){
        $new_or = DB::table('online_resources')
        ->insertGetId([
            'or_name' => $request->new_or_name,
            'school_id' => session('school_id'),
            'or_url' => $request->new_or_url,
            'or_username' => $request->new_or_username,
            'or_password' => $request->new_or_password,
            'or_status' => 1,
            'or_addedby' => session('usr_id'),
            'or_dateadded' => DB::raw('CURRENT_TIMESTAMP'),
        ]);

        $check_type = DB::table('online_resources')
        ->where('or_id','=', $new_or)
        ->where('school_id','=',session('school_id'))
        ->first();

        if($check_type->or_username == null){
            DB::table('online_resources')
            ->where('or_id','=',$new_or)
            ->where('school_id','=',session('school_id'))
            ->update([
                'is_open_access' => 1,
            ]);
        }else{
            DB::table('online_resources')
            ->where('or_id','=',b_decode($request->or_id))
            ->where('school_id','=',session('school_id'))
            ->update([
                'is_open_access' => 0,
            ]);
        }

        Toastr::success('Data added successfully','Success');
        return redirect()->back();
    }

    public function update_online_resources_data(request $request){
        DB::table('online_resources')
        ->where('or_id','=', b_decode($request->edit_or_id))
        ->where('school_id','=',session('school_id'))
        ->update([
            'or_name' => $request->edit_or_name,
            'or_url' => $request->edit_or_url,
            'or_username' => $request->edit_or_username,
            'or_password' => $request->edit_or_password,
            'or_modifiedby' => session('usr_id'),
            'or_datemodified' => DB::raw('CURRENT_TIMESTAMP'),
        ]);

        $check_type = DB::table('online_resources')
        ->where('or_id','=',b_decode($request->edit_or_id))
        ->where('school_id','=',session('school_id'))
        ->first();

        if($check_type->or_username == null){
            DB::table('online_resources')
            ->where('or_id','=',b_decode($request->edit_or_id))
            ->where('school_id','=',session('school_id'))
            ->update([
                'is_open_access' => 1,
            ]);
        }else{
            DB::table('online_resources')
            ->where('or_id','=',b_decode($request->edit_or_id))
            ->where('school_id','=',session('school_id'))
            ->update([
                'is_open_access' => 0,
            ]);
        }

        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }

    public function update_online_resources_status($status, $id){

        if(b_decode($status) == 0){
            $updated_status = 1;
        }else{
            $updated_status = 0;
        }

        DB::table('online_resources')
        ->where('or_id','=', b_decode($id))
        ->update([
            'or_status' => $updated_status,
            'or_modifiedby' => session('usr_id'),
            'or_datemodified' => DB::raw('CURRENT_TIMESTAMP'),
        ]);
        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }
    
    public function view_all_title(){

        $list_by_title = DB::table('book_location')
        ->join('book','book.book_id','=','book_location.book_id')
        ->where('book_location.school_id','=',session('school_id'))
        ->where('book_location.book_id','!=',0)
        ->select('bl_id','book_isbn','bl_copy_no','book_title','book_location.book_id','book_accession','book_call_num','bl_copy_no','bl_quantity','subloc_id')
        ->get();

        $book = [];

        return view('library.view_data',compact('list_by_title','book'));
        
    }

}