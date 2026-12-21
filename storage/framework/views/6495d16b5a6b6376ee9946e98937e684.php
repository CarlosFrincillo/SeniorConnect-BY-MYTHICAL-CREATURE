<nav class="navbar navbar-expand-lg bg-white shadow-sm px-4 py-3">
    <div class="container-fluid">
        <a class="navbar-brand fw-bolder d-flex align-items-center gap-2 text-dark" href="<?php echo e(route('home')); ?>">
            <span class="sc-logo-icon"><i class="fa-solid fa-hand-holding-heart"></i></span>
            SeniorConnect
        </a>

        <?php if(!session()->has('logged_user')): ?>
            <div class="d-none d-md-flex gap-4 fw-bold small">
                <a href="<?php echo e(route('home')); ?>" class="text-decoration-none text-dark">Home</a>
                <a href="<?php echo e(route('services')); ?>" class="text-decoration-none text-dark">Services</a>
                <a href="<?php echo e(route('home')); ?>#about" class="text-decoration-none text-dark">About</a>
                <a href="<?php echo e(route('register')); ?>" class="text-decoration-none text-dark">Register</a>
            </div>
            <a href="<?php echo e(route('login')); ?>" class="btn btn-sm rounded-pill px-4 fw-bold" style="background:#e8effc;color:#1d2b53;">
                <i class="fa-solid fa-user me-1"></i> Login
            </a>
        <?php else: ?>
            <div class="d-flex align-items-center gap-3">
                <a href="<?php echo e(route('dashboard')); ?>" class="text-decoration-none fw-bold small text-dark d-none d-md-inline">Dashboard</a>
                <span class="fw-bold small px-3 py-1 rounded-pill bg-pastel-blue">
                    <i class="fa-solid <?php echo e(session('logged_user.role') === 'admin' ? 'fa-user-shield' : 'fa-user'); ?> me-1 text-primary"></i>
                    <?php echo e(session('logged_user.role') === 'admin' ? 'Admin' : session('logged_user.name')); ?>

                </span>
            </div>
        <?php endif; ?>
    </div>
</nav><?php /**PATH C:\xampp\htdocs\LaravelProjects\wk7project\resources\views/components/navbar.blade.php ENDPATH**/ ?>