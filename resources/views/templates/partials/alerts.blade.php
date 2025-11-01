<script>
    // $(function() {
    // 	var Toast = Swal.mixin({
    // 		toast: true,
    // 		position: 'center',
    // 		showConfirmButton: false,
    // 		timer: 5000,
    //         width: '800px',
    //         customClass: 'sweet-alert-lg',
    // 	});

    //     @if (session('errorMessage'))
    //         Toast.fire({
    //             type: 'error',
    //             title: '&nbsp;&nbsp;&nbsp; ERROR! {!! session('errorMessage') !!} &nbsp'
    //         })
    //     @elseif (session('successMessage'))
    //         Toast.fire({
    //             type: 'success',
    //             title: '&nbsp;&nbsp;&nbsp; SUCCESS! {!! session('successMessage') !!} &nbsp'
    //         })
    //     @elseif (session('infoMessage'))
    //         Toast.fire({
    //             type: 'info',
    //             title: '&nbsp;&nbsp;&nbsp; INFO! {!! session('infoMessage') !!} &nbsp'
    //         })
    //     @elseif (session('warningMessage'))
    //         Toast.fire({
    //             type: 'warning',
    //             title: '&nbsp;&nbsp;&nbsp; WARNING! {!! session('warningMessage') !!} &nbsp'
    //         })
    //     @elseif (session('secondaryMessage'))
    //         Toast.fire({
    //             type: 'info',
    //             title: '&nbsp;&nbsp;&nbsp; INFO! {!! session('secondaryMessage') !!} &nbsp'
    //         })
    //     @endif
    // });

    $(function() {
        toastr.options.timeOut = 10000;
        @if (Session::has('error'))
            toastr.error('{{ Session::get('error') }}');
        @elseif (Session::has('success'))
            toastr.success('{{ Session::get('success') }}');
        @endif
    });
</script>
