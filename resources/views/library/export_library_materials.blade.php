@extends('templates.layouts.main')
@section('content')
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $(".custom-file-input").on("change", function() {
                var fileName = $(this).val().split("\\").pop();
                $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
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
                                href="{{ url('/library', [get_school_abbr(session('school_id'))]) }}">Home</a></li>
                        <li class="breadcrumb-item active">Library Resources</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <form method="post" action="{{ url('/export/list/materials') }}" enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <div class="card">
                            <div class="card-header text-dark">
                                Export Library Materials
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="">Sort By</label> <i style="color:red;">*</i>
                                        @if (session('school_id') != 6)
                                            <select name="sort_by" id="" class="custom-select">
                                                <option value="0">Date Added</option>
                                                <option value="1">Accession No.</option>
                                                <option value="2">Book ISBN</option>
                                                <option value="3">Title</option>
                                                <option value="4">Publisher</option>
                                                <option value="5">Date of Publication</option>
                                                <option value="6">Place of Publication</option>
                                                <option value="7">Category</option>
                                                <option value="8">Material Type</option>
                                                <option value="9">Sublocation</option>
                                            </select>
                                        @else
                                            <select name="sort_by" id="" class="custom-select">
                                                <option value="0">Date Added</option>
                                                <option value="1">Accession No.</option>
                                                <option value="2">Book ISBN</option>
                                                <option value="3">Title</option>
                                                <option value="4">Publisher</option>
                                                <option value="5">Date of Publication</option>
                                                <option value="6">Place of Publication</option>
                                                <option value="7">Category</option>
                                                <option value="8">Material Type</option>
                                                <option value="9">Sublocation</option>
                                                <option value="10">Department</option>
                                            </select>
                                        @endif
                                    </div>
                                    <div class="col-md-3">
                                        <label for="">&nbsp;</label>
                                        <select name="order_by" id="" class="custom-select">
                                            <option value="0">Ascending</option>
                                            <option value="1">Descending</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 mt-4 pt-2">
                                        <button type="submit" class="btn btn-success"> <i class="fa fa-file-export"></i>
                                            Export</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        {{--  </div> --}}
    </section>
@endsection
