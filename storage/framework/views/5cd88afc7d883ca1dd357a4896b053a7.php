<?php use \App\Support\Fmt; ?>

<?php $__env->startSection('title', __('app.nav.dashboard')); ?>

<?php $__env->startSection('content'); ?>
    <h1><?php echo e(__('app.nav.dashboard')); ?></h1>

    <div class="stats">
        
        <div class="stat stat-main">
            <div class="label"><?php echo e(__('app.balance')); ?></div>
            <div class="value <?php echo e($balance < 0 ? 'negative' : ''); ?>" id="balance"><?php echo e(Fmt::money($balance)); ?></div>
        </div>
        
        <div class="stat">
            <div class="label"><?php echo e(__('app.month_income', ['month' => Fmt::monthLabel($month)])); ?></div>
            <div class="value amount-income" id="month-income"><?php echo e(Fmt::money($monthIncome)); ?></div>
        </div>
        <div class="stat">
            <div class="label"><?php echo e(__('app.month_expense', ['month' => Fmt::monthLabel($month)])); ?></div>
            <div class="value amount-expense" id="month-expense"><?php echo e(Fmt::money($monthExpense)); ?></div>
        </div>
    </div>

    
    <?php if($overBudgets->isNotEmpty()): ?>
        <section class="card" id="budget-alerts">
            <h2><?php echo e(__('app.budget_alerts')); ?></h2>
            <ul class="alerts">
                <?php $__currentLoopData = $overBudgets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><strong><?php echo e($row['budget']->category->displayName()); ?></strong>: <?php echo e($row['status']['message']); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </section>
    <?php endif; ?>

    
    <section class="card">
        <h2><?php echo e(__('app.latest')); ?></h2>
        <?php if($latest->isEmpty()): ?>
            <p class="notice" id="no-transactions"><?php echo e(__('app.no_transactions_yet')); ?></p>
        <?php else: ?>
            <div class="table-wrap">
                <table id="latest-transactions">
                    <thead>
                    <tr>
                        <th><?php echo e(__('app.date')); ?></th>
                        <th><?php echo e(__('app.type')); ?></th>
                        <th><?php echo e(__('app.category')); ?></th>
                        <th><?php echo e(__('app.description')); ?></th>
                        <th class="num"><?php echo e(__('app.amount')); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $__currentLoopData = $latest; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e(Fmt::date($t->date)); ?></td>
                            <td><span class="badge <?php echo e($t->isExpense() ? 'badge-expense' : ''); ?>"><?php echo e(__('app.'.$t->type)); ?></span></td>
                            <td><?php echo e($t->category->displayName()); ?></td>
                            <td><?php echo e($t->description); ?></td>
                            <td class="num <?php echo e($t->isExpense() ? 'amount-expense' : 'amount-income'); ?>"><?php echo e(Fmt::money($t->amount)); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    
    <a href="<?php echo e(route('transactions.create')); ?>" class="btn" id="add-transaction"><?php echo e(__('app.add_transaction')); ?></a>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\budget-tracker\resources\views/dashboard.blade.php ENDPATH**/ ?>