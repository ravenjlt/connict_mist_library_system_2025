{{-- @extends('templates.layouts.main') --}}

<style>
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
</style>
<div class="row mt-3 mb-2">
    <div class="col-md-12" style="text-align: center">
        <img src="{{ asset('images/logo/' . session('school_logo')) }}" alt="LOGO" class="brand-image">
    </div>
    <div class="col-md-3" style="text-align: center">
        <h3><strong><span style="white-space: pre-line" class="brand-text font-weight-light">{!! session('school_name') !!}
                </span></strong></h3>
    </div>
</div>
<br>
<div class="row">
    <div class="col-md-12" style="text-align: center">
        <h3><strong>Library Visitor Logs</strong></h3>
    </div>
</div>
@foreach ($dates as $date)
    <div class="row" style="margin-top: 30px">
        <div class="col-md-5">
            <strong>Date: {{ date('F d, Y (l)', strtotime($date)) }}</strong>
        </div>
    </div>
    <br>
    <table class="table">
        <thead>
            <tr>
                <th scope="col" style="text-align: center">No.</th>
                <th scope="col" style="text-align: center">ID Number</th>
                <th scope="col" style="text-align: center">Name</th>
                <th scope="col" style="text-align: center">Time</th>
            </tr>
        </thead>
        <tbody>
            @php $i = 1; @endphp
            @foreach (array_reverse($library_logs['location_details']) as $logs)
                @if ($logs['qraType'] == 1 && date('Y-m-d', strtotime($logs['qraDate'])) == $date)
                    <tr>
                        <td style="text-align: center">{{ $i }}</td>
                        <td style="text-align: center">{{ $logs['usrUserName'] }}</td>
                        <td style="text-align: center">{{ $logs['name'] }}</td>
                        <td style="text-align: center">{{ date('h:i a', strtotime($logs['qraDate'])) }}</td>
                    </tr>
                    @php $i = $i + 1; @endphp
                @endif
            @endforeach
        </tbody>
    </table>
@endforeach

<script>
    window.addEventListener("load", window.print());
</script>
