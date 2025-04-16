<?php $__env->startSection('title', 'Home Page'); ?>

<?php $__env->startSection('content'); ?>

   <!-- BEGIN: Content-->
   <div class="app-content content"> 
        <div class="content-overlay"></div>
        <div class="content-wrapper">
        <?php if(session('toastMessage')): ?>
    <div class="toast align-items-center text-white <?php echo e(session('toastclass')); ?>" role="alert" aria-live="assertive" aria-atomic="true" style="position: fixed; top: 10px; right: 10px;">
        <div class="d-flex">
            <div class="toast-body">
                <?php echo e(session('toastMessage')); ?>

            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>

    <script>
        // Initialize and show the toast
        var toast = new bootstrap.Toast(document.querySelector('.toast'));
        toast.show();
    </script>
<?php endif; ?>
            <div class="content-header row">
                <div class="content-header-left col-12 mb-2 mt-1">
                    <div class="breadcrumbs-top">
                        <h5 class="content-header-title float-left pr-1 mb-0">Post</h5>
                        <div class="breadcrumb-wrapper d-none d-sm-block">
                            <ol class="breadcrumb p-0 mb-0 pl-1">
                        
                                <li class="breadcrumb-item active"><a href="<?php echo e(route('post.creat')); ?>">Create</a>
                                </li>
                            </ol>
                        </div>
                    </div> 
                </div>
            </div>
            <div class="content-body">
             
                <!-- Zero configuration table -->
                <section id="basic-datatable">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                             
                                <div class="card-body card-dashboard">
                               
                                    <div class="table-responsive">
                                        <table class="table zero-configuration">
                                            <thead>
                                                
                                                <tr>
                                                    <th>id</th>
                                                    <th>Caption</th>
                                                    <th>Images</th>
                                                    <th>URl</th>
                                                    <!-- <th>Cloud Flare Url</th> -->
                                                    <th>Post type</th>
                                                    <th>actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php $__currentLoopData = $post; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $posts): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td><?php echo e($posts->id); ?></td>
                                                    <td><?php echo e($posts->caption); ?></td>
                                                    <td> 
 <div class="d-flex align-items-center"> 
 <?php if(!empty($posts['postimages'])): ?>
        <?php $__currentLoopData = $posts['postimages']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                // Get the file extension (lowercase for comparison)
                $extension = strtolower(pathinfo($post['images'], PATHINFO_EXTENSION));
            ?>

            <?php if(in_array($extension, ['jpg', 'jpeg', 'png', 'gif','webp'])): ?>
                <!-- Display image -->
                <img width="100" height="100" style="object-fit: cover;     margin-right: 20px;" src="<?php echo e(asset('media/post_image/' . $post['images'])); ?>" alt=""  >
            <?php elseif(in_array($extension, ['mp4', 'avi', 'mov', 'webm'])): ?>
                <!-- Display video -->
                <video width="100" height="100" style="object-fit: cover;     margin-right: 20px;" controls autoplay  >
                    <source src="<?php echo e(asset('media/post_image/' . $post['images'])); ?>" type="video/<?php echo e($extension); ?>">
                    Your browser does not support the video tag.
                </video>
            <?php else: ?>
                <p>Unsupported file type</p>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php else: ?>
        No Role Assigned
    <?php endif; ?>
 </div>
</td>
<td><?php echo e($posts->url); ?></td>
<!-- <td><?php echo e($post->cloud_flare_url); ?></td> -->
<td><?php echo e($posts->post_type); ?></td>
                                                    <td>
                                    <!-- Example Actions (Edit, Delete) -->
                                    <a href="<?php echo e(route('post.edit', $posts->id)); ?>"><i class="bx bx-edit-alt mr-1"></i></a>
                                    <a href="javascript:;" class="item-delete text-danger" data-id="<?php echo e($posts->id); ?>">
                                <i class='bx bx-trash-alt'></i>
                            </a>
                                </td>
                                                </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                              
                                            </tbody>
                                        
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
          

            </div>
        </div>
    </div>
    <!-- END: Content-->
<!-- jQuery -->
 <!-- Bootstrap JS -->



<?php $__env->stopSection(); ?>
<?php $__env->startSection('mycustom_script'); ?>
<script>
     $(document).on('click', '.item-delete', function() {
            var _this = $(this);
            var cat_id = $(this).data('id');
            if (confirm('<?php echo e(__('Are you sure you want to delete this post ?')); ?>')) {
                $.ajax({
                    type: 'DELETE',
                    url: '<?php echo e(route('post.destroy', ':id')); ?>'.replace(':id', cat_id),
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
                        alert('<?php echo e(__('An error occurred while deleting the Product')); ?> ' + error);
            }
        });
    }
        });
</script>
<?php $__env->stopSection(); ?>




<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u536198492/domains/collegekey.org/public_html/resources/views/post/index.blade.php ENDPATH**/ ?>