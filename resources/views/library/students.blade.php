@extends('templates.layouts.main')
@section('content')
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('.add_new_student').click(function() {
                $(add_new_student).modal('show');
            });

            $('.edit_student').click(function() {
                var data_one = $(this).attr('data_student');
                var res = data_one.split("%$#!");

                $('#studid').val(res[0]).change();
                $('#studfname').val(res[1]).change();
                $('#studlname').val(res[2]).change();
                $('#studmobile').val(res[3]).change();
                $('#student_email').val(res[4]).change();
                $('#studnum').val(res[5]).change();
                $('#borrower_type').val(res[6]).change();
                $('#borrower_sex').val(res[7]).change();
                $('#borrower_curr').val(res[8]).change();
                $('#borrower_program').val(res[9]).change();
                $('#borrower_level').val(res[10]).change();
                $('#borrower_address').val(res[11]).change();
                $(edit_student).modal('show');
            });

            $('.view_student').click(function() {
                var data_one = $(this).attr('view_data_student');
                var res = data_one.split("%$#!");

                $('#student_id').val(res[0]).change();
                $('#fullname').val(res[1] + ' ' + res[2] + ' ' + res[3] + ' ' + res[4]).change();
                $('#contact_no').val(res[5]).change();
                $('#email_add').val(res[6]).change();
                $('#course').val(res[7]).change();
                $('#sex').val(res[8]).change();
                $('#address').val(res[9]).change();
                $('#civil_status').val(res[10]).change();
                $('#curr').val(res[11]).change();
                $('#yrlevel').val(res[12]).change();
                $(view_student).modal('show');
            });
        });
    </script>
    
    <style>
    .overlay {
        position: fixed;
        top: 120;
        right: -100%;
        width: 85%;
        height: 80%;
        background: #fff;
        display: flex;
        transition: right 0.10s ease-in-out;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
        z-index: 1999;
    }

    .overlay-content {
        background: white;
        padding: 40px;
        width: 800%;
        align-items: center;
        border-radius: 10px;
    }

    .overlay.active {
        right: 0;
    }

    .closeOverlay {
        width: 30px;
        height: 30px;
        background: #cb0c9f;
        color: #fff;
        border: none;
        margin-top: -30px;
        margin-left: -30px;
        border-radius: 50%;
        font-size: 15px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        padding-bottom: 3px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    .dataTable-info{
        display: none;
    }

    .paginate_button{
        display: none;
    }

    p.small.text-muted {
        font-size: 13px;
        padding-left: 20px !important;
    }

    .pagination{
        // font-size: 10px;
        margin-top: -25px !important;
        justify-content: end;
        
    }
</style>

    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    Manage Borrowers
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                            href="{{ url('/admin/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Registered Students</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-5 mt-1">
                            List of Registered Users
                        </div>
                        <div class="col-md-7">
                            @if (check_connection(session('school_id')) > 0)
                                <a href="{{ url('register-student-borrower') }}"
                                    class="btn btn-secondary btn-sm text-light float-right"><span
                                        class="fas fa-plus"></span> Register</a>
                            @else
                                <a class="btn btn-secondary btn-sm text-light float-right add_new_student"><span
                                        class="fas fa-plus"></span> Add New User</a>
                            @endif
                        </div>
                    </div>
                </div>
                @if (check_connection(session('school_id')) > 0)
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example1" style="width:100%"
                                class="table table-striped table-hover table-sm dt-responsive nowrap">
                                <thead>
                                    <th class="text-center">ID Number</th>
                                    <th class="text-center">Name</th>
                                    <th class="text-center">Contact Details</th>
                                    <th class="text-center">Type</th>
                                    {{-- <th class="text-center">Program/Yr. Level</th> --}}
                                    <th class="text-center">Manage</th>
                                    @if (session('school_id') == 9 || session('school_id') == 10)
                                        <th class="text-center">QR</th>
                                    @endif
                                </thead>
                                <tbody>
                                    @foreach ($students as $stud)
                                        <tr>
                                            <td class="text-center">{{ $stud->stud_number }}</td>
                                            <td class="text-center">{{ $stud->stud_firstname }} {{ $stud->stud_lastname }}
                                            </td>
                                            <td class="text-center">0{{ $stud->stud_mobile_num }} <br>
                                                {{ $stud->stud_email }}<br></td>
                                            <td class="text-center">{{ $stud->borrower_type }}</td>
                                            <td class="text-center">
                                                {{-- @if (check_connection(session('school_id')) == 1)
                                            <button class="btn btn-primary btn-sm text-light view_student mr-3 mb-2"
                                            view_data_student="{{ $stud->stud_number }}%$#!{{ $stud->stud_firstname }}%$#!{{ $student_details['specific_student'][$stud->stud_number]['middlename'] }}%$#!{{ $stud->stud_lastname }}%$#!{{ $student_details['specific_student'][$stud->stud_number]['suffix'] }}%$#!{{ $stud->stud_mobile_num }}%$#!{{ $stud->stud_email }}%$#!{{ $student_details['specific_student'][$stud->stud_number]['course_description'] }}%$#!{{ $student_details['specific_student'][$stud->stud_number]['sex'] }}%$#!{{ $student_details['specific_student'][$stud->stud_number]['address'] }}%$#!{{$student_details['specific_student'][$stud->stud_number]['civil_stat'] }}%$#!{{ $student_details['specific_student'][$stud->stud_number]['curr'] }}%$#!{{ $student_details['specific_student'][$stud->stud_number]['title'] }}"
                                            ><span class="fa fa-eye"></span></button>
                                          @endif --}}

                                                @if (check_connection(session('school_id')) == 1)
                                                    <a class="btn btn-info btn-sm mr-3 mb-2"
                                                        @if ($stud->student_access_code != null) href="{{ url('/update-details-from-sims/' . b_encode($stud->stud_number, session('usr_id'))) }}" @else title="Not Registered to SIMS" @endif><span
                                                            class="fa fa-retweet"></span></a>
                                                @endif

                                                @if (check_connection(session('school_id')) == 2)
                                                    <a class="btn btn-info btn-sm mr-3 mb-2"
                                                        @if ($stud->student_access_code != null) href="{{ url('/update-details-from-sims/' . b_encode($stud->stud_number, session('usr_id'))) }}" @else title="Not Registered to LMS" @endif><span
                                                            class="fa fa-retweet"></span></a>
                                                @endif

                                                <button class="btn btn-warning btn-sm text-light mr-3 mb-2 edit_student"
                                                    data_student="{{ b_encode($stud->stud_id, session('usr_id')) }}%$#!{{ $stud->stud_firstname }}%$#!{{ $stud->stud_lastname }}%$#!{{ $stud->stud_mobile_num }}%$#!{{ $stud->stud_email }}%$#!{{ $stud->stud_number }}%$#!{{ $stud->borrower_type }}%$#!{{ $stud->borrower_sex }}%$#!{{ $stud->borrower_curr }}%$#!{{ $stud->borrower_program }}%$#!{{ $stud->borrower_level }}%$#!{{ $stud->borrower_address }}"><span
                                                        class="fa fa-edit fa-fw"></span></button>
                                                <a href="{{ url('/student/update-status/' . b_encode($stud->stud_status, session('usr_id')) . '/' . b_encode($stud->stud_id, session('usr_id'))) }}"
                                                    @if ($stud->stud_status == 1) class="btn btn-success btn-sm mr-3 mb-2"><span class="fa fa-toggle-on fa-fw"></span> </a>
                                                @else
                                                    class="btn btn-danger btn-sm mr-3 mb-2"><span class="fa fa-toggle-off fa-fw"></span> </a> @endif
                                                    </td>
                                                    @if (session('school_id') == 9 || session('school_id') == 10)
                                            <td class="text-center">
                                                @if ($stud->student_access_code != null)
                                                    <a class="btn btn-dark btn-sm mr-3 mb-2"
                                                        href="{{ url('/generate/student-qr/' . b_encode($stud->student_access_code, session('usr_id'))) }}"
                                                        target="_BLANK"><span class="fa fa-print"></span></a>
                                                @endif
                                            </td>
                                    @endif
                                    </tr>
                @endforeach
                </tbody>
                </table>
                {{ $students->links('pagination::bootstrap-4') }}
            </div>
        </div>
        @if (session('school_id') == 9)
            <div class="card-footer">
                <div class="row">
                    <div class="col-md-12">
                        <a class="btn btn-success mr-3 mb-2 float-right" href="{{ url('/generate/qr/all-registered') }}"
                            target="_BLANK"><span class="fa fa-print"></span> Generate All QR</a>
                    </div>
                </div>
            </div>
        @endif
    @else
        <div class="card-body">
            <div class="table-responsive">
                <table id="example1" style="width:100%"
                    class="table table-striped table-hover table-sm dt-responsive nowrap">
                    <thead>
                        <th class="text-center">ID Number</th>
                        <th class="text-center">Name</th>
                        <th class="text-center">Contact Details</th>
                        <th class="text-center">User Type</th>
                        <th class="text-center">Manage</th>
                    </thead>
                    <tbody>
                        @foreach ($students as $stud)
                            <tr>
                                <td class="text-center">{{ $stud->stud_number }}</td>
                                <td class="text-center">{{ $stud->stud_firstname }} {{ $stud->stud_lastname }}</td>
                                <td class="text-center">0{{ $stud->stud_mobile_num }} <br> {{ $stud->stud_email }}<br>
                                </td>
                                <td class="text-center">
                                    @if($stud->borrower_type == '')
                                        Student
                                    @else
                                        {{ ucfirst($stud->borrower_type) }}
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ url('/student/update-status/' . b_encode($stud->stud_status, session('usr_id')) . '/' . b_encode($stud->stud_id, session('usr_id'))) }}"
                                        @if ($stud->stud_status == 1) class="btn btn-success btn-sm mr-3 mb-2"><span class="fa fa-toggle-on fa-fw"></span> </a>
                                                @else
                                                    class="btn btn-danger btn-sm mr-3 mb-2"><span class="fa fa-toggle-off fa-fw"></span> </a> @endif
                                        <button class="btn btn-warning btn-sm text-light mr-3 mb-2 edit_student"
                                        data_student="{{ b_encode($stud->stud_id, session('usr_id')) }}%$#!{{ $stud->stud_firstname }}%$#!{{ $stud->stud_lastname }}%$#!{{ $stud->stud_mobile_num }}%$#!{{ $stud->stud_email }}%$#!{{ $stud->stud_number }}%$#!{{ $stud->borrower_type }}%$#!{{ $stud->borrower_sex }}%$#!{{ $stud->borrower_curr }}%$#!{{ $stud->borrower_program }}%$#!{{ $stud->borrower_level }}%$#!{{ $stud->borrower_address }}"><span
                                            class="fa fa-edit fa-fw"></span></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $students->links('pagination::bootstrap-4') }}
            </div>
        </div>
        @endif
        </div>
        </div>
    </section>

    @include('library.modals')
@endsection
