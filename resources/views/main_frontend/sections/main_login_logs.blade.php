<!DOCTYPE html>
<html lang="en">

<head>
    @include('templates.partials.head')
</head>

<body class="hold-transition layout-top-nav">
    <div class="wrapper bg-light">
        <header class="header header-sticky bg-">
            <div class="container-fluid bg-light">
                <ul class="header-nav d-md-flex bg-light">
                    <img src="{{ asset('images/logo/' . session('school_logo')) }}" height="100px"
                        alt="{{ session('school_name') }} Logo">
                    <h3 class="mt-4 ml-3"> {{ session('school_name') }} <br>
                        <span>
                            <h6></h6>
                        </span>
                    </h3>
                </ul>
            </div>
        </header>
    </div>
</body>

</html>
@include('templates.partials.script')
