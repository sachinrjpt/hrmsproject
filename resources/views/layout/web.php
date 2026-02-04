<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Authcontroller;
use App\Http\Controllers\Admin\Employeecontroller;
use App\Http\Controllers\Admin\Dashboardcontroller;
use App\Http\Controllers\Admin\Destination;
use App\Http\Controllers\Admin\Employeetype;
use App\Http\Controllers\Admin\Departmentcontroller;
use App\Http\Controllers\Usedashboard;
use App\Http\Controllers\Admin\Portfoliocontroller;
use App\Http\Controllers\Admin\AttendenceController;
use App\Http\Middleware\Superadmin;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::match(['get','post'],'/', [Authcontroller::class, 'login']);


Route::middleware([Superadmin::class])->group(function () {
    
Route::match(['get','post'],'/dashboard', [Dashboardcontroller::class, 'dashboard']);
Route::match(['get','post'],'/delete-row/{table}/{id}', [Dashboardcontroller::class, 'deletedummyrow']);

Route::resource('department', Departmentcontroller::class);
Route::resource('portfolio', Portfoliocontroller::class);

Route::prefix('employees')->group(function () {
    Route::match(['get','post'],'/updateemployee/{id}', [Employeecontroller::class, 'updateemployee'])->name('updateemployee');
    Route::match(['get','post'],'/list', [Employeecontroller::class, 'employees'])->name('employees.data');
    Route::match(['get','post'],'/view/{empid}', [Employeecontroller::class, 'viewemployee'])->name('viewemployee.data');
    Route::match(['post'],'/storeemployee', [Employeecontroller::class, 'storeemployee'])->name('storeemployee');
    Route::match(['post'],'/updateemployepost/{id}', [Employeecontroller::class, 'updateemployepost'])->name('updateemployepost');
    Route::match(['get'],'/delete-employee/{id}', [Employeecontroller::class, 'deleteemployee'])->name('deleteemployee');
    Route::resource('designation', Destination::class);
    Route::resource('types', Employeetype::class);
});

Route::prefix('asset')->group(function () {
    Route::match(['get','post'],'/add-inventory', [Dashboardcontroller::class, 'addinventory'])->name('addinventory');
    Route::match(['get'],'/inventory', [Dashboardcontroller::class, 'inventory'])->name('inventory');
    Route::match(['get','post'],'/edit-inventory/{id}', [Dashboardcontroller::class, 'editinventory'])->name('editinventory');
    Route::match(['get'],'/type', [Dashboardcontroller::class, 'asset_type'])->name('asset_type');
    Route::match(['post'],'/asset_store', [Dashboardcontroller::class, 'asset_store'])->name('asset_store');
    Route::match(['get','post'],'/edit-assettype/{id}', [Dashboardcontroller::class, 'editassettype'])->name('editassettype');
    Route::match(['get','post'],'/asset-assignment', [Dashboardcontroller::class, 'assetassignment'])->name('assetassignment');
    Route::match(['get','post'],'/add-assign-assets', [Dashboardcontroller::class, 'assetassignment_create'])->name('assetassignment_create');
    Route::match(['get','post'],'/edit-assignment/{id}', [Dashboardcontroller::class, 'edit_assignment'])->name('edit-assignment');
    Route::match(['get','post'],'/return-manage', [Dashboardcontroller::class, 'returnmanage'])->name('returnmanage');
    Route::match(['get','post'],'/return-asset/{id}', [Dashboardcontroller::class, 'returnasset'])->name('returnasset');
});


Route::match(['get','post'],'/role/users-management', [Dashboardcontroller::class, 'usersmanagement'])->name('usersmanagement');
Route::match(['get','post'],'/role/edit-employee/{employeeid}', [Dashboardcontroller::class, 'editusersmanagement'])->name('editusersmanagement');
Route::match(['get','post'],'/assignPermissions', [Dashboardcontroller::class, 'assignPermissions'])->name('assignPermissions');



Route::prefix('attendence')->group(function () {
    Route::match(['get','post'],'/today-records', [AttendenceController::class, 'todayrecords'])->name('todayrecords');
    Route::match(['get','post'],'/attendence-list', [AttendenceController::class, 'attendencelist'])->name('attendencelist');
});


});

Route::middleware(['employee'])->prefix('user')->group(function () {
    Route::match(['get'],'/dashboard', [Usedashboard::class, 'dashboard']);
    Route::match(['get'],'/attendence/punch-in-out', [Usedashboard::class, 'punch_in_out']);


    Route::post('/attendance/punch', [Usedashboard::class, 'attendance_punch'])->name('attendance.punch');
    Route::get('/attendance/status', [Usedashboard::class, 'getAttendanceStatus'])->name('attendance.status');
    
    Route::get('/assets/requests', [Usedashboard::class, 'assets_requests'])->name('assets_requests');

});

Route::post('/attendance/update', [Usedashboard::class, 'updateAttendance'])->name('updateAttendance');