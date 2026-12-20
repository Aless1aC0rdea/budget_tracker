<?php use \App\Support\Fmt; ?>

<?php $__env->startSection('title', __('app.nav.transactions')); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head">
        <h1><?php echo e(__('app.nav.transactions')); ?></h1>
        <a href="<?php echo e(route('transactions.create')); ?>" class="btn" id="add-transaction"><?php echo e(__('app.add_transaction')); ?></a>
    </div>

    
    <section class="card">
        <h2><?php echo e(__('app.filters')); ?></h2>
        <form method="GET" action="<?php echo e(route('transactions.index')); ?>" class="filters" id="filters-form">
            <div class="field">
                <label for="filter-from"><?php echo e(__('app.from')); ?></label>
                <input type="date" id="filter-from" name="from" value="<?php echo e(request('from')); ?>">
            </div>
            <div class="field">
                <label for="filter-to"><?php echo e(__('app.to')); ?></label>
                <input type="date" id="filter-to" name="to" value="<?php echo e(request('to')); ?>">
            </div>
            <div class="field">
                <label for="filter-category"><?php echo e(__('app.category')); ?></label>
                <select id="filter-category" name="category_id">
                    <option value=""><?php echo e(__('app.all')); ?></option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c->id); ?>" <?php if((string) request('category_id') === (string) $c->id): echo 'selected'; endif; ?>>
                            <?php echo e($c->displayName()); ?> (<?php echo e(__('app.'.$c->type)); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="field">
                <label for="filter-type"><?php echo e(__('app.type')); ?></label>
                <select id="filter-type" name="type">
                    <option value=""><?php echo e(__('app.all')); ?></option>
                    <option value="income" <?php if(request('type') === 'income'): echo 'selected'; endif; ?>><?php echo e(__('app.income')); ?></option>
                    <option value="expense" <?php if(request('type') === 'expense'): echo 'selected'; endif; ?>><?php echo e(__('app.expense')); ?></option>
                </select>
            </div>
            <div class="field">
                <label for="filter-q"><?php echo e(__('app.search')); ?></label>
                <input type="text" id="filter-q" name="q" value="<?php echo e(request('q')); ?>">
            </div>
            <div class="actions">
                <button type="submit" class="btn" id="apply-filters"><?php echo e(__('app.apply_filters')); ?></button>
                <a href="<?php echo e(route('transactions.index')); ?>" class="btn btn-secondary" id="reset-filters"><?php echo e(__('app.reset_filters')); ?></a>
            </div>
        </form>
        <?php if($invalidPeriod): ?>
            <p class="field-error" id="invalid-period" role="alert"><?php echo e(__('app.invalid_period')); ?></p>
        <?php endif; ?>
    </section>

    <?php if($transactions->isEmpty()): ?>
        
        <p class="notice" id="no-results">
            <?php echo e($hasFilters && ! $invalidPeriod ? __('app.no_results') : __('app.no_transactions_yet')); ?>

        </p>
    <?php else: ?>
        <div class="table-wrap">
            
            <table id="transactions-table">
                <thead>
                <tr>
                    <th><?php echo e(__('app.date')); ?></th>
                    <th><?php echo e(__('app.type')); ?></th>
                    <th><?php echo e(__('app.category')); ?></th>
                    <th><?php echo e(__('app.description')); ?></th>
                    <th class="num"><?php echo e(__('app.amount')); ?></th>
                    <th><?php echo e(__('app.actions')); ?></th>
                </tr>
                </thead>
                <tbody>
                <?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr data-id="<?php echo e($t->id); ?>">
                        <td><?php echo e(Fmt::date($t->date)); ?></td>
                        <td><span class="badge <?php echo e($t->isExpense() ? 'badge-expense' : ''); ?>"><?php echo e(__('app.'.$t->type)); ?></span></td>
                        <td><?php echo e($t->category->displayName()); ?></td>
                        <td><?php echo e($t->description); ?></td>
                        <td class="num <?php echo e($t->isExpense() ? 'amount-expense' : 'amount-income'); ?>"><?php echo e(Fmt::money($t->amount)); ?></td>
                        <td class="actions-cell">
                            <a href="<?php echo e(route('transactions.edit', $t->id)); ?>" class="btn btn-secondary btn-small"><?php echo e(__('app.edit')); ?></a>
                            <a href="<?php echo e(route('transactions.delete', $t->id)); ?>" class="btn btn-danger btn-small"><?php echo e(__('app.delete')); ?></a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php echo e($transactions->links('partials.pagination')); ?>

    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\budget-tracker\resources\views/transactions/index.blade.php ENDPATH**/ ?>