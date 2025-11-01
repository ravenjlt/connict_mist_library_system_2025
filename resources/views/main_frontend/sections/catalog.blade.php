@include('main_frontend.sections.sections_script')
<section class="dashboard section bg-gray">
    <div class="container">
        <div class="advance-search mb-5 pt-5 pr-3 pl-3 pb-4 text-center" style="background-color: #fff">
            @include('main_frontend.sections.catalog_form')
        </div>
        @if (session('filter') != 0)
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header" style="background-color: #fff">
                            <div class="row">
                                <div class="col-md-12">
                                    <h6 class="text-bold mt-2 float-left">Results for <em>"{{ session('info') }}"</em>
                                    </h6><br>
                                </div>
                                <div class="col-md-12">
                                    <small>{{ count($search_results) }} Result/s on {{ date('F d, Y l') }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 text-center"></div>
                            </div>
                            <div class="table-responsive">
                                <table id="sample9" style="width:100%"
                                    class="table table-hover table-bordered table-sm dt-responsive">
                                    <thead>
                                        <th class="text-center">Title</th>
                                        <th class="text-center">Author/s</th>
                                        <th class="text-center">Sublocation</th>
                                        <th class="text-center">Availability</th>
                                        <th class="text-center">View</th>
                                    </thead>
                                    <tbody>
                                        @foreach ($search_results as $res)
                                            <tr>
                                                <td class="text-center">{{ $res->book_title }}</td>
                                                <td class="text-center" style="width: 20%">
                                                    @foreach (get_authors($res->book_id) as $auth)
                                                        {{ $auth->ba_name }} <br>
                                                    @endforeach
                                                </td>
                                                <td class="text-center" style="width: 15%">
                                                    {{ get_borrowed_category($res->book_id)->subloc_name }}
                                                </td>
                                                <td class="text-center" style="width: 12%">
                                                    {{ get_total_avail_copies($res->book_id) }} ( of
                                                    {{ get_total_copies($res->book_id) }} )
                                                </td>
                                                <td class="text-center" style="width: 12%">
                                                    <button class="btn btn-main-sm view_book"
                                                        data_book="{{ get_borrowed_sublocation($res->book_id)->book_isbn }}%$#!{{ $res->book_title }}%$#!{{ get_borrowed_sublocation($res->book_id)->subloc_name }}%$#!{{ get_borrowed_sublocation($res->book_id)->bl_available_quantity }}%$#!{{ get_borrowed_sublocation($res->book_id)->bl_quantity }}%$#!{{ get_borrowed_material_type($res->book_id)->mat_name }}%$#!{{ $res->book_intro }}%$#!{{ $res->book_publisher }}%$#!{{ $res->book_city_published }}%$#!{{ $res->book_date_published }}%$#!{{ $res->book_call_num }}%$#!{{ $res->book_accession }}"><i
                                                            class="fa fa-eye"></i> </button>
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
        @endif
        <div class="row">
            <div class="col-md-12">
                <div style="height: 100px">
                </div>
            </div>
        </div>
    </div>

    <div id="view_book" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content ">
                <div class="modal-header text-light m-0 bg-modal">
                    Material Information
                    <a type="button" style="color: #fff; cursor: pointer;" class="close" data-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </a>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label">ISBN / ISSN</label>
                                    <div>
                                        <input type="text" class="form-control" name="book_isbn" id="book_isbn"
                                            value="" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label">Accession Number</label>
                                    <div>
                                        <input type="text" class="form-control" name="book_isbn"
                                            id="book_accession" value="" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label">Call Number</label>
                                    <div>
                                        <input type="text" class="form-control" name="book_call_num"
                                            id="book_call_num" value="" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label"> Title</label>
                                    <div>
                                        <input type="text" class="form-control" name="book_title"
                                            style="font-size: 12px" id="book_title" value=""
                                            onkeypress="return /[a-z, -]/i.test(event.key)" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Introduction</label>
                                    <textarea name="" class="form-control" style="font-size: 12px" id="book_intro" cols="10"
                                        rows="10" disabled></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Sublocation</label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="subloc_name"
                                            id="subloc_name" disabled value="">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Material Type</label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="mat_name"
                                            id="mat_name" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Publisher</label>
                                    <div>
                                        <input type="text" class="form-control input-lg" name="book_publisher"
                                            id="book_publisher" disabled value="">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Date of Publication</label>
                                    <div>
                                        <input type="text" class="form-control input-lg"
                                            name="book_date_published" id="book_date_published" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Place of Publication</label>
                                    <div>
                                        <input type="text" class="form-control input-lg"
                                            name="book_city_published" id="book_city_published" disabled>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if (session('account_id') == null && session('usr_id') == null)
        @include('main_frontend.sections.sections_modal')
    @endif
</section>
