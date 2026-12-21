<?php $__env->startSection('title', 'SeniorConnect - Home'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="row align-items-center g-5">
        <div class="col-md-6">
            <h1 class="display-4 fw-bolder">SeniorConnect</h1>
            <h2 class="fw-bolder mt-2 lh-sm">Care Today,<br>Support Tomorrow.</h2>
            <p class="text-secondary mt-3">
                A community-help platform for our beloved senior citizens in Calbayog—making registration, benefits, announcements, complaints, records, and appointments simple and accessible online.
            </p>
            <div class="d-flex gap-3 mt-4">
                <a href="<?php echo e(session()->has('logged_user') ? route('dashboard') : route('register')); ?>" class="btn btn-sc-gold px-4 py-2 shadow-sm">
                    Get Started <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
                <a href="<?php echo e(route('services')); ?>" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-bold">
                    View Benefits
                </a>
            </div>
        </div>

        <div class="col-md-6 text-center">
            <div class="bg-white sc-card p-5 d-inline-block">
                <i class="fa-solid fa-people-group display-1 text-primary mb-3"></i>
                <h5 class="fw-bold mb-1">Calbayog Senior Community</h5>
                <small class="text-muted">Skip long waiting lines—access services from home</small>
            </div>
        </div>
    </div>

    <div id="about" class="bg-white sc-card p-4 mt-5">
        <div class="row text-center text-md-start g-4">
            <div class="col-md-4 d-flex align-items-center justify-content-center gap-3">
                <div class="rounded-4 bg-pastel-blue p-3 text-primary fs-4"><i class="fa-solid fa-users"></i></div>
                <div class="fw-bolder lh-sm">Community<br>Support</div>
            </div>
            <div class="col-md-4 d-flex align-items-center justify-content-center gap-3">
                <div class="rounded-4 bg-pastel-blue p-3 text-primary fs-4"><i class="fa-solid fa-shield-halved"></i></div>
                <div class="fw-bolder lh-sm">Trusted &<br>Secure</div>
            </div>
            <div class="col-md-4 d-flex align-items-center justify-content-center gap-3">
                <div class="rounded-4 bg-pastel-peach p-3 text-danger fs-4"><i class="fa-solid fa-heart"></i></div>
                <div class="fw-bolder lh-sm">A More Caring<br>Calbayog</div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\LaravelProjects\wk7project\resources\views/welcome.blade.php ENDPATH**/ ?>