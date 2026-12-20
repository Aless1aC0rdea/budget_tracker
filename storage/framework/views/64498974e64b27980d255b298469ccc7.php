
<?php [$selY, $selM] = array_map('intval', explode('-', $month)); ?>
<form method="GET" action="<?php echo e(route($route)); ?>" class="actions" id="month-picker">
    <div class="field">
        <label for="pick-month"><?php echo e(__('app.month')); ?></label>
        <select id="pick-month" name="month">
            <?php for($m = 1; $m <= 12; $m++): ?>
                <option value="<?php echo e($m); ?>" <?php if($m === $selM): echo 'selected'; endif; ?>><?php echo e(\App\Support\Fmt::monthName($m)); ?></option>
            <?php endfor; ?>
        </select>
    </div>
    <div class="field">
        <label for="pick-year"><?php echo e(__('app.year')); ?></label>
        <select id="pick-year" name="year">
            <?php $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $y): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($y); ?>" <?php if($y === $selY): echo 'selected'; endif; ?>><?php echo e($y); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php if (! (in_array($selY, $years, true))): ?>
                <option value="<?php echo e($selY); ?>" selected><?php echo e($selY); ?></option>
            <?php endif; ?>
        </select>
    </div>
    <div class="field">
        <span class="label">&nbsp;</span>
        <button type="submit" class="btn btn-secondary" id="show-month"><?php echo e(__('app.show')); ?></button>
    </div>
</form>
<?php /**PATH C:\xampp\htdocs\budget-tracker\resources\views/partials/month-picker.blade.php ENDPATH**/ ?>