   <!-- BEGIN: Main Menu-->
    <div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
        <div class="navbar-header">
            <ul class="nav navbar-nav flex-row">
                <li class="nav-item mr-auto"><a class="navbar-brand" href="../../../html/ltr/vertical-menu-template/index.html">
                        <div class="brand-logo">
                            <img src="<?php echo e(asset('app-assets/images/logo/UNIConnect_Internal_Logo_1-removebg-preview.png')); ?>" alt="" width="60" height="60">
                        </div>
                        <h2 class="brand-text mb-0" style="    margin-left: 25px;
    margin-top: 43px; color: #1A7787;">College Key</h2>
                    </a></li>
                <!-- <li class="nav-item nav-toggle"><a class="nav-link modern-nav-toggle pr-0" data-toggle="collapse"><i class="bx bx-x d-block d-xl-none font-medium-4 primary"></i><i class="toggle-icon bx bx-disc font-medium-4 d-none d-xl-block primary" data-ticon="bx-disc"></i></a></li> -->
            </ul>
        </div>
        <div class="shadow-bottom"></div>
        <div class="main-menu-content mt-5 ">
            <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation" data-icon-style="lines">
            <li class=" nav-item"><a href="<?php echo e(route('profile.edit')); ?>"><i class="menu-livicon" data-icon="desktop"></i><span class="menu-title text-truncate" data-i18n="Dashboard">Dashboard</span></a>
              
                </li>
                <li class=" navigation-header text-truncate"><span data-i18n="Apps">Apps</span>
                </li>
                <li class=" nav-item"><a href="<?php echo e(route('users.index')); ?>"><i class="menu-icon tf-icons bx bx-user"></i><span class="menu-title text-truncate" data-i18n="Users">Users</span></a>
                </li>
                <li class=" nav-item"><a href="<?php echo e(route('type.index')); ?>"><i class="menu-icon tf-icons bx bx-user"></i><span class="menu-title text-truncate" data-i18n="Users">Club & Business Type</span></a>
                </li>
                <!-- <li class=" nav-item"><a href="<?php echo e(route('role.index')); ?>"><i class="menu-icon tf-icons bx bx-user"></i><span class="menu-title text-truncate" data-i18n="Users">Role</span></a>
                </li>-->
                <li class=" nav-item"><a href="<?php echo e(route('post.index')); ?>"><i class="menu-icon tf-icons bx bx-layout"></i><span class="menu-title text-truncate" data-i18n="Users">Post</span></a>
                </li> 
            </ul>
        </div>
    </div>
    <!-- END: Main Menu-->  <?php /**PATH /home/u536198492/domains/dodgerblue-cod-372687.hostingersite.com/public_html/resources/views/layouts/sidebar.blade.php ENDPATH**/ ?>