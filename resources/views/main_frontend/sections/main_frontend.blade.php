<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    @include('main_frontend.partials.head')
</head>

<body>
    @yield('content2')
    @include('main_frontend.partials.footer')
    @include('main_frontend.partials.script2')
</body>

</html>
