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
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QRController extends Controller
{
    public function generate_student_qr($stud_access_code){
        $student = DB::table('student')
        ->where('school_id','=',session('school_id'))
        ->where('student_access_code','=',b_decode($stud_access_code))
        ->first();

        // header('Content-Type','application/json');
        $qrdata = QrCode::size(230)->generate($student->student_access_code);

        return view('print.print_student_qr',compact('student','qrdata'));  
    }

    public function generate_all_student_qr(){

        $student = DB::table('student')
        ->where('school_id','=',session('school_id'))
        ->where('student_access_code','!=', null)
        ->select('stud_lastname','stud_firstname','student_access_code')
        ->get();

        return view('print.print_all_student_qr',compact('student'));  
    }

    public function generate_qr_access_code($bl_id){
    try{
        $bl = b_decode($bl_id);
        $qr = generate_book_qr();

        DB::table('book_location')
        ->where('bl_id','=',$bl)
        ->where('school_id','=',session('school_id'))
        ->update([
            'bl_access_code' => $qr,
            'bl_datemodified' => DB::raw('CURRENT_TIMESTAMP'),
            'bl_modifiedby' => session('usr_id')
        ]); 

        Toastr::success('Data updated successfully','Success');
        return redirect()->back();
    }catch(Exception $e){
        return redirect()->back();
    }
    }

    public function generate_book_qr(request $request){

        if(!isset($request->generate_all_qr) && !isset($request->generate_qr)){
            Toastr::error('No Selected Data','Error');
            return back();
        }

            $keyword = session('filter_text');
            $filter_material_type = session('filter_material_type');
            $filter_category = session('filter_category');
            $filter_sublocation = session('filter_sublocatoin');
    
            $resources = [];
            $copies = [];
    
    
            if($filter_sublocation == 0 && $filter_material_type == 0 && $filter_category == 0){
                $filtered_resources1 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_isbn','LIKE','%'.$keyword.'%')
                // //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources2 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_title','LIKE','%'.$keyword.'%')
                // //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources3 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_accession','LIKE','%'.$keyword.'%')
                // //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources4 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_call_num','LIKE','%'.$keyword.'%')
                // //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $merged  = array_merge($filtered_resources1, $filtered_resources2, $filtered_resources3, $filtered_resources4);
                $filtered_resources = array_unique($merged);

    
            }else if($filter_sublocation != 0 && $filter_material_type == 0 && $filter_category == 0){
                $filtered_resources1 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_location.subloc_id','=', $filter_sublocation)
                ->where('book_title','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources2 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_location.subloc_id','=', $filter_sublocation)
                ->where('book_isbn','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources3 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_accession','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources4 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_call_num','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $merged  = array_merge($filtered_resources1, $filtered_resources2, $filtered_resources3, $filtered_resources4);
                $filtered_resources = array_unique($merged);
    
            }else if($filter_sublocation == 0 && $filter_material_type != 0 && $filter_category == 0){
           
                $filtered_resources1 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_location.mat_id','=', $filter_material_type)
                ->where('book_title','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources2 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_location.mat_id','=', $filter_material_type)
                ->where('book_isbn','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources3 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_accession','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources4 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_call_num','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $merged  = array_merge($filtered_resources1, $filtered_resources2, $filtered_resources3, $filtered_resources4);
                $filtered_resources = array_unique($merged);
    
            }else if($filter_sublocation == 0 && $filter_material_type == 0 && $filter_category != 0){
           
                $filtered_resources1 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_location.cat_id','=', $filter_category)
                ->where('book_title','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources2 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_location.cat_id','=', $filter_category)
                ->where('book_isbn','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources3 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_accession','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources4 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_call_num','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $merged  = array_merge($filtered_resources1, $filtered_resources2, $filtered_resources3, $filtered_resources4);
                $filtered_resources = array_unique($merged);
    
            
            }else if($filter_sublocation != 0 && $filter_material_type != 0 && $filter_category == 0){
                $filtered_resources1 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_location.subloc_id','=', $filter_sublocation)
                ->where('book_location.mat_id','=', $filter_material_type)
                ->where('book_title','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources2 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_location.subloc_id','=', $filter_sublocation)
                ->where('book_location.mat_id','=', $filter_material_type)
                ->where('book_isbn','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources3 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_accession','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources4 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_call_num','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $merged  = array_merge($filtered_resources1, $filtered_resources2, $filtered_resources3, $filtered_resources4);
                $filtered_resources = array_unique($merged);
            
            }else if($filter_sublocation != 0 && $filter_material_type == 0 && $filter_category != 0){
                $filtered_resources1 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_location.subloc_id','=', $filter_sublocation)
                ->where('book_location.cat_id','=', $filter_category)
                ->where('book_title','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources2 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_location.subloc_id','=', $filter_sublocation)
                ->where('book_location.cat_id','=', $filter_category)
                ->where('book_isbn','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources3 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_accession','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources4 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_call_num','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $merged  = array_merge($filtered_resources1, $filtered_resources2, $filtered_resources3, $filtered_resources4);
                $filtered_resources = array_unique($merged);
    
            }else if($filter_sublocation == 0 && $filter_material_type != 0 && $filter_category != 0){
                $filtered_resources1 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_location.mat_id','=', $filter_material_type)
                ->where('book_location.cat_id','=', $filter_category)
                ->where('book_title','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources2 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_location.mat_id','=', $filter_material_type)
                ->where('book_location.cat_id','=', $filter_category)
                ->where('book_isbn','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources3 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_accession','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources4 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_call_num','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $merged  = array_merge($filtered_resources1, $filtered_resources2, $filtered_resources3, $filtered_resources4);
                $filtered_resources = array_unique($merged);
    
            }else if($filter_sublocation != 0 && $filter_material_type != 0 && $filter_category != 0){
                $filtered_resources1 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_location.mat_id','=', $filter_material_type)
                ->where('book_location.cat_id','=', $filter_category)
                ->where('book_location.subloc_id','=', $filter_sublocation)
                ->where('book_title','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources2 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_location.mat_id','=', $filter_material_type)
                ->where('book_location.cat_id','=', $filter_category)
                ->where('book_location.subloc_id','=', $filter_sublocation)
                ->where('book_isbn','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources3 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_accession','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $filtered_resources4 = DB::table('book_location')
                ->join('sublocation','sublocation.subloc_id','=', 'book_location.subloc_id')
                ->join('book','book.book_id','=','book_location.book_id')
                ->join('material_type','material_type.mat_id','=','book_location.mat_id')
                ->where('book_location.school_id','=',session('school_id'))
                ->where('book_call_num','LIKE','%'.$keyword.'%')
                //->groupBy('book_location.book_id')
                ->pluck('bl_id')->toArray();
    
                $merged  = array_merge($filtered_resources1, $filtered_resources2, $filtered_resources3, $filtered_resources4);
                
               
            }

            if(isset($request->generate_all_qr) && $request->generate_all_qr == 1){
                $filtered_resources = array_unique($merged);
                // dd("dfd");
            }else if(!isset($request->generate_all_qr) && count($request->generate_qr) > 0){
                //get all bl_id 
                $bl_id = DB::table('book_location')
                ->where('book_id','=',$request->generate_qr)
                ->where('book_location.school_id','=',session('school_id'))
                ->pluck('bl_id')->toArray();

                $filtered_resources = $bl_id; //array_intersect($filtered_resources, $request->generate_qr);
            }else{
                Toastr::error('No Selected Data','Error');
                return back();
        }

                
        return view('print.print_book_qr',compact('filtered_resources'));  
    }

    public function generate_all_copy($book_id){
        $book = b_decode($book_id);

        $book = DB::table('book_location')
        ->join('book','book.book_id','=','book_location.book_id')
        ->where('school_id','=',session('school_id'))
        ->where('bl_access_code','!=', '')
        ->select('book_accession','book_title','bl_access_code','bl_quantity')
        ->orderBy('book_accession','asc')
        ->get();

        return view('print.print_all_copy',compact('book'));  
    }
}
