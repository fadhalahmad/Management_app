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
                <h3>Employee Detail</h3>
                <p class="text-subtitle text-muted">Handle Employee Data.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                        <li class="breadcrumb-item" aria-current="page">Employee</li>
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
                    <label for=""><b>Full Name</b></label>
                    <p><?php echo e($employee->fullname); ?></p>
                </div>
                <div class="mb-3">
                    <label for=""><b>Email</b></label>
                    <p><?php echo e($employee->email); ?></p>
                </div>
                 <div class="mb-3">
                    <label for=""><b>Departement</b></label>
                    <p><?php echo e($employee->departement->name); ?></p>
                </div>
                  <div class="mb-3">
                    <label for=""><b>Role</b></label>
                    <p><?php echo e($employee->role->title); ?></p>
                </div>
                <div class="mb-3">
                    <label for=""><b>Phone Number</b></label>
                    <p><?php echo e($employee->phone_number); ?></p>
                </div>
                <div class="mb-3">
                    <label for=""><b>Address</b></label>
                    <p><?php echo e($employee->address); ?></p>
                </div>

                <div class="mb-3">
                    <label for=""><b>Birth Date</b></label>
                    <p><?php echo e(\Carbon\Carbon::parse($employee->birth_date)->format('d F Y')); ?></p>
                </div>
                <div class="mb-3">
                    <label for=""><b>Hire Date</b></label>
                    <p><?php echo e(\Carbon\Carbon::parse($employee->hire_date)->format('d F Y')); ?></p>
                </div>
                 <div class="mb-3">
                    <label for=""><b>Status</b></label>
                    <p>
                        <?php if($employee->status == 'active'): ?>
                            <span class="text-success"><?php echo e(ucfirst($employee->status)); ?></span>
                        <?php else: ?>
                            <span class="text-warning"><?php echo e(ucfirst($employee->status)); ?></span>
                        <?php endif; ?>
                    </p>
                </div>
                 <div class="mb-3">
                    <label for=""><b>Salary</b></label>
                    <p><?php echo e(number_format($employee->sallary)); ?></p>
                </div>

                <a href="<?php echo e(route('employees.index')); ?>" class="btn btn-secondary">Back to List</a>
            </div>
        </div>

    </section>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/fadhal/Documents/projects/management_app/resources/views/employees/show.blade.php ENDPATH**/ ?>