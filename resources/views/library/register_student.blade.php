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

    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    Add New Borrower
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">Home</li>
                        <li class="breadcrumb-item active">Borrower</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            {{-- add from sims --}}
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-5">
                            <a href="{{ url('/manage/students') }}" class="text-dark"><i class="fa fa-arrow-left"></i> Back
                                to List</a>
                        </div>
                        {{-- @if (session('school_id') != 3 && session('school_id') != 9) --}}
                        <div class="col-md-7">
                            <a class="btn btn-secondary btn-sm text-light float-right add_new_student"><span
                                    class="fas fa-plus"></span> Add New Borrower</a>
                        </div>
                        {{-- @endif --}}
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ url('/registration/search/enrolled-student') }}" method="post">
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Search For</label>
                                    <input type="text" name="search_val" placeholder="ID Number or Surname"
                                        class="form-control" id="" required autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-secondary float-left"><i class="fa fa-search"></i>
                                    Search</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Registered Student --}}
            <div class="card">
                <div class="card-header bg-info">
                    Enrolled Students in 
                        OLSIS
                     {{--     @if (check_connection(session('school_id')) == 1)
                   @elseif(check_connection(session('school_id')) == 2)
                        LMS 
                    @endif--}}
                </div>
                <div class="card-body">
                    <div class="row search_results_student">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table id="example1" style="width:100%"
                                    class="table table-striped table-hover table-sm dt-responsive nowrap">
                                    <thead>
                                        <th class="text-center" style="width: 20%">Student Number</th>
                                        <th class="text-center">Name</th>
                                        <th class="text-center">Course/Yr. Level</th>
                                        <th class="text-center">Contact Details</th>
                                        <th class="text-center" style="width: 20%">Manage</th>
                                    </thead>
                                    <tbody>
                                        @if (check_connection(session('school_id')) == 1)
                                            @foreach ($list_from_sims['details'] as $list)
                                                <tr>
                                                    <td class="text-center">{{ $list['student_id'] }}</td>
                                                    <td class="text-center">{{ $list['firstname'] }}
                                                        {{ $list['middlename'] }} {{ $list['lastname'] }}
                                                        {{ $list['suffix'] }}</td>
                                                    <td class="text-center">{{ $list['course_title'] }} /
                                                        {{ $list['title'] }}</td>
                                                    <td class="text-center">0{{ $list['contact_no'] }} <br>
                                                        {{ $list['email'] }} </td>
                                                    <td class="text-center">
                                                        <button class="btn btn-primary btn-sm text-light view_student mt-2"
                                                            view_data_student="{{ $list['student_id'] }}%$#!{{ $list['firstname'] }}%$#!{{ $list['middlename'] }}%$#!{{ $list['lastname'] }}%$#!{{ $list['suffix'] }}%$#!{{ $list['contact_no'] }}%$#!{{ $list['email'] }}%$#!{{ $list['course_description'] }}%$#!{{ $list['sex'] }}%$#!{{ $list['address'] }}%$#!{{ $list['civil_stat'] }}%$#!{{ $list['curr'] }}%$#!{{ $list['title'] }}"><span
                                                                class="fa fa-eye"></span></button>
                                                        @if (check_existing_student($list['student_id']) == 1)
                                                            <a type="button" class="btn btn-success btn-sm text-light mt-2"
                                                                title="Already Registered"><i class="fa fa-check"></i></a>
                                                        @else
                                                            <a href="{{ url('/register-student-borrower/save/' . b_encode($list['student_id'], session('usr_id')) . '/' . b_encode($list['lastname'], session('usr_id'))) }}"
                                                                type="button" class="btn btn-danger btn-sm text-light mt-2"
                                                                title="Register to Library"><i class="fa fa-plus"></i></a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @elseif(check_connection(session('school_id')) == 2)
                                            @foreach ($list_from_sims['details'] as $list)
                                                <tr>
                                                    <td class="text-center">{{ $list['student_id'] }}</td>
                                                    <td class="text-center">{{ $list['firstname'] }}
                                                        {{ $list['middlename'] }} {{ $list['lastname'] }}</td>
                                                    <td class="text-center">
                                                        @if ($list['course_description'] != null)
                                                            {{ $list['course_description'] }} / {{ $list['title'] }}
                                                        @else
                                                            {{ $list['title'] }}
                                                        @endif
                                                    </td>
                                                    <td class="text-center">0{{ $list['contact_no'] }} </td>
                                                    <td class="text-center">
                                                        @if (check_existing_student($list['student_id']) == 1)
                                                            <a type="button" class="btn btn-success btn-sm text-light"
                                                                title="Already Registered"><i class="fa fa-check"></i></a>
                                                        @else
                                                            <a href="{{ url('/register-student-borrower/save/' . b_encode($list['student_id'], session('usr_id')) . '/' . b_encode($list['lastname'], session('usr_id'))) }}"
                                                                type="button" class="btn btn-danger btn-sm text-light"
                                                                title="Register to Library"><i class="fa fa-plus"></i></a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Registered Faculty/Staff --}}
            {{-- @if (session('school_id') == 3)
        <div class="card">
            <div class="card-header bg-info">
                Registered Faculty & Staff in @if (check_connection(session('school_id')) == 1) SIMS @elseif(check_connection(session('school_id')) == 2) LMS @endif
            </div>
            <div class="card-body">
                <div class="row search_results_student">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table id="example2" style="width:100%" class="table table-striped table-hover table-sm dt-responsive nowrap">
                                <thead>
                                    <th class="text-center" style="width: 20%">ID Number</th>
                                    <th class="text-center">Name</th>
                                    <th class="text-center">Department</th>
                                    <th class="text-center">Contact Details</th>
                                    <th class="text-center" style="width: 20%">Manage</th>
                                </thead>
                                <tbody>
                                    @if (check_connection(session('school_id')) == 1)
                                        @foreach ($faculty_list_from_sims['details'] as $list)
                                            <tr>
                                                <td class="text-center">{{ $list['faculty_id'] }}</td>
                                                <td class="text-center">{{ $list['firstname'] }} {{ $list['middlename'] }} {{ $list['lastname'] }}, {{ $list['affiliation'] }}</td>
                                                <td class="text-center">{{ $list['title'] }}</td>
                                                <td class="text-center">0{{ $list['fac_cellphone'] }} <br> {{ $list['email'] }} </td>
                                                <td class="text-center">
                                                    @if (check_existing_student($list['faculty_id'], 'faculty') == 1)
                                                        <a type="button" class="btn btn-success btn-sm text-light mt-2" title="Already Registered"><i class="fa fa-check"></i></a>
                                                    @else
                                                        <a href="{{ url('/register-student-borrower/save/'. b_encode($list['faculty_id'], session('usr_id')). '/' .b_encode($list['lastname'], session('usr_id')), 'faculty') }}" type="button" class="btn btn-danger btn-sm text-light mt-2" title="Register to Library"><i class="fa fa-plus"></i></a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif --}}
        </div>
    </section>

    @include('library.modals')
@endsection
