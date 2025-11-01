<html lang="en">

<head>
    @include('main_frontend.partials.head')
</head>
@include('main_frontend.sections.sections_script')

<body class="mt-4">
    <div class="d-flex justify-content-center"></div>
    <div class="container h-100">
        <div class="d-flex justify-content-center h-100">
            <div class="user_card">
                <div class="d-flex justify-content-center pb-3">
                    <div class="brand_logo_container">
                        <a href="{{ url('/') }}"><img src="{{ asset('images/logo/' . session('school_logo')) }}"
                                class="brand_logo" alt="School Logo"></a>
                    </div>
                </div>
                <div>
                    <img src="{{ asset('images/logo/' . session('school_logo')) }}" class="" alt="School Logo" width="700"
        style="position: absolute; opacity: 0.03; margin-top: -150px; margin-left: -170px">
                    <div class="d-flex justify-content-center mt-2">
                        <h5 for="" class="label1 pt-5">Administrator</h5>
                    </div>
                    <div class="form_container mr-4 ml-4 mb-4">
                        <form action="{{ url('/login') }}" method="post">
                            {{ csrf_field() }}
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="" class="label">Username</label>
                                        <input type="text" class="form-control username" autocomplete="off"
                                            name="username" required>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="" class="label">Password</label>
                                        <input type="password" class="form-control password" autocomplete="off"
                                            name="password" required>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-center mt-2">
                                        <button type="submit" name="button" class="btn btn-main" style="width: 600px">
                                            <i class="fa fa-sign-in"></i> Login</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>

</html>
