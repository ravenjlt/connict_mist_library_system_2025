@extends('templates.layouts.main')
@section('content')
<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>

<script>
    $(document).ready(function() {
        $('#searchFor').trigger('focus');
        $('#searchFor').val('');
        let inputElement = document.getElementById('searchFor');
        $('#searchFor').on('input', function() {
            $('#autoSubmitForm').submit();
        });

        $('.penalty_report').click(function() {
            $(penalty_report).modal('show');
        });
        var has_history = $('.book_history').val();

        if (has_history == 1) {
            $(book_history).modal('show');
        } else if (has_history == 0) {
            $(no_history).modal('show');
        }
    });
</script>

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
                        <li class="breadcrumb-item active">Circulation History</li>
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
                            <div class="row">
                                <div class="col-md-6 mt-1">
                                    Circulation History
                                </div>
                                <div class="col-md-6">
                                    <a class="btn btn-info btn-sm float-right penalty_report"
                                        @if (count(get_all_library_fines()) == null) title="No Data" @endif><i
                                            class="fa fa-list-alt"></i> Penalty Report</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="card">
                                <div class="card-body">
                                    <input type="hidden" class="book_history" name="" id=""
                                        value="@if (session('book_history') != null) {{ session('book_history') }} @else 0 @endif">
                                    <form action="{{ url('/transaction/history/filter') }}" method="post">
                                        {{ csrf_field() }}
                                        <div class="row">
                                            <div class="col-md-9">
                                                <div class="form-group">
                                                    <label for="">ISBN / Title / Accession  <small class="text-danger">(For QR scanning, make sure to click on the field first.)</small></label>
                                                    <input type="text" id="searchFor" class="form-control search_data"
                                                        name="search_data"  required autocomplete="off"
                                                        placeholder="Search ISBN / Title / Accession No">
                                                </div>
                                            </div>
                                            <div class="col-md-3 pt-2 mt-4">
                                                <button type="submit" class="btn btn-secondary"><i
                                                        class="fa fa-search"></i> Search</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            @if (session('search_info') == 1)
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h4 class="text-bold text-center">Library Transactions</h4>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="table-responsive">
                                                    <table id="" style="width:100%"
                                                        class="table table-bordered table-hover table-sm">
                                                        <thead>
                                                            <th class="text-center" style="width:5%">#</th>
                                                            <th class="text-center" style="width:5%">Accession No</th>
                                                            <th class="text-center" style="width: 20%">ISBN</th>
                                                            <th class="text-center">Title</th>
                                                            <th class="text-center" style="width: 20%">View</th>
                                                        </thead>
                                                        <tbody>
                                                            @if (count($book) == 0)
                                                                <tr>
                                                                    <td colspan="4">
                                                                        <h6 class="pt-3 text-center" style="height: 50px">
                                                                            <i class="fa fa-ban text-danger"></i> No Records
                                                                            Available</h6>
                                                                    </td>
                                                                </tr>
                                                            @else
                                                                @php $count = 1; @endphp
                                                                @foreach ($book as $bk)
                                                                    <tr>
                                                                        <td class="text-center">{{ $count }}</td>
                                                                        <td class="text-center">{{ $bk->book_accession }}</td>
                                                                        <td class="text-center">{{ $bk->book_isbn }}</td>
                                                                        <td class="text-center">{{ $bk->book_title }}</td>
                                                                        <td class="text-center">
                                                                            <a type="button"
                                                                                href="{{ url('/transaction/circulation-history/view/' . b_encode($bk->book_id, session('usr_id'))) }}"
                                                                                class="btn btn-info btn-sm"> <i
                                                                                    class="fa fa-eye"></i></a>
                                                                        </td>
                                                                    </tr>
                                                                    @php $count = $count + 1; @endphp
                                                                @endforeach
                                                            @endif
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <a href="{{ url('/transaction/history') }}" type="button"
                                            class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Back</a>
                                    </div>
                                </div>
                            @else
                                <div class="card">
                                    <div class="card-body">
                                        @if (session('search_info') == 1)
                                            <a href="{{ url('/transaction/history') }}" type="button"
                                                class="btn btn-danger btn-sm mb-3"><i class="fa fa-times"> Remove
                                                    Filter</i></a>
                                        @endif
                                        <div class="row">
                                            <div class="col-md-12 text-center">
                                                @if (session('view_all_is_clicked') == 0)
                                                    <h5 class="text-bold mt-1">Returned Today</h5>
                                                @elseif(session('view_all_is_clicked') == 1)
                                                    <h5 class="text-bold mt-1">All Transactions</h5>
                                                @endif
                                            </div>
                                        </div>

                                        @if (session('view_all_is_clicked') == 0)
                                            <table id="sample9" style="width:100%"
                                                class="table table-hover table-striped table-sm">
                                                <thead>
                                                    <th class="text-center">Borrower</th>
                                                    <th class="text-center">Borrowed Materials</th>
                                                    {{-- <th class="text-center">Transaction Details</th> --}}
                                                    {{-- <th class="text-center">Actual Return Date</th> --}}
                                                    <th class="text-center">Status</th>
                                                    <th class="text-center">Manage</th>
                                                </thead>
                                                <tbody>
                                                    @foreach ($returned_today as $hist)
                                                        <tr>
                                                            <td class="text-center">
                                                                {{ get_student_borrowed_books($hist)->stud_firstname }}
                                                                {{ get_student_borrowed_books($hist)->stud_lastname }} <br>
                                                                ({{ get_student_borrowed_books($hist)->stud_number }})</td>
                                                            <td class="text-center">
                                                                @foreach (get_isbn($hist) as $book_info)
                                                                    ({{ $book_info->book_accession }})
                                                                    {{ $book_info->book_title }} <br>
                                                                @endforeach

                                                            </td>
                                                            {{-- <td class="text-center">{{ date('F d, Y (l)', strtotime(get_student_borrowed_books($hist)->datetime_borrowed)) }} <br>
                                                                    {{ date('F d, Y (l)', strtotime(get_student_borrowed_books($hist)->datetime_returned)) }}
                                                                </td> --}}
                                                            {{-- <td class="text-center">{{ date('F d, Y (l)', strtotime(get_student_borrowed_books($hist)->bor_actual_returndate)) }}</td> --}}
                                                            <td class="text-center">
                                                                @if (date('Y-m-d', strtotime(get_student_borrowed_books($hist)->bor_actual_returndate)) <=
                                                                        date('Y-m-d', strtotime(get_student_borrowed_books($hist)->datetime_returned)))
                                                                    <small class="badge badge-success"> Returned</small>
                                                                @elseif(date('Y-m-d', strtotime(get_student_borrowed_books($hist)->bor_actual_returndate)) >
                                                                        date('Y-m-d', strtotime(get_student_borrowed_books($hist)->datetime_returned)))
                                                                    <small class="badge badge-success"> Returned</small><br>
                                                                    @if (get_penalty_details($hist) != null)
                                                                        <small class="badge badge-danger">
                                                                            @if (get_penalty_details($hist)->bp_status == 1)
                                                                                Paid
                                                                            @elseif(get_penalty_details($hist)->bp_status == 0)
                                                                                For Payment
                                                                            @endif
                                                                        </small>
                                                                    @endif
                                                                @endif
                                                            </td>
                                                            <td class="text-center">
                                                                <a href="{{ url('/transaction/details/' . b_encode($hist, session('usr_id'))) }}"
                                                                    type="button"
                                                                    class="btn btn-sm btn-warning text-light"> <i
                                                                        class="fa fa-edit"></i> </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @elseif(session('view_all_is_clicked') == 1)
                                            <table id="sample9" style="width:100%"
                                                class="table table-hover table-striped table-sm">
                                                <thead>
                                                    <th>Borrower</th>
                                                    <th>Borrowed Materials</th>
                                                    {{-- <th class="text-center">Transaction Details</th>
                                                <th class="text-center">Actual Return Date</th> --}}
                                                    <th class="text-center">Status</th>
                                                    <th class="text-center">Manage</th>
                                                </thead>
                                                <tbody>
                                                    @foreach ($all_history as $hist)
                                                        <tr>
                                                            <td>{{ get_student_borrowed_books($hist)->stud_firstname }}
                                                                {{ get_student_borrowed_books($hist)->stud_lastname }} <br>
                                                                ({{ get_student_borrowed_books($hist)->stud_number }})</td>
                                                            <td>
                                                                @foreach (get_isbn($hist) as $book_info)
                                                                    ({{ $book_info->book_accession }})
                                                                    {{ $book_info->book_title }} <br>
                                                                @endforeach
                                                            </td>
                                                            <td class="text-center">
                                                                @if (date('Y-m-d', strtotime(get_student_borrowed_books($hist)->bor_actual_returndate)) <=
                                                                        date('Y-m-d', strtotime(get_student_borrowed_books($hist)->datetime_returned)))
                                                                    <small class="badge badge-success"> Returned</small>
                                                                @elseif(date('Y-m-d', strtotime(get_student_borrowed_books($hist)->bor_actual_returndate)) >
                                                                        date('Y-m-d', strtotime(get_student_borrowed_books($hist)->datetime_returned)))
                                                                    <small class="badge badge-success">
                                                                        Returned</small><br>
                                                                    @if (get_penalty_details($hist) != null)
                                                                        <small class="badge badge-danger">
                                                                            @if (get_penalty_details($hist)->bp_status == 1)
                                                                                Paid
                                                                            @elseif(get_penalty_details($hist)->bp_status == 0)
                                                                                For Payment
                                                                            @endif
                                                                        </small>
                                                                    @endif
                                                                @endif
                                                            </td>
                                                            <td class="text-center">
                                                                <a href="{{ url('/transaction/details/' . b_encode($hist, session('usr_id'))) }}"
                                                                    type="button"
                                                                    class="btn btn-sm btn-warning text-light"> <i
                                                                        class="fa fa-edit"></i></a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @endif
                                    </div>
                                    <div class="card-footer">
                                        @if (session('view_all_is_clicked') == 0)
                                            <a href="{{ url('/transaction/view-all-history') }}" type="button"
                                                class="btn btn-primary"><i class="fa fa-eye"></i> View All</a>
                                        @elseif(session('view_all_is_clicked') == 1)
                                            <a href="{{ url('/transaction/history') }}" type="button"
                                                class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Back</a>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if (session('book_history') == 1)
        <div id="book_history" class="modal fade" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content ">
                    <div class="modal-header bg-info m-0">
                        History
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="text-center">Material Information</h5>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">ISBN</label>
                                        <input type="text" class="form-control" name="" id=""
                                            value="{{ get_book_details($book_id)->book_isbn }}" disabled>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Title</label>
                                        <input type="text" name="" id=""
                                            value="{{ get_book_details($book_id)->book_title }}" class="form-control"
                                            disabled>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">No. of Copies</label>
                                        <input type="text" name="" id=""
                                            value="{{ get_book_details($book_id)->bl_quantity }}" class="form-control"
                                            disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Material Type</label>
                                        <input type="text" name="" id=""
                                            value="{{ get_borrowed_material_type($book_id)->mat_name }}"
                                            class="form-control" disabled>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="">Sublocation</label>
                                        <input type="text" name="" id=""
                                            value="{{ get_borrowed_sublocation($book_id)->subloc_name }}"
                                            class="form-control" disabled>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Copies Available</label>
                                        <input type="text" name="" id=""
                                            value="{{ get_book_details($book_id)->bl_available_quantity }}"
                                            class="form-control" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive pt-4">
                                        <table id="sample1" style="width:100%"
                                            class="table table-striped table-hover table-sm">
                                            <thead>
                                                <th class="text-center" style="width: 5%">Student Number</th>
                                                <th class="text-center" style="width: 28%">Borrower</th>
                                                <th class="text-center" style="width: 29%">Loan Period</th>
                                                <th class="text-center" style="width: 29%">Returned Date</th>
                                                <th class="text-center" style="width: 9%">Status</th>
                                            </thead>
                                            <tbody>
                                                @foreach ($borrower as $stud)
                                                    <tr>
                                                        <td class="text-center">
                                                            {{ get_student_borrowed_books($stud)->stud_number }}</td>
                                                        <td class="text-center">
                                                            {{ get_student_borrowed_books($stud)->stud_firstname }}
                                                            {{ get_student_borrowed_books($stud)->stud_firstname }}</td>
                                                        <td class="text-center">
                                                            {{ date('F d, Y (l)', strtotime(get_student_borrowed_books($stud)->datetime_borrowed)) }}
                                                            - <br>
                                                            {{ date('F d, Y (l)', strtotime(get_student_borrowed_books($stud)->datetime_returned)) }}
                                                        </td>
                                                        <td class="text-center">
                                                            {{ date('F d, Y (l)', strtotime(get_student_borrowed_books($stud)->bor_actual_returndate)) }}
                                                        </td>
                                                        <td class="text-center">
                                                            @if (date('Y-m-d', strtotime(get_student_borrowed_books($stud)->bor_actual_returndate)) <=
                                                                    date('Y-m-d', strtotime(get_student_borrowed_books($stud)->datetime_returned)))
                                                                <small class="badge badge-success"> Returned</small>
                                                            @elseif(date('Y-m-d', strtotime(get_student_borrowed_books($stud)->bor_actual_returndate)) >
                                                                    date('Y-m-d', strtotime(get_student_borrowed_books($stud)->datetime_returned)))
                                                                <small class="badge badge-success"> Returned</small><br>
                                                                @if (get_penalty_details($stud) != null)
                                                                    <small class="badge badge-danger">
                                                                        @if (get_penalty_details($stud)->bp_status == 1)
                                                                            Paid
                                                                        @elseif(get_penalty_details($stud)->bp_status == 0)
                                                                            For Payment
                                                                        @endif
                                                                    </small>
                                                                @endif
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    @if (count(get_all_library_fines()) != null)
        <div id="penalty_report" class="modal fade" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content ">
                    <div class="modal-header bg-info m-0">
                        Penalty Report
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="text-center"><strong>Pending Library Fines</strong></h5>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive pt-4">
                                        <table id="sample1" style="width:100%"
                                            class="table table-striped table-hover table-sm">
                                            <thead>
                                                <th style="width: 5%">Student Number</th>
                                                <th style="width: 28%">Borrower</th>
                                                <th class="text-center" style="width: 29%">Amount</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center" style="width: 9%">Manage</th>
                                            </thead>
                                            <tbody>
                                                @foreach (get_all_library_fines() as $bor_fine)
                                                    <tr>
                                                        <td>{{ $bor_fine->stud_number }}</td>
                                                        <td>{{ $bor_fine->stud_firstname }} {{ $bor_fine->stud_lastname }}
                                                        </td>
                                                        <td class="text-center">₱ {{ get_total_fines($bor_fine->bor_id) }}
                                                        </td>
                                                        <td class="text-center">
                                                            <small class="badge badge-danger">For Payment</small>
                                                        </td>
                                                        <td class="text-center">
                                                            <a href="{{ url('/transaction/details/' . b_encode($bor_fine->bor_id, session('usr_id'))) }}"
                                                                type="button" class="btn btn-sm btn-info text-light"> <i
                                                                    class="fa fa-edit"></i> View</a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="row">
                            <div class="col-md-12">
                                <a type="button" href="{{ url('/generate/library-overdue-list/') }}" rel="noopener"
                                    target="_blank" class="btn btn-secondary float-right"><i class="fas fa-print"></i>
                                    Print </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
