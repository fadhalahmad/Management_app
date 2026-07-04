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
                <h3>Employees</h3>
                <p class="text-subtitle text-muted">A sortable, searchable, paginated table without dependencies thanks to simple-datatables.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                        <li class="breadcrumb-item" aria-current="page">Employees</li>
                        <li class="breadcrumb-item active" aria-current="page">Index</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    Data Employees
                </h5>
            </div>
            <div class="card-body">
                <div class="d-flex">
                    <a href="<?php echo e(route('employees.create')); ?>" class="btn btn-primary mb-3 ms-auto">New Employee</a>
                </div>

                <?php if(session('success')): ?>
                    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                <?php endif; ?>

                <table class="table table-striped" id="table1">
                    <thead>
                        <tr>
                            <th>Fullname</th>
                            <th>Email</th>
                            
                            
                            <th>Department</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Salary</th>
                            <th>Option</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        
                        <tr>
                            <td><?php echo e($employee->fullname); ?></td>
                            <td><?php echo e($employee->email); ?></td>
                            
                            
                            <td><?php echo e($employee->departement->name); ?></td>
                            <td><?php echo e($employee->role->title); ?></td>
                            <td>
                                <?php if($employee->status == 'active'): ?>
                                    <span class="text-success"><?php echo e(ucfirst($employee->status)); ?></span>
                                <?php else: ?>
                                    <span class="text-warning"><?php echo e(ucfirst($employee->status)); ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e(number_format($employee->sallary)); ?></td>
                            <td>
                                <a href="<?php echo e(route('employees.show', $employee->id)); ?>" target="_blank" class="btn btn-info btn-sm">View</a>
                                <a href="<?php echo e(route('employees.edit', $employee->id)); ?>" class="btn btn-warning btn-sm">Edit</a>
                                <form action="<?php echo e(route('employees.destroy', $employee->id)); ?>" method="POST" class="d-inline" >
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger btn-sm" >Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </tbody>
                </table>
            </div>
        </div>

    </section>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/fadhal/Documents/projects/management_app/resources/views/employees/index.blade.php ENDPATH**/ ?>