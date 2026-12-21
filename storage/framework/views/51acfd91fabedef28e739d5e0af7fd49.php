
<?php $__env->startSection('title', 'My Requests - SeniorConnect'); ?>

<?php $__env->startSection('content'); ?>
<div class="sc-card bg-white p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bolder mb-0">My Requests</h4>
        <a href="<?php echo e(route('requests.create')); ?>" class="btn btn-sc-primary btn-sm px-4">+ New Request</a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="text-secondary border-bottom">
                <tr>
                    <th>Name & ID</th>
                    <th>Type</th>
                    <th>Contact</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $myRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $badge = match($record['status'] ?? 'Pending') {
                            'Approved' => 'bg-success-subtle text-success',
                            'Rejected' => 'bg-danger-subtle text-danger',
                            default => 'bg-warning-subtle text-warning-emphasis',
                        };
                    ?>
                    <tr>
                        <td>
                            <div class="fw-bold"><?php echo e($record['full_name']); ?></div>
                            <small class="text-secondary"><?php echo e($record['senior_id']); ?></small>
                        </td>
                        <td><?php echo e($record['assistance_type']); ?></td>
                        <td><?php echo e($record['contact_number']); ?></td>
                        <td><span class="badge rounded-pill <?php echo e($badge); ?>"><?php echo e($record['status']); ?></span></td>
                        <td class="text-secondary"><?php echo e($record['date'] ?? ''); ?></td>
                        <td>
                            <?php if($record['status'] === 'Pending'): ?>
                                <a href="<?php echo e(route('requests.edit', $record['id'])); ?>" class="btn btn-warning btn-sm rounded-pill px-3">Edit</a>
                                <form method="POST" action="<?php echo e(route('requests.destroy', $record['id'])); ?>" class="d-inline" onsubmit="return confirm('Delete this request?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-danger btn-sm rounded-pill px-3">Delete</button>
                                </form>
                            <?php else: ?>
                                <span class="text-secondary">Processed</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No requests submitted yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\LaravelProjects\wk7project\resources\views/requests/index.blade.php ENDPATH**/ ?>