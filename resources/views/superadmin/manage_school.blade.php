@extends('templates.layouts.main')
@section('content')
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('.add_new_school').click(function() {
                $(add_new_school).modal('show');
            });

            $('.edit_school').click(function() {
                var data_one = $(this).attr('data_school');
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
                        <li class="breadcrumb-item active">School</li>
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
                    Manage Schools
                    <a href="{{ url('/sadmin/add-new-school') }}"
                        class="btn btn-secondary btn-sm text-light float-right"><span class="fas fa-plus"></span> Add New
                        School</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example1" style="width:100%" class="table table-striped table-hover table-sm">
                            <thead>
                                <th>School Name</th>
                                <th class="text-center">Options</th>
                            </thead>
                            <tbody>

                                @foreach ($school as $schl)
                                    <tr>
                                        <td>{{ str_replace('<br>', '', $schl->school_name) }} ({{ $schl->school_abbr }})
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ url('/school/update-status/' . b_encode($schl->school_status, session('usr_id')) . '/' . b_encode($schl->school_id, session('usr_id'))) }}"
                                                @if ($schl->school_status == 1) class="btn btn-success btn-sm mr-3 mb-2"><span class="fa fa-toggle-on fa-fw"></span> </a>
                                    @else
                                        class="btn btn-danger btn-sm mr-3 mb-2"><span class="fa fa-toggle-off fa-fw"></span> </a> @endif
                                                <a class="btn btn-warning btn-sm text-light mr-3 mb-2"
                                                href="{{ url('/sadmin/edit-existing-school/' . b_encode($schl->school_id, session('usr_id'))) }}"><span
                                                    class="fa fa-edit fa-fw"></span></a>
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
