<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- <title>{{ session('school_name') }}</title> --}}
    <title>Makilala Institute of Science and Technology</title>

    <link href="{{ asset('mainfrontend/css/jquery-ui/jquery-ui.min.css') }}" rel="stylesheet">
    <link href="{{ asset('mainfrontend/plugins/bootstrap/dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('mainfrontend/plugins/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('mainfrontend/plugins/slick-carousel/slick/slick.css') }}" rel="stylesheet">
    <link href="{{ asset('mainfrontend/plugins/slick-carousel/slick/slick-theme.css') }}" rel="stylesheet">
    <link href="{{ asset('mainfrontend/plugins/fancybox/jquery.fancybox.pack.css') }}" rel="stylesheet">
    <link href="{{ asset('mainfrontend/plugins/jquery-nice-select/css/nice-select.css') }}" rel="stylesheet">
    <link href="{{ asset('mainfrontend/plugins/seiyria-bootstrap-slider/dist/css/bootstrap-slider.min.css') }}"
        rel="stylesheet">
    <link href="{{ asset('images/logo/' . session('school_logo')) }}" rel="shortcut icon">
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet"
        href="{{ asset('adminlte/plugins/datatables-responsive/css/responsive.bootstrap4.min.cs') }}s">
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="https://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css">
    <link href="{{ asset('mainfrontend/css/style.css') }}" rel="stylesheet">
</head>
@include('main_frontend.sections.sections_style')