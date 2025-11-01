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

<style>
        .qr-container {
            display: flex;
            flex-wrap: wrap; /* Allows wrapping to the next line if the screen is too narrow */
        }
        .qr-item {
            margin: 10px; /* Adjust the margin as needed */
        }
        @media print {
        body {
            width: 100%;
        }
        .container-fluid {
            width: 100%;
        }
        .row {
            display: flex;
            flex-wrap: wrap;
        }
        .qr-item {
            width: 25%; /* Four items per row */
            box-sizing: border-box; /* Include padding and border in element's total width and height */
            padding: 10px;
            margin: 0;
        }
        .col-md-3 {
            flex: 1 0 25%; /* Flex items with a basis of 25% to make four items per row */
        }
    }
    </style>

<body class="">
    <div class="row qr-container">
        @foreach ($filtered_resources as $bl_id)
                @for ($i = 0; $i < get_copy_details($bl_id)->bl_quantity; $i++)
                    <div class="col-md-2 p-3 text-center qr-item">
                        {{-- <b>LDDI Library Property</b> --}}
                        <p class="pt-1">{{ generate_qr_book(get_copy_details($bl_id)->book_accession) }}</p>
                        ({{ get_copy_details($bl_id)->book_accession }})

                    </div>
                @endfor
        @endforeach

    </div>
</body>
<script>
    window.addEventListener("load", window.print());
</script>

</html>
