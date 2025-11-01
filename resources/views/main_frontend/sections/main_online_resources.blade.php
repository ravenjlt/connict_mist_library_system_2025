<script type="text/javascript" src="{{ asset('mainfrontend/plugins/jquery/dist/jquery.min.js') }}"></script>

<style>
    .wrapper {
        position: absolute;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
        -webkit-transform: translate(-50%, -50%);
        animation: fadeIn 1000ms ease;
        -webkit-animation: fadeIn 1000ms ease;

    }

    h1 {
        font-size: 64px;
        font-family: 'Poppins', sans-serif;
        margin-bottom: 0;
        line-height: 1;
        font-weight: 700;
    }

    .dot {
        color: var(--secondary-color);
    }

    p {
        text-align: center;
        margin: 18px;
        font-family: 'Muli', sans-serif;
        font-weight: normal;
    }

    .url {
        list-style-type: circle;
    }

    .sd {
        list-style-type: square;
    }
</style>

<section class="hero-area bg-1 text-center overly">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="content-block">
                    <h1 class="icn main-text">Online Resources</h1>
                    <p>Look for reliable articles and ebooks thru the subscribed online databases</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="dashboard section bg-gray">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mt-3">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-12 mt-2 d-flex justify-content-center">
                                <h3 class="icn"><strong>OPEN ACCESS RESOURCES</strong></h3>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        @if (count(get_all_open_access()) > 0)
                            @foreach (get_all_open_access() as $oa)
                                <h5 class=""><strong>{{ ucfirst($oa->or_name) }}</strong></h5>
                                <ul class="ml-5 mb-3">
                                    <li class="url icn">
                                        <h6><a class="icn font-weight-bold" target="_blank"
                                                href="{{ $oa->or_url }}">{{ $oa->or_url }}</a></h6>
                                    </li>
                                </ul>
                            @endforeach
                        @else
                            <h6 class="mt-1 text-center">--No data available--</h6>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-6 mt-3">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-12 mt-2 d-flex justify-content-center">
                                <h3 class="icn"><strong>SUBSCRIBED DATABASES</strong></h3>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        @if (count(get_all_subscribed()) > 0)
                            @foreach (get_all_subscribed() as $sd)
                                <h5 class=""><strong>{{ ucfirst($sd->or_name) }}</strong></h5>
                                <ul class="ml-5 mb-3">
                                    <li class="url icn">
                                        <h6><a class="icn font-weight-bold" target="_blank"
                                                href="{{ $sd->or_url }}">{{ $sd->or_url }}</a></h6>
                                    </li>
                                    <ul class="ml-5">
                                        @if ($sd->or_username != null)
                                            <li class="sd">User ID: {{ $sd->or_username }}</li>
                                        @endif
                                        @if ($sd->or_password != null)
                                            <li class="sd">Password: {{ $sd->or_password }}</li>
                                        @endif
                                    </ul>
                                </ul>
                            @endforeach
                        @else
                            <h6 class="mt-1 text-center">--No data available--</h6>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
