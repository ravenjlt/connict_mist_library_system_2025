@extends('templates.layouts.main')
@section('content')
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>

    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                            href="{{ url('/admin/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Report</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            Report
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table id="example1" style="width:100%"
                                            class="table table-striped table-hover table-sm">
                                            <thead>
                                                <th class="text-center">Student Number</th>
                                                <th class="text-center">Student Name</th>
                                                <th class="text-center">Fine Description</th>
                                                <th class="text-center">Total Amount</th>
                                            </thead>
                                            <tbody>
                                                @foreach ($stud_penalties as $stud)
                                                    <tr>
                                                        <td class="text-center">{{ $stud->stud_number }}</td>
                                                        <td class="text-center">{{ $stud->stud_firstname }}
                                                            {{ $stud->stud_lastname }}</td>
                                                        <td class="text-center">{{ $stud->pen_name }} <br>
                                                            {{ $stud->bp_add_fee_desc }}</td>
                                                        <td class="text-center">Php
                                                            {{ $stud->pen_amount * (get_days_past_due($stud->bor_id) + (int) $stud->bp_add_fee) }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a type="button" href="{{ url('/report/generate-list') }}"
                                class="btn btn-sm btn-success float-left"><i class="fa fa-paper-plane"></i> Generate
                                Report</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        </div>

        </div>

    </section>
@endsection
