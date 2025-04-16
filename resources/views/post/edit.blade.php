@extends('layouts.main')

@section('title', 'Home Page')
<style>
    .form-control-position {
        top: 9px !important;
    }
</style>
@section('content')

<script>
    var maxFiles = 4; // Maximum number of files allowed
    var stopCount = 1; // Initial stop count (assuming stop 1 is already added)
    function Createtrip() {


        var div = document.getElementById('trucktrip');
        var num = document.getElementById('postid').value;
        var newdiv = document.createElement('div');
        num = parseInt(num);
        document.getElementById('postid').value = num + 1;
        var stopCount = num;
        var divIdName = 'trucktrip' + stopCount;

        newdiv.setAttribute('id', divIdName);
        newdiv.setAttribute('newimgid', stopCount);
        if (num > maxFiles) {
            var postidvalue = document.getElementById('postid').value;

            var updatedPostid = parseInt(postidvalue) - 1;

            document.getElementById('postid').value = updatedPostid;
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
            var postidvalue = document.getElementById('postid').value;

            var updatedPostid = parseInt(postidvalue) - 1;

            document.getElementById('postid').value = updatedPostid;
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
                        <form class="form form-vertical" id="uploadForm" action="{{ route('post.update', $post->id) }}"
                            method="post" enctype="multipart/form-data">
                            @csrf <!-- CSRF Token -->
                            <div class="form-body">
                                <div class="row">
                                    <div class="col-12">

                                        <div class="form-group">
                                            <label for="first-name-icon">Caption</label>
                                            <fieldset class="form-group">
                                                <textarea class="form-control" id="basicTextarea" name="caption"
                                                    value="{{$post->caption }}" rows="3"
                                                    placeholder="Textarea">{{$post->caption }}</textarea>
                                            </fieldset>
                                        </div>
                                    </div>


                                </div>

                                <div class="col-12 form-group ">
                                    <label for="first-name-icon">Add Images / Video</label>



                                    @if (!empty($post['postimages']))
                                                                    @foreach ($post['postimages'] as $index => $posts)

                                                                                                    <div id="trucktrip{{ $index + 1 }}" newimgid="{{ $index + 1 }}">
                                                                                                        <div class="mt-2 form-box ">
                                                                                                            <div>
                                                                                                                <div class="row mb-2 align-items-center">


                                                                                                                    <div class="col-9 col-lg-8 mb-1">

                                                                                                                        @php
                                                                                                                            // Get the file extension (lowercase for comparison)
                                                                                                                            $extension = strtolower(pathinfo($posts['images'], PATHINFO_EXTENSION));
                                                                                                                        @endphp

                                                                                                                        @if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                                                                                                            <!-- Display image -->
                                                                                                                            <img src="{{ asset('media/post_image/' . $posts['images']) }}"
                                                                                                                                alt="" width="200" height="200" style="object-fit: cover;">
                                                                                                                        @elseif (in_array($extension, ['mp4', 'avi', 'mov', 'webm']))
                                                                                                                            <!-- Display video -->
                                                                                                                            <video width="200" height="200" style="object-fit: cover;" controls autoplay>
                                                                                                                                <source
                                                                                                                                    src="{{ asset('media/post_image/' . $posts['images']) }}"
                                                                                                                                    type="video/{{ $extension }}">
                                                                                                                                Your browser does not support the video tag.
                                                                                                                            </video>
                                                                                                                        @else
                                                                                                                            <p>Unsupported file type</p>
                                                                                                                        @endif

                                                                                                                    </div>
                                                                                                                    <div class="col-3 col-lg-4 text-lg-right">
                                                                                                                        <button
                                                                                                                            class="btn btn-icon btn-danger delete-btn delete-postimg"
                                                                                                                            type="button" data-id="{{ $posts->id }}"
                                                                                                                            onclick="deleteTrip('trucktrip{{ $index + 1 }}')">
                                                                                                                            <i class="bx bx-x"></i>
                                                                                                                            <span class="d-lg-inline-block d-none">Delete</span>
                                                                                                                        </button>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>


                                                                    @endforeach
                                    @else
                                        No Role Assigned
                                    @endif

                                    <input type="hidden" name="postid" id="postid"
                                        value="{{ count($post['postimages']) + 1}}" />
                                    <div class="mt-2 form-box ">
                                        <div>
                                            <div class="row mb-2 align-items-center">
                                                <div class="col-9 col-lg-3 mb-1">
                                                    <input type="file" name="postimges[]" 
                                                        accept="image/*,video/*" class="mediainput"
                                                        onchange="javascript:validateFiles($(this));" />

                                                    <p class="error" style="color: red;"></p>

                                                </div>



                                            </div>
                                        </div>
                                    </div>


                                    <div class="style9" id="trucktrip"></div>
                                    <div class="col form-group p-0">
                                        <button class="btn btn-primary" id="imgadd" type="button"
                                            onclick="javascript:Createtrip();">
                                            <i class="bx bx-plus"></i>Add
                                        </button>

                                        <input type="hidden" name="user_id" value="{{ session('user') ? session('user')->id : '' }}" />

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
@endsection
@section('mycustom_script')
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





    $(document).on('click', '.delete-postimg', function () {
        var _this = $(this);
        var cat_id = $(this).data('id');

        console.log(cat_id);
        $.ajax({
            type: 'POST',
            url: '{{ route('post.postimgdelete', ':id') }}'.replace(':id', cat_id),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            // success: function(response) {
            //     alert(response.message);
            //     _this.closest('tr').remove();
            // },
            success: function (response) {
                const toastMessage = response.toastMessage;
                const toastclass = response.toastclass;

                $('.toast-header').addClass(toastclass);
                $('.toast-body').text(toastMessage);
                $('.toast').toast('show');

                _this.closest('tr').remove(); // Remove table row
            },
            error: function (xhr, status, error) {
                alert('{{ __('An error occurred while deleting the Product')}} ' + error);
            }
        });
    });


</script>
@endsection