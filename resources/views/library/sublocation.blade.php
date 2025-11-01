@extends('templates.layouts.main')
@section('content')
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('.btn_add_new_sublocation').click(function() {
                $(add_new_sublocation).modal('show');
            });

            $('.edit_sublocation').click(function() {
                var data_one = $(this).attr('data_sublocation');
                var res = data_one.split("%$#!");

                $('#subloc_id').val(res[0]).change();
                $('#subloc_name').val(res[1]).change();
                $(edit_sublocation).modal('show');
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
                            href="{{ url('/admin/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Manage Sublocations</li>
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
                            Manage Sublocations
                        </div>
                        <div class="col-md-7">
                            <a class="btn btn-info btn-sm text-light float-right btn_add_new_sublocation"><span
                                    class="fas fa-plus"></span> Add New Sublocation</a>
                        </div>
                    </div>


                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example1" style="width:100%" class="table table-striped table-hover table-sm">
                            <thead>
                                <th class="text-center">Sublocation</th>
                                <th class="text-center">Manage</th>
                            </thead>
                            <tbody>
                                @foreach ($sublocation as $subloc_list)
                                    <tr>
                                        <td class="text-center">{{ $subloc_list->subloc_name }}</td>
                                        <td class="text-center">
                                            <a href="{{ url('resources/sublocation/update_status/' . b_encode($subloc_list->subloc_status, session('usr_id')) . '/' . b_encode($subloc_list->subloc_id, session('usr_id'))) }}"
                                                @if ($subloc_list->subloc_status == 1) class="btn btn-success btn-sm mr-3 mb-2"><span class="fa fa-toggle-on fa-fw"></span></a>
                                        @else
                                        class="btn btn-danger btn-sm mr-3 mb-2"><span class="fa fa-toggle-off fa-fw"></span></a> @endif
                                                <button class="btn btn-warning btn-sm text-light mr-3 mb-2 edit_sublocation"
                                                data_sublocation="{{ b_encode($subloc_list->subloc_id, session('usr_id')) }}%$#!{{ $subloc_list->subloc_name }}"><span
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
