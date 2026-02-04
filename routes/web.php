<?php

use App\Http\Controllers\Admin\AttendenceController;
use App\Http\Controllers\Admin\Dashboardcontroller;
use App\Http\Controllers\Admin\Departmentcontroller;
use App\Http\Controllers\Admin\Destination;
use App\Http\Controllers\Admin\EmployeeBranchController;
use App\Http\Controllers\Admin\Employeecontroller;
use App\Http\Controllers\Admin\Employeetype;
use App\Http\Controllers\Admin\HolidaysController;
use App\Http\Controllers\Admin\LeavesController;
use App\Http\Controllers\Admin\PoliciesCategoryController;
use App\Http\Controllers\Admin\PolicySopLibraryController;
use App\Http\Controllers\Admin\Portfoliocontroller;
use App\Http\Controllers\Authcontroller;
use App\Http\Controllers\Usedashboard;
use App\Http\Middleware\Superadmin;
use Illuminate\Support\Facades\Route;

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

// Route::middleware(['auth:employee'])->group(function () {
//     Route::get('/employees/view/{id}', [Employeecontroller::class, 'employeeProfile'])
//          ->name('employees.view');
// });

Route::post('/maintenance-assets/{id}/complete', [DashboardController::class, 'markAsCompleted']);

Route::post('/assets_budget/update-status/{id}', [DashboardController::class, 'updateBudgetRequestStatus'])->name('assets_budget_update_status');
Route::get('/assets_budget/get-data', [DashboardController::class, 'getAssetsBudgetRequestData'])->name('assets_budget_get_data');
Route::get('/assets_budget/budget-request', [DashboardController::class, 'assetsBudgetRequest'])->name('assets_budget_request');
Route::match(['get', 'post'], '/', [Authcontroller::class, 'login']);
Route::get('/get-original-modified-assets/{id}', [DashboardController::class, 'getRequestSummary']);
Route::get('/get-employee-name/{id}', [DashboardController::class, 'getEmployeeName']);
Route::get('/maintenance-request-details/{id}', [DashboardController::class, 'getMaintenanceRequestDetails']);
Route::post('/asset/maintenance-assets/{id}/assetsrepairemaintenancedetails', [DashboardController::class, 'assetsrepairemaintenancedetails'])
    ->where('id', '.*');
Route::get('/maintenance-assets/{id}', [DashboardController::class, 'getMaintenanceDetails']);
Route::get('/maintenance-assets/{id}', [DashboardController::class, 'show']);
Route::post('/mark-nonrepairable/{id}', [DashboardController::class, 'markNonRepairable'])->name('mark.nonrepairable');

Route::middleware([Superadmin::class])->group(function () {

    Route::match(['get', 'post'], '/dashboard', [Dashboardcontroller::class, 'dashboard']);
    Route::match(['get', 'post'], '/delete-row/{table}/{id}', [Dashboardcontroller::class, 'deletedummyrow']);

    Route::resource('department', Departmentcontroller::class);
    Route::resource('portfolio', Portfoliocontroller::class);
        Route::get('/employees/view/{id}', [Employeecontroller::class, 'employeeProfile'])
         ->name('employees.view');

    Route::prefix('employees')->group(function () {
        Route::match(['get', 'post'], '/updateemployee/{id}', [Employeecontroller::class, 'updateemployee'])->name('updateemployee');
        Route::match(['get', 'post'], '/list', [Employeecontroller::class, 'employees'])->name('employees.data');
        Route::match(['get', 'post'], '/view/{empid}', [Employeecontroller::class, 'viewemployee'])->name('viewemployee.data');
        Route::match(['post'], '/storeemployee', [Employeecontroller::class, 'storeemployee'])->name('storeemployee');
        Route::match(['post'], '/updateemployepost/{id}', [Employeecontroller::class, 'updateemployepost'])->name('updateemployepost');
        Route::match(['get'], '/delete-employee/{id}', [Employeecontroller::class, 'deleteemployee'])->name('deleteemployee');
        Route::resource('designation', Destination::class);
        Route::resource('types', Employeetype::class);
    });

    Route::resource('branch', EmployeeBranchController::class);
    Route::get('/get-asset-ids-by-type/{id}', [DashboardController::class, 'getAssetIdsByType']);

    Route::post('/asset/submit_return_request', [DashboardController::class, 'submit_return_request'])->name('submit_return_request');
    Route::prefix('asset')->group(function () {

        Route::match(['get', 'post'], '/return_assets_request', [Dashboardcontroller::class, 'return_assets_request'])->name('return_assets_request');
        Route::match(['get', 'post'], '/view-inventory/{id}', [Dashboardcontroller::class, 'view_inventory'])->name('view_inventory');
        Route::match(['get', 'post'], '/model-type-prefix', [Dashboardcontroller::class, 'model_type_prefix'])->name('model_type_prefix');
        Route::match(['get', 'post'], '/model-type-depreciation', [Dashboardcontroller::class, 'model_type_depreciation'])->name('model_type_depreciation');
        Route::match(['get', 'post'], '/add-inventory', [Dashboardcontroller::class, 'addinventory'])->name('addinventory');
        Route::match(['get'], '/inventory', [Dashboardcontroller::class, 'inventory'])->name('inventory');
        Route::match(['get', 'post'], '/edit-inventory/{id}', [Dashboardcontroller::class, 'editinventory'])->name('editinventory');
        Route::match(['get'], '/categories', [Dashboardcontroller::class, 'categories'])->name('asset.categories');
        Route::match(['post'], '/category-store', [Dashboardcontroller::class, 'category_store'])->name('category_store');
        Route::match(['get', 'post'], '/edit-category/{id}', [Dashboardcontroller::class, 'edit_category'])->name('edit_category');
        Route::match(['get'], '/type', [Dashboardcontroller::class, 'asset_type'])->name('asset_type');
        Route::match(['post'], '/asset_store', [Dashboardcontroller::class, 'asset_store'])->name('asset_store');
        Route::match(['get', 'post'], '/edit-assettype/{id}', [Dashboardcontroller::class, 'editassettype'])->name('editassettype');
        Route::match(['get', 'post'], '/asset-assignment', [Dashboardcontroller::class, 'assetassignment'])->name('assetassignment');
        Route::match(['get', 'post'], '/add-assign-assets', [Dashboardcontroller::class, 'assetassignment_create'])->name('assetassignment_create');
        Route::match(['get', 'post'], '/edit-assignment/{id}', [Dashboardcontroller::class, 'edit_assignment'])->name('edit-assignment');
        Route::match(['get', 'post'], '/return-manage', [Dashboardcontroller::class, 'returnmanage'])->name('returnmanage');
        Route::match(['get', 'post'], '/return-asset/{id}', [Dashboardcontroller::class, 'returnasset'])->name('returnasset');
        Route::match(['get', 'post'], '/employee-requests', [Dashboardcontroller::class, 'employee_requests'])->name('employee_requests');
        Route::match(['get', 'post'], '/accept-or-decline-asset-request/{status}/{requestid}', [Dashboardcontroller::class, 'employee_requests_accept_decline'])->name('employee_requests_accept_decline');
        Route::match(['get', 'post'], '/edit-employee-asset-request/{id}', [DashboardController::class, 'edit_employee_asset_request'])->name('edit_employee_asset_request');
        Route::match(['get', 'post'], '/get-modified-data/{id}', [DashboardController::class, 'get_modified_data'])->name('get_modified_data');
        Route::match(['get', 'post'], '/assign_asset/{id}', [DashboardController::class, 'assign_asset'])->name('assign_asset');
        Route::match(['get', 'post'], '/assign_asset/{id}', [DashboardController::class, 'assign_asset'])
            ->name('assign_asset');

    });

    Route::get('/get-modified-data/{id}', [DashboardController::class, 'get_modified_data']);

    Route::get('/maintenance-assets-request', [DashboardController::class, 'maintenance_assets_request'])->name('maintenance_assets_request');

    Route::match(['get', 'post'], '/role/users-management', [Dashboardcontroller::class, 'usersmanagement'])->name('usersmanagement');
    Route::match(['get', 'post'], '/role/edit-employee/{employeeid}', [Dashboardcontroller::class, 'editusersmanagement'])->name('editusersmanagement');
    Route::match(['get', 'post'], '/assignPermissions', [Dashboardcontroller::class, 'assignPermissions'])->name('assignPermissions');

    Route::prefix('attendence')->group(function () {
        Route::post('/attendance/update-status', [AttendenceController::class, 'updateAttendanceStatus'])->name('attendance.updateStatus');
        Route::match(['get', 'post'], '/today-records', [AttendenceController::class, 'todayrecords'])->name('todayrecords');
        Route::match(['get', 'post'], '/attendence-list', [AttendenceController::class, 'attendencelist'])->name('attendencelist');
    });

});
Route::post('/submit-asset-maintenance', [Usedashboard::class, 'submit_asset_maintenance']);
Route::post('/submit-asset-maintenance', [Usedashboard::class, 'submit_asset_maintenance'])->name('submit_asset_maintenance');

Route::middleware(['employee'])->prefix('user')->group(function () {
    Route::match(['get'], '/dashboard', [Usedashboard::class, 'dashboard']);
    Route::match(['get', 'post'], '/change-password', [Usedashboard::class, 'change_password']);
});

// Route::middleware(['employee'])->group(function () {

Route::match(['get'], '/attendence/punch-in-out', [Usedashboard::class, 'punch_in_out']);
Route::post('/attendence/manual-time-submit', [AttendenceController::class, 'submitManualTime'])->name('attendence.manual_time.submit');
Route::match(['get'], '/attendence/attendance_varify', [AttendenceController::class, 'attendance_varify'])->name('attendance_varify');
Route::post('/attendence/update-status', [AttendenceController::class, 'updateStatus'])->name('updateStatus');

Route::post('/attendence/update-status', [AttendenceController::class, 'updateStatus'])->name('updateStatus');

Route::post('/attendance/punch', [Usedashboard::class, 'attendance_punch'])->name('attendance.punch');
Route::get('/attendance/status', [Usedashboard::class, 'getAttendanceStatus'])->name('attendance.status');

Route::get('/profile', [Usedashboard::class, 'profile'])->name('profile');
Route::get('/assets/requests', [Usedashboard::class, 'assets_requests'])->name('assets_requests');
Route::get('/assets/return', [Usedashboard::class, 'assets_return'])->name('assets_return');
Route::post('/submit-asset-return', [Usedashboard::class, 'submit_asset_return'])->name('submit_asset_return');

Route::post('/store_asset_request', [Usedashboard::class, 'store_asset_request'])->name('store_asset_request');
Route::get('/check-asset-stock/{id}', function ($id) {
    $available = \App\Models\Inventory::where('asset_name', $id)->count();

    return response()->json(['available' => $available]);
});

Route::get('/get-modified-data/{id}', [DashboardController::class, 'get_modified_data']);

Route::get('/get-assigned-assets/{id}', [Usedashboard::class, 'getAssignedAssets']);
Route::post('/submit-acknowledgement', [Usedashboard::class, 'submitAcknowledgement'])->name('submit_acknowledgement');
Route::get('/get-received-assets/{id}', [Usedashboard::class, 'getReceivedAssets']);

// });

Route::middleware(['disposal'])->prefix('user')->group(function () {
    //  Route::get('/download-barcode/{id}', [DashboardController::class, 'download_qr_code'])->name('download_qr_code');

    Route::get('/admin/inventory/{id}/download-qr', [DashboardController::class, 'download_qr_code'])->name('download_qr_code');
    Route::match(['get', 'post'], '/disposal/add_final_disposed/{id?}', [Usedashboard::class, 'add_final_disposed'])->name('add_final_disposed');
    Route::match(['get', 'post'], '/disposal/initiateddisposal', [Usedashboard::class, 'disposal_requests'])->name('disposal_requests');
    Route::match(['get', 'post'], '/disposal/dispossal_assets_requests', [Dashboardcontroller::class, 'dispossal_assets_requests'])->name('dispossal_assets_requests');
    Route::match(['get', 'post'], '/disposal/dispossal_assets_requests_action/{status}/{requestid}', [Dashboardcontroller::class, 'dispossal_assets_requests_action']);
    // Route::get('/disposal/initiateddisposal', [Usedashboard::class, 'disposal_requests'])->name('disposal_requests');
    Route::post('/disposal/disposal_store', [Usedashboard::class, 'disposal_store'])->name('disposal_store');
    // For loading table and view
    Route::match(['get', 'post'], '/disposal/final_disposal', [Usedashboard::class, 'showFinalDisposal'])->name('final_disposal');

    // For approval/decline actions
    Route::get('/disposal/final_disposal/{status}/{requestid}', [Usedashboard::class, 'updateFinalDisposalStatus'])->name('final_disposal.update');
    Route::post('/disposal/final_disposal', [Usedashboard::class, 'final_disposal_store'])->name('final_disposal_store');
    Route::match(['get', 'post'], '/disposal/final_dispossal_assets_requests_action/{status}/{requestid}', [Usedashboard::class, 'final_dispossal_assets_requests_action']);

});

Route::get('/inventory/qr-code/download/{id}', [DashboardController::class, 'downloadQrCode'])->name('download_qr_code');

Route::get('/get-asset-ids', [Usedashboard::class, 'getAssetIdsByPrefix'])->name('get_asset_ids_by_prefix');

Route::post('/attendance/update', [Usedashboard::class, 'updateAttendance'])->name('updateAttendance');

Route::middleware(['holidays'])->prefix('user')->group(function () {
    // Custom GET routes
    Route::get('/holidays/getEvents', [HolidaysController::class, 'getEvents'])->name('holidays.events');

    Route::get(
        '/holidays-between',
        [HolidaysController::class, 'getHolidaysBetween']
    )->name('holidays.between');

    Route::get('/holidays/geteditmodel/{id}', [HolidaysController::class, 'getEditModel']);
    Route::get('/holidays/calendar', [HolidaysController::class, 'getEvents'])->name('holidays.calendar');

    // Corrected custom GET route
    Route::get('/holidays/holidays_list', [HolidaysController::class, 'index'])->name('holidays_list');

    // RESTful routes (index, store, update, destroy etc.)
    Route::resource('/holidays', HolidaysController::class)->except(['index']); // index already defined above

    Route::get('/user/holidays/export', [HolidaysController::class, 'downloadCSV'])->name('holidays.export');
    Route::get('/holidays/{id}', [HolidaysController::class, 'show']);
    Route::post('/holidays/import', [HolidaysController::class, 'import'])->name('holidays.import');

});

Route::middleware(['auth:employee,web'])->group(function () {
Route::prefix('leaves')->group(function () {
    Route::get('/leave_balances', [LeavesController::class, 'viewBalanceTable'])->name('leave_balances.index');
    // यह route Datatables के लिए AJAX data fetch करेगा।
    Route::get('/fetch-leave-balance', [LeavesController::class, 'fetchLeaveBalance'])->name('fetch.leave.balance');
    // यह route leave balance को update करने के लिए है।
    Route::post('/update-leave-balance', [LeavesController::class, 'updateLeaveBalance'])->name('update.leave.balance');

    Route::get('leave_application_request', [LeavesController::class, 'leave_application_request'])->name('leave_application_request');

    Route::post('/approve/{id}', [LeavesController::class, 'approve_leave'])->name('leave.approve');
    Route::post('/reject/{id}', [LeavesController::class, 'reject_leave'])->name('leave.reject');

    Route::get('leave_applications', [LeavesController::class, 'viewtable'])->name('leave_applications.viewtable');
    Route::get('leave_applications/data', [LeavesController::class, 'data'])->name('leave_applications.data');
    Route::post('leave_applications', [LeavesController::class, 'storedata'])->name('leave_applications.storedata');
    Route::get('leave_applications/{id}/edit', [LeavesController::class, 'editdata'])->name('leave_applications.editdata');
    Route::post('leave_applications/{id}', [LeavesController::class, 'updatedata'])->name('leave_applications.updatedata');
    Route::delete('leave_applications/{id}', [LeavesController::class, 'destroydata'])->name('leave_applications.destroydata');

    // Other routes
    Route::get('leave-type-details/{id}', [LeavesController::class, 'getLeaveTypeDetails'])->name('leave-type.details');
});
});

Route::prefix('leaves')->group(function () {
    Route::get('/get-carry-forward-status/{id}', [LeavesController::class, 'getCarryForwardStatus']);

    Route::get('/leave_entitlement', [LeavesController::class, 'leave_entitlement'])->name('leave_entitlement');
    Route::post('/leave_entitlement/store', [LeavesController::class, 'store_leave_entitlement'])->name('leave_entitlement.store');
    Route::get('/leave_entitlement/edit/{id}', [LeavesController::class, 'edit_leave_entitlement'])->name('leave_entitlement.edit');
    Route::post('/leave_entitlement/update/{id}', [LeavesController::class, 'store_leave_entitlement'])->name('leave_entitlement.update');
    Route::delete('/leave_entitlement/delete/{id}', [LeavesController::class, 'delete_leave_entitlement'])->name('leave_entitlement.delete');

    Route::get('/leave_type', [LeavesController::class, 'index'])->name('leave_type.index');
    Route::post('/leave_type/store', [LeavesController::class, 'store'])->name('leave_type.store');
    Route::get('/leave_type/edit/{id}', [LeavesController::class, 'edit'])->name('leave_type.edit');
    Route::post('/leave_type/update/{id}', [LeavesController::class, 'update'])->name('leave_type.update');
    Route::delete('/leave_type/delete/{id}', [LeavesController::class, 'destroy'])->name('leave_type.destroy');

    Route::get('/pending_request', [LeavesController::class, 'pendingleavesrequest'])->name('pending_request');

    Route::get('/compensatory-leave-requests/approved-rejected', [App\Http\Controllers\Admin\LeavesController::class, 'getApprovedRejectedCompensatoryLeaveRequests'])->name('compensatory_leave_requests.approved_rejected.get');
    Route::get('/compensatory-leave-requests/pending', [App\Http\Controllers\Admin\LeavesController::class, 'getPendingCompensatoryLeaveRequests'])->name('compensatory_leave_requests.pending.get');

    Route::get('/leaves/compensatory_leave/fetch', [LeavesController::class, 'fetchAttendance'])->name('compensatory_leave.attendance.fetch');
    // Route::get('/leaves/compensatory_leave', [LeaveController::class, 'compensatoryLeave'])->name('compensatory_leave.index');

    Route::get('/compensatory_leave', [LeavesController::class, 'compensatoryLeavePage'])->name('compensatory_leave_request.page');
    Route::get('/compensatory_leave/list', [LeavesController::class, 'getCompensatoryLeaveRequests'])->name('compensatory_leave_requests.get');
    Route::post('/compensatory_leave/store', [LeavesController::class, 'storeCompensatoryLeaveRequest'])->name('compensatory_leave_request.store');
    Route::post('/compensatory_leave/status-update', [LeavesController::class, 'updateCompensatoryLeaveStatus'])->name('compensatory_leave_request.status');
});
Route::get('/get-assigned-assets/{request_id}', [DashboardController::class, 'getAssignedAssets']);
Route::get('/get-received-assets/{id}', [DashboardController::class, 'getReceivedAssets']);

Route::middleware(['auth:employee,web'])->group(function () {
    Route::prefix('policy')->group(function () {
        Route::resource('policy_sop_library', PolicySopLibraryController::class);
        Route::resource('policies_categories', PoliciesCategoryController::class);
        Route::post('/policy-suggestions/store', [PolicySopLibraryController::class, 'storeSuggestion'])
            ->name('policy.suggestions.store');
        Route::get('/policy_suggestions', [PolicySopLibraryController::class, 'policy_suggestions'])->name('policy_suggestions');
    });
});
