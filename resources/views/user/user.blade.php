@extends('templates.layouts.main')
@section('content')
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('.add_new_admin').click(function() {
                $(add_new_admin).modal('show');
            });

            $('.edit_admin').click(function() {
                var data_one = $(this).attr('data_admin');
                var res = data_one.split("%$#!");

                $('#edit_admin_id').val(res[0]).change();
                $('#edit_admin_fname').val(res[1]).change();
                $('#edit_admin_lname').val(res[2]).change();
                $('#edit_admin_mname').val(res[3]).change();
                $('#edit_admin_extname').val(res[4]).change();
                $('#edit_admin_gender').val(res[5]).change();
                $('#edit_admin_mobile').val(res[6]).change();
                $('#edit_admin_email').val(res[7]).change();
                $('#edit_admin_access').val(res[8]).change();
                $(edit_admin).modal('show');
            });
        });
    </script>

    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                            href="{{ url('/admin/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Administrator</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <section class="content">

        <!-- Main content -->
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-5 mt-1">
                            Manage System Users
                        </div>
                        <div class="col-md-7">
                            <a class="btn btn-info btn-sm text-light float-right add_new_admin"><span
                                    class="fas fa-plus"></span> Add New User</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example1" style="width:100%" class="table table-striped table-hover table-sm">
                            <thead>
                                <th class="text-center">Name</th>
                                <th class="text-center">Access</th>
                                <th class="text-center">Username</th>
                                <th class="text-center">Contact Details</th>
                                <th class="text-center">Manage</th>
                            </thead>
                            <tbody>

                                @foreach ($user as $admin)
                                    <tr>
                                        <td class="text-center">{{ $admin->usr_first_name }} {{ $admin->usr_middle_name }}
                                            {{ $admin->usr_last_name }} {{ $admin->usr_ext_name }}</td>
                                        <td class="text-center">
                                            @if ($admin->usr_access == 1)
                                                <small class="badge badge-success"> Admin</small>
                                            @elseif($admin->usr_access == 2)
                                                <small class="badge badge-info"> Assistant</small>
                                            @elseif($admin->usr_access == 3)
                                                <small class="badge badge-secondary"> Personnel</small>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $admin->usr_username }}</td>
                                        <td class="text-center">{{ $admin->usr_mobile_num }} <br> {{ $admin->usr_email }}
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ url('/admin/update-status/' . b_encode($admin->usr_status, session('usr_id')) . '/' . b_encode($admin->usr_id, session('usr_id'))) }}"
                                                @if ($admin->usr_status == 1) class="btn btn-success btn-sm mr-2 mb-2"><span class="fa fa-toggle-on fa-fw"></span> </a>
                                    @else
                                    class="btn btn-danger btn-sm mr-2 mb-2"><span class="fa fa-toggle-off fa-fw"></span> </a> @endif
                                                <button class="btn btn-warning btn-sm text-light mr-2 mb-2 edit_admin"
                                                data_admin="{{ b_encode($admin->usr_id, session('usr_id')) }}%$#!{{ $admin->usr_first_name }}%$#!{{ $admin->usr_last_name }}%$#!{{ $admin->usr_middle_name }}%$#!{{ $admin->usr_ext_name }}%$#!{{ $admin->usr_gender }}%$#!{{ $admin->usr_mobile_num }}%$#!{{ $admin->usr_email }}%$#!{{ $admin->usr_access }}"><span
                                                    class="fa fa-edit fa-fw"></span></button>
                                                <a href="{{ url('/admin/reset/access/' . b_encode($admin->usr_id, session('usr_id'))) }}"
                                                    class="btn btn-info btn-sm text-light mr-2 mb-2"><i
                                                        class="fa fa-undo"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('library.modals')
@endsection
