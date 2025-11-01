@extends('templates.layouts.main')
@section('content')
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('.btn_add_new_online_resources').click(function() {
                $(add_new_online_resources).modal('show');
            });

            $('.edit_online_resources').click(function() {
                var data_one = $(this).attr('data_or');
                var res = data_one.split("%$#!");

                $('#edit_or_id').val(res[0]).change();
                $('#edit_or_name').val(res[1]).change();
                $('#edit_or_url').val(res[2]).change();
                $('#edit_or_username').val(res[3]).change();
                $('#edit_or_password').val(res[4]).change();
                $(edit_online_resources).modal('show');
            });
        });
    </script>

    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"></div>
                <div class="col-sm-6">
                    <input type="hidden" name="" class="school_id" id="" value="{{ session('school_id') }}">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                href="{{ url('/library', [get_school_abbr(session('school_id'))]) }}">Home</a></li>
                        <li class="breadcrumb-item active">Manage Online Resources</li>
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
                            Linked Online Resources
                        </div>
                        <div class="col-md-7">
                            <a class="btn btn-info btn-sm text-light float-right btn_add_new_online_resources"><span
                                    class="fas fa-link"></span> Link New Resources</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive pt-4">
                                <table id="example2" style="width:100%"
                                    class="table table-hover table-striped table-sm dt-responsive nowrap">
                                    <thead>
                                        <th>Site Name</th>
                                        <th>URL</th>
                                        <th>Access Credentials</th>
                                        <th class="text-center">Manage</th>
                                    </thead>
                                    <tbody>
                                        @foreach ($online_resources as $or)
                                            <tr>
                                                <td>{{ $or->or_name }}</td>
                                                <td>{{ $or->or_url }}</td>
                                                <td>
                                                    @if ($or->is_open_access == 1)
                                                        None
                                                    @else
                                                        <small class="fa fa-user"></small> {{ $or->or_username }} <br>
                                                        <small class="fa fa-key"></small> {{ $or->or_password }}
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <a href="{{ url('resources/admin-online-resources/update_status/' . b_encode($or->or_status, session('usr_id')) . '/' . b_encode($or->or_id, session('usr_id'))) }}"
                                                        @if ($or->or_status == 1) class="btn btn-success btn-sm mr-3 mb-2"><span class="fa fa-toggle-on fa-fw"></span></a>
                                                        @else
                                                            class="btn btn-danger btn-sm mr-3 mb-2"><span class="fa fa-toggle-off fa-fw"></span></a> @endif
                                                        <button
                                                        class="btn btn-warning btn-sm text-light mr-3 mb-2 edit_online_resources"
                                                        data_or="{{ b_encode($or->or_id, session('usr_id')) }}%$#!{{ $or->or_name }}%$#!{{ $or->or_url }}%$#!{{ $or->or_username }}%$#!{{ $or->or_password }}"><span
                                                            class="fa fa-edit fa-fw"></span></button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('library.modals');
@endsection
