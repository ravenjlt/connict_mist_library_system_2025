@extends('templates.layouts.main')
@section('content')
<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>

<script>
    $(document).ready(function(){
        
        $('.for_student').prop('hidden', false);
        $('.search_data').prop('disabled',true);
        $('.filter').val(6).change();
        $('.for_book').prop('hidden', true);
        $('.search_data1').prop('disabled',true);

        $('.filter').change(function(){
            var value = $('.filter').val();

            if(value == 0){
                $('.for_student').prop('hidden', false);
                $('.search_data').prop('disabled',false);
                $('.for_material_type').prop('hidden', true);
                $('.for_sublocation').prop('hidden', true);
                $('.for_borrowed_date').prop('hidden', true);
                $('.for_returned_date').prop('hidden', true);
                $('.for_book').prop('hidden', true);
                $('.search_data1').prop('disabled',true);
            }
            if(value == 1){
                $('.for_student').prop('hidden', true);
                $('.search_data').prop('disabled',true);
                $('.for_material_type').prop('hidden', false);
                $('.for_sublocation').prop('hidden', true);
                $('.for_borrowed_date').prop('hidden', true);
                $('.for_returned_date').prop('hidden', true);
                $('.for_book').prop('hidden', true);
                $('.search_data1').prop('disabled',true);
            }
            if(value == 2){
                $('.for_student').prop('hidden', true);
                $('.search_data').prop('disabled',true);
                $('.for_material_type').prop('hidden', true);
                $('.for_sublocation').prop('hidden', false);
                $('.for_borrowed_date').prop('hidden', true);
                $('.for_returned_date').prop('hidden', true);
                $('.for_book').prop('hidden', true);
                $('.search_data1').prop('disabled',true);
            }
            if(value == 3){
                $('.for_student').prop('hidden', true);
                $('.search_data').prop('disabled',true);
                $('.for_material_type').prop('hidden', true);
                $('.for_sublocation').prop('hidden', true);
                $('.for_borrowed_date').prop('hidden', false);
                $('.for_returned_date').prop('hidden', true);
                $('.for_book').prop('hidden', true);
                $('.search_data1').prop('disabled',true);
            }
            if(value == 4){
                $('.for_student').prop('hidden', true);
                $('.search_data').prop('disabled',true);
                $('.for_material_type').prop('hidden', true);
                $('.for_sublocation').prop('hidden', true);
                $('.for_borrowed_date').prop('hidden', true);
                $('.for_returned_date').prop('hidden', false);
                $('.for_book').prop('hidden', true);
                $('.search_data1').prop('disabled',true);
            }
            if(value == 5){
                $('.for_student').prop('hidden', true);
                $('.search_data').prop('disabled',true);
                $('.for_material_type').prop('hidden', true);
                $('.for_sublocation').prop('hidden', true);
                $('.for_borrowed_date').prop('hidden', true);
                $('.for_returned_date').prop('hidden', true);
                $('.for_book').prop('hidden', false);
                $('.search_data1').prop('disabled',false);
            }
            if(value == 6){
                $('.for_student').prop('hidden', false);
                $('.search_data').prop('disabled',true);
                $('.for_material_type').prop('hidden', true);
                $('.for_sublocation').prop('hidden', true);
                $('.for_borrowed_date').prop('hidden', true);
                $('.for_returned_date').prop('hidden', true);
                $('.for_book').prop('hidden', true);
                $('.search_data1').prop('disabled',true);
            }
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
                                Circulation Records
                          </div>
                            <div class="card-body">
                               <div class="card">
                                <div class="card-body">
                                    <form action="{{ url('/transaction/search/borrowed') }}" method="post">
                                        {{ csrf_field() }}
                                        <div class="row">
                                         <div class="col-md-7">
                                             <div class="form-group">
                                                 <label for="">Filter By</label>
                                                 <select name="filter" class="custom-select filter" id="">
                                                     <option value="6">All</option>
                                                     <option value="0">Borrowers</option>
                                                     <option value="1">Material Type</option>
                                                     <option value="2">Sublocation</option>
                                                     <option value="3">Borrowed Date</option>
                                                     <option value="4">Return Date</option>
                                                     <option value="5">Book ISBN / Title</option>
                                                 </select>
                                             </div>
                                         </div>
                                        <div class="col-md-5">
                                            <div class="for_student" hidden>
                                                <label for="">Search User</label>
                                                <input type="text" class="form-control search_data" name="search_data" id="" required placeholder="Search user id number or surname">
                                            </div>
                                            <div class="for_material_type" hidden>
                                                <label for="">Select Material Type</label>
                                                <select name="mat_type_id" class="custom-select" id="">
                                                    @foreach(get_material_type() as $mat_type)
                                                        <option value="{{ $mat_type->id }}">{{ $mat_type->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="for_sublocation" hidden>
                                                <label for="">Select Sublocation</label>
                                                <select name="sublocation_id" class="custom-select" id="">
                                                    @foreach(get_sublocation() as $subloc)
                                                        <option value="{{ $subloc->id }}">{{ $subloc->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="for_borrowed_date" hidden>
                                                <label for="">Select Borrowed Dates</label>
                                                <select name="bor_date" class="custom-select" id="">
                                                    @foreach(get_all_borrowed_dates() as $bor_dates)
                                                        <option value="{{ date('Y-m-d', strtotime($bor_dates))}}">{{ date('F d, Y (l)', strtotime($bor_dates)) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="for_returned_date" hidden>
                                                <label for="">Select Return Dates</label>
                                                <select name="ret_date" class="custom-select" id="">
                                                    @foreach(get_all_returned_dates() as $ret_date)
                                                        <option value="{{ date('Y-m-d', strtotime($ret_date)) }}">{{ date('F d, Y (l)', strtotime($ret_date)) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="for_book" hidden>
                                                <label for="">Search Book</label>
                                                <input type="text" class="form-control search_data1" name="search_data1" id="" required placeholder="Search ISBN / ISSN / Title">
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <button type="submit" class="btn btn-secondary"><i class="fa fa-search"></i> Get Records</button>
                                        </div>
                                     </div>
                                    </form>
                                </div>
                               </div>

                                <div class="card">
                                    <div class="card-body">
                                        @if(session('search_info') == 1)
                                        <a href="{{ url('/transaction/records/remove_filter') }}" type="button" class="btn btn-danger btn-sm mb-3"><i class="fa fa-times"> Remove Filter</i></a>
                                        @endif
                                        <div class="row">
                                            <div class="col-md-12 text-center">
                                                <h5 class="text-bold mt-1">Transactions</h5>
                                            </div>
                                        </div>
                                        <table id="sample9" style="width:100%" class="table table-hover table-striped table-sm">
                                            <thead>
                                                <th class="text-center">Borrower</th>
                                                <th class="text-center">Borrowed Materials</th>
                                                <th class="text-center">Transaction Details</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center">View</th>
                                            </thead>
                                            <tbody>
                                                @if(session('search_info') == 0)
                                                    @foreach($borrowed_today as $det)
                                                    @if(get_student_borrowed_books($det)->bor_status == 0)
                                                    <tr>
                                                        <td class="text-center">{{ get_student_borrowed_books($det)->stud_firstname }} {{get_student_borrowed_books($det)->stud_lastname }} <br> ({{ get_student_borrowed_books($det)->stud_number }})</td>
                                                        <td class="text-center">
                                                            @foreach(get_isbn($det) as $book_info)
                                                               ({{ $book_info->book_accession }}) {{ $book_info->book_title }}<br>
                                                            @endforeach
                                                        </td>
                                                        <td class="text-center">{{ date('F d, Y (l)', strtotime(get_student_borrowed_books($det)->datetime_borrowed)) }} <br>
                                                            {{ date('F d, Y (l)', strtotime(get_student_borrowed_books($det)->datetime_returned)) }}
                                                        </td>
                                                        <td class="text-center">
                                                            @if(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) == date('Y-m-d') && get_student_borrowed_books($det)->bor_status == 0)
                                                                <small class="badge badge-info">Due Today</small>
                                                            @elseif(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) > date('Y-m-d') && get_student_borrowed_books($det)->bor_status == 0)
                                                                <small class="badge badge-warning"> Pending</small>
                                                            @elseif(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) < date('Y-m-d') && get_student_borrowed_books($det)->bor_status == 0)
                                                                <small class="badge badge-danger"> Overdue</small>  
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            <a href="{{ url('/transaction/details/' . b_encode($det, session('usr_id'))) }}" type="button" class="btn btn-sm btn-info"> <i class="fa fa-eye"></i> </a>
                                                        </td>
                                                    </tr>
                                                    @endif
                                                @endforeach
                                                @else
                                                      {{-- search by student number or surname --}}
                                                      @if(session('filter') == 0)
                                                      @foreach($details as $det)
                                                      @if(get_student_borrowed_books($det->bor_id)->bor_status == 0)
                                                          <tr>
                                                              <td class="text-center">{{ $det->stud_firstname }} {{ $det->stud_lastname }} <br> ({{ $det->stud_number }})</td>
                                                              <td class="text-center">
                                                                  @foreach(get_isbn($det->bor_id) as $book_info)
                                                                      ({{ $book_info->book_accession }}) {{ $book_info->book_title }}<br>
                                                                  @endforeach
                                                              </td>
                                                              <td class="text-center">{{ date('F d, Y (l)', strtotime($det->datetime_borrowed)) }} <br> {{ date('F d, Y (l)', strtotime($det->datetime_returned)) }}</td>
                                                              <td class="text-center">
                                                                @if(date('Y-m-d', strtotime($det->datetime_returned)) == date('Y-m-d') && $det->bor_status == 0)
                                                                <small class="badge badge-info">Due Today</small>
                                                                @elseif(date('Y-m-d', strtotime($det->datetime_returned)) > date('Y-m-d') && $det->bor_status == 0)
                                                                <small class="badge badge-warning">Pending</small>
                                                                @elseif(date('Y-m-d', strtotime($det->datetime_returned)) < date('Y-m-d') && $det->bor_status == 0)
                                                                    <small class="badge badge-danger">Overdue</small>  
                                                                @endif
                                                              </td>
                                                              <td class="text-center">
                                                                  <a href="{{ url('/transaction/details/' . b_encode($det->bor_id, session('usr_id'))) }}" type="button" class="btn btn-sm btn-info"> <i class="fa fa-eye"></i> </a>
                                                              </td>
                                                          </tr>
                                                          @endif
                                                      @endforeach
                                                  @endif

                                                  {{-- search by material type --}}
                                                  @if(session('filter') == 1)
                                                      @foreach($details as $det)
                                                        @if(get_student_borrowed_books($det)->bor_status == 0)
                                                        <tr>
                                                            <td class="text-center">{{ get_student_borrowed_books($det)->stud_firstname }} {{get_student_borrowed_books($det)->stud_lastname }} <br> ({{ get_student_borrowed_books($det)->stud_number }})</td>
                                                            <td class="text-center">
                                                                @foreach(get_isbn($det) as $book_info)
                                                                    ({{ $book_info->book_accession }}) {{ $book_info->book_title }} <br>
                                                                @endforeach

                                                            </td>
                                                            <td class="text-center">{{ date('F d, Y (l)', strtotime(get_student_borrowed_books($det)->datetime_borrowed)) }} <br>
                                                                {{ date('F d, Y (l)', strtotime(get_student_borrowed_books($det)->datetime_returned)) }}
                                                            </td>
                                                            <td class="text-center">
                                                                  @if(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) == date('Y-m-d') && get_student_borrowed_books($det)->bor_status == 0)
                                                                  <small class="badge badge-info">Due Today</small>
                                                                  @elseif(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) > date('Y-m-d') && get_student_borrowed_books($det)->bor_status == 0)
                                                                  <small class="badge badge-warning">Pending</small>
                                                                  @elseif(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) < date('Y-m-d') && get_student_borrowed_books($det)->bor_status == 0)
                                                                      <small class="badge badge-danger">Overdue</small>  
                                                                  @endif
                                                            </td>
                                                            <td class="text-center">
                                                                <a href="{{ url('/transaction/details/' . b_encode($det, session('usr_id'))) }}" type="button" class="btn btn-sm btn-info"> <i class="fa fa-eye"></i> </a>
                                                            </td>
                                                        </tr>
                                                        @endif
                                                      @endforeach
                                                  @endif

                                                  {{-- search by sublocation --}}
                                                  @if(session('filter') == 2)
                                                      @foreach($details as $det)
                                                            @if(get_student_borrowed_books($det)->bor_status == 0)
                                                            <tr>
                                                                <td class="text-center">{{ get_student_borrowed_books($det)->stud_firstname }} {{get_student_borrowed_books($det)->stud_lastname }} <br> ({{ get_student_borrowed_books($det)->stud_number }})</td>
                                                                <td class="text-center">
                                                                    @foreach(get_isbn($det) as $book_info)
                                                                        ({{ $book_info->book_accession }}) {{ $book_info->book_title }} <br>
                                                                    @endforeach
                                                                </td>
                                                                <td class="text-center">{{ date('F d, Y (l)', strtotime(get_student_borrowed_books($det)->datetime_borrowed)) }} <br>
                                                                    {{ date('F d, Y (l)', strtotime(get_student_borrowed_books($det)->datetime_returned)) }}
                                                                </td>
                                                                <td class="text-center">
                                                                      @if(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) == date('Y-m-d') && get_student_borrowed_books($det)->bor_status == 0)
                                                                      <small class="badge badge-info"> Due Today</small>
                                                                      @elseif(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) > date('Y-m-d') && get_student_borrowed_books($det)->bor_status == 0)
                                                                      <small class="badge badge-warning">Pending</small>
                                                                      @elseif(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) < date('Y-m-d') && get_student_borrowed_books($det)->bor_status == 0)
                                                                          <small class="badge badge-danger">Overdue</small>  
                                                                      @endif
                                                                </td>
                                                                <td class="text-center">
                                                                    <a href="{{ url('/transaction/details/' . b_encode($det, session('usr_id'))) }}" type="button" class="btn btn-sm btn-info"> <i class="fa fa-eye"></i> </a>
                                                                </td>
                                                            </tr>
                                                            @endif
                                                      @endforeach
                                                  @endif

                                                  {{-- search by borrowed date --}}
                                                  @if(session('filter') == 3)
                                                      @foreach($details as $det)
                                                        @if(get_student_borrowed_books($det)->bor_status == 0)
                                                            <tr>
                                                                <td class="text-center">{{ get_student_borrowed_books($det)->stud_firstname }} {{get_student_borrowed_books($det)->stud_lastname }} <br> ({{ get_student_borrowed_books($det)->stud_number }})</td>
                                                                <td class="text-center">
                                                                    @foreach(get_isbn($det) as $book_info)
                                                                        ({{ $book_info->book_accession }}) {{ $book_info->book_title }} <br>
                                                                    @endforeach

                                                                </td>
                                                                <td class="text-center">{{ date('F d, Y (l)', strtotime(get_student_borrowed_books($det)->datetime_borrowed)) }} <br>
                                                                    {{ date('F d, Y (l)', strtotime(get_student_borrowed_books($det)->datetime_returned)) }}
                                                                </td>
                                                                <td class="text-center">
                                                                    @if(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) == date('Y-m-d') && get_student_borrowed_books($det)->bor_status == 0)
                                                                    <small class="badge badge-info">Due Today</small>
                                                                    @elseif(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) > date('Y-m-d') && get_student_borrowed_books($det)->bor_status == 0)
                                                                    <small class="badge badge-warning">Pending</small>
                                                                    @elseif(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) < date('Y-m-d') && get_student_borrowed_books($det)->bor_status == 0)
                                                                        <small class="badge badge-danger">Overdue</small>  
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <a href="{{ url('/transaction/details/' . b_encode($det, session('usr_id'))) }}" type="button" class="btn btn-sm btn-primary"> <i class="fa fa-eye"></i> </a>
                                                                </td>
                                                            </tr>
                                                         @endif
                                                      @endforeach
                                                  @endif

                                                  {{-- search by return --}}
                                                  @if(session('filter') == 4)
                                                      @foreach($details as $det)
                                                        @if(get_student_borrowed_books($det)->bor_status == 0)
                                                        <tr>
                                                            <td class="text-center">{{ get_student_borrowed_books($det)->stud_firstname }} {{get_student_borrowed_books($det)->stud_lastname }} <br> ({{ get_student_borrowed_books($det)->stud_number }})</td>
                                                            <td class="text-center">
                                                                @foreach(get_isbn($det) as $book_info)
                                                                    ({{ $book_info->book_accession }}) {{ $book_info->book_title }} <br>
                                                                @endforeach

                                                            </td>
                                                            <td class="text-center">{{ date('F d, Y (l)', strtotime(get_student_borrowed_books($det)->datetime_borrowed)) }} <br>
                                                                {{ date('F d, Y (l)', strtotime(get_student_borrowed_books($det)->datetime_returned)) }}
                                                            </td>
                                                            <td class="text-center">
                                                                @if(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) == date('Y-m-d') && get_student_borrowed_books($det)->bor_status == 0)
                                                                <small class="badge badge-info">Due Today</small>
                                                                @elseif(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) > date('Y-m-d') && get_student_borrowed_books($det)->bor_status == 0)
                                                                <small class="badge badge-warning">Pending</small>
                                                                @elseif(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) < date('Y-m-d') && get_student_borrowed_books($det)->bor_status == 0)
                                                                    <small class="badge badge-danger">Overdue</small>  
                                                                @endif
                                                            </td>
                                                            <td class="text-center">
                                                                <a href="{{ url('/transaction/details/' . b_encode($det, session('usr_id'))) }}" type="button" class="btn btn-sm btn-primary"> <i class="fa fa-eye"></i> </a>
                                                            </td>
                                                        </tr>
                                                         @endif
                                                      @endforeach
                                                  @endif

                                                    {{-- search by book isbn/title --}}
                                                    @if(session('filter') == 5)
                                                        @foreach($details as $det)
                                                            @if(get_student_borrowed_books($det)->bor_status == 0)
                                                                <tr>
                                                                    <td class="text-center">{{ get_student_borrowed_books($det)->stud_firstname }} {{get_student_borrowed_books($det)->stud_lastname }} <br> ({{ get_student_borrowed_books($det)->stud_number }})</td>
                                                                    <td class="text-center">
                                                                        @foreach(get_isbn($det) as $book_info)
                                                                            ({{ $book_info->book_accession }}) {{ $book_info->book_title }} <br>
                                                                        @endforeach

                                                                    </td>
                                                                    <td class="text-center">{{ date('F d, Y (l)', strtotime(get_student_borrowed_books($det)->datetime_borrowed)) }} <br>
                                                                        {{ date('F d, Y (l)', strtotime(get_student_borrowed_books($det)->datetime_returned)) }}
                                                                    </td>
                                                                    <td class="text-center">
                                                                        @if(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) == date('Y-m-d') && get_student_borrowed_books($det)->bor_status == 0)
                                                                        <small class="badge badge-info">Due Today</small>
                                                                        @elseif(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) > date('Y-m-d') && get_student_borrowed_books($det)->bor_status == 0)
                                                                        <small class="badge badge-warning">Pending</small>
                                                                        @elseif(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) < date('Y-m-d') && get_student_borrowed_books($det)->bor_status == 0)
                                                                            <small class="badge badge-danger">Overdue</small>  
                                                                        @endif
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <a href="{{ url('/transaction/details/' . b_encode($det, session('usr_id'))) }}" type="button" class="btn btn-sm btn-primary"> <i class="fa fa-eye"></i> </a>
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    @endif

                                                    {{-- search all --}}
                                                    @if(session('filter') == 6)
                                                        @foreach($all_transactions as $det)
                                                            @if(get_student_borrowed_books($det) && get_student_borrowed_books($det)->bor_status == 0)
                                                                <tr>
                                                                    <td class="text-center">{{ get_student_borrowed_books($det)->stud_firstname }} {{get_student_borrowed_books($det)->stud_lastname }} <br> ({{ get_student_borrowed_books($det)->stud_number }})</td>
                                                                    <td class="text-center">
                                                                        @foreach(get_isbn($det) as $book_info)
                                                                            ({{ $book_info->book_accession }}) {{ $book_info->book_title }} <br>
                                                                        @endforeach

                                                                    </td>
                                                                    <td class="text-center">{{ date('F d, Y (l)', strtotime(get_student_borrowed_books($det)->datetime_borrowed)) }} <br>
                                                                        {{ date('F d, Y (l)', strtotime(get_student_borrowed_books($det)->datetime_returned)) }}
                                                                    </td>
                                                                    <td class="text-center">
                                                                        @if(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) == date('Y-m-d') && get_student_borrowed_books($det)->bor_status == 0)
                                                                        <small class="badge badge-info">Due Today</small>
                                                                        @elseif(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) > date('Y-m-d') && get_student_borrowed_books($det)->bor_status == 0)
                                                                        <small class="badge badge-warning">Pending</small>
                                                                        @elseif(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) < date('Y-m-d') && get_student_borrowed_books($det)->bor_status == 0)
                                                                            <small class="badge badge-danger">Overdue</small>  
                                                                        @endif
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <a href="{{ url('/transaction/details/' . b_encode($det, session('usr_id'))) }}" type="button" class="btn btn-sm btn-primary"> <i class="fa fa-eye"></i> </a>
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                @endif

                                                      
                                            </tbody>
                                        </table>
                                    </div>
                                 </div>
                          </div>
                      </div>
                  </div>
                  
            </div>
          
          </div>
        {{-- <div class="container-fluid">
            @if(session('info') != null)
                <a href="{{ url('/transaction/clear/search') }}" class="btn btn-danger mb-3"><i class="fa fa-times"></i> Remove Filter</em> </a>
            @endif
          <div class="row">
                <div class="col-md-12">
                    <div class="card card-dark">
                        <div class="card-header">
                          <h3 class="card-title">List of Issued Books</h3>
                        </div>
                          <div class="card-body">
                            <div class="table-responsive">
                                <table id="sample9" style="width:100%" class="table table-hover table-striped table-sm">
                                    <thead>
                                        <th>Borrower</th>
                                        <th>Book ISBN</th>
                                        <th>Date Borrowed</th>
                                        <th>Date Return</th>
                                        <th>Remarks</th>
                                        <th>Status</th>
                                        <th>Option</th>
                                    </thead>
                                    <tbody>
                                           @foreach($borrowed as $bor)
                                            <tr>
                                                    <td>{{ $bor->stud_firstname }} {{ $bor->stud_lastname }}</td>
                                                    <td>
                                                        @foreach(get_borrowed_books_details($bor->bor_id) as $book)
                                                            <small>{{$book->book_isbn}}</small><br>
                                                        @endforeach
                                                    </td>
                                                    <td>{{ date('F d, Y H:i:s', strtotime($bor->datetime_borrowed)) }}</td>
                                                    <td>{{ date('F d, Y H:i:s', strtotime($bor->datetime_returned)) }}</td>
                                                    <td>{{ $bor->bor_borrow_remarks }}</td>
                                                    <td>
                                                        @if($bor->bor_status == 0 && $bor->datetime_returned > date('Y-m-d h:i:s'))
                                                            <small class="badge badge-info"><i></i> Issued</small>
                                                        @else
                                                            <small class="badge badge-danger"><i></i> Overdue</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ url('/transaction/details/' . b_encode($bor->bor_id, session('usr_id'))) }}" type="button" class="btn btn-sm btn-primary"> <i class="fa fa-eye"></i> View</a>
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
        </div> --}}
      </section>
@endsection