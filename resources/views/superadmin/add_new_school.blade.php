@extends('templates.layouts.main')
@section('content')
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
                        <li class="breadcrumb-item active">Manage Schools</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    @if ($type == 'add')
        <section class="content">
            <div class="container-fluid">
                <form action="{{ url('/sadmin/save-new-school') }}" method="post" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="card">
                        <div class="card-header bg-info">
                            School Information
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="">School ID (LMS) <i style="color:red;">*</i></label>
                                        <input type="text" class="form-control" name="new_school_abbr" id=""
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-10">
                                    <div class="form-group">
                                        <label for="">Name <i style="color:red;">*</i></label>
                                        <input type="text" class="form-control" name="new_school_name" id=""
                                            required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">School Abbrevation <i style="color:red;">*</i></label>
                                        <input type="text" class="form-control" name="new_school_abbr" id=""
                                            required>
                                    </div>
                                </div>
                                <div class='col-md-8'>
                                    <div class="form-group">
                                        <div class="form-group">
                                            <label for="">Access Code </label>
                                            <input type="text" class="form-control" name="new_school_access_code"
                                                id="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class='col-md-6'>
                                    <div class="form-group">
                                        <label for=''>Logo <i style='color:red;'>*</i></label>
                                        <br />
                                        <div class='custom-file'>
                                            <input type='file' class='custom-file-input' name='new_school_logo'
                                                value='Attach a file' required
                                                aria-describedby='inputGroupFileAddon01' /><label class='custom-file-label'
                                                for='inputGroupFile01'>Choose file</label>
                                        </div>
                                        <small id='fileHelp' class='form-text text-muted'>If possible use square image.
                                            Allowed files: jpg or png (Must not exceed 1MB)</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a type="button" href="{{ url('/sadmin/list-school') }}" class="btn btn-secondary float-left">
                                <i class="fa fa-arrow-left"></i> Back</a>
                            <button type="submit" class="btn btn-info float-right"> <i class="fa fa-save"></i>
                                Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    @elseif($type == 'edit')
        <section class="content">
            <div class="container-fluid">
                <form action="{{ url('/sadmin/save-changes-school') }}" method="post" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="card">
                        <div class="card-header bg-warning">
                            Edit School Information
                        </div>
                        <div class="card-body">
                            <div class="row">
                                {{-- <div class="col-md-2">
                            <div class="form-group">
                                <label for="">School ID <i style="color:red;">*</i></label>
                                <input type="text" class="form-control" name="edit_school_id" value="{{ $school->school_id }}" id="" required>
                            </div>
                        </div> --}}
                                <input type="hidden" class="form-control" name="edit_school_id"
                                    value="{{ $school->school_id }}" id="" required>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="">Name <i style="color:red;">*</i></label>
                                        <input type="text" class="form-control" name="edit_school_name" id=""
                                            value="{{ $school->school_name }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">School Abbrevation <i style="color:red;">*</i></label>
                                        <input type="text" class="form-control" name="edit_school_abbr"
                                            value="{{ $school->school_abbr }}" id="" required>
                                    </div>
                                </div>
                                <div class='col-md-8'>
                                    <div class="form-group">
                                        <div class="form-group">
                                            <label for="">Access Code </label>
                                            <input type="text" class="form-control" name="edit_school_access_code"
                                                value="{{ $school->schools_access_code }}" id="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class='col-md-6'>
                                    <div class="form-group">
                                        <label for=''>Upload New Logo <i style='color:red;'>*</i></label>
                                        <br />
                                        <div class='custom-file'>
                                            <input type='file' class='custom-file-input' name='edit_school_logo'
                                                value='Attach a file' aria-describedby='inputGroupFileAddon01' /><label
                                                class='custom-file-label' for='inputGroupFile01'>Choose file</label>
                                        </div>
                                        <small id='fileHelp' class='form-text text-muted'>If possible use square image.
                                            Allowed files: jpg or png (Must not exceed 1MB)</small>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-2">
                                    <a href="{{ asset('images/logo/' . $school->school_logo) }}" data-toggle="lightbox"
                                        data-title="{{ $school->school_abbr }} Logo" data-gallery="gallery">
                                        <img src="{{ asset('images/logo/' . $school->school_logo) }}"
                                            class="img-fluid mb-2" alt="Logo" />
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a type="button" href="{{ url('/sadmin/list-school') }}"
                                class="btn btn-secondary float-left"> <i class="fa fa-arrow-left"></i> Back</a>
                            <button type="submit" class="btn btn-warning float-right"> <i class="fa fa-save"></i> Save
                                Changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    @endif
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
    <script>
        $(".custom-file-input").on("change", function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });
    </script>

    <script>
        // lightbox
        $(function() {
            $(document).on('click', '[data-toggle="lightbox"]', function(event) {
                event.preventDefault();
                $(this).ekkoLightbox({
                    alwaysShowClose: true
                });
            });

            $('.filter-container').filterizr({
                gutterPixels: 3
            });
            $('.btn[data-filter]').on('click', function() {
                $('.btn[data-filter]').removeClass('active');
                $(this).addClass('active');
            });
        });
    </script>
@endsection
