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

        var search_book_result = <?php echo json_encode($copies); ?>;
        var list_data = [];
        search_book_result.forEach(element => {
            list_data += '<option> ' + element.book_id + '</option>'
        });

        if (list_data.length > 0) {
            $(list_of_copies).modal('show');
        }

        $(".select_all").prop("checked", false);
        $(".select_all").change(function() {
            if ($(this).is(":checked")) {
                $(".generate_all_qr").prop("checked", true);
            } else {
                $(".generate_all_qr").prop("checked", false);
            }
        });
     
        function checkCheckboxes() {
            if (!$('.select_all').is(':checked') && !$('.generate_all_qr').is(':checked')) {
                $('.genQR').prop('disabled', true);
            } else {
                $('.genQR').prop('disabled', false);
            }
        }

        $('.select_all, .generate_all_qr').on('change', checkCheckboxes);
        checkCheckboxes();

    });
</script>

 <style>
    .overlay {
        position: fixed;
        top: 120;
        right: -100%;
        width: 85%;
        height: 80%;
        background: #fff;
        display: flex;
        transition: right 0.10s ease-in-out;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
        z-index: 1999;
    }

    .overlay-content {
        background: white;
        padding: 40px;
        width: 800%;
        align-items: center;
        border-radius: 10px;
    }

    .overlay.active {
        right: 0;
    }

    .closeOverlay {
        width: 30px;
        height: 30px;
        background: #cb0c9f;
        color: #fff;
        border: none;
        margin-top: -30px;
        margin-left: -30px;
        border-radius: 50%;
        font-size: 15px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        padding-bottom: 3px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    .dataTable-info{
        display: none;
    }

    .paginate_button{
        display: none;
    }

    p.small.text-muted {
        font-size: 13px;
        padding-left: 20px !important;
    }

    .pagination{
        // font-size: 10px;
        margin-top: -25px !important;
        justify-content: end;
        
    }
</style>

    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                href="{{ url('/library', [get_school_abbr(session('school_id'))]) }}">Home</a></li>
                        <li class="breadcrumb-item active">Library Resources</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <form method="post" action="{{ url('/resources/filter') }}">
                        {{ csrf_field() }}
                        <div class="card">
                            <div class="card-header text-dark">
                                Library
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="title">Accession/ Call / ISBN / ISSN / Title Keyword <small class="text-danger">(For QR scanning, make sure to click on the field first.)</small><i
                                                style="color:red;">*</i></label>
                                                <input class="form-control keyword" type="text" id="searchFor" name="search_title"
                                                value="{{ session('filter_text') }}" autocomplete="off"
                                                placeholder="Search for ..." />
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="mat_id">Material Type</label>
                                            <select class="custom-select" class="mat_id" name="mat_id">
                                                <option value="0">All</option>
                                                @foreach (get_material_type() as $mat)
                                                    <option value="{{ $mat->id }}">{{ $mat->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="mat_id">Category</label>
                                            <select class="custom-select" class="cat_id" name="cat_id">
                                                <option value="0">All</option>
                                                @foreach (get_category() as $cat)
                                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="subloc_">Sublocation</label>
                                            <select class="custom-select" class="subloc_id" name="subloc_id"
                                                @if (count(get_sublocation_per_location()) == 0) disabled @endif>
                                                @if (count(get_sublocation_per_location()) == 0)
                                                    <option value="none" selected>None</option>
                                                @endif
                                                <option value="0">All</option>
                                                @foreach (get_sublocation_per_location() as $subloc)
                                                    <option value="{{ $subloc->id }}">{{ $subloc->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3" style="margin-top: 32px">
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-info " style="width: 240px"><span
                                                    class="fa fa-search"></span> Search</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="container-fluid">
         
            <div class="card">
                <div class="card-header">
                    @if (session('filtered') == 1)
                        <a type="button" href="{{ url('/resources/manage') }}"
                            class="btn btn-danger btn-sm text-light"><span class="fas fa-times"></span> Remove Filter</a>
                        <a type="button" href="{{ url('resources/add/new') }}"
                            class="btn btn-primary btn-sm text-light float-right"><span class="fas fa-plus"></span> Add New
                            Material</a>
                    @else
                        <div class="row">
                            <div class="col-md-5 mt-1">
                                Library Materials
                            </div>
                            <div class="col-md-7">
                                <a type="button" href="{{ url('resources/add/new') }}"
                                    class="btn btn-primary btn-sm text-light float-right"><span class="fas fa-plus"></span>
                                    Add New Material</a>
                            </div>
                        </div>
                    @endif
                </div>
                <form action="{{ url('/generate/book-qr') }}" method="POST">
                    {{ csrf_field() }}
                <div class="card-body">
                    <div class="row">
                        <div class="table-responsive">
                            <table id="example2" style="width:100%"
                                class="table table-hover table-striped table-sm dt-responsive nowrap">
                                <thead>
                                    <th>
                                        <input type="checkbox" name="generate_all_qr" class="select_all" value="1"> Select All
                                    </th>
                                        <th>Call Number</th>
                                        <th>ISBN / ISSN</th>
                                 
                                    <th>Title</th>
                                    @if (session('school_id') == 6)
                                        <th>Author/s</th>
                                    @endif
                                    <th class="text-center">Manage</th>
                                </thead>
                                <tbody>
                                    @if (session('filtered') != 1)
                                        @foreach ($resources as $res)
                                            <tr>
                                                <td>
                                                    <input type="checkbox" class="generate_all_qr" name="generate_qr[]"
                                                        value="{{ $res->bl_id }}">
                                                </td>
                                                @php $i = 1; @endphp
                                                    <td style="width: 10% !important">
                                                        @foreach (get_all_call_number($res->book_id) as $acc)
                                                            {{ $acc }} @if ($i != count(get_all_call_number($res->book_id)))
                                                                ,
                                                            @endif
                                                            <br>
                                                            @php $i = $i + 1; @endphp
                                                        @endforeach
                                                    </td>
                                                    <td>{{ $res->book_isbn }}</td>
                                                <td>{{ $res->book_title }}</td>
                                                @if (session('school_id') == 6)
                                                    <td>
                                                        @foreach (get_authors(get_details($res->bl_id)->book_id) as $auth)
                                                            {{ $auth->ba_name }} <br>
                                                        @endforeach
                                                    </td>
                                                @endif
                                                <td class="text-center">
                                                {{--    <a @if (get_total_copies($res->book_id) != 0) href="{{ url('resources/view/copies/' . b_encode($res->book_id, session('usr_id'))) }}" title="View Available Copies" @else title="No Available Copies" @endif
                                                        class="btn btn-info btn-sm text-light mr-3 mb-2"><span
                                                            class="fa fa-eye fa-fw"></span></a>--}}
                                                    <a href="{{ url('resources/book/status/' . b_encode($res->book_status, session('usr_id')) . '/' . b_encode($res->book_id, session('usr_id'))) }}"
                                                        @if ($res->book_status == 1) class="btn btn-success btn-sm mr-3 mb-2"><span class="fa fa-toggle-on fa-fw"></span></a>
                                                    @else
                                                        class="btn btn-danger btn-sm mr-3 mb-2"><span class="fa fa-toggle-off fa-fw"></span></a> @endif
                                                        <a
                                                        href="{{ url('resources/view/update/' . b_encode($res->book_id, session('usr_id'))) }}"
                                                        class="btn btn-warning btn-sm text-light mr-3 mb-2"><span
                                                            class="fa fa-edit fa-fw"></span></a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        @foreach ($filtered_resources as $filtered_res)
                                            <tr>
                                                <td>
                                                    <input type="checkbox" class="generate_all_qr" name="generate_qr[]"
                                                        value="{{ get_details($filtered_res)->bl_id }}">
                                                </td>
                                                @php $i = 1; @endphp
                                                    <td style="width: 10% !important">
                                                        @foreach (get_all_call_number(get_details($filtered_res)->book_id) as $acc)
                                                            {{ $acc }} @if ($i != count(get_all_call_number(get_details($filtered_res)->book_id)))
                                                                ,
                                                            @endif
                                                            <br>
                                                            @php $i = $i + 1; @endphp
                                                        @endforeach
                                                    </td>
                                                <td>{{ get_details($filtered_res)->book_isbn }}</td>
                                                <td>{{ get_details($filtered_res)->book_title }}</td>
                                                @if (session('school_id') == 6)
                                                    <td>
                                                        @foreach (get_authors(get_details($filtered_res)->book_id) as $auth)
                                                            {{ $auth->ba_name }} <br>
                                                        @endforeach
                                                    </td>
                                                @endif
                                                <td class="text-center">
                                                  {{--  <a @if (get_total_copies(get_details($filtered_res)->book_id) != 0) href="{{ url('resources/view/copies/' . b_encode(get_details($filtered_res)->book_id, session('usr_id'))) }}" title="View Available Copies" @else title="No Available Copies" @endif
                                                        class="btn btn-info btn-sm text-light mr-3 mb-2"><span
                                                            class="fa fa-eye fa-fw"></span></a>--}}
                                                    <a href="{{ url('resources/book/status/' . b_encode(get_details($filtered_res)->book_status, session('usr_id')) . '/' . b_encode(get_details($filtered_res)->book_id, session('usr_id'))) }}"
                                                        @if (get_details($filtered_res)->book_status == 1) class="btn btn-success btn-sm mr-3 mb-2"><span class="fa fa-toggle-on fa-fw"></span></a>
                                                    @else
                                                        class="btn btn-danger btn-sm mr-3 mb-2"><span class="fa fa-toggle-off fa-fw"></span></a> @endif
                                                        <a
                                                        href="{{ url('resources/view/update/' . b_encode(get_details($filtered_res)->book_id, session('usr_id'))) }}"
                                                        class="btn btn-warning btn-sm text-light mr-3 mb-2"><span
                                                            class="fa fa-edit fa-fw"></span></a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                            @if (session('filtered') != 1)
                                {{ $resources->links('pagination::bootstrap-4') }}
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                                <button type="submit" target="_blank"  rel="noopener"
                        formtarget="_blank" class="btn btn-info genQR"><i
                                class="fa fa-qrcode"></i> Generate QR </button>
                    </div>
                </form>
            </div>
     
        </div>
    </section>

    <div id="list_of_copies" class="modal fade" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content ">
                <div class="modal-header bg-info m-0">
                    Available Copies
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive pt-4">
                                    <table id="" style="width:100%"
                                        class="table table-bordered table-hover table-sm">
                                        <thead>
                                            <th class="text-center" style="width: 10%">Accession No.</th>
                                            <th class="text-center" style="width: 10%">Copy No.</th>
                                            <th class="text-center" style="width: 10%">Call Number</th>
                                            <th class="text-center" style="width: 10%">Volume</th>
                                            {{--    @if (session('school_id') == 6) --}}

                                            {{--  @else
                                        <th class="text-center" style="width: 10%">ISBN</th>
                                        @endif --}}
                                            <th class="text-center" style="width: 15%">Sublocation</th>
                                            <th class="text-center">Title</th>
                                            <th class="text-center" style="width: 10%">Qty</th>
                                        </thead>
                                        <tbody>
                                            @foreach ($copies as $copy)
                                                <tr>
                                                    <td class="text-center">{{ $copy->book_accession }}</td>
                                                    <td class="text-center">{{ $copy->bl_copy_no }}</td>
                                                    <td class="text-center">{{ $copy->book_call_num }}</td>
                                                    <td class="text-center">{{ $copy->bl_volume }}</td>
                                                    {{-- 
                                                @if (session('school_id') == 6)
                                                <td class="text-center">{{ $copy->bl_copy_no }}</td>
                                                @else
                                                <td class="text-center">{{ $copy->book_isbn }}</td>
                                                @endif    
                                                --}}
                                                    <td class="text-center">{{ $copy->subloc_name }}</td>
                                                    <td class="text-center">{{ $copy->book_title }}</td>
                                                    <td class="text-center">{{ $copy->bl_available_quantity }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a type="button" href="{{ url('/resources/close/view-copies') }}"
                        class="btn btn-info mr-auto btn-sm" id="myButton"> <i class="fa fa-times"></i> Close </a>
                </div>
                </form>
            </div>
        </div>
    </div>

@endsection
