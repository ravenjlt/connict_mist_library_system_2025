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
                        <li class="breadcrumb-item active">Library Transaction</li>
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
                            Send Notification
                        </div>
                        <div class="card-body">
                            <div class="card">
                                <div class="card-body">
                                    <form action="{{ url('/transaction/return/search') }}" method="post">
                                        {{ csrf_field() }}
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="for_returned_date">
                                                    <label for="">Select Return Dates</label>
                                                    <select name="ret_date" class="custom-select" id=""
                                                        @if (get_all_returned_dates() == null) disabled @endif>
                                                        @foreach (get_all_returned_dates() as $ret_date)
                                                            <option value="{{ date('Y-m-d', strtotime($ret_date)) }}">
                                                                {{ date('F d, Y (l)', strtotime($ret_date)) }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-5 mt-2">
                                                <button type="submit" class="btn btn-secondary"><i
                                                        class="fa fa-search"></i> Search</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-body">
                                    @if (session('search_info_return') == 1)
                                        <a href="{{ url('transaction/resources/notify') }}" type="button"
                                            class="btn btn-danger btn-sm mb-3"><i class="fa fa-times"> Remove Filter</i></a>
                                    @endif
                                    @if (
                                        (session('search_info_return') == 1 && date('Y-m-d', strtotime(session('return_date'))) == date('Y-m-d')) ||
                                            session('search_info_return') == 0)
                                        <div class="row">
                                            <div class="col-md-12 text-center">
                                                <h6 class="text-bold">Items Due Today</h6>
                                            </div>
                                        </div>
                                    @endif

                                    @if (date('Y-m-d', strtotime(session('return_date'))) < date('Y-m-d') && session('search_info_return') == 1)
                                        <div class="row">
                                            <div class="col-md-12 text-center">
                                                <h6 class="text-bold">Overdue Items</h6>
                                            </div>
                                        </div>
                                    @endif

                                    <table id="example1" style="width:100%"
                                        class="table table-hover table-bordered table-sm">
                                        <thead>
                                            <th class="text-center">#</th>
                                            <th class="text-center">Borrower</th>
                                            <th class="text-center">Details</th>
                                            <th class="text-center">Transaction Details</th>
                                            <th class="text-center">Status</th>

                                        </thead>
                                        <tbody>
                                            @php $count = 1; @endphp
                                            @if (session('search_info_return') == 0)
                                                @if (count($return_today) == 0)
                                                    <tr>
                                                        <td colspan="5">
                                                            <h6 class="pt-3 text-center" style="height: 50px"> <i
                                                                    class="fa fa-ban text-danger"></i> No Records Available
                                                            </h6>
                                                        </td>
                                                    </tr>
                                                @else
                                                    @foreach ($return_today as $det)
                                                        <tr>
                                                            <td class="text-center">{{ $count }}</td>
                                                            <td class="text-center">
                                                                {{ get_student_borrowed_books($det)->stud_firstname }}
                                                                {{ get_student_borrowed_books($det)->stud_lastname }} <br>
                                                                ({{ get_student_borrowed_books($det)->stud_number }})</td>
                                                            <td class="text-center">
                                                                @foreach (get_isbn($det) as $book_info)
                                                                    ({{ $book_info->book_accession }})
                                                                    {{ $book_info->book_title }}<br>
                                                                @endforeach

                                                            </td>
                                                            <td class="text-center">
                                                                {{ date('F d, Y (l)', strtotime(get_student_borrowed_books($det)->datetime_borrowed)) }}
                                                                <br>
                                                                {{ date('F d, Y (l)', strtotime(get_student_borrowed_books($det)->datetime_returned)) }}
                                                            </td>
                                                            <td class="text-center">
                                                                @if (date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) == date('Y-m-d') &&
                                                                        get_student_borrowed_books($det)->bor_status == 0)
                                                                    <small class="badge badge-info">Due Today</small>
                                                                @elseif(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) >= date('Y-m-d') &&
                                                                        get_student_borrowed_books($det)->bor_status == 0)
                                                                    <small class="badge badge-warning">Pending</small>
                                                                @elseif(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) < date('Y-m-d') &&
                                                                        get_student_borrowed_books($det)->bor_status == 0)
                                                                    <small class="badge badge-danger">Overdue</small>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            @else
                                                @if (session('filter') == 1)
                                                    @foreach ($details as $det)
                                                        <tr>
                                                            <td class="text-center">{{ $count }}</td>
                                                            <td class="text-center">
                                                                {{ get_student_borrowed_books($det)->stud_firstname }}
                                                                {{ get_student_borrowed_books($det)->stud_lastname }} <br>
                                                                ({{ get_student_borrowed_books($det)->stud_number }})</td>
                                                            <td class="text-center">
                                                                @foreach (get_isbn($det) as $book_info)
                                                                    ({{ $book_info->book_accession }})
                                                                    {{ $book_info->book_title }} <br>
                                                                @endforeach
                                                            </td>
                                                            <td class="text-center">
                                                                {{ date('F d, Y (l)', strtotime(get_student_borrowed_books($det)->datetime_borrowed)) }}
                                                                <br>
                                                                {{ date('F d, Y (l)', strtotime(get_student_borrowed_books($det)->datetime_returned)) }}
                                                            </td>
                                                            <td class="text-center">
                                                                @if (date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) == date('Y-m-d') &&
                                                                        get_student_borrowed_books($det)->bor_status == 0)
                                                                    <small class="badge badge-info">Due Today</small>
                                                                @elseif(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) >= date('Y-m-d') &&
                                                                        get_student_borrowed_books($det)->bor_status == 0)
                                                                    <small class="badge badge-warning">Pending</small>
                                                                @elseif(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) < date('Y-m-d') &&
                                                                        get_student_borrowed_books($det)->bor_status == 0)
                                                                    <small class="badge badge-danger">Overdue</small>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        @php $count = $count + 1; @endphp
                                                    @endforeach
                                                @endif
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                                <div class="card-footer">
                                    <a type="button" href="{{ url('/transaction/send/bulk-notifications') }}"
                                        class="btn btn-success float-right"
                                        @if (get_all_returned_dates() == null) hidden @endif><i class="fa fa-paper-plane"></i>
                                        Send Notification </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </section>
@endsection
