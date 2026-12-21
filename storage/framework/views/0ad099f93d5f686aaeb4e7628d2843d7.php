
<?php $__env->startSection('title', 'Benefits & Services'); ?>

<?php $__env->startSection('content'); ?>
<div class="text-center mb-4">
    <h2 class="fw-bolder">Our Services & Benefits</h2>
    <p class="text-secondary small">Clear information on social services available for senior citizens in Calbayog.</p>
</div>

<div class="row g-4" style="max-width: 780px; margin: 0 auto;">
    <div class="col-sm-6">
        <div class="sc-card bg-pastel-peach p-4 text-center h-100">
            <i class="fa-solid fa-basket-shopping fs-1 text-warning mb-2"></i>
            <h5 class="fw-bolder">Food & Social Pension</h5>
            <p class="small text-secondary mb-3">Monthly stipend and food pack support for qualified senior citizens.</p>
            <a href="<?php echo e(route('requests.create')); ?>" class="btn btn-sm btn-sc-primary px-3">Apply Online</a>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="sc-card bg-pastel-blue p-4 text-center h-100">
            <i class="fa-solid fa-kit-medical fs-1 text-primary mb-2"></i>
            <h5 class="fw-bolder">Medical Assistance</h5>
            <p class="small text-secondary mb-3">20% medicine discount, free check-ups, and healthcare referrals.</p>
            <a href="<?php echo e(route('requests.create')); ?>" class="btn btn-sm btn-sc-primary px-3">Request Help</a>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="sc-card bg-pastel-green p-4 text-center h-100">
            <i class="fa-solid fa-id-card fs-1 text-success mb-2"></i>
            <h5 class="fw-bolder">OSCA ID & Records</h5>
            <p class="small text-secondary mb-3">Register online and update your senior citizen record anytime.</p>
            <a href="<?php echo e(session()->has('logged_user') ? route('profile') : route('register')); ?>" class="btn btn-sm btn-sc-primary px-3">Manage Record</a>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="sc-card bg-pastel-yellow p-4 text-center h-100">
            <i class="fa-solid fa-calendar-check fs-1 text-warning mb-2"></i>
            <h5 class="fw-bolder">Appointments & Complaints</h5>
            <p class="small text-secondary mb-3">Book an office visit ahead of time or report a service concern online.</p>
            <a href="<?php echo e(route('requests.create')); ?>" class="btn btn-sm btn-sc-primary px-3">Schedule / Report</a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\LaravelProjects\wk7project\resources\views/services.blade.php ENDPATH**/ ?>