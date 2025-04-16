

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
                        <h5 class="content-header-title float-left pr-1 mb-0">Type</h5>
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
                            <form class="form form-vertical" method="POST" action="<?php echo e(route('type.store')); ?>">
                                <?php echo csrf_field(); ?> <!-- CSRF Token -->
                                <div class="form-body">
                                    <div class="row">


                                        <div class="col-12">
                                            <fieldset class="form-group">
                                                <label for="contact-info-icon">Type</label>
                                                <select name="type" class="form-control position-relative has-icon-left"
                                                    id="basicSelect" required>
                                                    <option value="">Select Type</option>
                                                    <option value="business">Business</option>
                                                    <option value="club">Club</option>

                                                </select>

                                            </fieldset>
                                        </div>


                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="first-name-icon">Name</label>
                                                <div class="position-relative has-icon-left">
                                                    <input type="text" id="first-name-icon" class="form-control" name="typename"
                                                        placeholder="Add Name">
                                                    <div class="form-control-position">
                                                    </div>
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
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u536198492/domains/collegekey.org/public_html/resources/views/type/creat.blade.php ENDPATH**/ ?>