<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartementController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;



Route::get('/', [AuthenticatedSessionController::class, 'create']);


Route::middleware('auth')->group(function() {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware(['role:HR,IT,Sales']);

    Route::get('/dashboard/presence', [DashboardController::class, 'presence']);


    //handling employee
    Route::resource('/employees', EmployeeController::class)->middleware(['role:HR']);

    //handling departement
    Route::resource('/departements', DepartementController::class)->middleware(['role:HR']);

    //handling Role
    Route::resource('/roles', RoleController::class)->middleware(['role:HR']);

    //handling Presences
    Route::resource('/presences', PresenceController::class)->middleware(['role:HR,IT,Sales']);

    //handling Payrolls
    Route::resource('/payrolls', PayrollController::class)->middleware(['role:HR,IT,Sales']);

    //handling Leave Requests
    Route::resource('/leave-requests', LeaveRequestController::class)->middleware(['role:HR,IT,Sales']);
    Route::get('leave-requests/confirm/{id}', [LeaveRequestController::class, 'confirm'])->name('leave-requests.confirm')->middleware(['role:HR']);
    Route::get('leave-requests/reject/{id}', [LeaveRequestController::class, 'reject'])->name('leave-requests.reject')->middleware(['role:HR']);

    //handle tasks
    Route::resource('/tasks', TaskController::class)->middleware(['role:HR,IT,Sales']);
    Route::get('/tasks/done/{id}', [TaskController::class, 'done'])->name('tasks.done')->middleware(['role:HR,IT,Sales']);
    Route::get('/tasks/pending/{id}', [TaskController::class, 'pending'])->name('tasks.pending')->middleware(['role:HR,IT,Sales']);
});

Route::middleware('auth')->group(function() {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
