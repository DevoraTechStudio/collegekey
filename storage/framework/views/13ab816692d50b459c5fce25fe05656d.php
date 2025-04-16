

<?php $__env->startSection('title', 'Home Page'); ?>
<style>
    .form-control-position {
        top: 9px !important;
    }
</style>
<?php $__env->startSection('content'); ?>

<script>
var maxFiles = 4; // Maximum number of files allowed
var stopCount = 1; // Initial stop count (assuming stop 1 is already added)
    function Createtrip() {

  
        var div = document.getElementById('trucktrip');
        var num = document.getElementById('postid').value;
        var newdiv = document.createElement('div');
        num = parseInt(num);
        document.getElementById('postid').value = num + 1;
        var divIdName = 'trucktrip' + stopCount;
        newdiv.setAttribute('id', divIdName);
        newdiv.setAttribute('newimgid', stopCount);
        if (stopCount > maxFiles) {
        alert("You can only add up to 5 images.");
        return; // Prevent adding more than maxFiles
    }

        var newHTML = ` 
   <div  class="mt-2 form-box ">
                                        <div >
                                            <div class="row mb-2">
                                                <div class="col-9 col-lg-8 mb-1">
                                                    <input type="file" name="postimges[]"   accept="image/*,video/*"  class="mediainput" onchange="javascript:validateFiles($(this));">
                                                      <p class="error" style="color: red;"></p>
                                                </div>
                                                <div class="col-3 col-lg-4 text-lg-right">
                                                    <button class="btn btn-icon btn-danger delete-btn" type="button" onclick="deleteTrip('${divIdName}')">
                                                        <i class="bx bx-x"></i>
                                                        <span class="d-lg-inline-block d-none">Delete</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
    `;
    newdiv.innerHTML = newHTML;
    div.appendChild(newdiv);
    stopCount++;
}

function deleteTrip(divId) {
    var confirmDelete = confirm("Are you sure you want to delete this stop?");
    var divToRemove = document.getElementById(divId);
    if (divToRemove) {
        divToRemove.remove();
        stopCount--; // Decrement stop count after deletion
    }
}



// Attach event listener to add stop button
$('#imgadd').on('click', Createtrip);
</script>


<!-- BEGIN: Content-->
<div class="app-content content">
    <div class="content-overlay"></div>
    <div class="content-wrapper">


        <div class="content-header row">
            <div class="content-header-left col-12 mb-2 mt-1">
                <div class="breadcrumbs-top">
                    <h5 class="content-header-title float-left pr-1 mb-0">Post</h5>
                    <div class="breadcrumb-wrapper d-none d-sm-block">
                        <ol class="breadcrumb p-0 mb-0 pl-1">


                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="content-body">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                    </div>
                    <div class="card-body">
                        <form class="form form-vertical" id="uploadForm" action="<?php echo e(route('post.store')); ?>" method="post" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?> <!-- CSRF Token -->
                            <div class="form-body">
                                <div class="row">
                                    <div class="col-12">

                                        <div class="form-group">
                                            <label for="first-name-icon">Caption</label>
                                            <fieldset class="form-group">
                                                <textarea class="form-control" id="basicTextarea" name="caption"
                                                    rows="3" placeholder="Textarea"></textarea>
                                            </fieldset>
                                        </div>
                                    </div>


                                </div>

                                <div class="col-12 form-group ">
                                    <label for="first-name-icon">Add Images / Video</label>

                              
                                    <div  class="mt-2 form-box ">
                                        <div >
                                            <div class="row mb-2">
                                                <div class="col-9 col-lg-8 mb-1">
                                                <input type="file" name="postimges[]"  accept="image/*,video/*"  class="mediainput" onchange="javascript:validateFiles($(this));"  />
                                                <p class="error" style="color: red;"></p>

                                                </div>
                                             
                                            </div>
                                        </div>
                                    </div>

                                    <div class="style9" id="trucktrip"></div>
                                    <div class="col form-group p-0">
                                        <button class="btn btn-primary" id="imgadd"  type="button" onclick="javascript:Createtrip();" >
                                            <i class="bx bx-plus"></i>Add
                                        </button>
                                     
                                      
                                        <input type="hidden" name="postid" id="postid" value="1" />
                                        <input type="hidden" name="user_id" value="<?php echo e(session('user') ? session('user')->id : ''); ?>" />

                                    </div>
                                </div>

                          <div class="col-12 d-flex justify-content-end">
                                   <button type="submit" class="btn btn-primary mr-1">Submit</button>
                          </div>
                </div>
            </form>
        </div>
    </div>
</div>

</div>
</div>
</div>
<!-- END: Content-->
<?php $__env->stopSection(); ?>
<?php $__env->startSection('mycustom_script'); ?>
<script>
    const videoExtensions = ['.mp4', '.mov', '.avi', '.mkv', '.webm']; // Supported video extensions

    // Function to handle file validation
    function validateFiles($input) {
        const files = $input[0].files;
        const $errorElement = $input.siblings('.error'); // Target the error message for this input
        let isValid = true; // Validation flag for the current input

        $errorElement.text(''); // Clear previous error messages

        Array.from(files).forEach(file => {
            const fileName = file.name.toLowerCase();

            // Check if the file is a video by its extension
            if (videoExtensions.some(ext => fileName.endsWith(ext))) {
                const video = document.createElement('video'); // Create a new video element for this file
                video.preload = 'metadata';

                // Validate video duration
                video.onloadedmetadata = function () {
                    URL.revokeObjectURL(video.src); // Release memory
                    const duration = video.duration; // Duration in seconds
                    if (duration > 10) {
                        isValid = false;
                        $errorElement.text('Videos must be 10 seconds or shorter.');
                        $input.val(''); // Clear the input
                    }
                };

                video.src = URL.createObjectURL(file);
            }
        });
    }



    // On form submission, ensure all inputs are validated
    $('.uploadForm').on('submit', function (event) {
        const $form = $(this);
        let hasError = false;

        $form.find('.mediaInput').each(function () {
            if ($(this).val() === '') {
                hasError = true;
                const $errorElement = $(this).siblings('.error');
                $errorElement.text('Please select valid media before submitting.');
            }
        });

        if (hasError) {
            event.preventDefault(); // Prevent form submission if any validation fails
        }
    });


</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u536198492/domains/collegekey.org/public_html/resources/views/post/creat.blade.php ENDPATH**/ ?>