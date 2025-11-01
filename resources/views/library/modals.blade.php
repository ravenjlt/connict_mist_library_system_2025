{{-- Add New Sublocation --}}
<div id="add_new_sublocation" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-info">
                Add New Sublocation
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ url('resources/sublocation/add') }}" method="post">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Sublocation Name <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="sublocation_name"
                                            autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-info mr-auto float-right" id="myButton"> <i
                                    class="fa fa-save"></i> Save </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Existing Sublocation --}}
<div id="edit_sublocation" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-warning">
                Update Sublocation
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="{{ url('resources/sublocation/update') }}" method="post">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Sublocation Name <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="subloc_name"
                                            id="subloc_name" value="{{ old('subloc_name', 'subloc_name') }}"
                                            autocomplete="off" required>
                                        <input type="hidden" class="form-control input-lg" name="subloc_id"
                                            id="subloc_id" value="{{ old('subloc_id', 'subloc_id') }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-warning mr-auto float-right" id="myButton"> <i
                                    class="fa fa-file-upload"></i> Save Changes </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Add New Material Type --}}
<div id="add_new_material_type" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-info">
                Add New Material Type
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ url('resources/material_type/add') }}" method="post">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Material Type <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="material_type_name"
                                            autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-info mr-auto float-right" id="myButton"> <i
                                    class="fa fa-save"></i> Save </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Existing Material Type --}}
<div id="edit_material_type" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-warning">
                Update Material Type
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ url('resources/material_type/update') }}" method="post">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Material Type <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="mat_name"
                                            id="mat_name" value="{{ old('mat_name', 'mat_name') }}"
                                            autocomplete="off" required>
                                        <input type="hidden" class="form-control input-lg" name="mat_id"
                                            id="mat_id" value="{{ old('mat_id', 'mat_id') }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-warning mr-auto float-right" id="myButton"> <i
                                    class="fa fa-file-upload"></i> Save Changes </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- add new student --}}
<div id="add_new_student" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-info m-0">
                User Information
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form
                action="
                @if (session('active_sidebar') == 2) {{ url('/transaction/add/borrower') }}
                @elseif(session('active_sidebar') == 8)
                    {{ url('/add/student') }} @endif
            "method="post">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">User Type <i style="color:red;">*</i></label>
                                <select name="type" id="" class="custom-select">
                                    <option value="student">Student</option>
                                    <option value="faculty/staff">Faculty/Staff</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">ID Number <i style="color:red;">*</i></label>
                                <div>
                                    <input type="text" class="form-control input-lg" name="stud_num"
                                        id="stud_num" value="" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">First Name <i style="color:red;">*</i></label>
                                <div>
                                    <input type="text" class="form-control input-lg" name="fname"
                                        id="fname" value="" onkeypress="return /[a-z, -]/i.test(event.key)"
                                        required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Middle Name</label>
                                <div>
                                    <input type="text" class="form-control input-lg" name="mname"
                                        id="mname" value=""
                                        onkeypress="return /[a-z, -]/i.test(event.key)">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Last Name <i style="color:red;">*</i></label>
                                <div>
                                    <input type="text" class="form-control input-lg" name="lname"
                                        id="lname" value="" onkeypress="return /[a-z, -]/i.test(event.key)"
                                        required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">Mobile Number <i style="color:red;">*</i></label>
                                <input type="text" class="form-control input-lg" name="mobile_num"
                                    id="mobile_num" onkeypress="return /[0-9]/i.test(event.key)" minlength="11"
                                    maxlength="11" placeholder="09 ..." value="" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">Email </label>
                                <input type="text" class="form-control input-lg" pattern=".+@gmail\.com"
                                    name="email" id="email" value="">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">Program </label>
                                <input type="text" class="form-control input-lg" name="program" id="program"
                                    value="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Curriculum </label>
                                <input type="text" class="form-control input-lg" name="curriculum"
                                    id="curriculum" value="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Year Level </label>
                                <input type="text" class="form-control input-lg" name="level" id="level"
                                    value="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Sex </label>
                                <select name="sex" id="" class="custom-select">
                                    <option value="Female">Female</option>
                                    <option value="Female">Male</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">Address </label>
                                <input type="text" class="form-control input-lg" name="address" id="address"
                                    value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-info mr-auto" id="myButton"> <i
                                    class="fa fa-save"></i> Save </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- edit existing student --}}
<div id="edit_student" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-warning m-0">
                Update Student Information
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ url('/student/save-changes') }}" method="post">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">ID Number <i style="color:red;">*</i></label>
                                <div>
                                    <input type="hidden" class="form-control input-lg" name="studid"
                                        id="studid" value="">
                                    <input type="text" class="form-control input-lg" name="studnum"
                                        id="studnum" value="" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">First Name <i style="color:red;">*</i></label>
                                <div>
                                    <input type="text" class="form-control input-lg" name="studfname"
                                        id="studfname" value="" onkeypress="return /[a-z, -]/i.test(event.key)"
                                        required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Last Name <i style="color:red;">*</i></label>
                                <div>
                                    <input type="text" class="form-control input-lg" name="studlname"
                                        id="studlname" value="" onkeypress="return /[a-z, -]/i.test(event.key)"
                                        required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">User Type <i style="color:red;">*</i></label>
                                <select name="borrower_type" id="borrower_type" class="custom-select">
                                    <option value="Student">Student</option>
                                    <option value="faculty/staff">Faculty/Staff</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">Address</label>
                                <div>
                                    <input type="text" class="form-control input-lg" name="borrower_address"
                                        id="borrower_address" value="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Mobile Number <i style="color:red;">*</i></label>
                                <div>
                                    <input type="text" class="form-control input-lg" name="studmobile"
                                        id="studmobile" onkeypress="return /[0-9]/i.test(event.key)" minlength="10"
                                        maxlength="10" placeholder="Start with 9" value="" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Email</label>
                                <div>
                                    <input type="text" class="form-control input-lg" pattern=".+@gmail\.com"
                                        name="student_email" id="student_email" value="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Sex</label>
                                <select class="custom-select" id="borrower_sex" name="borrower_sex">
                                    <option value="Female">Female</option>
                                    <option value="Male">Male</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">Program</label>
                                <div>
                                    <input type="text" class="form-control input-lg" name="borrower_program"
                                        id="borrower_program" value="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">Curriculum</label>
                                <div>
                                    <input type="text" class="form-control input-lg" name="borrower_curr"
                                        id="borrower_curr" value="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">Year Level</label>
                                <div>
                                    <input type="text" class="form-control input-lg" name="borrower_level"
                                        id="borrower_level" value="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-warning mr-auto" id="myButton"> <i
                                    class="fa fa-save"></i> Save Changes </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- View List of Available Books --}}
<div id="list_of_books" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-info m-0">
                Available Resources
                {{-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button> --}}
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive pt-4">
                                <table id="" style="width:100%"
                                    class="table table-bordered table-hover table-sm">
                                    <thead>
                                        <th class="text-center " style="width: 10%">Accession No.</th>
                                        <th class="text-center " style="width: 15%">Call Number</th>
                                        <th class="text-center " style="width: 15%">Copy No.</th>
                                        <th class="text-center " style="width: 15%">Volume</th>
                                        {{-- <th class="text-center " style="width: 10%">Book ISBN</th> --}}
                                        <th class="text-center">Title</th>
                                        <th class="text-center">Copies Available</th>
                                        <th class="text-center" style="width: 20%">Option</th>
                                    </thead>
                                    <tbody>
                                        @foreach ($book as $info)
                                            @if ($info->book_status == 1)
                                                <tr>
                                                    <td class="text-center">{{ $info->book_accession }}</td>
                                                    <td class="text-center">{{ $info->book_call_num }}</td>
                                                    <td class="text-center">{{ $info->bl_copy_no }}</td>
                                                    <td class="text-center">{{ $info->bl_volume }}</td>
                                                    {{-- <td class="text-center">{{ $info->book_isbn }}</td> --}}
                                                    <td>{{ $info->book_title }}</td>
                                                    <td class="text-center" style="width: 12px">
                                                        {{ $info->bl_available_quantity }} [ of
                                                        {{ $info->bl_quantity }} ]</td>
                                                    <td class="text-center">
                                                        @if ($info->bl_available_quantity > 0)
                                                            <a type="button"
                                                                href="{{ url('/transaction/borrow/add/list/' . b_encode($info->bl_id, session('usr_id'))) }}"
                                                                class="btn btn-sm btn-success"> Add to List</a>
                                                        @else
                                                            <button class="btn btn-sm btn-success" disabled> Add to
                                                                List</a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @elseif($info->book_status == 0)
                                                <tr>
                                                    <td colspan="4">
                                                        <h6 class="pt-3 text-center" style="height: 50px"> <i
                                                                class="fa fa-ban text-danger"></i> No Records Available
                                                        </h6>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <a type="button" href="{{ url('/transaction/close') }}" class="btn btn-info mr-auto btn-sm"
                    id="myButton"> <i class="fa fa-times"></i> Close </a>
            </div>
        </div>
    </div>
</div>

{{-- View List of Unreturned Items/Borrower --}}
<div id="list_unreturned" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-danger m-0">
                Unreturned Resources
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive pt-4">
                                <table id="" style="width:100%"
                                    class="table table-bordered table-hover table-sm">
                                    <thead>
                                        <th class="text-center" style="width: 5%">#</th>
                                        <th class="text-center " style="width: 15%">Accession No.</th>
                                        <th class="text-center">Title</th>
                                        <th class="text-center" style="width: 15%">Date Issued</th>
                                        <th class="text-center" style="width: 15%">Return Date</th>
                                        <th class="text-center" style="width: 7%">Status</th>
                                    </thead>
                                    <tbody>
                                        @php $count = 1; @endphp
                                        @foreach (has_unreturned(session('stud_id')) as $books)
                                            <tr>
                                                <td class="text-center">{{ $count }}</td>
                                                <td class="text-center">{{ $books->book_accession }}</td>
                                                <td>{{ $books->book_title }}</td>
                                                <td class="text-center">
                                                    {{ date('F d, Y (l)', strtotime($books->datetime_borrowed)) }}</td>
                                                <td class="text-center">
                                                    {{ date('F d, Y (l)', strtotime($books->datetime_returned)) }}</td>
                                                <td class="text-center">
                                                    @if (date('Y-m-d', strtotime($books->datetime_returned)) == date('Y-m-d') && $books->bor_status == 0)
                                                        <small class="badge badge-info"> Due Today</small>
                                                    @elseif(date('Y-m-d', strtotime($books->datetime_returned)) > date('Y-m-d') && $books->bor_status == 0)
                                                        <small class="badge badge-warning"> Pending</small>
                                                    @elseif(date('Y-m-d', strtotime($books->datetime_returned)) < date('Y-m-d') && $books->bor_status == 0)
                                                        <small class="badge badge-danger"> Overdue</small>
                                                    @endif
                                                </td>
                                            </tr>
                                            @php $count = $count + 1; @endphp
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <a type="button" href="{{ url('/transaction/close') }}" class="btn btn-danger mr-auto btn-sm"
                    id="myButton"> <i class="fa fa-times"></i> Close </a>
            </div>
        </div>
    </div>
</div>


{{-- add new penalty --}}
<div id="add_new_penalty" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-info m-0">
                New Penalty
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ url('/resources/add/penalty') }}" method="post">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Name <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="add_pen_name"
                                            id="add_pen_name" value="" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Amount</label>
                                    <div>
                                        <input type="number" class="form-control input-lg" name="add_pen_amount"
                                            id="add_pen_amount" value="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-info mr-auto" id="myButton"> <i
                                    class="fa fa-save"></i> Save Changes </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- edit existing penalty --}}
<div id="edit_penalty" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-warning m-0">
                Update Penalty
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ url('/resources/penalty/save-changes') }}" method="post">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Name <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="hidden" class="form-control input-lg" name="edit_pen_id"
                                            id="edit_pen_id" value="" required>
                                        <input type="text" class="form-control input-lg" name="edit_pen_name"
                                            id="edit_pen_name" value="" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Amount <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="number" class="form-control input-lg" name="edit_pen_amount"
                                            id="edit_pen_amount" value="" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-warning mr-auto" id="myButton"> <i
                                    class="fa fa-save"></i> Save Changes </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- add new administrator --}}
<div id="add_new_admin" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-info m-0">
                User Information
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ url('/admin/add') }}" method="post">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">First Name <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="new_admin_fname"
                                            id="new_admin_fname" value="" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Middle Name</label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="new_admin_mname"
                                            id="new_admin_mname" value="">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Last Name <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="new_admin_lname"
                                            id="new_admin_lname" value=""
                                            onkeypress="return /[a-z, -]/i.test(event.key)" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Ext Name </label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="new_admin_extname"
                                            id="new_admin_extname" value="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label">Gender <i style="color:red;">*</i></label>
                                    <div>
                                        <select name="new_admin_gender" class="custom-select" id="">
                                            <option value="Female">Female</option>
                                            <option value="Male">Male</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label">Mobile Number <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="number" class="form-control input-lg" name="new_admin_mobile"
                                            id="new_admin_mobile" onkeypress="return /[0-9]/i.test(event.key)"
                                            minlength="11" maxlength="11" placeholder="Start with 09" value=""
                                            required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label class="control-label">Email <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="text" class="form-control input-lg"
                                            name="new_admin_email" id="new_admin_email" value="" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Access <i style="color:red;">*</i></label>
                                    <div>
                                        <select class="custom-select" name="new_admin_access" id="">
                                            <option value="1">Admin</option>
                                            <option value="2">Assistant</option>
                                            {{-- <option value="3">Personnel</option> --}}
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-info mr-auto" id="myButton"> <i
                                    class="fa fa-save"></i> Save </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- edit existing admin --}}
<div id="edit_admin" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-warning m-0">
                Update User Information
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ url('/admin/edit/save-changes') }}" method="post">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">First Name <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="hidden" class="form-control input-lg" name="edit_admin_id"
                                            id="edit_admin_id" value="" required>
                                        <input type="text" class="form-control input-lg" name="edit_admin_fname"
                                            id="edit_admin_fname" value="" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Middle Name</label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="edit_admin_mname"
                                            id="edit_admin_mname" value=""
                                            onkeypress="return /[a-z, -]/i.test(event.key)">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Last Name <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="edit_admin_lname"
                                            id="edit_admin_lname" value=""
                                            onkeypress="return /[a-z, -]/i.test(event.key)" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Ext Name</label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="edit_admin_extname"
                                            id="edit_admin_extname" value="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label">Gender <i style="color:red;">*</i></label>
                                    <div>
                                        <select name="edit_admin_gender" class="custom-select"
                                            id="edit_admin_gender">
                                            <option value="Female">Female</option>
                                            <option value="Male">Male</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label">Mobile Number <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="edit_admin_mobile"
                                            id="edit_admin_mobile" onkeypress="return /[0-9]/i.test(event.key)"
                                            minlength="11" maxlength="11" placeholder="09 ..." value=""
                                            required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label class="control-label">Email </label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="edit_admin_email"
                                            id="edit_admin_email" value="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Access <i style="color:red;">*</i></label>
                                    <div>
                                        <select class="custom-select" name="edit_admin_access"
                                            id="edit_admin_access">
                                            <option value="1">Admin</option>
                                            <option value="2">Assistant</option>
                                            <option value="3">Personnel</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-warning mr-auto" id="myButton"> <i
                                    class="fa fa-save"></i> Save Changes </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Add New Category --}}
<div id="add_new_category" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-info">
                Add New Category
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ url('resources/category/add') }}" method="post">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Category <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="new_category"
                                            autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-info mr-auto float-right" id="myButton"> <i
                                    class="fa fa-save"></i> Save </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Existing Category --}}
<div id="edit_category" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-warning">
                Update Category
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ url('resources/category/update') }}" method="post">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Category <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="edit_cat_name"
                                            id="cat_name" value="{{ old('subloc_name', 'subloc_name') }}"
                                            autocomplete="off" required>
                                        <input type="hidden" class="form-control input-lg" name="edit_cat_id"
                                            id="cat_id" value="{{ old('subloc_id', 'subloc_id') }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-warning mr-auto" id="myButton"> <i
                                    class="fa fa-save"></i> Save Changes</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Add New Book Copy --}}
<div id="add_book_detail" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-secondary">
                Add New Copy
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ url('resources/material_new_copy/add') }}" method="post">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">Accession No. <i style="color:red;">*</i></label>
                                <div>
                                    <input type="text" class="form-control input-lg" name="add_bl_accession"
                                        autocomplete="off" required>
                                    <input type="hidden" class="form-control input-lg" name="add_book_id"
                                        id="add_book_id">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">Call No. <i style="color:red;">*</i></label>
                                <div>
                                    <input type="text" class="form-control input-lg" name="add_bl_call_num"
                                        autocomplete="off" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">Volume</label>
                                <div>
                                    <input type="text" class="form-control input-lg" name="add_bl_volume"
                                        autocomplete="off">
                                </div>
                            </div>
                        </div>
                        {{-- @if (session('school_id') == 6) --}}
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">Copy No. </label>
                                <select name="add_copy_no" class="custom-select">
                                    <option value="" hidden>Select Copy No.</option>
                                    @for ($i = 1; $i <= 500; $i++)
                                        <option value="C{{ $i }}">C{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                        {{-- @endif --}}
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">Sublocation<i style="color:red;">*</i></label>
                                <select name="add_subloc_id" class="custom-select" required
                                    @if (count(get_sublocation_per_location()) == 0) disabled @endif>
                                    {{--  <option value="" hidden>Select Sublocation</option> --}}
                                    @foreach (get_sublocation_per_location() as $subl)
                                        <option value="{{ $subl->id }}">{{ $subl->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">Quantity<i style="color:red;">*</i></label>
                                <div>
                                    <input type="text" class="form-control input-lg" name="add_qty"
                                        value="1" autocomplete="off" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-secondary mr-auto" id="myButton"> <i
                                    class="fa fa-save"></i> Save </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Existing Book Copy --}}
<div id="edit_book_details" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-warning">
                Update Details
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="{{ url('resources/material-copies/update') }}" method="post">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Accession No. <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="edit_bl_accession"
                                            id="bl_accession" autocomplete="off" required>
                                        <input type="hidden" class="form-control input-lg" name="edit_bl_id"
                                            id="bl_id" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Call No. <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="edit_bl_call_num"
                                            id="bl_call_num" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Volume</label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="edit_bl_volume"
                                            id="bl_volume" autocomplete="off">
                                    </div>
                                </div>
                            </div>
                            {{-- @if (session('school_id') == 6) --}}
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Copy No. </label>
                                    <select name="edit_copy_no" id="bl_copy_no" class="custom-select">
                                        <option value="" hidden>Select Copy No.</option>
                                        @for ($i = 1; $i <= 500; $i++)
                                            <option value="C{{ $i }}">C{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            {{-- @endif --}}
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Sublocation<i style="color:red;">*</i></label>
                                    <select name="bl_subloc_id" class="custom-select" id="bl_subloc_id" required
                                        @if (count(get_sublocation_per_location()) == 0) disabled @endif>
                                        @foreach (get_sublocation_per_location() as $subl)
                                            <option value="{{ $subl->id }}">{{ $subl->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Quantity<i style="color:red;">*</i></label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="edit_qty"
                                            id="bl_qty" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-success mr-auto" id="myButton"> <i
                                    class="fa fa-save"></i> Save Changes </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- View  Student Details From Sims --}}
<div id="view_student" class="modal fade" data-backdrop="static" and data-keyboard="false">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-primary">
                Student Information
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Student ID </label>
                                <div>
                                    <input type="text" class="form-control input-lg" id="student_id" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label class="control-label">Name</label>
                                <div>
                                    <input type="text" class="form-control input-lg" id="fullname" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">Program</label>
                                <div>
                                    <input type="text" class="form-control input-lg" id="course" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Curriculum</label>
                                <div>
                                    <input type="text" class="form-control input-lg" id="curr" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Year Level</label>
                                <div>
                                    <input type="text" class="form-control input-lg" id="yrlevel" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Contact No.</label>
                                <div>
                                    <input type="text" class="form-control input-lg" id="contact_no" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">Email</label>
                                <div>
                                    <input type="text" class="form-control input-lg" id="email_add" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label">Sex</label>
                                <div>
                                    <input type="text" class="form-control input-lg" id="sex" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label">Civil Status</label>
                                <div>
                                    <input type="text" class="form-control input-lg" id="civil_status"
                                        readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">Address</label>
                                <div>
                                    <input type="text" class="form-control input-lg" id="address" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Add New Department --}}
<div id="add_new_department" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-info">
                Add New Department
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ url('resources/department/add') }}" method="post">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Department Name <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="new_department"
                                            autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-info mr-auto float-right" id="myButton"> <i
                                    class="fa fa-save"></i> Save </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Existing Department --}}
<div id="edit_department" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-warning">
                Update Department
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="{{ url('resources/department/update') }}" method="post">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Department Name <i style="color:red;">*</i></label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="dep_name"
                                            id="dep_name" value="{{ old('dep_name', 'dep_name') }}"
                                            autocomplete="off" required>
                                        <input type="hidden" class="form-control input-lg" name="dep_id"
                                            id="dep_id" value="{{ old('dep_id', 'dep_id') }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-warning mr-auto" id="myButton"> <i
                                    class="fa fa-save"></i> Save Changes </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Add New Online Resources --}}
<div id="add_new_online_resources" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-info">
                Online Resource Information
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ url('resources/admin-online-resources/add') }}" method="post">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">Site Name <i style="color:red;">*</i></label>
                                <div>
                                    <input type="text" class="form-control input-lg" name="new_or_name"
                                        autocomplete="off" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">Site URL <i style="color:red;">*</i></label>
                                <div>
                                    <input type="text" class="form-control input-lg" name="new_or_url"
                                        autocomplete="off" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">User ID <small class="badge badge-info">For Subscribed
                                        Databases Only</small></label>
                                <div>
                                    <input type="text" class="form-control input-lg" name="new_or_username"
                                        autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">Password <small class="badge badge-info">For Subscribed
                                        Databases Only</small></label>
                                <div>
                                    <input type="text" class="form-control input-lg" name="new_or_password"
                                        autocomplete="off">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-info mr-auto" id="myButton"> <i
                                    class="fa fa-save"></i> Save </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Existing Online Resources --}}
<div id="edit_online_resources" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-warning">
                Update Online Resource Information
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ url('resources/admin-online-resources/update') }}" method="post">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">Site Name <i style="color:red;">*</i></label>
                                <div>
                                    <input type="text" class="form-control input-lg" name="edit_or_name"
                                        id="edit_or_name" autocomplete="off" required>
                                    <input type="hidden" class="form-control input-lg" name="edit_or_id"
                                        id="edit_or_id" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">Site URL <i style="color:red;">*</i></label>
                                <div>
                                    <input type="text" class="form-control input-lg" name="edit_or_url"
                                        id="edit_or_url" autocomplete="off" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">User ID <small class="badge badge-info">For Subscribed
                                        Databases Only</small></label>
                                <div>
                                    <input type="text" class="form-control input-lg" name="edit_or_username"
                                        id="edit_or_username" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">Password <small class="badge badge-info">For Subscribed
                                        Databases Only</small></label>
                                <div>
                                    <input type="text" class="form-control input-lg" name="edit_or_password"
                                        id="edit_or_password" autocomplete="off">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-warning mr-auto" id="myButton"> <i
                                    class="fa fa-save"></i> Save Changes </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
