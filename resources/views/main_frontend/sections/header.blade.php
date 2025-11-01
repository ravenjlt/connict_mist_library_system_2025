<section>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <nav class="navbar navbar-expand-lg navigation">
                    <button class="navbar-toggler" type="button" data-toggle="collapse"
                        data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                        aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"><i class="fa fa-align-justify toggle_icon"></i></span>
                    </button>
                    <a href="{{ url('/') }}" class="d-block d-lg-none">
                        <img src="{{ asset('images/logo/' . session('school_logo')) }}" height="50px"
                            alt="MIST Logo">
                    </a>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ml-auto main-nav">
                            <li class="nav-item d-none d-lg-block">
                                <a href="{{ url('/') }}">
                                    <img src="{{ asset('images/logo/' . session('school_logo')) }}" height="50px"
                                        alt="MIST Logo">
                                </a>
                            </li>
                            <li
                                class="nav-item ml-1 d-none d-lg-block">
                                <a href="{{ url('/') }}">
                                    <span class="logo_name" style="font-size: 16px; ">{!! session('school_name') !!}</span>
                                </a>
                            </li>
                            <li class="nav-item pl-5 ml-5"></li>
                            <li class="nav-item pl-5 ml-5"></li>
                            <li class="nav-item @if (session('active_page') == 1) active @endif">
                                <a class="nav-link"
                                    href="{{ url('/') }}">Home</a>
                            </li>
                            <li class="nav-item @if (session('active_page') == 2) active @endif">
                                <a class="nav-link" href="{{ url('/explore-catalog') }}">Explore Catalog</a>
                            </li>

                            <li class="nav-item @if (session('active_page') == 4) active @endif">
                                @if (
                                    (session('usr_access') > 0 && session('usr_access') < 3 && session('school_id') == session('usr_school_id')) ||
                                        session('usr_access') == 'student')
                                    <a class="nav-link" href="{{ url('/online_resources') }}">Online Resources</a>
                                @else
                                    <!--<a class="nav-link"-->
                                    <!--    href="{{ url('/library', [get_school_abbr(session('school_id'))]) }}">Online-->
                                    <!--    Resources</a>-->
                                      <a class="nav-link"
                                        href="https://libraryconnict.online/">Online
                                        Resources</a>
                                @endif
                            </li>
                            <li class="nav-item @if (session('active_page') == 3) active @endif">
                                <a class="nav-link" href="{{ url('/about-library') }}">About</a>
                            </li>
                        </ul>
                        <ul class="navbar-nav ml-auto mt-10 pt-1 ml-1" style="margin-top: -5px !important">
                            <li class="nav-item">
                                @if (session('usr_access') > 0 && session('usr_access') < 3 && session('school_id') == session('usr_school_id'))
                                    <h6><a class="nav-link" href="{{ url('/admin/dashboard') }}"><i
                                                class="fa fa-sign-in icn"></i> Dashboard</a></h6>
                                @elseif(session('usr_access') == 'student' && session('school_id') == session('usr_school_id') && session('account_id') != null)
                                    <h6><a class="nav-link" href="{{ url('/logout') }}"><i
                                                class="fa fa-sign-in icn"></i> Logout</a></h6>
                                @else
                                    <h6><a class="nav-link"
                                            href="{{ url('/') }}"><i
                                                class="fa fa-sign-in icn"></i> Login</a></h6>
                                @endif
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</section>
