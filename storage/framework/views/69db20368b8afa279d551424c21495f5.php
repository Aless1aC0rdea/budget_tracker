
<?php if($paginator->hasPages()): ?>
    <nav class="pagination" aria-label="Paginare">
        <span>
            <?php if($paginator->onFirstPage()): ?>
                <span class="btn btn-secondary btn-small" aria-disabled="true" style="opacity:.5"><?php echo e(__('app.previous')); ?></span>
            <?php else: ?>
                <a class="btn btn-secondary btn-small" id="page-prev" href="<?php echo e($paginator->previousPageUrl()); ?>" rel="prev"><?php echo e(__('app.previous')); ?></a>
            <?php endif; ?>
        </span>
        <span class="muted" id="page-info"><?php echo e(__('app.page_of', ['current' => $paginator->currentPage(), 'last' => $paginator->lastPage()])); ?></span>
        <span>
            <?php if($paginator->hasMorePages()): ?>
                <a class="btn btn-secondary btn-small" id="page-next" href="<?php echo e($paginator->nextPageUrl()); ?>" rel="next"><?php echo e(__('app.next')); ?></a>
            <?php else: ?>
                <span class="btn btn-secondary btn-small" aria-disabled="true" style="opacity:.5"><?php echo e(__('app.next')); ?></span>
            <?php endif; ?>
        </span>
    </nav>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\budget-tracker\resources\views/partials/pagination.blade.php ENDPATH**/ ?>