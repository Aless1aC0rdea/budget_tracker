<?php $__env->startSection('title', __('app.help_title')); ?>

<?php $__env->startSection('content'); ?>
    <h1><?php echo e(__('app.help_title')); ?></h1>
    <p class="muted"><?php echo e(__('app.help_intro')); ?></p>

    <ul class="help-toc">
        <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><a href="#help-<?php echo e($key); ?>" class="btn btn-secondary btn-small"><?php echo e($section['title']); ?></a></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>

    <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <section class="card help-section" id="help-<?php echo e($key); ?>">
            <h2><?php echo e($section['title']); ?></h2>
            <ol>
                <?php $__currentLoopData = $section['steps']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($step); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ol>
        </section>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <p class="muted"><?php echo e(__('help.language_note')); ?></p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\budget-tracker\resources\views/help.blade.php ENDPATH**/ ?>