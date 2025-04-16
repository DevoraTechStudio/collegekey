

<?php $__env->startSection('title', 'Home Page'); ?>
<style>
    .form-control-position {
    top: 9px !important;
    }
</style>
<?php $__env->startSection('content'); ?>

 <!-- BEGIN: Content-->
 <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="content-wrapper">


            <div class="content-header row">
                <div class="content-header-left col-12 mb-2 mt-1">
                    <div class="breadcrumbs-top">
                        <h5 class="content-header-title float-left pr-1 mb-0">Users</h5>
                        <div class="breadcrumb-wrapper d-none d-sm-block">
                            <ol class="breadcrumb p-0 mb-0 pl-1">
                       
                                <li class="breadcrumb-item active"><a href="">Creat</a>
                                </li>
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
                                <form class="form form-vertical" method="POST" action="<?php echo e(route('users.store')); ?>">
                <?php echo csrf_field(); ?> <!-- CSRF Token -->
                                        <div class="form-body">
                                            <div class="row">
                                         

                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="first-name-icon">user Name</label>
                                                        <div class="position-relative has-icon-left">
                                                            <input type="text" id="first-name-icon" class="form-control" name="user_name" placeholder="User Name">
                                                            <div class="form-control-position">
                                                                <i class="bx bx-user"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            

                                             
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="email-id-icon">Email</label>
                                                        <div class="position-relative has-icon-left">
                                                            <input type="email" id="email-id-icon" class="form-control" name="email" placeholder="Email">
                                                            <div class="form-control-position">
                                                                <i class="bx bx-mail-send"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="password-icon">Password</label>
                                                        <div class="position-relative has-icon-left">
                                                            <input type="password" id="password-icon" class="form-control" name="password" placeholder="Password">
                                                            <div class="form-control-position">
                                                                <i class="bx bx-lock"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                              

                                                <div class="col-12">
                                            <fieldset class="form-group">
                                            <label for="contact-info-icon">Role</label>
                                                <select name="role"class="form-control position-relative has-icon-left" id="basicSelect" required>
                                                <option value="">Select Users Role</option>

                                                <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($role->id); ?>"><?php echo e($role->type); ?></option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </select>
                                         
                                            </fieldset>
                                        </div>
                                           
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <div class="checkbox">
                                                            <input type="checkbox" class="checkbox-input" id="checkbox4">
                                                            <label for="checkbox4">Remember me</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 d-flex justify-content-end">
                                                    <button type="submit" class="btn btn-primary mr-1">Submit</button>
                                                    <button type="reset" class="btn btn-light-secondary">Reset</button>
                                                </div>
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

<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u536198492/domains/collegekey.org/public_html/resources/views/users/creat.blade.php ENDPATH**/ ?>