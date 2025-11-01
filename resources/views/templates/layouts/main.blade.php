{{-- @include('templates.partials.auth') --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    @include('templates.partials.head')
</head>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
    <div class="wrapper">
        @if (session('usr_access') != 3)
            @include('templates.partials.navbar')
            @include('templates.partials.sidebar')
        @endif
        <div class="@if (session('usr_access') != 3) content-wrapper @endif">
            @yield('content')
            <a class="btn btn-primary back-to-top" id="back-to-top" role="button" aria-label="Scroll to top" href="#">
                <i class="fas fa-chevron-up"></i>
            </a>
        </div>
        @if (session('usr_access') != 3)
            @include('templates.partials.footer')
        @endif
        @include('templates.partials.controlSidebar')
        @include('templates.partials.script')
    </div>
</body>

</html>
