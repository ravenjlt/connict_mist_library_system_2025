<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LibraryMaterialExport;
use App\Exports\TemplateExport;
use App\Exports\BatchUploadStudentTemplate;
use App\Exports\LogsExport;


class ExportController extends Controller
{
    
    public function export_template(){ //batch upload resources
        session()->put('active_sidebar', 5);
        session()->put('active_sidebar_sub', 8);
        $excel_title = 'Batch Upload Template';
        $sheet_title1 = date('M d, Y');

        return Excel::download(new TemplateExport, $excel_title.' ('.$sheet_title1.') .xlsx');
    }

    public function filter_template(){
        session()->put('active_sidebar', 5);
        session()->forget('material_type');
        session()->forget('sublocation');
        session()->forget('category');

        return view('library.bulk_upload_resources');
    }

    public function generate_template(request $request){
        session()->put('active_sidebar', 5);

        session()->put('material_type', $request->mat_id);
        session()->put('sublocation', $request->subloc_id);
        session()->put('category', $request->cat_id);

        return view('library.bulk_upload_resources');
    }

    public function export_library_material(){
        session()->put('active_sidebar', 11);
        return view('library.export_library_materials');
    }

    public function generate_excel_export_materials(request $request){
        session()->put('sort_by', $request->sort_by);
        session()->put('order_by', $request->order_by);

        session()->put('active_sidebar', 11);
        $excel_title = 'Library Materials';
        $sheet_title1 = date('M d, Y');

        return Excel::download(new LibraryMaterialExport, $excel_title.' ('.$sheet_title1.') .xlsx');
    }

    public function batch_upload_student(){
        session()->put('active_sidebar', 8);

        return view('library.bulk_upload_students');
    }

    public function export_template_students(){ //batch upload students
        session()->put('active_sidebar', 8);
        $excel_title = 'Batch Upload Student';
        $sheet_title1 = date('M d, Y');

        return Excel::download(new BatchUploadStudentTemplate, $excel_title.' ('.$sheet_title1.') .xlsx');
    }

    public function export_logs(){ //batch upload students
        session()->put('active_sidebar', 16);
        $excel_title = 'Log Report';
        $sheet_title1 = date('M d, Y');

        return Excel::download(new LogsExport, $excel_title.' ('.$sheet_title1.') .xlsx');
    }
}
