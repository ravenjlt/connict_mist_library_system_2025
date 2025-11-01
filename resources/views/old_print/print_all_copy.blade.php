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
                                @if (count($book) > 0)
                                    @foreach ($book as $copy)
                                        @for ($i = 0; $i < $copy->bl_quantity; $i++)
                                            <div class="col-md-4">
                                                {{ generate_qr_book($copy->bl_access_code) }} <br>
                                                <h5 class="font-weight-bold mt-3 pb-3">
                                                    ({{ $copy->book_accession ? $copy->book_accession : '-' }})
                                                    {{ $copy->book_title }}</h5>
                                            </div>
                                        @endfor
                                    @endforeach
                                @else
                                    <div class="col-md-12">
                                        <p class="text-center">No QR Code Available</p>
                                    </div>
                                @endif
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
