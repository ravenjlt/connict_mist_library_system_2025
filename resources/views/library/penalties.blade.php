@extends('templates.layouts.main')
@section('content')
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('.add_new_penalty').click(function() {
                $(add_new_penalty).modal('show');
            });

            $('.edit_penalty').click(function() {
                var data_one = $(this).attr('data_penalty');
                var res = data_one.split("%$#!");

                $('#edit_pen_id').val(res[0]).change();
                $('#edit_pen_name').val(res[1]).change();
                $('#edit_pen_amount').val(res[2]).change();
                $(edit_penalty).modal('show');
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
                        <li class="breadcrumb-item active">Manage Penalties</li>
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
                            Manage Penalties
                        </div>
                        <div class="col-md-7">
                            <a class="btn btn-info btn-sm text-light float-right add_new_penalty"><span
                                    class="fas fa-plus"></span> Add New Penalty</a>
                        </div>
                    </div>


                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example1" style="width:100%" class="table table-striped table-hover table-sm">
                            <thead>
                                <th class="text-center">Penalties</th>
                                <th class="text-center">Amount</th>
                                <th class="text-center">Manage</th>
                            </thead>
                            <tbody>
                                @foreach ($penalties as $pen)
                                    <tr>
                                        <td class="text-center">{{ $pen->pen_name }}</td>
                                        <td class="text-center">{{ $pen->pen_amount }}</td>
                                        <td class="text-center">
                                            <a href="{{ url('resources/penalty/status/' . b_encode($pen->pen_status, session('usr_id')) . '/' . b_encode($pen->pen_id, session('usr_id'))) }}"
                                                @if ($pen->pen_status == 1) class="btn btn-success btn-sm mr-3 mb-2"><span class="fa fa-toggle-on fa-fw"></span></a>
                                            @else
                                                class="btn btn-danger btn-sm mr-3 mb-2"><span class="fa fa-toggle-off fa-fw"></span></a> @endif
                                                <button class="btn btn-warning btn-sm text-light mr-3 mb-2 edit_penalty"
                                                data_penalty="{{ b_encode($pen->pen_id, session('usr_id')) }}%$#!{{ $pen->pen_name }}%$#!{{ $pen->pen_amount }}"><span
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
