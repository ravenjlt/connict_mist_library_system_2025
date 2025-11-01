@if (session()->has('usr_id'))
@else
    <script type="text/javascript">
        window.location = "{{ url('/') }}";
    </script>
@endif
