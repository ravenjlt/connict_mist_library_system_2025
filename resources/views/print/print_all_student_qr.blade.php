{{-- @extends('templates.layouts.main')

<style>
    body{
        font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif !important;
        overflow: hidden;
    }  
</style>
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        @include('templates.partials.head')
    </head>
    <body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
        <div class="wrapper">
            <div class="row">
            @foreach ($student as $stud)
                <div class="col-md-4">
                        {{ generate_qr( $stud->student_access_code) }} <br>
                    <h5 class="font-weight-bold mt-3 pb-3">{{ $stud->stud_firstname }} {{ $stud->stud_lastname }}</h5>
                </div>
            @endforeach
            </div>
        </div>  
    </body>
    <script>
        window.addEventListener("load", window.print());
    </script>
</html> --}}

<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="refresh" content="10">
    @include('templates.partials.head')
</head>

<body class="hold-transition layout-top-nav">
    <div class="wrapper" id="logs-in">
        <div class="content-wrapper">
            <div class="content">
                <div class="container">
                    <div class="card">
                        <div class="card-body">
                            <div class="row text-center">
                                @foreach ($student as $stud)
                                    <div class="col-md-4">
                                        {{ generate_qr($stud->student_access_code) }} <br>
                                        <h5 class="font-weight-bold mt-3 pb-3">{{ $stud->stud_firstname }}
                                            {{ $stud->stud_lastname }}</h5>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<script>
    window.addEventListener("load", window.print());
</script>

</html>
@include('templates.partials.script')
