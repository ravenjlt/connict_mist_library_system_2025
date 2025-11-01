@extends('templates.layouts.main')
@section('content')
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.school_id').val($('.temp_school_id').val()).change();
            $('.user_access').val($('.temp_user_access').val()).change();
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
                        <li class="breadcrumb-item active">Manage Users</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    @if ($type == 'add')
        <section class="content">
            <div class="container-fluid">
                <form action="{{ url('/sadmin/save-new-user') }}" method="post" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="card">
                        <div class="card-header bg-info">
                            User Information
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">First Name <i style="color:red;">*</i></label>
                                        <input type="text" class="form-control" name="new_user_fname" id=""
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Middle Name </label>
                                        <input type="text" class="form-control" name="new_user_mname" id="">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Last Name <i style="color:red;">*</i></label>
                                        <input type="text" class="form-control" name="new_user_lname" id=""
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Ext. Name </label>
                                        <input type="text" class="form-control" name="new_user_extname"
                                            placeholder="e.g II, Jr." id="">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Sex </label>
                                        <select name="new_user_gender" class="custom-select" id="">
                                            <option value="Female">Female</option>
                                            <option value="Male">Male</option>
                                        </select>
                                    </div>
                                </div>
                                <div class='col-md-4'>
                                    <div class="form-group">
                                        <div class="form-group">
                                            <label for="">Contact Number <i style="color:red;">*</i></label>
                                            <input type="number" class="form-control" name="new_user_contact"
                                                minlength="10" maxlength="10" placeholder="start with 9" id=""
                                                required>
                                        </div>
                                    </div>
                                </div>
                                <div class='col-md-5'>
                                    <div class="form-group">
                                        <div class="form-group">
                                            <label for="">Email Address <i style="color:red;">*</i></label>
                                            <input type="text" class="form-control" name="new_user_email" id=""
                                                required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class='col-md-5'>
                                    <div class="form-group">
                                        <div class="form-group">
                                            <label for="">School <i style="color:red;">*</i></label>
                                            <select name="new_school_id" class="custom-select" id="" required>
                                                @foreach (get_school_list() as $school)
                                                    <option value="{{ $school->school_id }}">
                                                        {{ str_replace('<br>', '', $school->school_name) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class='col-md-3'>
                                    <div class="form-group">
                                        <label for="">User Type <i style="color:red;">*</i></label>
                                        <select name="new_user_access" class="custom-select" id="" required>
                                            <option value="1">Administrator</option>
                                            <option value="2">Assistant</option>
                                            <option value="3">Personnel</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Username <i style="color:red;">*</i></label>
                                        <input type="text" class="form-control" name="new_user_username"
                                            id="">
                                        <small class="text-success">Username is also the default password</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a type="button" href="{{ url('/sadmin/list-school-users') }}"
                                class="btn btn-secondary float-left"> <i class="fa fa-arrow-left"></i> Back</a>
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
                <form action="{{ url('/sadmin/save-changes-users') }}" method="post" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="card">
                        <div class="card-header bg-warning">
                            Edit User Information
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <input type="hidden" class="form-control" name="edit_user_id"
                                            value="{{ $user->usr_id }}" id="" required>
                                        <label for="">First Name <i style="color:red;">*</i></label>
                                        <input type="text" class="form-control" name="edit_user_fname"
                                            value="{{ $user->usr_first_name }}" id="" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Middle Name </label>
                                        <input type="text" class="form-control" name="edit_user_mname" id=""
                                            value="{{ $user->usr_middle_name }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Last Name <i style="color:red;">*</i></label>
                                        <input type="text" class="form-control" name="edit_user_lname" id=""
                                            value="{{ $user->usr_last_name }}" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Ext. Name </label>
                                        <input type="text" class="form-control" name="edit_user_extname"
                                            value="{{ $user->usr_ext_name }}" placeholder="e.g II, Jr." id="">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Sex </label>
                                        <select name="edit_user_gender" class="custom-select" id="">
                                            <option value="Female" @if ($user->usr_gender == 'Female') selected @endif>Female
                                            </option>
                                            <option value="Male" @if ($user->usr_gender == 'Male') selected @endif>Male
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class='col-md-4'>
                                    <div class="form-group">
                                        <div class="form-group">
                                            <label for="">Contact Number <i style="color:red;">*</i></label>
                                            <input type="text" class="form-control" name="edit_user_contact"
                                                onkeypress="return /[0-9]/i.test(event.key)"
                                                value="{{ $user->usr_mobile_num }}" minlength="11" maxlength="11"
                                                placeholder="start with 9" id="" required>
                                        </div>
                                    </div>
                                </div>
                                <div class='col-md-5'>
                                    <div class="form-group">
                                        <div class="form-group">
                                            <label for="">Email Address <i style="color:red;">*</i></label>
                                            <input type="text" class="form-control" name="edit_user_email"
                                                id="" value="{{ $user->usr_email }}" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class='col-md-8'>
                                    <div class="form-group">
                                        <div class="form-group">
                                            <label for="">School <i style="color:red;">*</i></label>
                                            <input type="hidden" name="" class="temp_school_id" id=""
                                                value="{{ $user->school_id }}">
                                            <select name="edit_school_id" class="custom-select school_id" id=""
                                                required>
                                                @foreach (get_school_list() as $school)
                                                    <option value="{{ $school->school_id }}">
                                                        {{ str_replace('<br>', '', $school->school_name) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class='col-md-4'>
                                    <div class="form-group">
                                        <label for="">User Type <i style="color:red;">*</i></label>
                                        <input type="hidden" name="" class="temp_user_access"
                                            value="{{ $user->usr_access }}" id="">
                                        <select name="edit_user_access" class="custom-select user_access" id=""
                                            required>
                                            <option value="1">Administrator</option>
                                            <option value="2">Assistant</option>
                                            <option value="3">Staff</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a type="button" href="{{ url('/sadmin/list-school-users') }}"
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
