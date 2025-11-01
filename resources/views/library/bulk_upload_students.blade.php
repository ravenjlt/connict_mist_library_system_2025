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
                <div class="col-sm-6"></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                href="{{ url('/library', [get_school_abbr(session('school_id'))]) }}">Home</a></li>
                        <li class="breadcrumb-item active">Batch Upload Students</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <form method="post" action="{{ url('/import/students') }}" enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <div class="card">
                            <div class="card-header text-dark">
                                <h5 class="text-center"><strong>BATCH UPLOAD</strong></h5>
                                <p class="text-center"><strong>Note:</strong> Do not modify the columns and upload the excel
                                    file with proper format in order to avoid error on batch uploading. Please download the
                                    template <a href="{{ url('/template/batch-upload-students') }}">here.</a></p>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="custom-file mt-3">
                                            <input type="file" class="custom-file-input form-control col" name="file"
                                                accept=".csv" value="Attach a file"
                                                aria-describedby="inputGroupFileAddon01" />
                                            <label class="custom-file-label" for="inputGroupFile01">Choose excel
                                                file</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 mt-3">
                                        <button type="submit" class="btn btn-success"><i class="fa fa-upload"></i>
                                            Upload</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
