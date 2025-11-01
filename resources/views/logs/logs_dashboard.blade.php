<!DOCTYPE html>
<html lang="en">

<head>
    {{-- <meta http-equiv="refresh" content="5" >  --}}
    @include('templates.partials.head')
</head>

<body class="hold-transition layout-top-nav">
    <div class="wrapper">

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

        <div>
            <div class="content-wrapper">
                <div class="content">
                    <div class="container">
                        <div style="height: 20px"></div>
                        {{-- <div class="row mb-3">
            <div class="col-md-12">
                <h5 class="text-center mt-2">Library Visitor Logs</h5>
            </div>
           </div> --}}
                        {{-- </div> --}}
                        {{-- <div class="card">
                <div class="card-header bg-info">
                    Daily Record (Check In)
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                    <table id="logscheckin" style="width:100%" class="table table-striped table-hover table-sm">
                        <thead>
                            <th class="text-center">Student</th>
                            <th class="text-center">Date</th>
                            <th class="text-center">Check In</th>
                        </thead>
                        <tbody>
                            @foreach ($library_logs['location_details'] as $logs)
                            @if ($logs['qraType'] == 0)
                                <tr>
                                    <td class="text-center">{{ $logs['name'] }}</td>
                                    <td class="text-center">{{ date('F d, Y') }}</td>
                                    <td class="text-center">{{ date('F d, Y | h:i A', strtotime($logs['qraDate'])) }}</td>
                                </tr>
                                @endif
                              @endforeach
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
            <div class="card">
              <div class="card-header bg-warning">
                  Daily Record (Check Out)
              </div>
              <div class="card-body">
                  <div class="table-responsive">
                  <table id="logscheckout" style="width:100%" class="table table-striped table-hover table-sm">
                      <thead>
                          <th class="text-center">Student</th>
                          <th class="text-center">Date</th>
                          <th class="text-center">Check Out</th>
                      </thead>
                      <tbody>
                          @foreach ($library_logs['location_details'] as $logs)
                            @if ($logs['qraType'] == 0)
                              <tr>
                                  <td class="text-center">{{ $logs['name'] }}</td>
                                  <td class="text-center">{{ date('F d, Y') }}</td>
                                  <td class="text-center">{{ date('F d, Y | h:i A', strtotime($logs['qraDate'])) }}</td>
                              </tr>
                              @endif
                            @endforeach
                      </tbody>
                  </table>
                  </div>
              </div>
          </div> --}}
                        <a type="button" href="{{ url('/view-logs') }}" class="btn btn-success">View Logs</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Footer -->
        <footer class="main-footer no-print">
            Powered by <a href="" target="_BLANK"> OLSIS </a> | Copyright © 2023
            <div class="float-right d-none d-sm-inline-block">
                <b class="mr-5 pr-5">Version 1.0</b>
            </div>
        </footer>
    </div>

    @include('templates.partials.script')
</body>

</html>
