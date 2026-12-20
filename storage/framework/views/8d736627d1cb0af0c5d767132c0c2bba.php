<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title'); ?> · <?php echo e(__('app.app_name')); ?></title>
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>

<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="<?php echo e(auth()->check() ? route('dashboard') : route('login')); ?>"><?php echo e(__('app.app_name')); ?></a>

        <nav aria-label="<?php echo e(__('app.nav.menu')); ?>" style="flex:1 1 auto">
            <ul class="nav" id="main-nav">
                <?php if(auth()->guard()->check()): ?>
                    
                    <li><a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>"><?php echo e(__('app.nav.dashboard')); ?></a></li>
                    <li><a href="<?php echo e(route('transactions.index')); ?>" class="<?php echo e(request()->routeIs('transactions.*') ? 'active' : ''); ?>"><?php echo e(__('app.nav.transactions')); ?></a></li>
                    <li><a href="<?php echo e(route('categories.index')); ?>" class="<?php echo e(request()->routeIs('categories.*') ? 'active' : ''); ?>"><?php echo e(__('app.nav.categories')); ?></a></li>
                    <li><a href="<?php echo e(route('budgets.index')); ?>" class="<?php echo e(request()->routeIs('budgets.*') ? 'active' : ''); ?>"><?php echo e(__('app.nav.budgets')); ?></a></li>
                    <li><a href="<?php echo e(route('reports.index')); ?>" class="<?php echo e(request()->routeIs('reports.*') ? 'active' : ''); ?>"><?php echo e(__('app.nav.reports')); ?></a></li>
                    <li><a href="<?php echo e(route('help')); ?>" class="<?php echo e(request()->routeIs('help') ? 'active' : ''); ?>"><?php echo e(__('app.nav.help')); ?></a></li>
                <?php else: ?>
                    
                    <li><a href="<?php echo e(route('register')); ?>" class="<?php echo e(request()->routeIs('register') ? 'active' : ''); ?>"><?php echo e(__('app.nav.register')); ?></a></li>
                    <li><a href="<?php echo e(route('login')); ?>" class="<?php echo e(request()->routeIs('login') ? 'active' : ''); ?>"><?php echo e(__('app.nav.login')); ?></a></li>
                    <li><a href="<?php echo e(route('help')); ?>" class="<?php echo e(request()->routeIs('help') ? 'active' : ''); ?>"><?php echo e(__('app.nav.help')); ?></a></li>
                <?php endif; ?>
            </ul>
        </nav>

        <div class="user-area">
            <?php if(auth()->guard()->check()): ?>
                <span class="username" id="current-user"><?php echo e(auth()->user()->username); ?></span>
            <?php endif; ?>

            
            <div class="lang-switch" role="group" aria-label="<?php echo e(__('app.nav.language')); ?>">
                <a href="<?php echo e(route('language', 'ro')); ?>" id="lang-ro" class="<?php echo e(app()->getLocale() === 'ro' ? 'active' : ''); ?>" lang="ro">RO</a>
                <a href="<?php echo e(route('language', 'en')); ?>" id="lang-en" class="<?php echo e(app()->getLocale() === 'en' ? 'active' : ''); ?>" lang="en">EN</a>
            </div>

            <?php if(auth()->guard()->check()): ?>
                <form method="POST" action="<?php echo e(route('logout')); ?>" class="logout-form">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn-logout" id="logout-button"><?php echo e(__('app.nav.logout')); ?></button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="container <?php echo $__env->yieldContent('container_class'); ?>">
    <?php if(session('success')): ?>
        <div class="flash flash-success" role="status" id="flash-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="flash flash-error" role="alert" id="flash-error"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>
</main>

<script src="<?php echo e(asset('js/app.js')); ?>"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\budget-tracker\resources\views/layouts/app.blade.php ENDPATH**/ ?>