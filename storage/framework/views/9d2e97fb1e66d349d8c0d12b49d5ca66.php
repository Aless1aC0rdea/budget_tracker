<?php use \App\Support\Fmt; ?>

<?php $__env->startSection('title', __('app.nav.reports')); ?>

<?php $__env->startSection('content'); ?>
    <h1><?php echo e(__('app.report_for', ['month' => Fmt::monthLabel($month)])); ?></h1>

    <section class="card">
        <?php echo $__env->make('partials.month-picker', ['route' => 'reports.index'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </section>

    
    <div class="stats">
        <div class="stat">
            <div class="label"><?php echo e(__('app.total_income')); ?></div>
            <div class="value amount-income" id="report-income"><?php echo e(Fmt::money($income)); ?></div>
        </div>
        <div class="stat">
            <div class="label"><?php echo e(__('app.total_expense')); ?></div>
            <div class="value amount-expense" id="report-expense"><?php echo e(Fmt::money($expense)); ?></div>
        </div>
        <div class="stat">
            <div class="label"><?php echo e(__('app.difference')); ?></div>
            <div class="value <?php echo e($income - $expense < 0 ? 'negative' : ''); ?>" id="report-difference"><?php echo e(Fmt::money($income - $expense)); ?></div>
        </div>
    </div>

    <?php if(! $hasTransactions): ?>
        
        <p class="notice" id="no-month-transactions"><?php echo e(__('app.no_month_transactions')); ?></p>
    <?php else: ?>
        <section class="card">
            <h2><?php echo e(__('app.expenses_by_category')); ?></h2>
            <div class="table-wrap">
                <table id="report-table">
                    <thead>
                    <tr>
                        <th><?php echo e(__('app.category')); ?></th>
                        <th class="num"><?php echo e(__('app.total')); ?></th>
                        <th class="num"><?php echo e(__('app.percent_of_month')); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $__currentLoopData = $byCategory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($row['name']); ?></td>
                            <td class="num"><?php echo e(Fmt::money($row['total'])); ?></td>
                            <td class="num"><?php echo e(Fmt::percent($row['percent'])); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </section>

        <div class="charts">
            <section class="card">
                <h2><?php echo e(__('app.chart_pie')); ?></h2>
                <div class="chart-box"><canvas id="pie-chart" aria-label="<?php echo e(__('app.chart_pie')); ?>" role="img"></canvas></div>
            </section>
            <section class="card">
                <h2><?php echo e(__('app.chart_bars')); ?></h2>
                <div class="chart-box"><canvas id="bar-chart" aria-label="<?php echo e(__('app.chart_bars')); ?>" role="img"></canvas></div>
            </section>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php if($hasTransactions): ?>
    <?php $__env->startPush('scripts'); ?>
        
        <script src="<?php echo e(asset('js/chart.umd.js')); ?>"></script>
        <script>
            window.reportData = {
                locale: <?php echo json_encode(app()->getLocale(), 15, 512) ?>,
                pie: {
                    labels: <?php echo json_encode($byCategory->pluck('name'), 15, 512) ?>,
                    values: <?php echo json_encode($byCategory->pluck('total'), 15, 512) ?>,
                },
                bars: {
                    labels: <?php echo json_encode(collect($sixMonths)->pluck('label'), 15, 512) ?>,
                    income: <?php echo json_encode(collect($sixMonths)->pluck('income'), 15, 512) ?>,
                    expense: <?php echo json_encode(collect($sixMonths)->pluck('expense'), 15, 512) ?>,
                    incomeLabel: <?php echo json_encode(__('app.total_income'), 15, 512) ?>,
                    expenseLabel: <?php echo json_encode(__('app.total_expense'), 15, 512) ?>,
                },
            };
        </script>
        <script src="<?php echo e(asset('js/reports.js')); ?>"></script>
    <?php $__env->stopPush(); ?>
<?php endif; ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\budget-tracker\resources\views/reports/index.blade.php ENDPATH**/ ?>