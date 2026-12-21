
<?php $__env->startSection('title', 'My Record - SeniorConnect'); ?>

<?php $__env->startSection('content'); ?>
<div class="sc-card bg-white p-4 p-md-5" style="max-width: 720px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bolder mb-0">My Senior Citizen Record</h4>
            <small class="text-secondary">Keep your personal details up to date without visiting the office.</small>
        </div>
        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">Active</span>
    </div>

    <form method="POST" action="<?php echo e(route('profile.update')); ?>">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label small fw-bold">Full Name</label>
                <input name="name" type="text" class="form-control rounded-3" value="<?php echo e(old('name', $user['name'])); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-bold">Senior Citizen ID</label>
                <input name="senior_id" type="text" class="form-control rounded-3" value="<?php echo e(old('senior_id', $user['senior_id'] ?? '')); ?>" required>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label small fw-bold">Contact Number</label>
                <input name="contact" type="text" class="form-control rounded-3" value="<?php echo e(old('contact', $user['contact'] ?? '')); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-bold">Email (Read-Only)</label>
                <input type="email" class="form-control rounded-3 bg-light" value="<?php echo e($user['email']); ?>" readonly>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label small fw-bold">Address</label>
            <input name="address" type="text" class="form-control rounded-3" value="<?php echo e(old('address', $user['address'] ?? '')); ?>" required>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-sc-primary px-4">Save Changes</button>
            <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-light rounded-pill px-4 fw-bold">Back</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\LaravelProjects\wk7project\resources\views/profile.blade.php ENDPATH**/ ?>