@extends('templates.layouts.main')
@section('content')
<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
{{-- <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.css">
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.0/jquery.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.min.js"></script> --}}

<script>
    $(document).ready(function() {
        $('.scan_qr2').click(function() {
            $(scan_qr2).modal('show');
        });

        // $('#scan_qr2').on('shown.bs.modal', function() {
        //     $('#book_qr_code1').trigger('focus');
        //     let qr = $("#book_qr_code1").val();
        //     let inputElement = document.getElementById('book_qr_code1');
        //     inputElement.addEventListener('blur', function() {
        //         inputElement.focus();
        //     });
        // });

        $('#searchFor').trigger('focus');
        let inputElement = document.getElementById('searchFor');
        $('#searchFor').on('input', function() {
            $('#autoSubmitForm').submit();
        });

        $("#book_qr_code1").change(function(e) {

            e.preventDefault();
            if ($('#book_qr_code1').val != null) {
                let qr = $("#book_qr_code1").val();

                qr = qr.replace(/á/g, '');
                let _token = $("input[name=_token]").val();
                let url = "{{ url('transaction/borrow/scannedQr') }}";

                $.ajax({
                    url: url,
                    type: "POST",
                    dataType: 'html',
                    data: {
                        search_book: qr,
                        _token: _token
                    },

                    success: async function(response) {
                        $(scan_qr1).modal('hide');

                        window.location.href = "{{ url('transaction/resources/borrow') }}";


                        document.getElementById('qr1').reset();


                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        console.log('Status:', status);
                        console.log('XHR:', xhr);
                    }
                });

                e.preventDefault();
            }

            return false;
        });


        $('.no_record').hide();
        $('.add_new_student').click(function() {
            $(add_new_student).modal('show');
        });

        // $('.return_selected').prop("disabled", true);

        $(".check").click(function() {
            var numb = $(".count_borrowed_books").val();

            for (var i = 1; i <= numb; i++) {
                var name = "check" + i;
                var renew_btn = "renew" + i;
                var return_btn = "return" + i;

                if ($('.' + name).is(':checked') == true) {
                    $('.' + renew_btn).prop("disabled", true);
                    $('.' + return_btn).prop("disabled", true);
                    //    $('.return_selected').prop("disabled", false);

                } else {
                    $('.' + renew_btn).prop("disabled", false);
                    $('.' + return_btn).prop("disabled", false);
                }
            }
        });

        var search_book_result = <?php echo json_encode($book); ?>;
        var list_data = [];
        search_book_result.forEach(element => {
            // if(element.office_id == $('.office').val()){
            list_data += '<option> ' + element.book_id + '</option>'
            // }
        });

        if (list_data.length > 0) {
            $(list_of_books).modal('show');
        } else {
            $('.no_record').show();
        }

        $('.view_unreturned').click(function() {
            $(list_unreturned).modal('show');
        })


    });
</script>


    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    @if (session('active_sidebar') == 3)
                        <h1 class="m-0 text-dark">Return</h1>
                    @endif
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
                        <div class="card-header text-light card-info">
                            <div class="row">
                                <div class="col-md-5">
                                    Library Check-out Form
                                </div>
                                <div class="col-md-7">
                                    @if (session('show_borrow_information') == 1)
                                        <a href="" type="button" class="text-info"> <i
                                                class="fa fa-arrow-left mt-0"></i></a>
                                    @endif
                                </div>
                            </div>


                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">

                                    <div class="card">
                                        <div class="card-body">
                                            <form action="{{ url('/transaction/borrow/search/information') }}"
                                                method="post">
                                                {{ csrf_field() }}
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label>Search for</label>
                                                            <input type="text" name="search_stud_number"
                                                                placeholder="ID Number / Surname" class="form-control"
                                                                id="" required autocomplete="off">
                                                            {{-- @if (session('no_data') == 1)
                                                            <small class="text-danger no-record"><i class="fa fa-info"> No records found.</i></small>
                                                            @endif --}}
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <button type="submit" class="btn btn-secondary float-left"><i
                                                                class="fa fa-search"></i> Search</button>
                                                    </div>
                                                    @if (check_connection(session('school_id')) == null)
                                                        <div class="col-md-6">
                                                            <a class="btn btn-info add_new_student float-right"
                                                                type="button"> <i class="fa fa-plus"></i> Add New
                                                                User</a>
                                                        </div>
                                                    @endif
                                                </div>
                                            </form>

                                        </div>

                                    </div>


                                </div>
                            </div>

                            {{-- @if (session('show_list') == 1) --}}
                            <div class="row search_results_student">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table id="" style="width:100%"
                                            class="table table-bordered table-hover table-sm">
                                            <thead>
                                                <th class="text-center " style="width: 20%">ID Number</th>
                                                <th class="text-center">Full Name</th>
                                                <th class="text-center" style="width: 20%">Option</th>
                                            </thead>
                                            <tbody>
                                                @if (count($stud_info) == 0)
                                                    <tr>
                                                        <td colspan="5">
                                                            <h6 class="pt-3 text-center" style="height: 50px"> <i
                                                                    class="fa fa-ban text-danger"></i> No Records Available
                                                            </h6>
                                                        </td>
                                                    </tr>
                                                @else
                                                    @foreach ($stud_info as $info)
                                                        <tr>
                                                            <td class="text-center">{{ $info->stud_number }}</td>
                                                            <td class="text-center">{{ $info->stud_firstname }}
                                                                {{ $info->stud_lastname }}</td>
                                                            <td class="text-center">
                                                                <a href="{{ url('/transaction/select-student/' . b_encode($info->stud_id, session('usr_id'))) }}"
                                                                    type="button"
                                                                    class="btn btn-primary btn-sm text-light"> Select</a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <hr>
                        </div>

                        <div class="card-body" style="margin-top: -30px">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-header card-info text-light">
                                            Borrower's Information
                                        </div>
                                        <div class="card-body">
                                            <form action="{{ url('/transaction/borrow/save/success') }}" method="post">
                                                {{ csrf_field() }}
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="">ID Number </label>
                                                            <input type="text" name="stud_number" class="form-control"
                                                                value="@if (session('stud_id') != null) {{ get_student_details(session('stud_id'))->stud_number }} @endif"
                                                                readonly required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="">Name</label>
                                                            <input type="text" name="stud_name" class="form-control"
                                                                id=""
                                                                value="@if (session('stud_id') != null) {{ get_student_details(session('stud_id'))->stud_firstname }} {{ get_student_details(session('stud_id'))->stud_lastname }} @endif"
                                                                required>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                            <div class="col-md-12 d-flex justify-content-end">
                                                @if (count(has_unreturned(session('stud_id'))) > 0)
                                                    <a type="button" class="btn btn-sm btn-danger view_unreturned"> <i
                                                            class="fa fa-paper-plane"></i> View Unreturned Resources</a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-8">
                                    <div class="card">
                                        <div class="card-header card-info text-light">
                                            List of Borrowed Items
                                        </div>
                                        <div class="card-body">
                                            <form action="{{ url('/transaction/borrow/search/book') }}" method="post">
                                                {{ csrf_field() }}
                                                <div class="row">
                                                    <div class="col-md-9">
                                                        <div class="form-group">
                                                            <label>Search for <small class="text-danger">(For QR scanning, make sure to click on the field first)</small></label>
                                                            <input type="text" id="searchFor" name="search_book"
                                                                placeholder="@if (session('school_id') == 6) Accession No. @else ISBN / ISSN / Title / Call # / Accession # @endif"
                                                                class="form-control" id="" required
                                                                autocomplete="off">

                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 mt-4">
                                                        <button type="submit"
                                                            class="btn btn-secondary float-left mt-2"><i
                                                                class="fa fa-search"></i> Search</button>
                                                    </div>
                                                </div>
                                            </form>

                                            <form action="{{ url('/transaction/borrow/save/success') }}" method="post">
                                                {{ csrf_field() }}
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="table-responsive">
                                                            <table id="" style="width:100%"
                                                                class="table table-bordered table-hover table-sm">
                                                                <thead>
                                                                    <th class="text-center">#</th>
                                                                    <th class="text-center" style="width: 20%">Acc. No.
                                                                    </th>
                                                                    <th class="text-center">Title</th>
                                                                    <th class="text-center" style="width: 20%">Option</th>
                                                                </thead>
                                                                <tbody>
                                                                    @if (session('list_book') == null)
                                                                        <tr>
                                                                            <td colspan="4">
                                                                                <h6 class="pt-3 text-center"
                                                                                    style="height: 50px"> <i
                                                                                        class="fa fa-ban text-danger"></i>
                                                                                    No Records Available</h6>
                                                                            </td>
                                                                        </tr>
                                                                    @else
                                                                        @php $count = 1; @endphp
                                                                        @foreach (array_unique(session('list_book')) as $bl_id)
                                                                            <tr>
                                                                                <td class="text-center">
                                                                                    {{ $count }}</td>
                                                                                <td class="text-center">
                                                                                    {{ get_copy_details($bl_id)->book_accession }}
                                                                                </td>
                                                                                <td class="text-center">
                                                                                    {{ get_copy_details($bl_id)->book_title }}
                                                                                </td>
                                                                                <td class="text-center">
                                                                                    <a type="button"
                                                                                        href="{{ url('/transaction/borrow/remove/' . b_encode($bl_id, session('usr_id'))) }}"
                                                                                        class="btn btn-danger btn-sm"> <i
                                                                                            class="fa fa-trash"></i></a>
                                                                                </td>
                                                                            </tr>
                                                                            @php $count = $count + 1; @endphp
                                                                        @endforeach
                                                                    @endif
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="">Date Issued</label>
                                                            <input type="date" class="form-control" name="date_issued"
                                                                id="" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="">Return Date</label>
                                                            <input type="date" class="form-control" name="date_return"
                                                                id="" min="{{ date('Y-m-d') }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="">Remarks</label>
                                                        <input type="text" name="remarks" class="form-control"
                                                            id="">
                                                    </div>


                                                </div>

                                        </div>
                                        <div class="card-footer">
                                            <button type="submit" class="btn btn-success float-right"
                                                @if (session('stud_id') == null) disabled @endif> <i
                                                    class="fa fa-shopping-cart"></i> Check Out</button>
                                        </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a type="button" href="{{ url('/transaction/reset') }}"
                                class="btn btn-secondary float-left"> <i class="fa fa-undo"></i> Reset</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
        </div>


        </form>
        </div>
        </div>
        </div>
        </div>

    </section>
    @include('library.modals')
@endsection
