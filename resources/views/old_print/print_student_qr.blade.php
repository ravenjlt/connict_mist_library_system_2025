{{-- @extends('templates.layouts.main') --}}

<style>
    body {
        font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif !important;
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
            <div class="col-md-12 mt-5 pt-5 d-flex justify-content-center">
                {{ $qrdata }}
            </div>
            <div class="col-md-12 mt-5">
                <h5 class="text-center font-weight-bold">{{ $student->stud_firstname }} {{ $student->stud_lastname }}
                </h5>
            </div>
        </div>
    </div>
</body>
<script>
    window.addEventListener("load", window.print());
</script>

</html>
