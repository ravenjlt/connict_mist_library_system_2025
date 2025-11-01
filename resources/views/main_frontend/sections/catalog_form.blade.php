<div class="row">
    <div class="col-md-12 mb-4">
        <h3 class="icn">What are you looking for?</h3>
    </div>
</div>
<form action="{{ url('/search-library#results') }}" method="post" autocomplete="off">
    {{ csrf_field() }}
    <div class="row d-flex justify-content-center">
        <div class="col-md-2">
            <div class="form-group search">
                <select class="custom-select" name="filter" autocomplete="off">
                    @foreach (get_filter() as $filter)
                        <option value="{{ $filter->filter_id }}">{{ $filter->filter_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-8">
            <div class="form-group">
                <input class="form-control" name="information" placeholder="Search" id="keywords" name="keywords"
                    type="text" required>
            </div>
        </div>
    </div>

    <div class="row mb-1" style="margin-top: -10px">
        <div class="col-md-11">
            <div class="form-group float-right" style="color: #ff7236">
                <label for="" class="apply_filters icn" style="font-weight: bold" hidden><i
                        class="fa fa-plus icn"></i> Advanced Search</label>
                <label for="" class="apply_filters2 icn" style="font-weight: bold" hidden><i
                        class="fa fa-minus icn"></i> Advanced Search</label>
            </div>
        </div>
    </div>
    <div class="row narrow-search mb-3 justify-content-center" hidden>
        <div class="col-md-3 mt-2">
            <div class="form-group mat">
                <label for="" class="float-left pl-2">Material Type</label><br>
                <select name="" id="" class="mat_id custom-select">
                    <option value="0">Any Type</option>
                    @foreach (get_material_type() as $mat)
                        <option value="{{ $mat->id }}">{{ $mat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3 mt-2">
            <div class="form-group mat">
                <label for="" class="float-left pl-2">Category</label><br>
                <select name="" id="" class="cat_id custom-select">
                    <option value="0">Any Category</option>
                    @foreach (get_category() as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3 mt-2 ">
            <div class="form-group subloc">
                <label for="" class="float-left pl-2">Sublocation</label><br>
                <select name="sub_id" id="" class="custom-select"
                    @if (count(get_sublocation()) == 0) disabled @endif>
                    @if (count(get_sublocation()) == 0)
                        <option value="" hidden>None</option>
                    @else
                        <option value="0">All</option>
                        @foreach (get_sublocation() as $sub)
                            <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
        </div>
    </div>
    <input type="hidden" class="form-control" name="advanced" id="advanced">
    <div class="row d-flex justify-content-center mt-40">
        <div class="col-md-4">
            <div class="form-group">
                <button class="form-control btn btn-explore text-light" type="submit" value=""><i
                        class="fa fa-search"></i> Find</button>
            </div>
        </div>
    </div>
</form>
