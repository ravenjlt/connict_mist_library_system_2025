@extends('templates.layouts.main')
@section('content')
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.css">
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.0/jquery.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.min.js"></script>

    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                href="{{ url('/library', [get_school_abbr(session('school_id'))]) }}">Home</a></li>
                        <li class="breadcrumb-item active">Charts</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    Library Statistics
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h6 class="text-bold text-center">Total Issued Materials Per Quarter</h6>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mt-4">
                            <div id="total_borrowed_per_qua" style="height: 250px; border:2px solid gray "></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mt-4">
                            <h6 class="text-bold text-center">Total Library Items per Material Type</h6>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mt-3">
                            <div id="total_items_per_type" style="height: 250px; border:2px solid gray "></div>
                        </div>
                    </div>
                  
                    <form action="{{ url('/admin/top-borrower-chart') }}" method="post">
                        {{ csrf_field() }}
                        <div class="row mt-5">
                            <div class="col-md-2">
                                <label for="">From</label>
                                <input type="month" name="date_from" id="" value="{{ session('date_from') }}"
                                    class="form-control">
                            </div>
                            <div class="col-md-2">
                                <label for="">To</label>
                                <input type="month" name="date_to" id="" value="{{ session('date_to') }}"
                                    class="form-control">
                            </div>
                            <div class="col-md-2 mt-2">
                                <button class="btn btn-secondary mt-4"><i class="fa fa-search"></i> Generate</button>
                            </div>
                        </div>
                    </form>
                    <div class="row">
                        <div class="col-md-12 mt-5">
                            <h6 class="text-bold text-center">Top Student Borrowers</h6>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mt-3">
                            <div id="top_borrowers" style="height: 250px; border:2px solid gray "></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mt-5">
                            <h6 class="text-bold text-center">Top Faculty Borrowers</h6>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mt-3">
                            <div id="top_faculty_borrowers" style="height: 250px; border:2px solid gray "></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mt-5">
                            <h6 class="text-bold text-center">Top Borrowed Books</h6>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mt-3">
                            <div id="top_borrowed_books" style="height: 250px; border:2px solid gray "></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        const label = <?php echo json_encode($list); ?>;
        new Morris.Bar({
            element: 'total_borrowed_per_qua',
            data: label,
            xkey: ['year'],
            ykeys: ['value'],
            labels: ['Materials']
        });

        const materials = <?php echo json_encode($materials); ?>;
        new Morris.Bar({
            element: 'total_items_per_type',
            data: materials,
            xkey: ['type'],
            ykeys: ['total'],
            labels: ['Total']
        });

        //student
        const top_borrowers = <?php echo json_encode($top_borrowers); ?>;
        new Morris.Bar({
            element: 'top_borrowers',
            data: top_borrowers,
            xkey: ['student'],
            ykeys: ['total'],
            labels: ['Total']
        });

          //faculty
        const top_faculty_borrowers = <?php echo json_encode($top_faculty_borrowers); ?>;
        new Morris.Bar({
            element: 'top_faculty_borrowers',
            data: top_faculty_borrowers,
            xkey: ['faculty'],
            ykeys: ['total'],
            labels: ['Total']
        });

          //books
        const top_borrowed_books = <?php echo json_encode($top_borrowed_books); ?>;
        new Morris.Bar({
            element: 'top_borrowed_books',
            data: top_borrowed_books,
            xkey: ['books'],
            ykeys: ['total'],
            labels: ['Total']
        });
    </script>
@endsection
