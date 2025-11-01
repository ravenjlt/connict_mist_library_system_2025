@extends('templates.layouts.main')
@section('content')
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
    <script>
        $(window).on('load', function() {
            $(system_updates).modal('show');
            $('.close').click(function() {
                $(system_updates).modal('hide');
            })
        });
    </script>

    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Dashboard</h1>
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-danger elevation-1"><a href="{{ url('/resources/manage') }}"><i
                                    class="fas fa-book"></i></a></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Materials</span>
                            <span class="info-box-number">
                                <h5 class="font-weight-bold">{{ total_resources() }} |
                                    {{ count(total_resources_title_only()) }}</h5>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3">
                        <span class="info-box-icon bg-success elevation-1"><a
                                href="{{ url('/transaction/list/borrowed') }}"><i
                                    class="fas fa-solid fa-calendar-day"></i></a></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Borrowed Materials</span>
                            <span class="info-box-number">
                                <h5 class="font-weight-bold">{{ total_unreturned() }}</h5>
                            </span>
                        </div>
                    </div>
                </div>
                {{-- <div class="clearfix hidden-md-up"></div> --}}
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3">
                        <span class="info-box-icon bg-info elevation-1"><a href="{{ url('/transaction/history') }}"><i
                                    class="fas fa-calendar-check"></i></a></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Returned Today</span>
                            <span class="info-box-number">
                                <h5 class="font-weight-bold">{{ total_return_today() }}</h5>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3">
                        <span class="info-box-icon bg-primary elevation-1"><a href="{{ url('/transaction/history') }}"><i
                                    class="fas fa-users"></i></a></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Registered Users</span>
                            <span class="info-box-number">
                                <h5 class="font-weight-bold">{{ total_registered_students() }}</h5>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h6 class="text-bold mt-2 float-left">Items Due Today</h6>
                    @if (count($return_today) > 0)
                        <a type="button" href="{{ url('/transaction/send/bulk-notifications') }}"
                            class="btn btn-sm btn-success float-right"><i class="fa fa-paper-plane"></i> Send
                            Notification</a>
                    @endif
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 text-center"></div>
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
                            @foreach ($return_today as $det)
                                @if (get_student_borrowed_books($det)->bor_status == 0)
                                    <tr>
                                        <td class="text-center">{{ get_student_borrowed_books($det)->stud_firstname }}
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
                                            @elseif(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) > date('Y-m-d') &&
                                                    get_student_borrowed_books($det)->bor_status == 0)
                                                <small class="badge badge-warning"> Pending</small>
                                            @elseif(date('Y-m-d', strtotime(get_student_borrowed_books($det)->datetime_returned)) < date('Y-m-d') &&
                                                    get_student_borrowed_books($det)->bor_status == 0)
                                                <small class="badge badge-danger"> Overdue</small>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ url('/transaction/details/' . b_encode($det, session('usr_id'))) }}"
                                                type="button" class="btn btn-sm btn-info"> <i class="fa fa-eye"></i> </a>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    @if (session('school_id') == 6)
    <div id="system_updates" class="modal fade" style="" data-backdrop="static" and data-keyboard="false">
      <div class="modal-dialog" role="document">
          <div class="modal-content">
              <div class="modal-header bg-danger">
                  <span class="text-light">RECENT SYSTEM UPDATES</span>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
              </div>
              <div class="modal-body p-4">
                <div class="row">
                  <div class="col-md-12">
                      <small class="badge badge-danger">April 18, 2023</small>
                      <p class="text-bold">Charts</p>
                      <ul>
                        <li>Statistics of top borrowers</li>
                    </ul>
                      <p class="text-bold">Adding of materials</p>
                      <ul>
                          <li>Can set multiple departments</li>
                      </ul>
                      <p class="text-bold">Borrowing of Materials</p>
                      <ul>
                          <li>Limit one (1) book per category/transaction</li>
                      </ul>
                  </div>
                 
                </div>
              </div>
          </div>
      </div> 
    </div>
  @endif

    {{-- @if (session('school_id') == 3)
    <div id="system_updates" class="modal fade" style="" data-backdrop="static" and data-keyboard="false">
      <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
              <div class="modal-header bg-danger">
                  <span class="text-light">RECENT SYSTEM UPDATES</span>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
              </div>
              <div class="modal-body p-4">
                <div class="row">
                  <div class="col-md-12">
                      <small class="badge badge-danger">January 16, 2023</small>
                      <p class="text-bold">ADDING OF USERS (STUDENTS NOT ENROLLED IN SIMS AND FACULTY/STAFF)</p>
                      <ul>
                          <li>Borrowers->Register->Add New Borrower</li>
                      </ul>
                      <p class="text-bold">VIEW ALL ENCODED TITLES</p>
                      <ul>
                          <li>Materials-> View Materials -> View All Titles</li>
                      </ul>
                      <p class="text-bold">COPY NUMBER FIELD</p>
                  </div>
                 
                </div>
              </div>
          </div>
      </div> 
    </div>
  @endif --}}
@endsection

{{-- <div class="col-md-12">
                      <small class="badge badge-warning">November 16, 2022</small>
                      @if (session('school_id') == 3)
                        <h5><strong>STUDENT REGISTRATION (CONNECTED TO SIMS)</strong></h5>
                        <ul>
                          <li>Admin can register students from SIMS to Library.</li>
                          <ol>
                            <li>Go to Students</li>
                            <li>Click Register Student</li>
                            <li>Search student using ID number or surname</li>
                            <li> Click the <i class="fa fa-plus text-danger"></i> button to add student to library. Click <i class="fa fa-eye text-primary"></i> button to view student details.</li>
                          </ol>
                        </ul>
                      @elseif(session('school_id') == 9 || session('school_id') == 6 || session('school_id') == 10)
                        <h5><strong>STUDENT REGISTRATION (CONNECTED TO LMS)</strong></h5>
                        <ul>
                          <li>Admin can register students from LMS to Library.</li>
                          <ol>
                            <li>Go to Students</li>
                            <li>Click Register Student</li>
                            <li>Search student using ID number or surname</li>
                            <li> Click the <i class="fa fa-plus text-danger"></i> button to add student to library. </li>
                            @if (session('school_id') == 6 || session('school_id') == 10)
                              <li>If <strong>STUDENT IS NOT REGISTERED IN LMS </strong>,click Add New Student</li>
                            @endif
                          </ol>
                        </ul>

                        <h5><strong>ADMIN CAN VIEW CHECKIN/CHECKOUT LOGS</strong></h5>
                        <ul>
                          <li>Click <strong>LOGS</strong> on the side navigation panel under Administrator Module</li>
                        </ul>
                      @endif
                      
                   </div> --}}

{{-- <div class="col-md-12">
                      <small class="badge badge-warning">October 13, 2022</small>
                      <h5><strong>DELETE LIBRARY MATERIALS</strong></h5>
                      <ul>
                        <li>Admin accounts can <strong>DELETE LIBRARY MATERIALS AND THEIR COPIES</strong>.</li>
                      </ul>
                   </div>
                    <div class="col-md-12">
                      <small class="badge badge-warning">October 03, 2022</small>
                      <h5><strong>NEW USER TYPE (Assistant Role)</strong></h5>
                      <ul>
                        <li>Admin can add new <strong>USER</strong> that can only access the <strong> ADDING OF MATERIAL</strong> feature.</li>
                        <li>Go to <strong>system administrator</strong>, add new user and select <strong>assistant</strong> as access.</li>
                      </ul>
                   </div> --}}
{{-- <div class="col-md-12">
                        <small class="badge badge-warning">September 29, 2022</small>
                        <h5><strong>ADDING OF NEW MATERIAL</strong></h5>
                        <ul>
                          <li>Can add material with different accession number and call number at once.</li>
                        </ul>
                      </div>  
                      <div class="col-md-12">
                        <h5><strong>ADDING OF COPIES OF EXISTING MATERIALS</strong></h5>
                        <ul>
                          <li>1. Click view materials in the side panel</li>
                          <li>2. Search the existing material</li>
                          <li>3. In the table <strong>Available Copies</strong>, click <strong>ADD NEW COPY</strong> to add a copy of the material.</li>
                        </ul>
                      </div>  --}}
