<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="refresh" content="10">
    @include('templates.partials.head')
</head>

<body class="hold-transition layout-top-nav">
    <div class="wrapper" id="logs-in">

        <nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
            <div class="container">
                <a href="{{ url('/dashboard') }}" class="navbar-brand">
                    <img src="{{ asset('images/logo/' . session('school_logo')) }}" alt="School Logo"
                        class="brand-image img-circle elevation-3" style="opacity: .8">
                    <span>{{ session('school_name') }}</span>
                </a>


                <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link" data-toggle="dropdown" href="#"><i class="far fa-user-circle"></i>
                            {{ session('fn') }} <i class="fas fa-caret-down"></i></a>
                        <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
                            <span class="dropdown-item dropdown-header">Account Management</span>
                            {{-- <div class="dropdown-divider"></div>
                <a href="{{ url('/manage-profile') }}" class="dropdown-item">
                    <i class="fas fa-user-edit mr-2"></i> My Profile
                </a> --}}
                            <div class="dropdown-divider"></div>
                            <a href="{{ url('/logout') }}" class="dropdown-item">
                                <i class="fas fa-sign-out-alt mr-2"></i> Sign-out
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
        <div class="content-wrapper">
            <div class="content">
                <div class="container">
                    <div style="height: 20px"></div>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <h5 class="text-center mt-2">Library Visitor Logs</h5>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header bg-info">
                            Daily Record (Check In)
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="logscheckin" style="width:100%"
                                    class="table table-striped table-hover table-sm">
                                    <thead>
                                        <th class="text-center">Student</th>
                                        <th class="text-center">Date</th>
                                        <th class="text-center">Check In</th>
                                    </thead>
                                    <tbody>
                                        <div>
                                            @foreach ($library_logs['location_details'] as $logs)
                                                @if ($logs['qraType'] == 1)
                                                    <tr>
                                                        <td class="text-center">{{ $logs['name'] }}</td>
                                                        <td class="text-center">{{ date('F d, Y') }}</td>
                                                        <td class="text-center">
                                                            {{ date('h:i A', strtotime($logs['qraDate'])) }}</td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </div>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
 
                </div>
            </div>
        </div>
    </div>
    <!-- Main Footer -->
    <footer class="main-footer no-print" id="footer">
        Powered by <a href="http://www.infinitwebsolutions.com" target="_BLANK"> Makilala Institute of Science and Technology </a> | Copyright © 2023
        <div class="float-right d-none d-sm-inline-block">
            <b class="mr-5 pr-5">Version 2022</b>
        </div>
    </footer>
</body>

</html>
@include('templates.partials.script')
