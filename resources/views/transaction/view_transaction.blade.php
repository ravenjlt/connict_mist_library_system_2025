@extends('templates.layouts.main')
@section('content')
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            var days_past_due = $('.days').val();
            var amount = "";

            if (days_past_due == 0) {
                $('.fines').prop('required', false);
            } else {
                $('.fines').prop('required', true);
            }

            $('.fines').change(function() {
                var selected = $('.fines').val();
                var fines = <?php echo json_encode(get_all_fines()); ?>;
                var list_fines = "";

                fines.forEach(element => {
                    if (element.pen_id == selected) {
                        if (days_past_due > 0) {
                            amount = element.pen_amount * days_past_due;
                        } else {
                            amount = element.pen_amount;
                        }

                        $('.total_amount').val('Php ' + amount).change();
                    }

                });
            });

            $('.add_fee').change(function() {
                var add_fee = $('.add_fee').val();

                if (add_fee == '') {
                    add_fee = 0;
                } else {
                    add_fee = add_fee;
                }

                var total = parseInt(amount) + parseInt(add_fee);

                $('.total_amount').val('Php ' + total).change();
            });

            //edit return date
            $('.edit_return_date').click(function() {
                var bor_id = $(this).attr('data_borrow');

                $('#edit_date').val(bor_id).change();
                $(edit_return_date).modal('show');
            });

            //renew transaction
            $('.renew').click(function() {
                var renew_bor_id = $(this).attr('data_renew');

                $('#renew_bor_id').val(renew_bor_id).change();
                $(renew).modal('show');
            });

            //view notes
            $('.view_comments').click(function() {
                var data_one = $(this).attr('data_notes');
                var res = data_one.split("%$#!");

                $('#view_borrow_notes').val(res[0]).change();
                $('#view_return_notes').val(res[1]).change();
                $(view_comments).modal('show');
            });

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
                        <li class="breadcrumb-item active">Manage Transaction Details</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    @if (session('active_sidebar') == 2 || session('active_sidebar') == 1)
        <section class="content">
            <div class="container-fluid">
                <form action="{{ url('/transaction/return/') }}" method="post">
                    {{ csrf_field() }}
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card card-dark">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-5 mt-1">
                                            <a href="{{ url('/transaction/clear/search') }}"><i
                                                    class="fa fa-arrow-left"></i></em> </a>
                                            &nbsp;Go back to list
                                        </div>
                                        <div class="col-md-7">
                                            <a type="button"
                                                href="{{ url('/transaction/notify/borrower/' . b_encode($details->bor_id, session('usr_id'))) }}"
                                                class="btn btn-success btn-sm float-right"><i class="fa fa-paper-plane"></i>
                                                Notify</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="">Student Number</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $details->stud_number }}" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="">Name</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $details->stud_firstname }} {{ $details->stud_lastname }}"
                                                    disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">Mobile Number</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $details->stud_mobile_num }}" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">Email</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $details->stud_email }}" disabled>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="">
                                                    @if ($details->is_renewed == 1)
                                                        Date of Renewal
                                                    @else
                                                        Date Issued
                                                    @endif
                                                </label>
                                                @if ($details->is_renewed == 1)
                                                    <input type="text" class="form-control"
                                                        value="{{ date('F d, Y (l)', strtotime($details->datetime_renewed)) }}"
                                                        disabled>
                                                @else
                                                    <input type="text" class="form-control"
                                                        value="{{ date('F d, Y (l)', strtotime($details->datetime_borrowed)) }}"
                                                        disabled>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="">Date of Return</label> <a
                                                    class="text-warning edit_return_date"
                                                    data_borrow="{{ $details->bor_id }}"><i
                                                        class="fa fa-edit fa-fw"></i></a>
                                                <input type="text" class="form-control"
                                                    value="{{ date('F d, Y (l)', strtotime($details->datetime_returned)) }}"
                                                    disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="">Loan Period</label>
                                                @if ($details->is_renewed == 1)
                                                    <input type="text" class="form-control"
                                                        value="@if (get_loan_period(date('Y-m-d', strtotime($details->datetime_renewed)),
                                                                date('Y-m-d', strtotime($details->datetime_returned))) == 0) Within the day @else {{ get_loan_period(date('Y-m-d', strtotime($details->datetime_borrowed)), date('Y-m-d', strtotime($details->datetime_returned))) }} day(s) @endif"
                                                        disabled>
                                                @else
                                                    <input type="text" class="form-control"
                                                        value="@if (get_loan_period(date('Y-m-d', strtotime($details->datetime_borrowed)),
                                                                date('Y-m-d', strtotime($details->datetime_returned))) == 0) Within the day @else {{ get_loan_period(date('Y-m-d', strtotime($details->datetime_borrowed)), date('Y-m-d', strtotime($details->datetime_returned))) }} day(s) @endif"
                                                        disabled>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="">Note</label>
                                            <input type="text" disabled name="" class="form-control"
                                                id=""
                                                value="@if ($details->bor_borrow_remarks != null) {{ $details->bor_borrow_remarks }} @else None @endif">
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-md-12">
                                            <table class="table table-bordered table-hover">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 10px">#</th>
                                                        <th style="text-align: center">Accession No.</th>
                                                        <th style="text-align: center">Call No.</th>
                                                        <th style="text-align: center">Title</th>
                                                        <th style="text-align: center">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php $count = 1;@endphp
                                                    @foreach (get_isbn($details->bor_id) as $book)
                                                        <tr>
                                                            <td style="text-align: center; ">{{ $count }}</td>
                                                            <td style="text-align: center; ">{{ $book->book_accession }}
                                                            </td>
                                                            <td style="text-align: center; ">{{ $book->book_call_num }}
                                                            </td>
                                                            <td style="text-align: center; ">{{ $book->book_title }}</td>
                                                            <td style="text-align: center; ">
                                                                @if ($book->bor_status == 0 && date('Y-m-d', strtotime($book->datetime_returned)) == date('Y-m-d'))
                                                                    <small class="badge badge-info"><i></i> Due
                                                                        Today</small>
                                                                @elseif($book->bor_status == 0 && date('Y-m-d', strtotime($book->datetime_returned)) > date('Y-m-d'))
                                                                    <small class="badge badge-warning"><i></i>
                                                                        Pending</small>
                                                                @elseif($book->bor_status == 0 && date('Y-m-d', strtotime($book->datetime_returned)) < date('Y-m-d'))
                                                                    <small class="badge badge-danger"><i></i>
                                                                        Overdue</small>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        @php $count = $count + 1;  @endphp
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-5">
                                            <label for="" class="text-danger">Days past due</label>
                                            <input type="text" name="days" class="form-control" id=""
                                                value="@if (get_days_past_due($details->bor_id) == 0) None @else {{ get_days_past_due($details->bor_id) }} day(s) @endif"
                                                disabled>
                                            <input type="hidden" name="days" class="form-control days"
                                                id=""
                                                value="@if (get_days_past_due($details->bor_id) == 0) 0 @else {{ get_days_past_due($details->bor_id) }} @endif"
                                                disabled>
                                        </div>
                                        <div class="col-md-7">
                                            <label for="" class="text-danger">Fine</label>
                                            <div id="service_form">
                                                <div class="form-group">
                                                    <select name="fine" id="" class="custom-select fines"
                                                        required>
                                                        <option value="" hidden>None</option>
                                                        @foreach (get_all_fines() as $fine)
                                                            <option value="{{ $fine->pen_id }}">{{ $fine->pen_name }}
                                                                (Php {{ $fine->pen_amount }} )</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label for="" class="text-danger">Additional Fee</label>
                                                <input type="number" name="add_fee" id=""
                                                    class="form-control add_fee">
                                            </div>
                                        </div>
                                        <div class="col-md-7">
                                            <div class="form-group">
                                                <label for="" class="text-danger">Fee Description</label>
                                                <input type="text" name="fee_desc" id=""
                                                    class="form-control">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mt-2">
                                        <div class="col-md-4">
                                            <label for="" class="text-danger">Total Fines</label>
                                            <input type="text" name="total" id="" disabled
                                                class="form-control total_amount">
                                        </div>
                                        <div class="col-md-8">
                                            <label for="" class="text-danger">Return Remarks</label>
                                            <input type="text" name="return_remarks" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <input type="hidden" name="bor_id" id="" value="{{ $details->bor_id }}">
                                    <a class="btn btn-info renew" data_renew="{{ $details->bor_id }}"><i
                                            class="fa fa-retweet"></i> Renew</a>
                                    <button type="submit" class="btn btn-success float-right"><i class="fa fa-save"></i>
                                        Save & Return</em> </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    @elseif(session('active_sidebar') == 4)
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-dark">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-5 mt-1">
                                        <a href="{{ url('/transaction/history') }}"><i class="fa fa-arrow-left"></i></a>
                                        Transaction History Details
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="">Student Number</label>
                                            <input type="text" class="form-control"
                                                value="{{ $history_details->stud_number }}" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">Name</label>
                                            <input type="text" class="form-control"
                                                value="{{ $history_details->stud_firstname }} {{ $history_details->stud_lastname }}"
                                                disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">Mobile Number</label>
                                            <input type="text" class="form-control"
                                                value="0{{ $history_details->stud_mobile_num }}" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">Email</label>
                                            <input type="text" class="form-control"
                                                value="{{ $history_details->stud_email }}" disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">
                                                @if ($history_details->is_renewed == 1)
                                                    Date of Renewal
                                                @else
                                                    Date Issued
                                                @endif
                                            </label>
                                            @if ($history_details->is_renewed == 1)
                                                <input type="text" class="form-control"
                                                    value="{{ date('F d, Y (l)', strtotime($history_details->datetime_renewed)) }}"
                                                    disabled>
                                            @else
                                                <input type="text" class="form-control"
                                                    value="{{ date('F d, Y (l)', strtotime($history_details->datetime_borrowed)) }}"
                                                    disabled>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">Date of Return</label>
                                            <input type="text" class="form-control"
                                                value="{{ date('F d, Y (l)', strtotime($history_details->datetime_returned)) }}"
                                                disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">Loan Period</label>
                                            @if ($history_details->is_renewed == 1)
                                                <input type="text" class="form-control"
                                                    value="@if (get_loan_period(date('Y-m-d', strtotime($history_details->datetime_renewed)),
                                                            date('Y-m-d', strtotime($history_details->datetime_returned))) == 0) Within the day @else {{ get_loan_period(date('Y-m-d', strtotime($history_details->datetime_borrowed)), date('Y-m-d', strtotime($history_details->datetime_returned))) }} day(s) @endif"
                                                    disabled>
                                            @else
                                                <input type="text" class="form-control"
                                                    value="@if (get_loan_period(date('Y-m-d', strtotime($history_details->datetime_borrowed)),
                                                            date('Y-m-d', strtotime($history_details->datetime_returned))) == 0) Within the day @else {{ get_loan_period(date('Y-m-d', strtotime($history_details->datetime_borrowed)), date('Y-m-d', strtotime($history_details->datetime_returned))) }} day(s) @endif"
                                                    disabled>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">Actual Return Date</label>
                                            <input type="text" class="form-control"
                                                value="{{ date('F d, Y (l)', strtotime($history_details->bor_actual_returndate)) }}"
                                                disabled>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <table class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th style="width: 10px">#</th>
                                                    <th style="text-align: center">Accession No.</th>
                                                    <th style="text-align: center">Call No.</th>
                                                    <th style="text-align: center">Title</th>
                                                    <th style="text-align: center">Status</th>
                                                    <th style="text-align: center">Notes</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php $count = 1;@endphp
                                                @foreach (get_isbn($history_details->bor_id) as $book)
                                                    <tr>
                                                        <td style="text-align: center; ">{{ $count }}</td>
                                                        <td style="text-align: center; ">{{ $book->book_accession }}</td>
                                                        <td style="text-align: center; ">{{ $book->book_call_num }}</td>
                                                        <td style="text-align: center; ">{{ $book->book_title }}</td>
                                                        <td style="text-align: center; ">
                                                            <small class="badge badge-success">Returned</small><br>
                                                            @if (get_penalty_details($history_details->bor_id) != null)
                                                                <small class="badge badge-danger">
                                                                    @if (get_penalty_details($history_details->bor_id)->bp_status == 1)
                                                                        Paid
                                                                    @elseif(get_penalty_details($history_details->bor_id)->bp_status == 0)
                                                                        For Payment
                                                                    @endif
                                                                </small>
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            <button class="btn btn-sm btn-info view_comments"
                                                                data_notes="{{ $history_details->bor_borrow_remarks }}%$#!{{ $history_details->bor_returned_remarks }}"><i
                                                                    class="fa fa-comment-alt"></i></button>
                                                        </td>
                                                    </tr>

                                                    @php $count = $count + 1;  @endphp
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                @if (get_penalty_details($history_details->bor_id) != null)
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="" class="text-danger">Days Past Due</label>
                                                <input type="text" class="form-control" id=""
                                                    value="@if (get_days_past_due($history_details->bor_id) == 0) None @else {{ get_days_past_due($history_details->bor_id) }} day(s) @endif"
                                                    disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label for="" class="text-danger">Penalty Type</label>
                                                <input type="text" class="form-control" id=""
                                                    value="{{ get_penalty_details($history_details->bor_id)->pen_name }}"
                                                    disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="" class="text-danger">Amount</label>
                                                <input type="text" class="form-control" id=""
                                                    value="₱{{ get_penalty_details($history_details->bor_id)->pen_amount }}"
                                                    disabled>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="" class="text-danger">Additional Fee</label>
                                                <input type="text" class="form-control" id=""
                                                    value="{{ get_penalty_details($history_details->bor_id)->bp_add_fee }} "
                                                    disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-9">
                                            <div class="form-group">
                                                <label for="" class="text-danger">Fee Description</label>
                                                <input type="text" class="form-control" id=""
                                                    value="{{ get_penalty_details($history_details->bor_id)->bp_add_fee_desc }}"
                                                    disabled>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="" class="text-danger">Total Fines</label>
                                                <input type="text" class="form-control" id=""
                                                    value="₱ {{ get_total_fines($history_details->bor_id) }}" disabled>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="card-footer">
                                @if (get_penalty_details($history_details->bor_id) != null)
                                    @if (get_penalty_details($history_details->bor_id)->bp_status == 0)
                                        <a href="{{ url('generate/library-receipt/' . b_encode($history_details->bor_id, session('usr_id'))) }}"
                                            rel="noopener" target="_blank" class="btn btn-secondary"><i
                                                class="fas fa-print"></i> Generate Receipt</a>
                                        <a href="{{ url('transaction/update-penalty-status/' . b_encode($history_details->bor_id, session('usr_id'))) }}"
                                            class="btn btn-success float-right"><i class="fas fa-check"></i> Paid</a>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Update Return Date --}}
    <div id="edit_return_date" class="modal fade" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog" role="document">
            <div class="modal-content ">
                <div class="modal-header bg-warning">
                    Update Return Date
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ url('transaction/borrow/update-return-date') }}" method="post">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">New Return Date<i style="color:red;">*</i></label>
                                    <div>
                                        <input type="hidden" name="update_bor_id" id="edit_date">
                                        <input type="date" class="form-control input-lg" name="new_return_date"
                                            min="{{ date('Y-m-d') }}" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-warning"> <i class="fa fa-save"></i> Save Changes </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Renewal --}}
    <div id="renew" class="modal fade" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog" role="document">
            <div class="modal-content ">
                <div class="modal-header bg-info">
                    Renew Borrowed Items
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ url('transaction/borrow/update-renewal') }}" method="post">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Date of Renewal</label>
                                    <div>
                                        <input type="hidden" name="update_bor_id" id="edit_date">
                                        <input type="text" class="form-control input-lg" name=""
                                            autocomplete="off" value="{{ date('F d, Y (l)') }}" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Return Date <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="hidden" name="renew_bor_id" id="renew_bor_id">
                                        <input type="date" class="form-control input-lg" name="renew_return_date"
                                            min="{{ date('Y-m-d') }}" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-info"> <i class="fa fa-save"></i> Save & Renew </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Comments --}}
    <div id="view_comments" class="modal fade" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog" role="document">
            <div class="modal-content ">
                <div class="modal-header bg-info">
                    Transaction Notes
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">Notes (Borrow)</label>
                                <div>
                                    <textarea cols="10" class="form-control" rows="3" id="view_borrow_notes" readonly></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">Notes (Return)</label>
                                <div>
                                    <textarea cols="10" class="form-control" rows="3" id="view_return_notes" readonly></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
