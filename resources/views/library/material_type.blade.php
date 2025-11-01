@extends('templates.layouts.main')
@section('content')
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('.btn_add_new_material_type').click(function() {
                $(add_new_material_type).modal('show');
            });

            $('.edit_material_type').click(function() {
                var data_one = $(this).attr('data_material_type');
                var res = data_one.split("%$#!");

                $('#mat_id').val(res[0]).change();
                $('#mat_name').val(res[1]).change();
                $(edit_material_type).modal('show');
            });
        });
    </script>

    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                href="{{ url('/library', [get_school_abbr(session('school_id'))]) }}">Home</a></li>
                        <li class="breadcrumb-item active">Manage Material Type</li>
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
                            Manage Material Type
                        </div>
                        <div class="col-md-7">
                            <a class="btn btn-info btn-sm text-light float-right btn_add_new_material_type"><span
                                    class="fas fa-plus"></span> Add New Material Type</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example1" style="width:100%" class="table table-striped table-hover table-sm">
                            <thead>
                                <th class="text-center">Type</th>
                                <th class="text-center">Manage</th>
                            </thead>
                            <tbody>
                                @foreach ($material_type as $mat_list)
                                    <tr>
                                        <td class="text-center">{{ $mat_list->mat_name }}</td>
                                        <td class="text-center">
                                            <a href="{{ url('resources/material_type/update_status/' . b_encode($mat_list->mat_status, session('usr_id')) . '/' . b_encode($mat_list->mat_id, session('usr_id'))) }}"
                                                @if ($mat_list->mat_status == 1) class="btn btn-success btn-sm mr-3 mb-2"><span class="fa fa-toggle-on fa-fw"></span></a>
                                            @else
                                                class="btn btn-danger btn-sm mr-3 mb-2"><span class="fa fa-toggle-off fa-fw"></span></a> @endif
                                                <button
                                                class="btn btn-warning btn-sm text-light mr-3 mb-2 edit_material_type"
                                                data_material_type="{{ b_encode($mat_list->mat_id, session('usr_id')) }}%$#!{{ $mat_list->mat_name }}"><span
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
    </section>

    @include('library.modals');
@endsection
