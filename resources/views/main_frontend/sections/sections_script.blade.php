<script type="text/javascript" src="{{ asset('mainfrontend/plugins/jquery/dist/jquery.min.js') }}"></script>

<script>
    $(document).ready(function() {
        var subloc = <?php echo json_encode(get_sublocation()); ?>;
        $('.subloc-empty').hide();
        $(".apply_filters").prop('hidden', false);

        $('.sublocation-enabled').hide();

        $(".apply_filters").click(function() {
            $(".apply_filters2").prop('hidden', false);
            $(".apply_filters").prop('hidden', true);
            $('.narrow-search').prop('hidden', false);

            $('#advanced').val('1').change();
        });

        $(".apply_filters2").click(function() {
            $(".apply_filters2").prop('hidden', true);
            $(".apply_filters").prop('hidden', false);
            $('.narrow-search').prop('hidden', true);

            $('#advanced').val('0').change();
        });

        $(".material").on('click', 'li', function() {
            var selected_material = $(this).val()
            $('#mat_id').val(selected_material).change();
        });

        $(".sublocation").on('click', 'li', function() {
            var selected_sublocation = $(this).val()
            $('#sub_id').val(selected_sublocation).change();
        });
        
         $('.view_book').click(function() {
            var data_one = $(this).attr('data_book');
            var res = data_one.split("%$#!");

            $('#book_isbn').val(res[0]).change();
            $('#book_title').val(res[1]).change();
            $('#subloc_name').val(res[2]).change();
            $('#avail').val(res[3]).change();
            $('#copies').val(res[4]).change();
            $('#mat_name').val(res[5]).change();
            $('#book_intro').val(res[6]).change();
            $('#book_publisher').val(res[7]).change();
            $('#book_city_published').val(res[8]).change();
            $('#book_date_published').val(res[9]).change();
            $('#book_call_num').val(res[10]).change();
            $('#book_accession').val(res[11]).change();
            $(view_book).modal('show');
        });
    });

    $(window).on('load', function() {
        $(student_logs).modal('show');
        $('.close').click(function() {
            $(student_logs).modal('hide');
        })
    });
</script>
<script src="https://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script>
{!! Toastr::message() !!}
