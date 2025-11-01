@extends('templates.layouts.main')
@section('content')
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('.update-profile').click(function() {
                $(modal_edit_profile).modal('show');
            });
        });
    </script>

    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">My Profile</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                            href="{{ url('/admin/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">My Profile</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        {{-- <div class="col-md-12">
            <div class="card card-widget widget-user">
                <div class="widget-user-header bg-info" style="height: 200px">
                    <h3 class="widget-user-username">{{ $user_data->usr_first_name }} {{ $user_data->usr_last_name }}</h3>

                    <div class="widget-user-image">
                        <img class="img-circle" src="{{ asset('images/user/' . $user_data->usr_image) }}" alt="User Profile">
                            <a type="button" class="update-profile"><i class="fa fa-edit fa-fw text-warning mt-1"></i></a>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    Personal Information
                </div>
                <div class="card-body">
                    <form action="{{ url('/update-profile') }}" method="post">
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">First name <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="usr_first_name"
                                            onkeypress="return /[a-z, .-]/i.test(event.key)"
                                            value="{{ old('usr_first_name', $user_data->usr_first_name) }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Middle name<i style="color:red;">*</i></label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="usr_middle_name"
                                            onkeypress="return /[a-z, -]/i.test(event.key)"
                                            value="{{ old('usr_middle_name', $user_data->usr_middle_name) }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Last name <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="usr_last_name"
                                            onkeypress="return /[a-z, -]/i.test(event.key)"
                                            value="{{ old('usr_last_name', $user_data->usr_last_name) }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label">Ext name </label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="usr_ext_name"
                                            onkeypress="return /[a-z,0-9,.-]/i.test(event.key)"
                                            value="{{ old('usr_ext_name', $user_data->usr_ext_name) }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="usr_gender">Gender <i style="color:red;">*</i></label><br>
                                    <select class="custom-select custom-select-gender" name="usr_gender" required>
                                        @if (old('usr_gender', $user_data->usr_gender) == 'Female')
                                            <option value="Male">Male</option>
                                            <option value="Female" selected>Female</option>
                                        @else
                                            <option value="Male" selected>Male</option>
                                            <option value="Female">Female</option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label">Email <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="tel" class="form-control input-lg" name="usr_email"
                                            pattern=".+@gmail\.com" value="{{ old('usr_email', $user_data->usr_email) }}"
                                            required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label">Mobile No. <i style="color:red;">*</i>
                                        (Eg. 9101234444)
                                    </label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="usr_mobile_num"
                                            id="usr_mobile" onkeypress="return /[0-9]/i.test(event.key)" minlength="10"
                                            maxlength="10" placeholder="Eg. 9101234444"
                                            value="{{ old('usr_mobile_num', $user_data->usr_mobile_num) }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label">Landline No.</label>
                                    <div>
                                        <input type="tel" class="form-control input-lg" name="usr_landline"
                                            onkeypress="return /[0-9,()-]/i.test(event.key)"
                                            value="{{ old('usr_landline', $user_data->usr_landline) }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-success"><span class="fa fa-save"></span> Update Profile</button>
                </div>
                </form>
            </div>
        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <form method="post" action="{{ url('/update-username') }}">
                        {{ csrf_field() }}
                        <div class="card">
                            <div class="card-header">
                                Change Username
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password1">Type Current Password <span
                                                    style="color:red;">*</span></label>
                                            <input class="form-control" type="password" name="curr_password_for_username"
                                                required />
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password1">Type New Username <span
                                                    style="color:red;">*</span></label>
                                            <input class="form-control" type="text" name="new_username" required />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-success"><span class="fa fa-save"></span> Update
                                    Username</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-md-6">
                    <form method="post" action="{{ url('/update-password') }}">
                        {{ csrf_field() }}
                        <div class="card">
                            <div class="card-header">
                                Change Password
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password1">Type Old Password <span
                                                    style="color:red;">*</span></label>
                                            <input class="form-control" type="password" name="curr_password" required />
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password1">New Password <span style="color:red;">*</span></label>
                                            <input class="form-control" type="password" name="new_password1" required />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password2">Re-type New Password <span
                                                    style="color:red;">*</span></label>
                                            <input class="form-control" type="password" name="new_password2" required />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-success"><span class="fa fa-save"></span> Update
                                    Password</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @include('templates.modals.modal')
    </section>
@endsection
