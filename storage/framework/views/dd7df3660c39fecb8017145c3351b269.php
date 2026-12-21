<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'SeniorConnect'); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Nunito', sans-serif; background-color: #eef4fc; color: #1d2b53; }
        .sc-sidebar { background-color: #1c284c; color: #fff; border-radius: 22px; min-height: calc(100vh - 110px); }
        .sc-sidebar .nav-link { color: #d8e2f3; font-weight: 600; border-radius: 12px; padding: 10px 14px; display: flex; align-items: center; gap: 10px; margin-bottom: 4px; }
        .sc-sidebar .nav-link:hover, .sc-sidebar .nav-link.active { background-color: #4f5d95; color: #fff; }
        .sc-logo-icon { width: 36px; height: 36px; border-radius: 50%; background: #3f5199; color: #fff; display: inline-flex; align-items: center; justify-content: center; }
        .sc-card { border: none; border-radius: 22px; box-shadow: 0 4px 14px rgba(29, 43, 83, 0.06); }
        .bg-pastel-blue { background-color: #e3effd; }
        .bg-pastel-green { background-color: #e6f6e9; }
        .bg-pastel-yellow { background-color: #fdf2db; }
        .bg-pastel-purple { background-color: #ece8fc; }
        .bg-pastel-peach { background-color: #fde7e3; }
        .btn-sc-primary { background-color: #3f4a99; color: #fff; border-radius: 50px; font-weight: 700; border: none; }
        .btn-sc-primary:hover { background-color: #313b82; color: #fff; }
        .btn-sc-gold { background-color: #f9c964; color: #1d2b53; border-radius: 50px; font-weight: 800; border: none; }
        .btn-sc-gold:hover { background-color: #f4bc45; color: #1d2b53; }
    </style>
</head>
<body>
    <?php echo $__env->make('components.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="container-fluid mt-4 px-4">
        <div class="row g-4">
            <?php if(session()->has('logged_user')): ?>
                <div class="col-md-3">
                    <?php echo $__env->make('components.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            <?php endif; ?>

            <div class="<?php echo e(session()->has('logged_user') ? 'col-md-9' : 'col-12'); ?>">
                <?php if(session('success')): ?>
                    <div class="alert alert-success rounded-4"><?php echo e(session('success')); ?></div>
                <?php endif; ?>
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger rounded-4">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div><?php echo e($error); ?></div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </div>
    </div>

    <?php echo $__env->make('components.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\xampp\htdocs\LaravelProjects\wk7project\resources\views/layouts/app.blade.php ENDPATH**/ ?>