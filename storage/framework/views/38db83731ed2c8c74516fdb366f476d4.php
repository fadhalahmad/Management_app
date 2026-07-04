<?php $__env->startSection('content'); ?>

 <header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
        <i class="bi bi-justify fs-3"></i>
    </a>
</header>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Tasks</h3>
                <p class="text-subtitle text-muted">A sortable, searchable, paginated table without dependencies thanks to simple-datatables.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                        <li class="breadcrumb-item" aria-current="page">Task</li>
                        <li class="breadcrumb-item active" aria-current="page">Detail</li>

                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    Detail
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for=""><b>Title</b></label>
                    <p><?php echo e($task->title); ?></p>
                </div>
                <div class="mb-3">
                    <label for=""><b>Employee</b></label>
                    <p><?php echo e($task->employee->fullname); ?></p>
                </div>
                <div class="mb-3">
                    <label for=""><b>Due Date</b></label>
                    <p><?php echo e(\Carbon\Carbon::parse($task->due_date)->format('d F Y')); ?></p>
                </div>
                <div class="mb-3">
                    <label for=""><b>Status</b></label>
                    <p>
                        <?php if($task->status == 'pending'): ?>
                            <span class="text-success"><?php echo e(ucfirst($task->status)); ?></span>
                        <?php else: ?>
                            <span class="text-warning"><?php echo e(ucfirst($task->status)); ?></span>
                        <?php endif; ?>
                    </p>
                </div>
                <div class="mb-3">
                    <label for=""><b>Description</b></label>
                    <p><?php echo e($task->description); ?></p>
                </div>
                <a href="<?php echo e(route('tasks.index')); ?>" class="btn btn-secondary">Back to List</a>
            </div>
        </div>

    </section>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/fadhal/Documents/projects/management_app/resources/views/tasks/show.blade.php ENDPATH**/ ?>