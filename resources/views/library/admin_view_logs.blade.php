@extends('templates.layouts.main')
@section('content')
    {{-- <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script> --}}

    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                href="{{ url('/library', [get_school_abbr(session('school_id'))]) }}">Home</a></li>
                        <li class="breadcrumb-item active">Library Visitor Logs</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <a href="{{ url('/manage/students') }}" class="text-dark">Filter Visitor Logs</a>
                    {{-- <a class="btn btn-primary btn-sm text-light float-right add_new_student"><span class="fas fa-chart-area"></span> View Statistics</a> --}}
                </div>
                <div class="card-body">
                    <form action="{{ url('/visitor-logs/filtered') }}" method="post">
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Date From</label>
                                    <input type="date" name="date_from"
                                        value="{{ old('date_from', session('startdate') ? session('startdate') : date('Y-m-d')) }}"
                                        class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Date To</label>
                                    <input type="date" name="date_to"
                                        value="{{ old('date_to', session('enddate') ? session('enddate') : date('Y-m-d')) }}"
                                        class="form-control" id="">
                                </div>
                            </div>
                            <div class="col-md-2 mt-4 pt-2">
                                <button type="submit" class="btn btn-info"><span class="fa fa-filter"></span> Filter
                                    Logs</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @if (session('filtered_logs') == 1)
                <a type="button" href="/admin-view-logs" class="btn btn-danger btn-sm text-light mb-3"><span
                        class="fas fa-times"></span> Remove Filter</a>
            @endif

            <div class="card">
                <div class="card-header bg-primary">
                    Library Entry Record
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <h5 class="text-center"><strong>
                                @if (session('filtered_logs') == 1)
                                    {{ date('F d, Y (l)', strtotime(session('startdate'))) }} -
                                    {{ date('F d, Y (l)', strtotime(session('enddate'))) }}
                                @else
                                    {{ date('F d, Y (l)') }}
                                @endif
                            </strong></h5>
                        <table id="logscheckin" style="width:100%" class="table table-striped table-hover table-sm">
                            <thead>
                                <th>Student</th>
                                <th>Date</th>
                                <th>Time</th>
                            </thead>
                            <tbody>
                                <div>
                                    @foreach ($library_logs['location_details'] as $logs)
                                        @if ($logs['qraType'] == 1)
                                            <tr>
                                                <td>{{ $logs['name'] }}</td>
                                                @if (session('filtered_logs') == 1)
                                                    <td>{{ date('F d, Y', strtotime($logs['qraDate'])) }}</td>
                                                @else
                                                    <td>{{ date('F d, Y') }}</td>
                                                @endif
                                                <td>{{ date('h:i A', strtotime($logs['qraDate'])) }}</td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </div>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ url('generate/library-logs') }}" rel="noopener" target="_blank"
                        class="btn btn-secondary"><i class="fas fa-print"></i> Print/Save as PDF</a>
                    <a href="{{ url('/log-report') }}" class="btn btn-success float-right"><i
                            class="fas fa-file-export"></i> Export Excel</a>
                </div>
            </div>
            {{-- <div class="card">
            <div class="card-header bg-warning">
                Daily Record (Check Out)
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="logscheckout" style="width:100%" class="table table-striped table-hover table-sm">
                        <thead>
                            <th class="text-center">Student</th>
                            <th class="text-center">Date</th>
                            <th class="text-center">Check Out</th>
                        </thead>
                        <tbody>
                        <div id="logs-out">
                                @foreach ($library_logs['location_details'] as $logs)
                                    @if ($logs['qraType'] == 0)
                                        <tr>
                                            <td class="text-center">{{ $logs['name'] }}</td>
                                            <td class="text-center">{{ date('F d, Y') }}</td>
                                            <td class="text-center">{{ date('h:i A', strtotime($logs['qraDate'])) }}</td>
                                        </tr>
                                    @endif
                                @endforeach
                        </div>
                        </tbody>
                    </table>
                </div>
            </div>
        </div> --}}
        </div>

    </section>

    {{-- <script>
    setInterval(function(){
        // alert('reshes');
        var url='{{ url('/admin-view-logs') }}';
        var checkin=$('#logs-in');
        $.get(url)
            .done(function(r){
              checkin.replaceWith(r);
            })
            .fail(function(){
            });
    }, 5000);
  </script> --}}
@endsection
