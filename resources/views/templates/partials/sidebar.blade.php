<!-- Main Sidebar Container -->
{{-- <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script> --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.12.0-2/css/fontawesome.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.12.0-2/css/all.min.css" />
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.css">
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.0/jquery.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.min.js"></script>

<script>
    $(document).ready(function() {
        $('.scan_qr').click(function() {
            $(scan_qr1).modal('show');

            $('#scan_qr1').on('shown.bs.modal', function() {
                $('#book_qr_code').trigger('focus');
                let qr = $("#book_qr_code").val();
                let inputElement = document.getElementById('book_qr_code');
                inputElement.addEventListener('blur', function() {
                    inputElement.focus();
                });
            });
        });

        $("#book_qr_code").change(function(e) {
         
            e.preventDefault();
            if ($('#book_qr_code').val != null) {
                let qr = $("#book_qr_code").val();
                
                qr = qr.replace(/á/g, '');
                let _token = $("input[name=_token]").val();
                let url = "{{ url('transaction/borrow/scannedQr') }}";

                $.ajax({
                    url: url,
                    type: "POST",
                    dataType: 'html',
                    data: {
                        search_book: qr,
                        _token: _token
                    },

                    success: async function(response) {
                        console.log(response)
                        $(scan_qr1).modal('hide');

                        window.location.href = "{{ url('transaction/resources/borrow') }}";


                        document.getElementById('qr').reset();


                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        console.log('Status:', status);
                        console.log('XHR:', xhr);
                    }
                });

                e.preventDefault();
            }

            return false;
        });

        // checkin
        $('.scan_qr_checkin').click(function() {
            $(scan_qr_checkin).modal('show');

            $('#scan_qr_checkin').on('shown.bs.modal', function() {
                $('#book_qr_code_checkin').trigger('focus');
                let qr = $("#book_qr_code_checkin").val();
                let inputElement = document.getElementById('book_qr_code_checkin');
                inputElement.addEventListener('blur', function() {
                    inputElement.focus();
                });
            });
        });

        $("#book_qr_code_checkin").change(function(e) {
         
            e.preventDefault();
            if ($('#book_qr_code_checkin').val != null) {
                let qr = $("#book_qr_code_checkin").val();
                
                qr = qr.replace(/á/g, '');
                let _token = $("input[name=_token]").val();
                let url = "{{ url('transaction/borrow/scannedQr_checkin') }}";

                $.ajax({
                    url: url,
                    type: "POST",
                    dataType: 'html',
                    data: {
                        search_data: qr,
                        _token: _token
                    },

                    success: async function(response) {
                        $(scan_qr_checkin).modal('hide');

                        window.location.href = "{{ url('transaction/list/borrowed') }}";


                        document.getElementById('qr_checkin').reset();


                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        console.log('Status:', status);
                        console.log('XHR:', xhr);
                    }
                });

                e.preventDefault();
            }

            return false;
        });
    });
</script>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <div class="row">
        <div class="col-md-12">
            <a href="{{ url('/') }}" target="_blank" class="brand-link">
                <img src="{{ asset('images/logo/' . session('school_logo')) }}" alt="LOGO" class="brand-image"
                    style="opacity: .8">
                <div class="info">
                    <span style="white-space: pre-line" class="brand-text font-weight-light">{!! session('school_abbr') !!}
                    </span>
                </div>
            </a>
        </div>
    </div>
    <br>
    <div class="sidebar">
        <div class="user-panel pb-3 mb-3 d-flex">
            <div class="image">
                <img src="https://tinyurl.com/userimage1212" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="{{ url('/manage-profile') }}" class="d-block">
                    {{ ucfirst(session('fn')) }} </a>
            </div>
        </div>
        @if (session('usr_access') == 1)
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                    data-accordion="false">
                    <li class="nav-item">
                        <a href="{{ url('/admin/dashboard') }}" data-toggle="tooltip" data-placement="top"
                            title=""
                            class="nav-link 
                            {{ session('active_sidebar') == 1 ? 'active' : ' ' }}
                            ">
                            <i class="nav-icon fas fa-home nav-icon"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('/report/charts/') }}" data-toggle="tooltip" data-placement="top" title=""
                            class="nav-link  {{ session('active_sidebar') == 13 ? 'active' : ' ' }}">
                            <i class="nav-icon fas fa-chart-bar"></i>
                            <p>Charts</p>
                        </a>
                    </li>

                    <li class="nav-header"></li>
                    <li class="nav-header">Circulation</li>
                    <li class="nav-item">
                        <a type="button" class="nav-link scan_qr">
                            <i class="fa fa-qrcode nav-icon"></i>
                            <p>Check Out</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a type="button" class="nav-link scan_qr_checkin">
                            <i class="fa fa-qrcode nav-icon"></i>
                            <p>Check In</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link {{ session('active_sidebar') == 2 ? 'active' : ' ' }}">
                            <i class="nav-icon fas fa-retweet"></i>
                            <p>
                                Borrow / Return
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ url('transaction/resources/borrow') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Form</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('/transaction/list/borrowed') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Records</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('transaction/resources/notify') }}" data-toggle="tooltip" data-placement="top"
                            title=""
                            class="nav-link
                            {{ session('active_sidebar') == 3 ? 'active' : ' ' }}
                            ">
                            <i class="nav-icon fas fa-bell"></i>
                            <p>Notify</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('/transaction/history') }}" data-toggle="tooltip" data-placement="top"
                            title=""
                            class="nav-link
                            {{ session('active_sidebar') == 4 ? 'active' : ' ' }}
                            ">
                            <i class="nav-icon fas fa-history"></i>
                            <p>Circulation History</p>
                        </a>
                    </li>
                    <li class="nav-header"></li>
                    <li class="nav-header">Manage Library</li>

                    <li class="nav-item">
                        <a href="#" class="nav-link {{ session('active_sidebar') == 5 ? 'active' : ' ' }}">
                            <i class="nav-icon fas fa fa-book"></i>
                            <p>
                                Materials
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ url('resources/add/new') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Catalog</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('/resources/manage') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>View Materials</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('/bulk/upload-resources') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Batch Upload</p>
                                </a>
                            </li>
                        </ul>
                    </li>


                    <li class="nav-item has-tooltip">
                        <a href="{{ url('/resources/material_type') }}" data-toggle="tooltip" data-placement="top"
                            title=""
                            class="nav-link 
                            {{ session('active_sidebar') == 7 ? 'active' : ' ' }}
                            ">
                            <i class="nav-icon fas fa-copy"></i>
                            <p>Material Type</p>
                        </a>
                    </li>
                    <li class="nav-item has-tooltip">
                        <a href="{{ url('/resources/category') }}" data-toggle="tooltip" data-placement="top"
                            title=""
                            class="nav-link 
                            {{ session('active_sidebar') == 12 ? 'active' : ' ' }}
                            ">
                            <i class="nav-icon fas fa-list-alt"></i>
                            <p>Category</p>
                        </a>
                    </li>
                    <li class="nav-item has-tooltip">
                        <a href="{{ url('/resources/sublocation') }}" data-toggle="tooltip" data-placement="top"
                            title=""
                            class="nav-link 
                            {{ session('active_sidebar') == 6 ? 'active' : ' ' }}
                            ">
                            <i class="nav-icon fas fa-map-marker-alt"></i>
                            <p>Sublocation</p>
                        </a>
                    </li>
                        <li class="nav-item has-tooltip">
                            <a href="{{ url('/resources/department') }}" data-toggle="tooltip" data-placement="top"
                                title=""
                                class="nav-link 
                                {{ session('active_sidebar') == 18 ? 'active' : ' ' }}
                                ">
                                <i class="nav-icon fas fa-building"></i>
                                <p>Department</p>
                            </a>
                        </li>
                    <li class="nav-item has-tooltip">
                        <a href="{{ url('/resources/penalties') }}" data-toggle="tooltip" data-placement="top"
                            title=""
                            class="nav-link 
                            {{ session('active_sidebar') == 9 ? 'active' : ' ' }}
                            ">
                            <i class="nav-icon fas fa-ban"></i>
                            <p>Penalties</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link {{ session('active_sidebar') == 8 ? 'active' : ' ' }}">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Users
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ url('/manage/students') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Records</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('/bulk/upload-students') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Batch Upload</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-header"></li>
                    <li class="nav-header">Export</li>

                    <li class="nav-item has-tooltip">
                        <a href="/export/library-materials" data-toggle="tooltip" data-placement="top"
                            title=""
                            class="nav-link 
                            {{ session('active_sidebar') == 11 ? 'active' : ' ' }}
                            ">
                            <i class="nav-icon fas fa-file-export"></i>
                            <p>Export Library Records</p>
                        </a>
                    </li>

                    <li class="nav-header"></li>
                    <li class="nav-header">Administrator</li>

                    <li class="nav-item has-tooltip">
                        <a href="/list/administrators" data-toggle="tooltip" data-placement="top" title=""
                            class="nav-link 
                            {{ session('active_sidebar') == 10 ? 'active' : ' ' }}
                            ">
                            <i class="nav-icon fas fa-user"></i>
                            <p>Manage User</p>
                        </a>
                    </li>

                    <li class="nav-item has-tooltip">
                        <a href="{{ url('resources/admin-online-resources') }}" data-toggle="tooltip"
                            data-placement="top" title=""
                            class="nav-link 
                                {{ session('active_sidebar') == 18 ? 'active' : ' ' }}
                                ">
                            <i class="nav-icon fas fa-globe"></i>
                            <p>Online Resources</p>
                        </a>
                    </li>

                    {{-- <li class="nav-item has-tooltip">
                        <a href="/admin-view-logs" data-toggle="tooltip" data-placement="top" title=""
                            class="nav-link 
                                {{ session('active_sidebar') == 16 ? 'active' : ' ' }}
                                ">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Logs</p>
                        </a>
                    </li> --}}

                    <li class="nav-header"></li>
                    <li class="nav-item has-tooltip">
                        <a href="{{ url('logout') }}" data-toggle="tooltip" data-placement="top" title=""
                            class="nav-link">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Log out</p>
                        </a>
                    </li>
                </ul>
            </nav>
        @endif

        @if (session('usr_access') == 2)
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                    data-accordion="false">
                    <li class="nav-item">
                        <a href="{{ url('/admin/dashboard') }}" data-toggle="tooltip" data-placement="top"
                            title=""
                            class="nav-link 
                        {{ session('active_sidebar') == 1 ? 'active' : ' ' }}
                        ">
                            <i class="nav-icon fas fa-home nav-icon"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('/report/charts/') }}" data-toggle="tooltip" data-placement="top"
                            title="" class="nav-link  {{ session('active_sidebar') == 13 ? 'active' : ' ' }}">
                            <i class="nav-icon fas fa-chart-bar"></i>
                            <p>Charts</p>
                        </a>
                    </li>

                    <li class="nav-header"></li>
                    <li class="nav-header">Manage Library</li>

                    <li class="nav-item">
                        <a href="#" class="nav-link {{ session('active_sidebar') == 5 ? 'active' : ' ' }}">
                            <i class="nav-icon fas fa fa-book"></i>
                            <p>
                                Materials
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ url('/resources/manage') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>View Materials</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('/bulk/upload-resources') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Batch Upload</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item has-tooltip">
                        <a href="{{ url('/resources/material_type') }}" data-toggle="tooltip" data-placement="top"
                            title=""
                            class="nav-link 
                        {{ session('active_sidebar') == 7 ? 'active' : ' ' }}
                        ">
                            <i class="nav-icon fas fa-copy"></i>
                            <p>Material Type</p>
                        </a>
                    </li>
                    <li class="nav-item has-tooltip">
                        <a href="{{ url('/resources/category') }}" data-toggle="tooltip" data-placement="top"
                            title=""
                            class="nav-link 
                        {{ session('active_sidebar') == 12 ? 'active' : ' ' }}
                        ">
                            <i class="nav-icon fas fa-list-alt"></i>
                            <p>Category</p>
                        </a>
                    </li>
                    <li class="nav-item has-tooltip">
                        <a href="{{ url('/resources/sublocation') }}" data-toggle="tooltip" data-placement="top"
                            title=""
                            class="nav-link 
                        {{ session('active_sidebar') == 6 ? 'active' : ' ' }}
                        ">
                            <i class="nav-icon fas fa-map-marker-alt"></i>
                            <p>Sublocation</p>
                        </a>
                    </li>

                    <li class="nav-header"></li>
                    <li class="nav-item has-tooltip">
                        <a href="{{ url('logout') }}" data-toggle="tooltip" data-placement="top" title=""
                            class="nav-link">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Log out</p>
                        </a>
                    </li>
                </ul>
            </nav>
        @endif

        <br><br><br>
    </div>
</aside>

{{-- QR Scanning Checkout --}}
<div id="scan_qr1" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-info">
                Check Out
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <div class="row justify-content-center text-center">
                        <div class="col-md-12">
                            <div class="form-group">
                                <div>
                                {{-- <div style="width: 0;overflow: hidden; height: 0"> --}}
                                    <form id="qr" action="" method="post" onsubmit="return false;">
                                        @csrf
                                        <input type="text" class="form-control" id="book_qr_code" autofocus
                                            autocomplete="off" required />
                                    </form>
                                </div>
                                Scan QR or type in Accession No. and press Enter
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- QR Scanning Checkin --}}
<div id="scan_qr_checkin" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-info">
                Check In
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <div class="row justify-content-center text-center">
                        <div class="col-md-12">
                            <div class="form-group">
                                <div>
                                {{-- <div style="width: 0;overflow: hidden; height: 0"> --}}
                                    <form id="qr_checkin" action="" method="post" onsubmit="return false;">
                                        @csrf
                                        <input type="text" class="form-control" id="book_qr_code_checkin" autofocus
                                            autocomplete="off" required />
                                    </form>
                                </div>
                                Scan QR or type in Accession No. and press Enter
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>