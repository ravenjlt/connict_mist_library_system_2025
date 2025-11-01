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
                    <form method="post" action="{{ url('/generate/excel') }}">
                        {{ csrf_field() }}
                        <div class="card">
                            <div class="card-header text-dark">
                                <h5 class="text-center"><strong>BATCH UPLOAD</strong></h5>
                                <p class="text-center"><strong>Note:</strong> Do not modify the columns and upload the excel
                                    file with proper format in order to avoid error on batch uploading.</p>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="mat_id">Material Type</label>
                                            <select class="custom-select" class="mat_id" name="mat_id">
                                                @foreach (get_material_type() as $mat)
                                                    <option value="{{ $mat->id }}">{{ $mat->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="mat_id">Category</label>
                                            <select class="custom-select" class="cat_id" name="cat_id">
                                                @foreach (get_category() as $cat)
                                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="subloc_">Sublocation</label>
                                            <select class="custom-select" class="subloc_id" name="subloc_id"
                                                @if (count(get_sublocation_per_location()) == 0) disabled @endif>
                                                @if (count(get_sublocation_per_location()) == 0)
                                                    <option value="none" selected>None</option>
                                                @endif
                                                @foreach (get_sublocation_per_location() as $subloc)
                                                    <option value="{{ $subloc->id }}">{{ $subloc->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12 d-flex justify-content-left">
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-info" style="width: 240px"><span
                                                    class="fa fa-file-export"></span> Generate Template</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                @if (session('material_type') != null)
                                    <a type="button" href="{{ url('/template') }}"
                                        class="btn btn-secondary text-light float-right"><span
                                            class="fa fa-download"></span> Download Template</a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <form method="post" action="{{ url('/import/resources') }}" enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <div class="card">
                            <div class="card-header text-dark">
                                Import Resources
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="custom-file mt-3">
                                            <input type="file" class="custom-file-input form-control col" name="file"
                                                accept=".csv" value="Attach a file"
                                                aria-describedby="inputGroupFileAddon01" />
                                            <label class="custom-file-label" for="inputGroupFile01">Choose excel
                                                file</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 mt-3 mb-3">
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
