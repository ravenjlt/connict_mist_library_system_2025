<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ResourcesController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\LogsController;
use App\Http\Controllers\QRController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

    //Main Controller
    // Route::get("/library/{school_abbr}",[MainController::class,'home']);
    Route::get("/",[MainController::class,'home']);
    Route::get("/explore-catalog",[MainController::class,'open_catalog']);
    Route::get("/about-library",[MainController::class,'about_library']);
    Route::get("/online_resources",[MainController::class,'online_resources']);
    Route::get("/contact-library",[MainController::class,'contact_library']);
    Route::post("/search-library",[MainController::class,'search_library']);

    //Login Controller
    Route::get("/login-form/{school_abbr}",[LoginController::class,'login']);
    Route::get("/logs/{school_abbr}",[LoginController::class,'login_logs']);
    Route::post("/login/logs",[LoginController::class,'validate_login_logs']);
    Route::post("/login",[LoginController::class,'validateLogin']);
    Route::get("/logout",[LoginController::class,'logout']);

    Route::post("/login-student",[LoginController::class,'validate_login_student']);

Route::middleware(['Personnel'])->group(function () {
    //library check-in check-out
    Route::group(['prefix' => 'library'], function(){
        // get school rooms
        Route::post('/get_outside_rooms', 'api\QRController@get_outside_rooms');
        // get rooms IN
        Route::post('/get_room_history', 'api\ @get_room_history');
         
    });

    Route::get("/view-logs",[LogsController::class,'view_logs']);
    Route::get("/dashboard",[LogsController::class,'dashboard']);

});


Route::middleware(['Admin'])->group(function () {

    Route::post("/registration/search/enrolled-student/",[UserController::class,'library_registration']);

    //Admin Controller
    Route::get("/admin/dashboard",[AdminController::class,'admin_dashboard']);
    Route::get("/report/charts/",[AdminController::class,'charts']);
    Route::get("/sadmin/list-school",[AdminController::class,'view_school']);
    Route::get("/sadmin/add-new-school",[AdminController::class,'add_new_school']);
    Route::get("/sadmin/edit-existing-school/{school_id}",[AdminController::class,'edit_existing_school']);
    Route::post("/sadmin/save-new-school",[AdminController::class,'save_new_school']);
    Route::post("/sadmin/save-changes-school",[AdminController::class,'save_changes_school']);
    Route::get("/school/update-status/{status}/{id}",[AdminController::class,'update_school_status']);
    Route::get("/sadmin/list-school-users",[AdminController::class,'view_user']);
    Route::get("/sadmin/add-new-user",[AdminController::class,'add_new_user']);
    Route::post("/sadmin/save-new-user",[AdminController::class,'save_new_user']);
    Route::get("/sadmin/edit-existing-user/{usr_id}",[AdminController::class,'edit_existing_user']);
    Route::post("/sadmin/save-changes-users",[AdminController::class,'save_changes_users']);
    Route::get("/users/update-status/{status}/{id}",[AdminController::class,'update_user_status']);
    Route::get("/sadmin/reset-user-login-credentials/{id}",[AdminController::class,'reset_user_login_credentials']);

    Route::post("/admin/top-borrower-chart",[AdminController::class,'top_borrowers']);

    

    //User Controller
    Route::get("/manage-profile",[UserController::class,'manage_profile']);
    Route::post("/update-profile",[UserController::class,'update_basic_info']);
    Route::post("/update-username",[UserController::class,'update_username']);
    Route::post("/update-password",[UserController::class,'update_password']);
    Route::post("/update-profile-picture",[UserController::class,'update_profile_picture']);
    Route::get("/manage/students",[UserController::class,'student']);
    Route::get("/student/update-status/{status}/{id}",[UserController::class,'update_student_status']);
    Route::post("/add/student",[UserController::class,'add_new_student']);
    Route::post("/student/save-changes",[UserController::class,'update_student_data']);
    Route::get("/list/administrators",[UserController::class,'list_admin']);
    Route::get("/admin/update-status/{status}/{id}",[UserController::class,'update_admin_status']);
    Route::post("/admin/add",[UserController::class,'add_new_admin']);
    Route::post("/admin/edit/save-changes",[UserController::class,'edit_admin_data']);
    Route::get("/admin/reset/access/{id}",[UserController::class,'reset_username']);
    Route::get("/register-student-borrower",[UserController::class,'student_library_reg']);
    Route::get("/register-student-borrower/save/{student_number}/{lastname}",[UserController::class,'save_new_student']);
    Route::get("/update-details-from-sims/{id_number}",[UserController::class,'update_info_from_sims']);
    

    //Resources Controller
    Route::group(['prefix' => '/resources'], function(){
        Route::get("/manage",[ResourcesController::class,'get_books']);
        Route::get("/sublocation",[ResourcesController::class,'sublocation']);
        Route::post("/filter",[ResourcesController::class,'filter_resources']);
        Route::post("/sublocation/add",[ResourcesController::class,'add_new_sublocation']);
        Route::post("/sublocation/update",[ResourcesController::class,'update_sublocation_data']);
        Route::get("/sublocation/update_status/{status}/{id}",[ResourcesController::class,'update_sublocation_status']);
        Route::get("/add/new",[ResourcesController::class,'add_new_resources']);
        Route::post("/save/new",[ResourcesController::class,'save_new_resource']);
        Route::get("/view/update/{book_id}",[ResourcesController::class,'view_resources']);
        Route::post("/view/save-changes",[ResourcesController::class,'save_edited_resources']);
        Route::get("/material_type",[ResourcesController::class,'material_type']);
        Route::post("/material_type/add",[ResourcesController::class,'add_new_material_type']);
        Route::post("/material_type/update",[ResourcesController::class,'update_material_type_data']);
        Route::get("/material_type/update_status/{status}/{id}",[ResourcesController::class,'update_material_type_status']);
        Route::get("/penalties",[ResourcesController::class,'penalties']);
        Route::post("/add/penalty",[ResourcesController::class,'add_new_penalty']);
        Route::post("/penalty/save-changes",[ResourcesController::class,'update_penalty_data']);
        Route::get("/penalty/status/{status}/{id}",[ResourcesController::class,'update_penalty_status']);
        Route::get("/book/status/{status}/{id}",[ResourcesController::class,'update_book_status']);
        Route::get("/department",[ResourcesController::class,'department']);
        Route::get("/department/update_status/{status}/{id}",[ResourcesController::class,'update_department_status']);
        Route::post("/department/add",[ResourcesController::class,'add_new_department']);
        Route::post("/department/update",[ResourcesController::class,'update_department_data']);

        Route::get("/admin-online-resources",[ResourcesController::class,'view_online_resources']);
        Route::get("/admin-online-resources/update_status/{status}/{id}",[ResourcesController::class,'update_online_resources_status']);
        Route::post("/admin-online-resources/add",[ResourcesController::class,'add_new_online_resources']);
        Route::post("/admin-online-resources/update",[ResourcesController::class,'update_online_resources_data']);

        Route::get("/category",[ResourcesController::class,'category']);
        Route::post("/category/add",[ResourcesController::class,'add_new_category']);
        Route::post("/category/update",[ResourcesController::class,'update_category_data']);
        Route::get("/category/update_status/{status}/{id}",[ResourcesController::class,'update_category_status']);
        Route::get("/view/copies/{book_id}",[ResourcesController::class,'view_copies']);
        Route::get("/close/view-copies",[ResourcesController::class,'close']);
        Route::get("/copies/update-status/{status}/{id}",[ResourcesController::class,'update_copy_status']);
        Route::post("/material-copies/update",[ResourcesController::class,'update_material_copy_data']);
        Route::post("/material_new_copy/add",[ResourcesController::class,'add_new_copy']);
        Route::get("/copies/delete/{bl_id}",[ResourcesController::class,'delete_copy']);
        Route::get("/library/delete/{book_id}",[ResourcesController::class,'delete_material']);
        Route::get("/view/list-by-title",[ResourcesController::class,'view_all_title']);
    });

    //Export Controller
    Route::get("/template",[ExportController::class,'export_template']);
    Route::get("/bulk/upload-resources",[ExportController::class,'filter_template']);
    Route::post("/generate/excel",[ExportController::class,'generate_template']);
    Route::get("/export/library-materials",[ExportController::class,'export_library_material']);
    Route::post("/export/list/materials",[ExportController::class,'generate_excel_export_materials']);

    Route::get("/bulk/upload-students",[ExportController::class,'batch_upload_student']);
    Route::get("/template/batch-upload-students",[ExportController::class,'export_template_students']);
    Route::get("/log-report",[ExportController::class,'export_logs']);


    //Import Controller
    Route::post("/import/resources",[ImportController::class,'import_resources']);
    Route::post("/import/students",[ImportController::class,'import_students']);

    //Transaction Controller
    Route::group(['prefix' => '/transaction'], function(){
        Route::post("/borrow/scannedQr",[TransactionController::class,'scannedQr']);
        Route::post("/borrow/scannedQr_checkin",[TransactionController::class,'scannedQr_checkin']);
        Route::get("/resources/borrow",[TransactionController::class,'transaction']);
        Route::get("/resources/notify",[TransactionController::class,'transaction_notify']);
        Route::post("/borrow/search/information",[TransactionController::class,'search_student']);
        Route::get("/select-student/{stud_id}",[TransactionController::class,'selected_student']);
        Route::post("/add/borrower",[TransactionController::class,'add_new_student']);
        Route::post("/borrow/search/book",[TransactionController::class,'search_book']);
        Route::get("/borrow/add/list/{book_id}",[TransactionController::class,'add_to_list']);
        Route::get("/borrow/remove/{book_id}",[TransactionController::class,'remove_from_list']);
        Route::post("/borrow/save/success",[TransactionController::class,'save_borrowed_books']);
        Route::get("/reset",[TransactionController::class,'reset']);
        Route::get("/list/borrowed",[TransactionController::class,'list_transaction_borrow']);
        Route::get("/details/{bor_id}",[TransactionController::class,'transaction_details']);
        Route::post("/search/borrowed",[TransactionController::class,'search_borrowed_books']);
        Route::get("/clear/search",[TransactionController::class,'clear_search']);
        Route::get("/close",[TransactionController::class,'close']);
        Route::post("/borrow/update-return-date",[TransactionController::class,'update_return_date']);
        Route::post("/borrow/update-renewal",[TransactionController::class,'update_renew']);
        Route::get("/update-penalty-status/{bor_id}",[TransactionController::class,'update_penalty_payment']);
        Route::get("/records/remove_filter",[TransactionController::class,'remove_filter']);
        
        
        
        // Route::get("/close/view-book-circulation",[TransactionController::class,'close_view_modal']);
        
        Route::post("/return/search",[TransactionController::class,'search_delayed']);
        Route::get("/send/bulk-notifications",[TransactionController::class,'send_bulk_notification']);  
        Route::get("/notify/borrower/{bor_id}",[TransactionController::class,'send_individial_notification']);  

        Route::post("/return",[TransactionController::class,'return_borrowed']);  
        Route::get("/history",[TransactionController::class,'circulation_history']);  
        Route::post("/history/filter",[TransactionController::class,'search_history']);  
        Route::get("/view-all-history",[TransactionController::class,'view_all_history']);  
        Route::get("circulation-history/view/{book_id}",[TransactionController::class,'view_history_per_book']); 
        
    
    });

    //Report Controller
    Route::get("/report",[ReportController::class,'report']);  
    Route::get("/report/generate-list",[ReportController::class,'export_stud_penalties']);  

    Route::get("/admin-view-logs",[LogsController::class,'admin_view_logs']);
    Route::post("/visitor-logs/filtered",[LogsController::class,'filter_logs']);
    Route::get("/generate/library-logs",[LogsController::class,'generate_logs_for_printing']);
    Route::get("/generate/library-receipt/{bor_id}",[TransactionController::class,'generate_receipt_for_printing']);
    Route::get("/generate/library-overdue-list/",[TransactionController::class,'overdue_list_for_printing']);

    Route::get("/generate/student-qr/{stud_access_code}",[QRController::class,'generate_student_qr']);
    Route::get("/generate/qr/all-registered",[QRController::class,'generate_all_student_qr']);


    Route::get("/generate/qr-code/{bl_id}",[QRController::class,'generate_qr_access_code']);
    Route::post("/generate/book-qr",[QRController::class,'generate_book_qr']);
    Route::get("/generate/qr/all-copies/{book_id}",[QRController::class,'generate_all_copy']);
   
    

});

    // Special Laravel Commands	
    Route::group(['prefix' => 'laravel'], function()
    {
        Route::get('/config:cache', function() {
            Artisan::call('config:cache');
            return "Config is cached";
        });

        Route::get('/cache:clear', function() {
            Artisan::call('cache:clear');
            return "Cache is cleared";
        });
        
        Route::get('/view:clear', function() {
            Artisan::call('view:clear');
            return "View is cleared";
        });
        
        Route::get('/route:clear', function() {
            Artisan::call('route:clear');
            return "Route is cleared";
        });
        
        Route::get('/config:clear', function() {
            Artisan::call('config:clear');
            return "Config is cleared";
        });

    });
 










