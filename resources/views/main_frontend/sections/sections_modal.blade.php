<div class="modal fade" id="student_logs" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="d-flex justify-content-center h-100">
                <div class="user_card">
                    <div class="d-flex justify-content-center pb-3">
                        <div class="brand_logo_container">
                            <a href="{{ url('/') }}"><img src="{{ asset('images/logo/' . session('school_logo')) }}"
                                    class="brand_logo" alt="School Logo"></a>
                        </div>
                    </div>

                    <div>
                        <div class="d-flex justify-content-center mt-3">
                            <h5 for="" class="label1 pt-5">Student Login</h5>
                        </div>
                        <div class="form_container mr-4 ml-4 mb-4">
                            <form action="{{ url('/login-student') }}" method="post">
                                {{ csrf_field() }}
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="" class="label">ID Number</label>
                                            <input type="text" class="form-control username"
                                                autocomplete="off" name="id_number" required>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="" class="label">Surname</label>
                                            <input type="text" class="form-control" autocomplete="off"
                                                name="lastname" required>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="d-flex justify-content-center mt-2">
                                            <button type="submit" name="button" class="btn btn-main"
                                                style="width: 600px"> <i class="fa fa-sign-in-alt"></i>
                                                Login</button>
                                        </div>
                                        <div class="d-flex justify-content-center mt-2 pb-2">
                                            <a href="{{ url('login-form/' . session('school_abbr')) }}"
                                                class="label2 text-sm"><i class="fa fa-sign-in icn"></i> Login as
                                                Administrator</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>