<div class="sc-sidebar d-flex flex-column justify-content-between p-4 shadow-sm">
    <div>
        <div class="text-center mb-4 pb-3 border-bottom border-white border-opacity-10">
            <div class="rounded-circle bg-primary bg-opacity-50 border border-2 border-white d-inline-flex align-items-center justify-content-center mb-2" style="width:58px;height:58px;">
                <i class="fa-solid <?php echo e(session('logged_user.role') === 'admin' ? 'fa-user-shield' : 'fa-user'); ?> fs-4"></i>
            </div>
            <div class="fw-bold"><?php echo e(session('logged_user.name')); ?></div>
            <small class="text-white-50"><?php echo e(session('logged_user.role') === 'admin' ? 'Administrator' : 'Senior Citizen'); ?></small>
        </div>

        <nav class="nav flex-column small">
            <a href="<?php echo e(route('dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                <i class="fa-solid fa-house"></i> Dashboard
            </a>

            <?php if(session('logged_user.role') === 'admin'): ?>
                <a href="<?php echo e(route('admin.requests.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.requests.*') ? 'active' : ''); ?>">
                    <i class="fa-solid fa-file-circle-check"></i> Manage Requests
                </a>
                <a href="<?php echo e(route('services')); ?>" class="nav-link <?php echo e(request()->routeIs('services') ? 'active' : ''); ?>">
                    <i class="fa-solid fa-hand-holding-heart"></i> Benefits Info
                </a>
            <?php else: ?>
                <a href="<?php echo e(route('services')); ?>" class="nav-link <?php echo e(request()->routeIs('services') ? 'active' : ''); ?>">
                    <i class="fa-solid fa-hand-holding-heart"></i> Benefits & Info
                </a>
                <a href="<?php echo e(route('requests.create')); ?>" class="nav-link <?php echo e(request()->routeIs('requests.create') ? 'active' : ''); ?>">
                    <i class="fa-solid fa-calendar-plus"></i> Request / Schedule
                </a>
                <a href="<?php echo e(route('requests.index')); ?>" class="nav-link <?php echo e(request()->routeIs('requests.index') ? 'active' : ''); ?>">
                    <i class="fa-solid fa-list-check"></i> My Requests
                </a>
            <?php endif; ?>

            <a href="<?php echo e(route('profile')); ?>" class="nav-link <?php echo e(request()->routeIs('profile') ? 'active' : ''); ?>">
                <i class="fa-solid fa-id-card"></i> My Record
            </a>
        </nav>
    </div>

    <form method="POST" action="<?php echo e(route('logout')); ?>" class="mt-4 pt-3 border-top border-white border-opacity-10">
        <?php echo csrf_field(); ?>
        <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </button>
    </form>
</div><?php /**PATH C:\xampp\htdocs\LaravelProjects\wk7project\resources\views/components/sidebar.blade.php ENDPATH**/ ?>