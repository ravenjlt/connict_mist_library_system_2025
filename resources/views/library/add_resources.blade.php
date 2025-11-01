@extends('templates.layouts.main')
@section('content')
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            var subloc = <?php echo json_encode($sublocation); ?>;
            var dept = <?php echo json_encode($departments); ?>;
            $('.select2bs4').select2();

            $("#add_author").click(function() {
                var lastField = $("#service_form div:last");
                var intId = (lastField && lastField.length && lastField.data("idx") + 1) || 1;
                var fieldWrapper = $("<div class='row' id=\"field" + intId + "\">");
                fieldWrapper.data("idx", intId);

                var div1 = $(
                    "<div class='col-md-8'><input type='text' name='book_author[]' class='form-control'></div>"
                );
                var rButton = $(
                    "<div class='col-md-4'><div class='form-group'><a type=\"button\" class=\"btn btn-danger btn-sm mt-1\" value=\"Remove\" />Remove</a></div></div>"
                );
                rButton.click(function() {
                    $(this).parent().remove();
                });
                var div4 = $("</div>");

                fieldWrapper.append(div1);
                fieldWrapper.append(rButton);

                $("#service_form").append(fieldWrapper);
            });

            $("#add_subjects").click(function() {
                var lastField = $("#service_form1 div:last");
                var intId = (lastField && lastField.length && lastField.data("idx") + 1) || 1;
                var fieldWrapper = $("<div class='row' id=\"field" + intId + "\">");
                fieldWrapper.data("idx", intId);

                var div1 = $(
                    "<div class='col-md-8'><input type='text' name='book_subjects[]' class='form-control'></div>"
                );
                var rButton = $(
                    "<div class='col-md-4'><div class='form-group'><a type=\"button\" class=\"btn btn-sm mt-1 btn-danger\" value=\"Remove\" />Remove</a></div></div>"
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
                    "<div class='col-md-8'><input type='text' name='book_editor[]' class='form-control'></div>"
                );
                var rButton = $(
                    "<div class='col-md-4'><div class='form-group'><a type=\"button\" class=\"btn btn-sm mt-1 btn-danger\" value=\"Remove\" />Remove</a></div></div>"
                );
                rButton.click(function() {
                    $(this).parent().remove();
                });
                var div4 = $("</div>");

                fieldWrapper.append(div1);
                fieldWrapper.append(rButton);

                $("#service_form2").append(fieldWrapper);
            });

            $("#add_dept").click(function() {
                var lastField = $("#service_form4 div:last");
                var intId = (lastField && lastField.length && lastField.data("idx") + 1) || 1;
                var fieldWrapper = $("<div class='row' id=\"field" + intId + "\">");
                fieldWrapper.data("idx", intId);

                var list_dept = "";
                dept.forEach(e => {
                    list_dept += '<option value="' + e.dep_id + '"> ' + e.dep_name + '</option>'
                });
                var div1 = $(
                    "<div class='col-md-8'><div class='form-group mb-2'><select name='dep_id[]' class='custom-select' required>" +
                    list_dept + "</select></div>");
                //var div1 = $("<div class='col-md-8'><input type='text' name='dep_id[]' class='form-control'></div>");
                var rButton = $(
                    "<div class='col-md-4'><div class='form-group'><a type=\"button\" class=\"btn btn-sm mt-1 btn-danger\" value=\"Remove\" />Remove</a></div></div>"
                );
                rButton.click(function() {
                    $(this).parent().remove();
                });
                var div4 = $("</div>");

                fieldWrapper.append(div1);
                fieldWrapper.append(rButton);

                $("#service_form4").append(fieldWrapper);
            });

            //amya
            $("#add_copies").click(function() {
                var lastField = $("#service_form3 div:last");
                var intId = (lastField && lastField.length && lastField.data("idx") + 1) || 1;
                var fieldWrapper = $("<div class='row' id=\"field" + intId + "\">");
                fieldWrapper.data("idx", intId);

                var list_data = "";
                for (var i = 1; i <= 500; i++) {
                    list_data += '<option value="C' + i + '"> C' + i + '</option>'
                }

                var list_subloc = "";
                subloc.forEach(e => {
                    list_subloc += '<option value="' + e.subloc_id + '"> ' + e.subloc_name +
                        '</option>'
                });


                // if($('.school_id').val() == 6){
                var a_div = $(
                    "<div class='col-md-2 pt-1'><div class='form-group mb-2'><input type='text' class='form-control' name='book_accession[]' required></div>"
                );
                var b_div = $(
                    "<div class='col-md-2 pt-1'><div class='form-group mb-2'><input type='text' class='form-control' name='call_number[]' required></div>"
                );
                var c_div = $(
                    "<div class='col-md-1 pt-1'><div class='form-group mb-2'><select name='copy_no[]' class='custom-select'><option hidden>Select Copy No.</option>" +
                    list_data + "</select></div>");
                var f_div = $(
                    "<div class='col-md-2 pt-1'><div class='form-group mb-2'><input type='text' class='form-control' name='volume[]' required></div>"
                );
                var e_div = $(
                    "<div class='col-md-2 pt-1'><div class='form-group mb-2'><select name='subloc_id[]' class='custom-select' required>" +
                    list_subloc + "</select></div>");
                var d_div = $(
                    "<div class='col-md-1 pt-1'><div class='form-group mb-2'><input type='text' class='form-control' value='1' name='num_copies[]' required></div>"
                );
                // }else{
                //     var a_div = $("<div class='col-md-3 pt-1'><div class='form-group mb-2'><input type='text' class='form-control' name='book_accession[]'></div>");
                //     var b_div = $("<div class='col-md-3 pt-1'><div class='form-group mb-2'><input type='text' class='form-control' name='call_number[]'></div>");
                //     var c_div = $("<div class='col-md-3 pt-1'><div class='form-group mb-2'><select name='subloc_id[]' required class='custom-select'>"+list_subloc+"</select></div>");
                //     var d_div = $("<div class='col-md-1 pt-1'><div class='form-group mb-2'><input type='text' class='form-control' value='1' name='num_copies[]' required></div>");
                // }


                var rButton = $(
                    "<div class='col-md-2'><div class='form-group'><a type=\"button\" class=\"btn btn-sm mt-2 btn-danger\" value=\"Remove\" />Remove</a></div></div>"
                );
                rButton.click(function() {
                    $(this).parent().remove();
                });
                var div4 = $("</div>");

                // if($('.school_id').val() == 6){
                fieldWrapper.append(a_div);
                fieldWrapper.append(b_div);
                fieldWrapper.append(c_div);
                fieldWrapper.append(f_div);
                fieldWrapper.append(e_div);
                fieldWrapper.append(d_div);
                // }else{
                //     fieldWrapper.append(a_div);
                //     fieldWrapper.append(b_div);
                //     fieldWrapper.append(c_div);
                //     fieldWrapper.append(d_div);
                // }

                fieldWrapper.append(rButton);

                $("#service_form3").append(fieldWrapper);
            });

        });
    </script>

    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"></div>
                <div class="col-sm-6">
                    <input type="hidden" name="" class="school_id" id="" value="{{ session('school_id') }}">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                href="{{ url('/library', [get_school_abbr(session('school_id'))]) }}">Home</a></li>
                        <li class="breadcrumb-item active">Add New Material</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <form action="{{ url('resources/save/new') }}" method="post">
                {{ csrf_field() }}
                <div class="card">
                    <div class="card-header text-light card-info">
                        Material Information
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">ISBN / ISSN</label>
                                    <input type="text" class="form-control" name="book_isbn" id="">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">LCCN</label>
                                    <input type="text" class="form-control" name="book_lccn" id="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Title <i style="color:red;">*</i></label>
                                    <input type="text" class="form-control" name="book_title" id="" required>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Edition</label>
                                    <input type="text" class="form-control" name="book_edition" id="">
                                </div>
                            </div>
                            {{-- <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Volume</label>
                                    <input type="text" class="form-control" name="book_volume" id="">
                                </div>
                            </div>
                                   @if (session('school_id') != 6) --}}
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Pages</label>
                                    <input type="text" class="form-control" name="book_pages" id="">
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="">Material Type <i style="color:red;">*</i></label>
                                    <select name="mat_id" class="custom-select" id="" required>
                                        @foreach (get_material_type() as $mat)
                                            <option value="{{ $mat->id }}">{{ $mat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="">Category <i style="color:red;">*</i></label>
                                    <select name="cat_id" class="custom-select" id="" required>
                                        @foreach (get_category() as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- 
                            @else
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Material Type <i style="color:red;">*</i></label>
                                    <select name="mat_id" class="custom-select" id="" required>
                                        <option value="" hidden>Select Material Type</option>
                                        @foreach (get_material_type() as $mat)
                                            <option value="{{ $mat->id }}">{{ $mat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Category <i style="color:red;">*</i></label>
                                    <select name="cat_id" class="custom-select" id="" required>
                                        <option value="" hidden>Select Category</option>
                                        @foreach (get_category() as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                           
                        @endif
               --}}


                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Introduction/Description</label>
                                    <textarea class="form-control" name="book_intro" id="" cols="30" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Publisher </label>
                                    <input type="text" class="form-control" name="book_publisher" id="">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Place of Publication </label>
                                    <input type="text" class="form-control" name="book_place_published" id="">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Date of Publication</label>
                                    <input type="text" class="form-control" name="book_date_published"
                                        id="">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Copyright Year</label>
                                    <input type="text" class="form-control" name="book_copyright_year"
                                        id="">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Carrier Type </label>
                                    <input type="text" class="form-control" name="book_carrier_type" id="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Additional Info</label>
                                    <input type="text" class="form-control" name="book_additional_info"
                                        id="">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Date Received</label>
                                    <input type="text" class="form-control" name="book_date_received" id="">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group mb-2" id="service_form1">
                                    <label for="" class="pt-2">Subject </label>
                                    <input type="text" class="form-control mb-3" name="book_subjects[]"
                                        id="">
                                </div>
                                <a type="button" id="add_subjects" class="btn btn-primary btn-sm mr-auto"><i
                                        class="fa fa-plus"></i> Add Subject</a>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-2" id="service_form">
                                    <label for="" class="pt-2">Author <i style="color:red;">*</i></label>
                                    <input type="text" class="form-control mb-3" name="book_author[]" id=""
                                        required>
                                </div>
                                <a type="button" id="add_author" class="btn btn-primary btn-sm mr-auto"><i
                                        class="fa fa-plus"></i> Add Author</a>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-2" id="service_form2">
                                    <label for="" class="pt-2">Editor </label>
                                    <input type="text" class="form-control mb-3" name="book_editor[]" id="">
                                </div>
                                <a type="button" id="add_editor" class="btn btn-primary btn-sm mr-auto"><i
                                        class="fa fa-plus"></i> Add Editor</a>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-2" id="service_form4">
                                    <label for="" class="pt-2">Department </label>
                                    <select name="dep_id[]" class="custom-select" style="margin-bottom: 8px"
                                        id="">
                                        @foreach (get_department() as $dep)
                                            <option value="{{ $dep->id }}">{{ $dep->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <a type="button" id="add_dept" class="btn btn-primary btn-sm mr-auto"><i
                                        class="fa fa-plus"></i> Add Department</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        Available Copies
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group mb-2">
                                    <label for="">Accession Number <i style="color:red;">*</i> </label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group mb-2">
                                    <label for="">Call Number <i style="color:red;">*</i></label>
                                </div>
                            </div>
                            {{--    @if (session('school_id') == 6) --}}
                            <div class="col-md-1">
                                <div class="form-group mb-2">
                                    <label for="">Copy No.</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group mb-2">
                                    <label for="">Volume</label>
                                </div>
                            </div>
                            {{--   @endif --}}
                            <div class="col-md-2">
                                <div class="form-group mb-2">
                                    <label for="">Sublocation <i style="color:red;">*</i></label>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group mb-2">
                                    <label for="">Qty. <i style="color:red;">*</i></label>
                                </div>
                            </div>
                            <div class="col-md-12" id="service_form3">
                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group mb-2">
                                            <input type="text" class="form-control" name="book_accession[]"
                                                id="" required>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group mb-2">
                                            <input type="text" class="form-control" name="call_number[]"
                                                id="" required>
                                        </div>
                                    </div>
                                    {{--  @if (session('school_id') == 6) --}}
                                    <div class="col-md-1">
                                        <div class="form-group mb-2">
                                            <select name="copy_no[]" id="" class="custom-select">
                                                {{--        <option value="" hidden>Select Copy No.</option> --}}
                                                 <option value=""></option>
                                                @for ($i = 1; $i <= 500; $i++)
                                                    <option value="C{{ $i }}">C{{ $i }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group mb-2">
                                            <input type="text" class="form-control" name="volume[]" id="">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <select name="subloc_id[]" class="custom-select" id="" required
                                                @if (count(get_sublocation_per_location()) == 0) disabled @endif>
                                                {{-- <option value="" hidden>Select Sublocation</option> --}}
                                                @foreach (get_sublocation_per_location() as $subl)
                                                    <option value="{{ $subl->id }}">{{ $subl->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    {{-- 
                                
                                 @else
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <select name="subloc_id[]" class="custom-select" id="" required @if (count(get_sublocation_per_location()) == 0) disabled @endif>
                                            
                                             @foreach (get_sublocation_per_location() as $subl)
                                                    <option value="{{ $subl->id }}">{{ $subl->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                @endif
                                --}}
                                    <div class="col-md-1">
                                        <div class="form-group mb-2">
                                            <input type="text" class="form-control" name="num_copies[]"
                                                value="1" id="" required>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <a type="button" id="add_copies" class="btn btn-info mr-auto"><i
                                                class="fa fa-plus"></i> Add More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-success float-right"> <i class="fa fa-save"></i>
                            Save</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection
