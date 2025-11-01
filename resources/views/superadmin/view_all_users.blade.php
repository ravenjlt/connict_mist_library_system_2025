@extends('templates.layouts.main')
@section('content')
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('.add_new_user').click(function() {
                $(add_new_school).modal('show');
            });

            $('.edit_user').click(function() {
                var data_one = $(this).attr('data_user');
                var res = data_one.split("%$#!");

                // $('#school_id').val(res[0]).change();
                // $('#school_name').val(res[1]).change();
                // $('#school_abbr').val(res[2]).change();
                $(edit_school).modal('show');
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
                        <li class="breadcrumb-item active">Library System Users</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <section class="content">

        <!-- Main content -->
        <div class="container-fluid">
            <div class="card">
                <div class="card-header bg-info">
                    Manage Users
                    <a href="{{ url('/sadmin/add-new-user') }}"
                        class="btn btn-secondary btn-sm text-light float-right"><span class="fas fa-plus"></span> Add New
                        User</a>
                </div>
                {{-- <div class="card-body">

            </div> --}}
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example1" style="width:100%" class="table table-striped table-hover table-sm">
                            <thead>
                                <th>Name</th>
                                <th>Access</th>
                                <th>Username</th>
                                <th>Contact</th>
                                <th>School</th>
                                <th class="text-center">Options</th>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td>{{ $user->usr_first_name }} {{ $user->usr_middle_name }}
                                            {{ $user->usr_last_name }} (
                                            @if ($user->usr_gender == 'Male')
                                                <span class="fa fa-venus text-success"></span>
                                            @elseif($user->usr_gender == 'Female')
                                                <span class="fa fa-venus text-danger"></span>
                                            @endif
                                            )
                                        </td>
                                        <td>
                                            @if ($user->usr_access == 1)
                                                <small class="badge badge-primary">Administrator</small>
                                            @elseif($user->usr_access == 2)
                                                <small class="badge badge-info">Assistant</small>
                                            @elseif($user->usr_access == 3)
                                                <small class="badge badge-secondary">Personnel</small>
                                            @endif
                                        </td>
                                        <td>{{ $user->usr_username }}</td>
                                        <td>{{ $user->usr_mobile_num }}<br></span> {{ $user->usr_email }}</td>
                                        <td>{{ $user->school_abbr }}</td>
                                        <td class="text-center">
                                            <a href="{{ url('/users/update-status/' . b_encode($user->usr_status, session('usr_id')) . '/' . b_encode($user->usr_id, session('usr_id'))) }}"
                                                @if ($user->usr_status == 1) class="btn btn-success btn-sm mr-3 mb-2"><span class="fa fa-toggle-on fa-fw"></span> </a>
                                        @else
                                            class="btn btn-danger btn-sm mr-3 mb-2"><span class="fa fa-toggle-off fa-fw"></span> </a> @endif
                                                <a class="btn btn-warning btn-sm text-light mr-3 mb-2"
                                                href="{{ url('/sadmin/edit-existing-user/' . b_encode($user->usr_id, session('usr_id'))) }}"><span
                                                    class="fa fa-edit fa-fw"></span></a>
                                            <a class="btn btn-secondary btn-sm text-light mr-3 mb-2"
                                                href="{{ url('/sadmin/reset-user-login-credentials/' . b_encode($user->usr_id, session('usr_id'))) }}"><span
                                                    class="fa fa-key fa-fw"></span></a>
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
@endsection
