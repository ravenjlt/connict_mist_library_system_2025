{{-- @extends('templates.layouts.main') --}}

<style>
    body {
        font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif !important;
    }

    table,
    td,
    th {
        border: 1px solid #ddd;
        text-align: left;
    }

    table {
        border-collapse: collapse;
        width: 100%;
    }

    th,
    td {
        padding: 15px;
    }

    .brand-image {
        height: 120px;
    }

    @media print {

        html,
        body {
            height: 100%;
            margin: 0 !important;
            padding: 0 !important;
            overflow: hidden;
        }

        div.solid {
            border: 2px solid black !important;
        }

        .name {
            border: 1px solid black;
            margin-top: -4px;
        }

    }
</style>
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    @include('templates.partials.head')
</head>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
    <div class="wrapper">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        {{-- @if (session('school_id') != 6)
                            <div class="row mt-2">
                                <div class="col-md-12" style="text-align: center">
                                    <h2>Library Fine Receipt</h2>
                                    <h6>{!! session('school_name') !!}</h6>
                                </div>
                            </div> 
                            <div class="row">
                                <div class="col-md-12">
                                    <h4 for="" class="float-right mr-3">{{ date('F d, Y') }}</h4>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="">Student ID: </label> {{ $penalty->stud_number }}
                                </div>
                                <div class="col-md-12">
                                    <label for="">Student Name: </label> {{ $penalty->stud_firstname }} {{ $penalty->stud_lastname }}
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <table>
                                        <thead>
                                            <td class="text-center font-weight-bold">Penalty Type</td>
                                            <td class="text-center font-weight-bold">Amount</td>
                                            <td class="text-center font-weight-bold">Total Fine</td>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-center">{{ $penalty->pen_name }}</td>
                                                <td class="text-center">{{ $penalty->pen_amount }}</td>
                                                <td class="text-center"></td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">{{ $penalty->bp_add_fee_desc }}</td>
                                                <td class="text-center">{{ $penalty->bp_add_fee }}</td>
                                                <td class="text-center"></td>
                                            </tr>
                                            <tr>
                                                <td class="text-center"></td>
                                                <td class="text-center"></td>
                                                <td class="text-center">₱ {{ get_total_fines($penalty->bor_id) }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @else --}}
                        <div class="row mt-5 pt-3 mb-2">
                            <div class="col-md-4">
                                <img src="{{ asset('images/logo/' . session('school_logo')) }}" alt="LOGO"
                                    width="120px" class="brand-image float-right">
                            </div>
                            <div class="col-md-6 mt-1 ml-2">
                                <h3><strong><span class="pl-3 float-left font-weight-bold">{!! strtoupper(session('school_name')) !!}
                                        </span></strong></h3><br><br>
                                @if (session('school_id') == 6)
                                    <h5 style="margin-top: -20px">Quimpo Boulevard corner Tulip Drive, Davao City, 8000
                                    </h5>
                                    <h5 style="margin-left: 125px">Telephone No: 255-29-48</h5>
                                    <h5 style="margin-left: 88px">Email: ampolcollege@gmail.com</h5>
                                @endif
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-2"></div>
                            <div class="col-md-8 text-center">
                                <div class="card">
                                    <div class="card-body solid">
                                        <div class="row">
                                            <div class="col-md-12 text-center mb-4">
                                                <h4>Library Overdue Fines</h4>
                                            </div><br>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-7">
                                                <span>{{ $penalty->stud_firstname }}
                                                    {{ $penalty->stud_lastname }}</span>
                                                <hr class="name">
                                            </div>
                                            <div class="col-md-3 pt-1">
                                                <label for="">Grade Level:</label>
                                            </div>
                                            <div class="col-md-2">
                                                <span style="margin-left: -30px;">
                                                    @if ($yr_level != null)
                                                        {{ $yr_level }}
                                                    @else
                                                        &nbsp;
                                                    @endif
                                                </span>
                                                <hr class="name" style="margin-left: -30px">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-7" style="margin-top: -10px">
                                                <label for="">Name of Borrower</label>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-3 mt-4">
                                                <label for="" class="float-left">Name of Book: </label>
                                            </div>
                                            <div class="col-md-9 mt-3 pt-1">
                                                <span style="margin-left: -150px">
                                                    {{ $penalty->book_title }}
                                                </span>
                                                <hr class="name" style="margin-left: -40px">
                                            </div>
                                            <div class="col-md-2 mt-2">
                                                <label for="" class="float-left">Author: </label>
                                            </div>
                                            <div class="col-md-4 mt-2">
                                                <span style="margin-left: -40px">
                                                    @foreach (get_authors($penalty->book_id) as $key => $auth)
                                                        {{ $auth->ba_name }},
                                                    @endforeach
                                                </span>
                                                <hr class="name" style="margin-left: -40px">
                                            </div>
                                            <div class="col-md-2 mt-2">
                                                <label for="" class="float-left">Account No: </label>
                                            </div>
                                            <div class="col-md-4 mt-2">
                                                <span style="margin-left: -10px">
                                                    @if ($penalty->book_accession != null)
                                                        {{ $penalty->book_accession }}
                                                    @else
                                                        &nbsp;
                                                    @endif
                                                </span>
                                                <hr class="name" style="margin-left: -10px">
                                            </div>
                                            <div class="col-md-4 mt-2">
                                                <label for="" class="float-left">Amount of Fine: </label>
                                            </div>
                                            <div class="col-md-4 mt-2">
                                                <span style="margin-left: -80px"><strong>₱
                                                        {{ get_total_fines($penalty->bor_id) }}</strong></span>
                                                <hr class="name" style="margin-left: -80px">
                                            </div>
                                            <div class="col-md-4"></div>
                                            <div class="col-md-2 mt-2">
                                                <label for="" class="float-left">Date: </label>
                                            </div>
                                            <div class="col-md-4 mt-2">
                                                <span style="margin-left: -50px">
                                                    {{ date('F d, Y', strtotime($penalty->bor_actual_returndate)) }}
                                                </span>
                                                <hr class="name" style="margin-left: -50px">
                                            </div>
                                            <div class="col-md-2 mt-2">
                                                <label for="" class="float-left">Due Date: </label>
                                            </div>
                                            <div class="col-md-4 mt-2">
                                                <span>
                                                    {{ date('F d, Y', strtotime($penalty->datetime_returned)) }}
                                                </span>
                                                <hr class="name" style="margin-left: -10px">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2"></div>
                        </div>
                        {{-- @endif --}}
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
