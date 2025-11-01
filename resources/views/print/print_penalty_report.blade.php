<style>
    body {
        font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif !important;
    }

    table,
    td,
    th {
        border: 1px solid #ddd;
        text-align: left;
    }

    table {
        border-collapse: collapse;
        width: 100%;
    }

    th,
    td {
        padding: 15px;
    }

    .brand-image {
        height: 120px;
    }

    @media print {

        html,
        body {
            height: 100%;
            margin: 0 !important;
            padding: 0 !important;
            overflow: hidden;
        }

        div.solid {
            border: 2px solid black !important;
        }

        .name {
            border: 1px solid black;
            margin-top: -4px;
        }

    }
</style>
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    @include('templates.partials.head')
</head>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
    <div class="wrapper">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row mt-2">
                            <div class="col-md-12" style="text-align: center">
                                <h2>Library Overdue Fines</h2>
                                <h6>{!! session('school_name') !!}</h6>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <table>
                                    <thead>
                                        <td class="text-center font-weight-bold">No.</td>
                                        <td class="text-center font-weight-bold">Borrower</td>
                                        <td class="text-center font-weight-bold">Item</td>
                                        <td class="text-center font-weight-bold">Amount</td>
                                    </thead>
                                    <tbody>
                                        @php $i = 1; @endphp
                                        @foreach (get_all_library_fines() as $list)
                                            <tr>
                                                <td class="text-center font-weight-bold">{{ $i }}</td>
                                                <td>{{ $list->stud_firstname }} {{ $list->stud_lastname }}</td>
                                                <td class="text-center">
                                                    <small>{{ $list->book_accession ? $list->book_accession : $list->book_isbn }}
                                                    </small>
                                                </td>
                                                <td class="text-center">₱ {{ get_total_fines($list->bor_id) }}</td>
                                            </tr>
                                            @php $i = $i + 1; @endphp
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<script>
    window.addEventListener("load", window.print());
</script>

</html>
