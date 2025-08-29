$(document).ready(function(){
    // Prepare the preview for profile picture
        $("#wizard-picture").change(function(){
            // Maximum file size allowed
            var maxFileSize = 120; // 120kb
            var fileUpload = $('#wizard-picture');
            var size = parseFloat(fileUpload[0].files[0].size / 1024).toFixed(2);
            //Check if the file size is less than maximum file size
            if (size < maxFileSize) {
                readURL(this);
            } else {
                alert('File size should be less than 120kb');
                fileUpload.val(null);
                return false;
            }
        });
        $("#remove-image").on("click", function() {
            $('#wizardPicturePreview').attr('src', '').fadeIn('slow');
            $("#wizard-picture").val(null);
        });
        $("#remove-image").hide();
    });
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
    
            reader.onload = function (e) {
                $('#wizardPicturePreview').attr('src', e.target.result).fadeIn('slow');
                $("#remove-image").show();
            }
            reader.readAsDataURL(input.files[0]);
        }
    }