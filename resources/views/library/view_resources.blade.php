@extends('templates.layouts.main')
@section('content')
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            var dept = <?php echo json_encode($departments); ?>;

            $('.btn_add_new_copy').click(function() {
                var book_id = $('.add_book_id').val();

                $('#add_book_id').val(book_id).change();
                $(add_book_detail).modal('show');
            });

            $('.edit_book_details').click(function() {
                var data_one = $(this).attr('data_book');
                var res = data_one.split("%$#!");

                $('#bl_id').val(res[0]).change();
                $('#bl_accession').val(res[1]).change();
                $('#bl_call_num').val(res[2]).change();
                $('#bl_copy_no').val(res[3]).change();
                $('#bl_qty').val(res[4]).change();
                $('#bl_subloc_id').val(res[5]).change();
                $('#bl_volume').val(res[6]).change();
                $(edit_book_details).modal('show');
            });

            $('.btn-undo').hide();
            $('.del').hide();

            $('.select2bs4').select2();

            $("#add_author").click(function() {
                var lastField = $("#service_form div:last");
                var intId = (lastField && lastField.length && lastField.data("idx") + 1) || 1;
                var fieldWrapper = $("<div class='row' id=\"field" + intId + "\">");
                fieldWrapper.data("idx", intId);

                var div1 = $(
                    "<div class='col-md-9' style='margin-left: -12px'><input type='text' name='book_author[]' class='form-control'></div>"
                );
                var rButton = $(
                    "<div class='col-md-3'><div class='form-group'><a type=\"button\" class=\"btn btn-danger btn-sm mt-1\" value=\"Remove\" title='Remove Author' /> Remove</a></div></div>"
                );
                rButton.click(function() {
                    $(this).parent().remove();
                });
                var div4 = $("</div>");

                fieldWrapper.append(div1);
                fieldWrapper.append(rButton);

                // console.log(fieldWrapper);
                $("#service_form").append(fieldWrapper);
            });

            $("#add_subject").click(function() {
                var lastField = $("#service_form1 div:last");
                var intId = (lastField && lastField.length && lastField.data("idx") + 1) || 1;
                var fieldWrapper = $("<div class='row' id=\"field" + intId + "\">");
                fieldWrapper.data("idx", intId);

                var div1 = $(
                    "<div class='col-md-9' style='margin-left: -6px'><input type='text' name='book_subject[]' class='form-control'></div>"
                );
                var rButton = $(
                    "<div class='col-md-3'><div class='form-group'><a type=\"button\" class=\"btn btn-danger btn-sm mt-1\" value=\"Remove\" title='Remove Subject' />Remove</a></div></div>"
                );
                rButton.click(function() {
                    $(this).parent().remove();
                });
                var div4 = $("</div>");

                fieldWrapper.append(div1);
                fieldWrapper.append(rButton);

                $("#service_form1").append(fieldWrapper);
            });

            $("#add_editor").click(function() {
                var lastField = $("#service_form2 div:last");
                var intId = (lastField && lastField.length && lastField.data("idx") + 1) || 1;
                var fieldWrapper = $("<div class='row' id=\"field" + intId + "\">");
                fieldWrapper.data("idx", intId);

                var div1 = $(
                    "<div class='col-md-9' style='margin-left: -12px'><input type='text' name='book_editor[]' class='form-control'></div>"
                );
                var rButton = $(
                    "<div class='col-md-3'><div class='form-group'><a type=\"button\" class=\"btn btn-danger btn-sm mt-1\" value=\"Remove\" title='Remove Editor'/>Remove</a></div></div>"
                );
                rButton.click(function() {
                    $(this).parent().remove();
                });
                var div4 = $("</div>");

                fieldWrapper.append(div1);
                fieldWrapper.append(rButton);

                $("#service_form2").append(fieldWrapper);
            });

            $("#add_dep").click(function() {
                var lastField = $("#service_form4 div:last");
                var intId = (lastField && lastField.length && lastField.data("idx") + 1) || 1;
                var fieldWrapper = $("<div class='row' id=\"field" + intId + "\">");
                fieldWrapper.data("idx", intId);


                var list_dept = "";
                dept.forEach(e => {
                    list_dept += '<option value="' + e.dep_id + '"> ' + e.dep_name + '</option>'
                });
                var div1 = $(
                    "<div class='col-md-8'><div class='form-group mb-2' style='margin-left: -14px'><select name='dep_id[]' class='custom-select' required>" +
                    list_dept + "</select></div>");
                var rButton = $(
                    "<div class='col-md-4'><div class='form-group'><a type=\"button\" class=\"btn btn-danger btn-sm mt-1\" value=\"Remove\" title='Remove Editor'/>Remove</a></div></div>"
                );
                rButton.click(function() {
                    $(this).parent().remove();
                });
                var div4 = $("</div>");

                fieldWrapper.append(div1);
                fieldWrapper.append(rButton);

                $("#service_form4").append(fieldWrapper);
            });


            $('.mat_id').val($('.temp_mat_id').val()).change();
            $('.subloc_id').val($('.temp_subloc_id').val()).change();
            $('.cat_id').val($('.temp_cat_id').val()).change();
            $('.dep_id').val($('.temp_dep_id').val()).change();


            $(".check").click(function() {
                var numb = $("#total_authors").val();

                for (var i = 1; i <= numb; i++) {
                    var name = "check" + i;
                    var auth_name = "auth_name" + i;
                    var toremove = [];
                    if ($('.' + name).is(':checked') == true) {
                        $('.' + auth_name).css("text-decoration", "line-through");
                        $('.' + auth_name).css("text-decoration-color", "#Cc0000");


                    } else {
                        $('.' + auth_name).css("text-decoration", "none");
                    }
                }
            });

            $(".check1").click(function() {
                var numb = $("#total_subjects").val();

                for (var i = 1; i <= numb; i++) {
                    var name = "check1" + i;
                    var subj_name = "subj_name" + i;
                    var toremove = [];
                    if ($('.' + name).is(':checked') == true) {
                        $('.' + subj_name).css("text-decoration", "line-through");
                        $('.' + subj_name).css("text-decoration-color", "#Cc0000");
                    } else {
                        $('.' + subj_name).css("text-decoration", "none");
                    }
                }
            });

            $(".check2").click(function() {
                var numb = $("#total_editor").val();

                for (var i = 1; i <= numb; i++) {
                    var name = "check2" + i;
                    var editor = "editor" + i;
                    var toremove = [];
                    if ($('.' + name).is(':checked') == true) {
                        $('.' + editor).css("text-decoration", "line-through");
                        $('.' + editor).css("text-decoration-color", "#Cc0000");
                    } else {
                        $('.' + editor).css("text-decoration", "none");
                    }
                }
            });

            $(".check3").click(function() {
                var numb = $("#total_dep").val();

                for (var i = 1; i <= numb; i++) {
                    var name = "check2" + i;
                    var dept = "dep" + i;
                    var toremove = [];
                    if ($('.' + name).is(':checked') == true) {
                        $('.' + dept).css("text-decoration", "line-through");
                        $('.' + dept).css("text-decoration-color", "#Cc0000");
                    } else {
                        $('.' + dept).css("text-decoration", "none");
                    }
                }
            });

        });
    </script>

    <style>
        .content-edit {
            width: 300px;
        }

        .content-edit:focus {
            outline: 1px solid #fff;
            background-color: #fff;
        }
    </style>


    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('/admin/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Update Resources</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <section class="content">

        <!-- Main content -->
        <div class="container-fluid">
            <div class="card">
                <div class="card-header bg-info">
                    <div class="row">
                        <div class="col-md-5 mt-1">
                            <a type="button" href="{{ url('/resources/manage') }}" class="float-left text-light"><i
                                    class="fa fa-arrow-left"></i> </a> &nbsp; Material Information

                        </div>
                        <div class="col-md-7">
                            <a href="{{ url('/resources/library/delete/' . b_encode($resource_info->book_id, session('usr_id'))) }}"
                                class="btn btn-danger btn-sm text-light float-right" title="Delete Material"><span
                                    class="fa fa-times"></span> Delete Material</a>
                        </div>
                    </div>
                </div>
                <form action="{{ url('resources/view/save-changes') }}" method="post">
                    {{ csrf_field() }}
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="hidden" name="book_id" value="{{ $resource_info->book_id }}">
                                    <input type="hidden" name="bl_id" value="{{ $resource_info->bl_id }}">
                                    <label for="">ISBN / ISSN</label>
                                    <input type="text" class="form-control" name="book_isbn" id=""
                                        value="{{ old('book_isbn', $resource_info->book_isbn) }}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">LCCN</label>
                                    <input type="text" class="form-control" name="book_lccn" id=""
                                        value="{{ old('book_lccn', $resource_info->book_lccn) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Title <i style="color:red;">*</i></label>
                                    <input type="text" class="form-control" name="book_title" id=""
                                        value="{{ old('book_title', $resource_info->book_title) }}" required>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Edition</label>
                                    <input type="text" class="form-control" name="book_edition" id=""
                                        value="{{ old('book_edition', $resource_info->book_edition) }}">
                                </div>
                            </div>
                            {{--   <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Volume</label>
                                    <input type="text" class="form-control" name="book_volume" id=""
                                        value="{{ old('book_volume', $resource_info->book_volume) }}">
                                </div>
                            </div>
                            @if (session('school_id') != 6) --}}
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Pages</label>
                                    <input type="text" class="form-control" name="book_pages" id=""
                                        value="{{ old('book_pages', $resource_info->book_pages) }}">
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="">Material Type <i style="color:red;">*</i></label>
                                    <input type="hidden" name="" id="" class="temp_mat_id"
                                        value="{{ $resource_info->mat_id }}">
                                    <select name="mat_id" class="custom-select mat_id" id="" required>
                                        @foreach (get_material_type() as $mat)
                                            <option value="{{ $mat->id }}">{{ $mat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="">Category <i style="color:red;">*</i></label>
                                    <input type="hidden" name="" id="" class="temp_cat_id"
                                        value="{{ $resource_info->cat_id }}">
                                    <select name="cat_id" class="custom-select cat_id" id="" required>
                                        @foreach (get_category() as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- @else
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="">Material Type <i style="color:red;">*</i></label>
                                <input type="hidden" name="" id="" class="temp_mat_id" value="{{ $resource_info->mat_id }}">
                                <select name="mat_id" class="custom-select mat_id" id="" required>
                                    @foreach (get_material_type() as $mat)
                                        <option value="{{ $mat->id }}">{{ $mat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="">Category <i style="color:red;">*</i></label>
                                <input type="hidden" name="" id="" class="temp_cat_id" value="{{ $resource_info->cat_id }}">
                                <select name="cat_id" class="custom-select cat_id" id="" required>
                                    @foreach (get_category() as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="">Department</label>
                                <input type="hidden" name="" id="" class="temp_dep_id" value="{{ $resource_info->dep_id }}">
                                <select name="dep_id" class="custom-select dep_id" id="">
                                    @foreach (get_department() as $dep)
                                        <option value="{{ $dep->id }}">{{ $dep->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endif --}}
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group ">
                                    <label for="">Introduction/Description</label>

                                    <textarea class="form-control" name="book_intro" id="" cols="30" rows="3"
                                        value="{{ old('book_intro', $resource_info->book_intro) }}">{{ $resource_info->book_intro }}</textarea>
                                </div>

                                <div class="row">
                                    @if (session('school_id') != 6)
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">Date of Publication</label>
                                                <input type="text" class="form-control book_date_published"
                                                    name="book_date_published"
                                                    value="{{ old('book_date_published', $resource_info->book_date_published) }}"
                                                    id="">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">Publisher </label>
                                                <input type="text" class="form-control" name="book_publisher"
                                                    value="{{ old('book_publisher', $resource_info->book_publisher) }}"
                                                    id="">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">Place of Publication </label>
                                                <input type="text" class="form-control" name="book_place_published"
                                                    id=""
                                                    value="{{ old('book_place_published', $resource_info->book_city_published) }}">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">Copyright Year</label>
                                                <input type="text" class="form-control" name="book_copyright_year"
                                                    id=""
                                                    value="{{ old('book_copyright_year', $resource_info->book_copyright_year) }}">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Carrier Type </label>
                                    <input type="text" class="form-control" name="book_carrier_type" id="" value="{{ old('book_carrier_type', $resource_info->book_carrier_type) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Additional Info</label>
                                    <input type="text" class="form-control" name="book_additional_info" id="" value="{{ old('book_additional_info', $resource_info->book_additional_info) }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Date Received</label>
                                    <input type="text" class="form-control" name="book_date_received" id="" value="{{ old('book_date_received', $resource_info->book_date_received) }}">
                                </div>
                            </div>
                                        
                                    @else
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">Date of Publication</label>
                                                <input type="text" class="form-control book_date_published"
                                                    name="book_date_published"
                                                    value="{{ old('book_date_published', $resource_info->book_date_published) }}"
                                                    id="">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="">Publisher </label>
                                                <input type="text" class="form-control" name="book_publisher"
                                                    value="{{ old('book_publisher', $resource_info->book_publisher) }}"
                                                    id="">
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label for="">Place of Publication </label>
                                                <input type="text" class="form-control" name="book_place_published"
                                                    id=""
                                                    value="{{ old('book_place_published', $resource_info->book_city_published) }}">
                                            </div>
                                        </div>
                                        
                                    @endif

                                </div>

                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">Subject<span>
                                                    @if (count(get_subject($resource_info->book_id)) > 0)
                                                        <small style="color:red;"> *Tick checkbox to remove</small>
                                                    @endif
                                                </span>
                                            </label>
                                            <div class="form-group">

                                                @if (get_subject($resource_info->book_id) == null)
                                                    <input type="text" disabled name="" class="form-control"
                                                        style="margin-left: -6px" id=""
                                                        value="No Data Available">
                                                @else
                                                    @php
                                                        $i = 1;
                                                    @endphp
                                                    @foreach (get_subject($resource_info->book_id) as $subj)
                                                        <input type="hidden" name="" id="total_subjects"
                                                            value="{{ count(get_subject($resource_info->book_id)) }}">
                                                        <div class="input-group mb-2">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">
                                                                    <input type="checkbox" name="subjects[]"
                                                                        class="check1 check1{{ $i }}"
                                                                        value="{{ $subj->bs_id }}">
                                                                </span>
                                                            </div>
                                                            <input type="text"
                                                                class="form-control subj_name{{ $i }}"
                                                                value="{{ $subj->bs_name }}" disabled>
                                                        </div>
                                                        @php
                                                            $i = $i + 1;
                                                        @endphp
                                                    @endforeach
                                                @endif

                                            </div>
                                            <div class="form-group col-md-12 mb-2" id="service_form1"></div>
                                            <a type="button" id="add_subject" class="btn btn-info btn-sm mr-auto "
                                                title="Add New Subject"><i class="fa fa-plus"></i> Add Subject</a>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <label for="">Author/s <i style="color:red;">*</i>&nbsp; <span>
                                                @if (count(get_authors($resource_info->book_id)) > 0)
                                                    <small style="color:red;"> *Tick checkbox to remove</small>
                                                @endif
                                            </span>
                                        </label>
                                        <div class="form-group">

                                            @if (get_authors($resource_info->book_id) == null)
                                                <input type="text" disabled name="" class="form-control"
                                                    style="margin-left: -6px" id="" value="No Data Available">
                                            @else
                                                @php
                                                    $i = 1;
                                                @endphp
                                                @foreach (get_authors($resource_info->book_id) as $auth)
                                                    <input type="hidden" name="" id="total_authors"
                                                        value="{{ count(get_authors($resource_info->book_id)) }}">
                                                    <div class="input-group mb-2" style="margin-left: -6px">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text">
                                                                <input type="checkbox"name="authors[]"
                                                                    class="check check{{ $i }}"
                                                                    value="{{ $auth->ba_id }}">
                                                            </span>
                                                        </div>
                                                        <input type="text"
                                                            class="form-control auth_name{{ $i }}"
                                                            value="{{ $auth->ba_name }}" disabled>
                                                    </div>
                                                    @php
                                                        $i = $i + 1;
                                                    @endphp
                                                @endforeach
                                            @endif

                                        </div>
                                        <div class="form-group col-md-12 mb-2 mt-3" id="service_form"></div>
                                        <a type="button" id="add_author" class="btn btn-info btn-sm mr-auto"
                                            style="margin-left: -4px" title="Add New Author"><i class="fa fa-plus"></i>
                                            Add Author</a>
                                    </div>

                                    <div class="col-md-3">
                                        <label for="">Editor/s<span>
                                                @if (count(get_editors($resource_info->book_id)) > 0)
                                                    <small style="color:red;"> *Tick checkbox to remove</small>
                                                @endif
                                            </span></label>
                                        <div class="form-group">
                                            @php
                                                $i = 1;
                                            @endphp
                                            @if (get_editors($resource_info->book_id) == null)
                                                <input type="text" disabled name="" class="form-control"
                                                    style="margin-left: -6px" id="" value="No Data Available">
                                            @else
                                                @foreach (get_editors($resource_info->book_id) as $editor)
                                                    <input type="hidden" name="" id="total_editor"
                                                        value="{{ count(get_editors($resource_info->book_id)) }}">
                                                    <div class="input-group mb-2" style="margin-left: -6px">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text">
                                                                <input type="checkbox"name="editor[]"
                                                                    class="check2 check2{{ $i }}"
                                                                    value="{{ $editor->be_id }}">
                                                            </span>
                                                        </div>
                                                        <input type="text"
                                                            class="form-control editor{{ $i }}"
                                                            value="{{ $editor->be_name }}" disabled>
                                                    </div>
                                                    @php
                                                        $i = $i + 1;
                                                    @endphp
                                                @endforeach
                                            @endif

                                        </div>
                                        <div class="form-group col-md-12 mb-2 mt-3" id="service_form2"></div>
                                        <a type="button" id="add_editor" class="btn btn-info btn-sm mr-auto"
                                            style="margin-left: -4px" title="Add New Editor"><i class="fa fa-plus"></i>
                                            Add Editor</a>
                                    </div>

                                    <div class="col-md-3">
                                        <label for="">Departments<span>
                                                @if (json_decode($resource_info->dep_id) > 0)
                                                    <small style="color:red;"> *Tick checkbox to remove</small>
                                                @endif
                                            </span></label>
                                        <div class="form-group">
                                            @php
                                                $i = 1;
                                            @endphp
                                            @if ($resource_info->dep_id == null || $resource_info->dep_id == "null" || $resource_info->dep_id == "[null]")
                                                <input type="text" disabled name="" class="form-control"
                                                    style="margin-left: -6px" id="" value="No Data Available">
                                            @else
                                                @foreach (json_decode($resource_info->dep_id) as $dep)
                                                    <input type="hidden" name="" id="total_dep"
                                                        value="{{ count(json_decode($resource_info->dep_id)) }}">
                                                    <div class="input-group mb-2" style="margin-left: -6px">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text">
                                                                <input type="checkbox" name="department[]"
                                                                    class="check3 check3{{ $i }}"
                                                                    value="{{ get_dept_details($dep)->dep_id }}">
                                                            </span>
                                                        </div>
                                                        <input type="text"
                                                            class="form-control dep_id{{ $i }}"
                                                            value="{{ get_dept_details($dep)->dep_name }}" disabled>
                                                    </div>
                                                    @php
                                                        $i = $i + 1;
                                                    @endphp
                                                @endforeach
                                            @endif
                                        </div>
                                        <div class="form-group col-md-12 mb-2 mt-3" id="service_form4"></div>
                                        <a type="button" id="add_dep" class="btn btn-info btn-sm mr-auto"
                                            style="margin-left: -8px" title="Add New Department"><i
                                                class="fa fa-plus"></i>
                                            Add Department</a>
                                    </div>
                                </div>
                            </div>
                            {{-- </div> --}}
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="row">
                            <div class="col-md-6">
                                {{-- <a class="btn btn-secondary mr-3 mb-2 float-left" href="{{ url('/generate/qr/all-copies/'.b_encode($resource_info->book_id, session('usr_id'))) }}" target="_BLANK"><span class="fa fa-print"></span> Generate All QR</a> --}}
                            </div>
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-success float-right"> <i class="fa fa-save"></i>
                                    Save Changes</button>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-5 mt-1">
                            Available Copies
                        </div>
                        <div class="col-md-7">
                            <a class="btn btn-secondary btn-sm text-light float-right btn_add_new_copy"
                                title="Add New Copy of the Material"><span class="fas fa-plus"></span> Add New Copy</a>
                        </div>
                    </div>

                    <input type="hidden" name="" class="add_book_id" value="{{ $resource_info->book_id }}">
                    {{-- <a type="button" href="" class="btn btn-secondary btn-sm text-light float-right btn_add_new_copy"><span class="fas fa-plus"></span> Add New Copy</a> --}}
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example2" style="width:100%"
                            class="table table-hover table-striped table-sm dt-responsive nowrap">
                            <thead>
                                <th class="text-center">Accession No.</th>
                                <th class="text-center">Copy No.</th>
                                <th class="text-center">Call Number</th>
                                <th class="text-center">Volume</th>
                                {{-- @if (session('school_id') == 6) --}}

                                {{-- @endif --}}
                                <th class="text-center">Sublocation</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-center">Manage</th>
                                {{-- <th class="text-center">QR Code</th> --}}
                            </thead>
                            <tbody>
                                @foreach (get_num_copies($resource_info->book_id) as $copy)
                                    <tr>
                                        <td class="text-center">{{ $copy->book_accession }}</td>
                                        <td class="text-center">{{ $copy->bl_copy_no }}</td>
                                        <td class="text-center">{{ $copy->book_call_num }}</td>
                                        <td class="text-center">{{ $copy->bl_volume }}</td>

                                        {{-- @if (session('school_id') == 6) 
                                            <td class="text-center">{{ $copy->bl_copy_no }}</td>
                                       @endif --}}
                                        <td class="text-center">{{ $copy->subloc_name }}</td>
                                        <td class="text-center">{{ $copy->bl_available_quantity }} [of
                                            {{ $copy->bl_quantity }}]</td>
                                        <td class="text-center">
                                            <a href="{{ url('resources/copies/update-status/' . b_encode($copy->bl_status, session('usr_id')) . '/' . b_encode($copy->bl_id, session('usr_id'))) }}"
                                                title="Activate/Deactivate Copy"
                                                @if ($copy->bl_status == 1) class="btn btn-success btn-sm mr-3 mb-2"><span class="fa fa-toggle-on fa-fw"></span></a>
                                                @else
                                                    class="btn btn-danger btn-sm mr-3 mb-2"><span class="fa fa-toggle-off fa-fw"></span></a> @endif
                                                <button
                                                class="btn btn-warning btn-sm text-light mr-3 mb-2 edit_book_details"
                                                title="Edit Details"
                                                data_book="{{ b_encode($copy->bl_id, session('usr_id')) }}%$#!{{ $copy->book_accession }}%$#!{{ $copy->book_call_num }}%$#!{{ $copy->bl_copy_no }}%$#!{{ $copy->bl_quantity }}%$#!{{ $copy->subloc_id }}%$#!{{ $copy->bl_volume }}"><span
                                                    class="fa fa-edit fa-fw"></span></button>
                                                @if (count(get_num_copies($resource_info->book_id)) != 1)
                                                    <a class="btn btn-danger btn-sm text-light mr-3 mb-2"
                                                        href="{{ url('resources/copies/delete/' . b_encode($copy->bl_id, session('usr_id'))) }}"
                                                        title="Delete Copy"><span class="fas fa-trash"></span></a>
                                                @endif
                                        </td>
                                        {{-- <td class="text-center">
                                            @if ($copy->bl_access_code == null)
                                                <a type="button" href="{{ url('generate/qr-code/'.b_encode($copy->bl_id,session('usr_id'))) }}" class="btn btn-sm btn-dark text-light"><i class="fa fa-print"></i></a>
                                            @else
                                                <a type="button" href="{{ url('generate/book-qr/'.b_encode($copy->bl_access_code, session('usr_id'))) }}" class="btn btn-sm btn-info text-light" target="_blank"><i class="fa fa-print"></i></a>
                                            @endif
                                        </td> --}}
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <h3><strong>Total Copies: {{ get_total_avail_copies($resource_info->book_id) }} |
                            {{ get_total_copies($resource_info->book_id) }} </strong> </h3>
                </div>

            </div>

            </form>
        </div>
        </div>
    </section>

    @include('library.modals');
@endsection
