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
{{-- <body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
    <div class="container-fluid">
        <div class="row">
            @for ($i = 0; $i < $book->bl_quantity; $i++)
                <div class="col-md-4 mt-5 pt-5 d-flex justify-content-center">
                    {{ $qrdata }} <br>
                    <h5 class="font-weight-bold">({{ $book->book_accession ? $book->book_accession : '-'  }}) {{ $book->book_title }}</h5>
                </div> 
            @endfor
        </div>
    </div>  
</body> --}}

<body class="hold-transition layout-top-nav">
    <div class="wrapper" id="logs-in">
        <div class="content-wrapper">
            <div class="content">
                <div class="container">
                    <div class="card">
                        <div class="card-body">
                            <div class="row text-center">
                                @for ($i = 0; $i < $book->bl_quantity; $i++)
                                    <div class="col-md-4">
                                        <p>{{ $qrdata }}</p> <br>
                                        <h5 class="font-weight-bold mt-1">
                                            ({{ $book->book_accession ? $book->book_accession : '-' }})
                                            {{ $book->book_title }}</h5>
                                    </div>
                                @endfor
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
