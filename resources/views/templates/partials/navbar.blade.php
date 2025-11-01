<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="#" class="nav-link"></a>
        </li>
    </ul>
    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown">
            @if (session('usr_access') != 3)
                <a class="nav-link" href="{{ url('/') }}">
                    <i class="fas fa-solid fa-desktop"></i>
                    <span>Landing Page</span>
                </a>
            @endif
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#"><i class="far fa-user-circle"></i>
                {{ session('fn') }} <i class="fas fa-caret-down"></i></a>
            <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
                <span class="dropdown-item dropdown-header">Account Management</span>
                <div class="dropdown-divider"></div>
                <a href="{{ url('/manage-profile') }}" class="dropdown-item">
                    <i class="fas fa-user-edit mr-2"></i> My Profile
                </a>
                <div class="dropdown-divider"></div>
                <a href="{{ url('/logout') }}" class="dropdown-item">
                    <i class="fas fa-sign-out-alt mr-2"></i> Sign-out
                </a>
            </div>
        </li>
    </ul>
</nav>
