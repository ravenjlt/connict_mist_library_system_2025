<script type="text/javascript" src="{{ asset('mainfrontend/plugins/jquery/dist/jquery.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('mainfrontend/plugins/jquery-ui/jquery-ui.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('mainfrontend/plugins/tether/js/tether.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('mainfrontend/plugins/raty/jquery.raty-fa.js') }}"></script>
<script type="text/javascript" src="{{ asset('mainfrontend/plugins/bootstrap/dist/js/popper.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('mainfrontend/plugins/bootstrap/dist/js/bootstrap.min.js') }}"></script>
<script type="text/javascript"
    src="{{ asset('mainfrontend/plugins/seiyria-bootstrap-slider/dist/bootstrap-slider.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('mainfrontend/plugins/slick-carousel/slick/slick.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('mainfrontend/plugins/fancybox/jquery.fancybox.pack.js') }}"></script>
<script type="text/javascript" src="{{ asset('mainfrontend/plugins/smoothscroll/SmoothScroll.min.js') }}"></script>
<script type="text/javascript"
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCC72vZw-6tGqFyRhhg5CkF2fqfILn2Tsw"></script>
<script type="text/javascript" src="{{ asset('mainfrontend/js/scripts.js') }}"></script>

<script src="{{ asset('adminlte/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>

<script src="{{ asset('adminlte/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>

<script src="https://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script>
{!! Toastr::message() !!}

<script>
    $(function() {
        $("#example1").DataTable({
            "iDisplayLength": 10,
        });
        $("#sample0").DataTable({
            "iDisplayLength": 10,
        });
        $("#sample1").DataTable({
            "iDisplayLength": 10,
        });
        $("#sample2").DataTable({
            "iDisplayLength": 10,
        });
        $("#sample3").DataTable({
            "iDisplayLength": 10,
        });
        $("#sample4").DataTable({
            "iDisplayLength": 10,
        });
        $("#sample5").DataTable({
            "iDisplayLength": 10,
        });
        $("#sample6").DataTable({
            "iDisplayLength": 10,
        });
        $("#sample7").DataTable({
            "iDisplayLength": 10,
        });
        $("#sample8").DataTable({
            "iDisplayLength": 10,
        });
        $("#sample9").DataTable({
            "iDisplayLength": 10,
        });
        $("#extra1").DataTable({
            "iDisplayLength": 10,
        });
        $("#extra2").DataTable({
            "iDisplayLength": 10,
        });

        $('#example2').DataTable({
            "iDisplayLength": 10,
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]]
        });

        $('.select2').select2()

        $('.select2bs4').select2({
            theme: 'bootstrap4'
        })
    });
</script>
