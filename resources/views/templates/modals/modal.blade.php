<div id="modal_edit_profile" class="modal fade">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h5 class="modal-title text-light">Set Profile Picture</h5>
            </div>
            <div class="modal-body">
                <form action="{{ url('/update-profile-picture') }}" method="post" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="form-group">
                        <div class="row">
                            <div class='col-md-12'>
                                <label for=''>Select Image<i style='color:red;'>*</i></label>
                                <br />
                                <div class='custom-file'>
                                    <input type='file' class='custom-file-input' name='profile_picture'
                                        value='Attach a file' aria-describedby='inputGroupFileAddon01' /><label
                                        class='custom-file-label' for='inputGroupFile01'>Choose file</label>
                                </div>
                                <small id='fileHelp' class='form-text text-muted'>If possible use square image. Allowed
                                    files: jpg or png (Must not exceed 1MB)</small>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div>
                            <button type="submit" class="btn btn-success btn-store-sr"> Submit </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(".custom-file-input").on("change", function() {
        var fileName = $(this).val().split("\\").pop();
        $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
    });
</script>
