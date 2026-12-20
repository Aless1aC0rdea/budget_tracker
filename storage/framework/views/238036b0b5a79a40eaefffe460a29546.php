<?php $__env->startSection('title', __('app.nav.categories')); ?>

<?php $__env->startSection('content'); ?>
    <h1><?php echo e(__('app.nav.categories')); ?></h1>

    
    <section class="card">
        <h2><?php echo e(__('app.add_category')); ?></h2>
        <form method="POST" action="<?php echo e(route('categories.store')); ?>" novalidate id="category-form" class="form-grid">
            <?php echo csrf_field(); ?>
            <div class="field <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> has-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <label for="name"><?php echo e(__('app.name')); ?></label>
                <input type="text" id="name" name="name" value="<?php echo e(old('name')); ?>">
                <?php echo $__env->make('partials.error', ['field' => 'name'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
            <fieldset class="field <?php $__errorArgs = ['type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> has-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" style="border:0;padding:0;margin:0">
                <legend class="label"><?php echo e(__('app.type')); ?></legend>
                <div class="radio-row">
                    <label><input type="radio" name="type" value="expense" id="cat-type-expense" <?php if(old('type') === 'expense'): echo 'checked'; endif; ?>> <?php echo e(__('app.expense')); ?></label>
                    <label><input type="radio" name="type" value="income" id="cat-type-income" <?php if(old('type') === 'income'): echo 'checked'; endif; ?>> <?php echo e(__('app.income')); ?></label>
                </div>
                <?php echo $__env->make('partials.error', ['field' => 'type'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </fieldset>
            <div class="actions">
                <button type="submit" class="btn" id="add-category"><?php echo e(__('app.add')); ?></button>
            </div>
        </form>
    </section>

    <?php $__currentLoopData = ['expense' => $expense, 'income' => $income]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <section class="card">
            <h2><?php echo e(__('app.'.$type.'_categories')); ?></h2>
            <div class="table-wrap">
                <table id="categories-<?php echo e($type); ?>">
                    <thead>
                    <tr><th><?php echo e(__('app.name')); ?></th><th><?php echo e(__('app.actions')); ?></th></tr>
                    </thead>
                    <tbody>
                    <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr data-id="<?php echo e($c->id); ?>">
                            <td>
                                <?php echo e($c->displayName()); ?>

                                <?php if($c->system_key): ?> <span class="muted">· <?php echo e(__('app.predefined')); ?></span> <?php endif; ?>
                            </td>
                            <td class="actions-cell">
                                <a href="<?php echo e(route('categories.edit', $c->id)); ?>" class="btn btn-secondary btn-small"><?php echo e(__('app.rename')); ?></a>
                                <a href="<?php echo e(route('categories.delete', $c->id)); ?>" class="btn btn-danger btn-small"><?php echo e(__('app.delete')); ?></a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\budget-tracker\resources\views/categories/index.blade.php ENDPATH**/ ?>