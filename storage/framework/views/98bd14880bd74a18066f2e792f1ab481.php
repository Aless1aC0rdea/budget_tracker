<?php use \App\Support\Fmt; ?>

<?php $__env->startSection('title', __('app.nav.budgets')); ?>

<?php $__env->startSection('content'); ?>
    <?php [$selY, $selM] = array_map('intval', explode('-', $month)); ?>
    <h1><?php echo e(__('app.budgets_for', ['month' => Fmt::monthLabel($month)])); ?></h1>

    <section class="card">
        <?php echo $__env->make('partials.month-picker', ['route' => 'budgets.index'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </section>

    
    <?php if($budgets->isEmpty()): ?>
        <p class="notice" id="no-budgets"><?php echo e(__('app.no_budgets', ['month' => Fmt::monthLabel($month)])); ?></p>
    <?php else: ?>
        <div class="budget-list" id="budget-list">
            <?php $__currentLoopData = $budgets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $b = $row['budget']; $s = $row['status']; ?>
                <article class="budget" data-level="<?php echo e($s['level']); ?>" data-category="<?php echo e($b->category->displayName()); ?>">
                    <h3><?php echo e($b->category->displayName()); ?></h3>
                    <dl>
                        <dt><?php echo e(__('app.limit')); ?></dt><dd><?php echo e(Fmt::money($b->amount)); ?></dd>
                        <dt><?php echo e(__('app.spent')); ?></dt><dd><?php echo e(Fmt::money($s['spent'])); ?></dd>
                        <dt><?php echo e(__('app.remaining')); ?></dt><dd class="<?php echo e($s['remaining'] < 0 ? 'negative' : ''); ?>"><?php echo e(Fmt::money($s['remaining'])); ?></dd>
                    </dl>
                    <div class="bar bar-<?php echo e($s['level']); ?>" role="progressbar"
                         aria-valuenow="<?php echo e(round($s['percent'], 2)); ?>" aria-valuemin="0" aria-valuemax="100">
                        <span style="width: <?php echo e(min($s['percent'], 100)); ?>%"></span>
                    </div>
                    <div class="budget-percent"><?php echo e(Fmt::percent($s['percent'], 2)); ?></div>
                    <?php if($s['message']): ?>
                        <p class="budget-msg msg-<?php echo e($s['level']); ?>"><?php echo e($s['message']); ?></p>
                    <?php endif; ?>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    
    <section class="card" style="margin-top:20px">
        <h2><?php echo e(__('app.set_budget')); ?></h2>
        <form method="POST" action="<?php echo e(route('budgets.store')); ?>" novalidate id="budget-form" class="form-grid">
            <?php echo csrf_field(); ?>
            <div class="field <?php $__errorArgs = ['category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> has-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <label for="budget-category"><?php echo e(__('app.category')); ?></label>
                <select id="budget-category" name="category_id">
                    <option value=""><?php echo e(__('app.choose_category')); ?></option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c->id); ?>" <?php if((string) old('category_id') === (string) $c->id): echo 'selected'; endif; ?>><?php echo e($c->displayName()); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php echo $__env->make('partials.error', ['field' => 'category_id'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
            <div class="actions">
                <div class="field">
                    <label for="budget-month"><?php echo e(__('app.month')); ?></label>
                    <select id="budget-month" name="month">
                        <?php for($m = 1; $m <= 12; $m++): ?>
                            <option value="<?php echo e($m); ?>" <?php if((int) old('month', $selM) === $m): echo 'selected'; endif; ?>><?php echo e(Fmt::monthName($m)); ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="budget-year"><?php echo e(__('app.year')); ?></label>
                    <select id="budget-year" name="year">
                        <?php $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $y): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($y); ?>" <?php if((int) old('year', $selY) === $y): echo 'selected'; endif; ?>><?php echo e($y); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>
            <div class="field <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> has-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <label for="budget-amount"><?php echo e(__('app.budget_amount')); ?></label>
                <input type="text" inputmode="decimal" id="budget-amount" name="amount" value="<?php echo e(old('amount')); ?>">
                <p class="hint"><?php echo e(__('app.budget_replace_note')); ?></p>
                <?php echo $__env->make('partials.error', ['field' => 'amount'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
            <div class="actions">
                <button type="submit" class="btn" id="save-budget"><?php echo e(__('app.save')); ?></button>
            </div>
        </form>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\budget-tracker\resources\views/budgets/index.blade.php ENDPATH**/ ?>