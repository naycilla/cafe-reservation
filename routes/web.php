<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Manager\StaffController as ManagerStaffController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\UserController;

Route::get('/', [AuthController::class, 'showLogin']); 
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    
    Route::get('/admin/dashboard', function () { return view('dashboards.admin'); })->name('admin.dashboard');
    Route::get('/manager/dashboard', function () { return view('dashboards.manager'); })->name('manager.dashboard');
    Route::get('/staff/dashboard', function () { return view('dashboards.staff'); })->name('staff.dashboard');
    Route::get('/customer/dashboard', function () { return view('dashboards.customer'); })->name('customer.dashboard');

    Route::get('/reservasi/create', [ReservationController::class, 'create'])->name('reservasi.create');
    Route::post('/reservasi/store', [ReservationController::class, 'store'])->name('reservasi.store');
    
    Route::get('/reservasi/payment/{id}', [ReservationController::class, 'paymentPage'])->name('reservasi.payment');
    Route::post('/reservasi/payment/{id}', [ReservationController::class, 'uploadPayment'])->name('reservasi.payment.post');
    
    Route::get('/reservasi/history', [ReservationController::class, 'history'])->name('reservasi.history');

    Route::get('/staff/reservations', [ReservationController::class, 'indexStaff'])->name('staff.index');
    
    Route::post('/staff/reservations/update/{id}', [ReservationController::class, 'updateStatus'])->name('reservasi.update');
    
    Route::get('/staff/tables', [ReservationController::class, 'checkTables'])->name('staff.tables');

    Route::post('/reservasi/cancel/{id}', [ReservationController::class, 'cancel'])->name('reservasi.cancel');
    Route::post('/reservasi/reschedule/{id}', [ReservationController::class, 'reschedule'])->name('reservasi.reschedule');

    //data json
    Route::get('/api/branches/{cafe_id}', [ReservationController::class, 'getBranches']);
    Route::get('/api/tables/{branch_id}', [ReservationController::class, 'getTables']);
    Route::get('/api/table-types/{branch_id}', [ReservationController::class, 'getTableTypes']);
    Route::get('/api/tables/{branch_id}/{type_id}', [ReservationController::class, 'getTablesByType']);


    Route::resource('admin/cafes', \App\Http\Controllers\Admin\CafeController::class);

    Route::get('/manager/employee', [ManagerStaffController::class, 'index'])->name('employee.index');
    Route::post('/manager/employee/store', [ManagerStaffController::class, 'store'])->name('employee.store');
    Route::get('/manager/employee/delete/{id}', [ManagerStaffController::class, 'destroy'])->name('employee.delete');

    Route::get('/admin/managers', [UserController::class, 'indexManager'])->name('managers.index');
    Route::post('/admin/managers/store', [UserController::class, 'storeManager'])->name('managers.store');
    Route::get('/admin/managers/delete/{id}', [UserController::class, 'destroyManager'])->name('managers.delete');

    Route::get('/admin/branches', [App\Http\Controllers\Admin\BranchController::class, 'index'])->name('admin.branches.index');
    Route::post('/admin/branches/store', [App\Http\Controllers\Admin\BranchController::class, 'store'])->name('admin.branches.store');
    Route::get('/admin/branches/delete/{id}', [App\Http\Controllers\Admin\BranchController::class, 'destroy'])->name('admin.branches.delete');

    Route::get('/manager/tables', [ManagerStaffController::class, 'indexTable'])->name('tables.index');
    Route::post('/manager/tables/store', [ManagerStaffController::class, 'storeTable'])->name('tables.store');
    Route::get('/manager/tables/delete/{id}', [ManagerStaffController::class, 'destroyTable'])->name('tables.delete');
});