@include('main_frontend.sections.sections_script')
<section class="hero-area bg-1 text-center overly">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="content-block">
                    <h2 class="text-light">Welcome to</h2>
                    <h1 class="icn main-text">Library Management System</h1>
                    <p>Explore library and look for your favorite books through an online platform.</p>
                    <div class="short-popular-category-list text-center">
                        <a type="button" href="{{ url('/explore-catalog') }}" class="btn btn-sm btn-explore p-3">Explore
                            Catalog</a>
                    </div>
                </div>
                <div class="advance-search">
                    @include('main_frontend.sections.catalog_form')
                </div>
            </div>
        </div>
    </div>
</section>

@if (session('account_id') == null && session('usr_id') == null)
    @include('main_frontend.sections.sections_modal')
@endif

<section class=" section">
    <div class="container"></div>
</section>
