<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ImportResources;
use App\Imports\ImportStudents;
use Brian2694\Toastr\Facades\Toastr;


class ImportController extends Controller
{
    function import_resources(Request $request){

        if($request->file('file')){

            $import =  Excel::import(new ImportResources, request()->file('file'));

            Toastr::success('Data import successfully','Success');

            return redirect()->action([ResourcesController::class,'get_books']); 
        }
        else{
            return redirect()->back();
        }
    }

    function import_students(Request $request){

        if($request->file('file')){

            $import =  Excel::import(new ImportStudents, request()->file('file'));

            Toastr::success('Data import successfully','Success');

            return redirect()->action([UserController::class,'student']); 
        }
        else{

            return redirect()->back();
        }

    }
}
