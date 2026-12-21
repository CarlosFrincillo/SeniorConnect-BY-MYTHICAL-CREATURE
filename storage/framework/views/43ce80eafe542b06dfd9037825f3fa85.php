
<?php $__env->startSection('title', 'New Request - SeniorConnect'); ?>

<?php $__env->startSection('content'); ?>
<div class="row align-items-center g-4">
    <div class="col-lg-5 text-center">
        <div class="sc-card bg-white d-inline-flex align-items-center justify-content-center mb-3" style="width:130px;height:130px;">
            <i class="fa-solid fa-clipboard-check display-3 text-primary"></i>
        </div>
        <h3 class="fw-bolder">Need Help?<br>We're here for you!</h3>
        <p class="text-secondary small mx-auto" style="max-width: 280px;">
            Submit an assistance request, schedule an appointment, or file a complaint from home.
        </p>
    </div>

    <div class="col-lg-7">
        <div class="sc-card bg-white p-4">
            <h5 class="fw-bolder mb-3">Assistance Request Form</h5>

            <form method="POST" action="<?php echo e(route('requests.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Full Name</label>
                        <input name="full_name" type="text" maxlength="100" class="form-control rounded-3" value="<?php echo e(old('full_name', session('logged_user.name'))); ?>" placeholder="Enter your full name" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Senior Citizen ID</label>
                        <input name="senior_id" type="text" maxlength="50" class="form-control rounded-3" value="<?php echo e(old('senior_id', session('logged_user.senior_id'))); ?>" placeholder="Enter your ID number" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Type of Assistance</label>
                        <select name="assistance_type" class="form-select rounded-3" required>
                            <option value="">Select assistance type</option>
                            <option value="Food" <?php echo e(old('assistance_type') === 'Food' ? 'selected' : ''); ?>>Food Assistance</option>
                            <option value="Medical" <?php echo e(old('assistance_type') === 'Medical' ? 'selected' : ''); ?>>Medical Assistance</option>
                            <option value="Educational" <?php echo e(old('assistance_type') === 'Educational' ? 'selected' : ''); ?>>Educational Programs</option>
                            <option value="Appointments" <?php echo e(old('assistance_type') === 'Appointments' ? 'selected' : ''); ?>>Appointment Scheduling</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Contact Number</label>
                        <input name="contact_number" type="text" maxlength="30" class="form-control rounded-3" value="<?php echo e(old('contact_number', session('logged_user.contact'))); ?>" placeholder="Enter your contact number" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Address</label>
                    <input name="address" type="text" maxlength="255" class="form-control rounded-3" value="<?php echo e(old('address', session('logged_user.address'))); ?>" placeholder="Enter your address" required>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold">Reason for Request</label>
                    <textarea name="reason" rows="3" minlength="5" maxlength="1000" class="form-control rounded-3" placeholder="Tell us what you need or your preferred schedule..." required><?php echo e(old('reason')); ?></textarea>
                </div>

                <button type="submit" class="btn btn-sc-primary w-100 py-2">
                    <i class="fa-solid fa-paper-plane me-1"></i> Submit Request
                </button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\LaravelProjects\wk7project\resources\views/requests/create.blade.php ENDPATH**/ ?>