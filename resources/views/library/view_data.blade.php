@extends('templates.layouts.main')
@section('content')
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('.edit_book_details').click(function() {
                var data_one = $(this).attr('data_book');
                var res = data_one.split("%$#!");

                $('#bl_id').val(res[0]).change();
                $('#bl_accession').val(res[1]).change();
                $('#bl_call_num').val(res[2]).change();
                $('#bl_copy_no').val(res[3]).change();
                $('#bl_qty').val(res[4]).change();
                $('#bl_subloc_id').val(res[5]).change();
                $(edit_book_details).modal('show');
            });
        });
    </script>


    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                            href="{{ url('/admin/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Library Materials</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header bg-info">
                    <div class="row">
                        Library Materials
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example1" style="width:100%" class="table table-striped table-hover table-sm">
                            <thead>
                                <th class="text-center">ISBN / ISSN</th>
                                <th class="text-center">Copy No.</th>
                                <th>Title</th>
                                <th class="text-center">Manage</th>
                            </thead>
                            <tbody>
                                @foreach ($list_by_title as $title)
                                    <tr>
                                        <td class="text-center">{{ $title->book_isbn }}</td>
                                        <td class="text-center">{{ $title->bl_copy_no }}</td>
                                        <td>{{ $title->book_title }}</td>
                                        <td class="text-center">
                                            {{-- <a href="{{ url('resources/view/update/' . b_encode($title->book_id, session('usr_id'))) }}" class="btn btn-warning btn-sm text-light mr-3 mb-2"><span class="fa fa-edit fa-fw"></span></a> --}}
                                            <button
                                                class="btn @if (
                                                    ($title->book_accession == null && $title->book_call_num == null) ||
                                                        ($title->book_accession == null && $title->book_call_num != null) ||
                                                        ($title->book_accession != null && $title->book_call_num == null)) btn-danger @else btn-warning @endif  btn-sm text-light mr-3 mb-2 edit_book_details"
                                                title="Edit Details"
                                                data_book="{{ b_encode($title->bl_id, session('usr_id')) }}%$#!{{ $title->book_accession }}%$#!{{ $title->book_call_num }}%$#!{{ $title->bl_copy_no }}%$#!{{ $title->bl_quantity }}%$#!{{ $title->subloc_id }}"><span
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
