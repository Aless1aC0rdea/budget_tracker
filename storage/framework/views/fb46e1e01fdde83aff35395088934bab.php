<?php $__env->startSection('title', __('app.login_title')); ?>
<?php $__env->startSection('container_class', 'narrow'); ?>

<?php $__env->startSection('content'); ?>
    <div class="card">
        <h1><?php echo e(__('app.login_title')); ?></h1>

        
        <?php $__errorArgs = ['login'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="flash flash-error" role="alert" id="login-error"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <form method="POST" action="<?php echo e(route('login')); ?>" class="form-grid" novalidate id="login-form">
            <?php echo csrf_field(); ?>

            <div class="field <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> has-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <label for="username"><?php echo e(__('app.username')); ?></label>
                <input type="text" id="username" name="username" value="<?php echo e(old('username')); ?>" autocomplete="username">
                <?php echo $__env->make('partials.error', ['field' => 'username'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>

            <div class="field <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> has-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <label for="password"><?php echo e(__('app.password')); ?></label>
                <input type="password" id="password" name="password" autocomplete="current-password">
                <?php echo $__env->make('partials.error', ['field' => 'password'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>

            <div class="actions">
                <button type="submit" class="btn" id="login-button"><?php echo e(__('app.login_button')); ?></button>
                <span class="muted"><?php echo e(__('app.no_account')); ?> <a href="<?php echo e(route('register')); ?>"><?php echo e(__('app.nav.register')); ?></a></span>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\budget-tracker\resources\views/auth/login.blade.php ENDPATH**/ ?>