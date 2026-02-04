<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Apicontroller;




Route::middleware(['auth:employee-api'])->group(function () {
    Route::get('/employees/{id}', [Apicontroller::class, 'getEmployeeDetails']);
    Route::get('/attendence/today-records', [Apicontroller::class, 'attendence_today']);
    Route::get('/holidays/list', [Apicontroller::class, 'holidaysList']);
     Route::get('/attendence/attendance-varify', [Apicontroller::class, 'attendanceVerifyApi']);
     Route::get('/attendence/history', [Apicontroller::class, 'attendanceHistory']);
     Route::get('/assets/check-stock/{id}', [Apicontroller::class, 'checkAssetStock']);
     Route::post('/assets-availability-check', [Apicontroller::class, 'checkAssetAvailability']);
     Route::get('/assets/return', [ApiController::class, 'getEmployeeAssignedAssets']);
     Route::post('/assets/return', [ApiController::class, 'apiSubmitAssetReturn']);
     Route::post('/leave/compensatory/apply', [Apicontroller::class, 'applyCompensatoryLeave']);
     Route::get('/leave/compensatory/list', [Apicontroller::class, 'compensatoryLeaveList']);
     Route::post('/leave/compensatory/fetch-data', [Apicontroller::class, 'fetchCompensatoryLeaveData']);
     Route::delete('/asset-types/{id}/delete', [Apicontroller::class, 'deleteAssetType']);
     Route::post('/asset-types/store', [Apicontroller::class, 'apiStoreAssetType']);
      Route::get('/asset-categories', [Apicontroller::class, 'apiGetAssetCategories']);
      Route::post('/asset-categories/{id}/edit', [Apicontroller::class, 'apiEditAssetCategory']);
      Route::post('/asset-categories/store', [Apicontroller::class, 'apiStoreAssetCategory']);
      Route::post('/assets/final-return', [ApiController::class, 'submitReturnRequest']);
      Route::get('/disposal/requests', [Apicontroller::class, 'apiDisposalRequests']);
      Route::post('/asset/prefix-ids', [Apicontroller::class, 'getAssetIdsByPrefix']);
      Route::post('/disposal-request', [Apicontroller::class, 'apiSubmitDisposalRequest']);
      Route::post('/asset/final-disposal/{id?}', [Apicontroller::class, 'apiAddFinalDisposed']);

     
     Route::get('/asset-request/{id}/modifications', [Apicontroller::class, 'getModifiedAssetRequestData']);
     Route::get('/get-request-summary/{id}', [Apicontroller::class, 'getRequestSummary']);
     Route::get('/get-asset-ids-by-type/{type}', [Apicontroller::class, 'getAssetIdsByType']);
     Route::delete('/asset-categories/{id}/delete', [Apicontroller::class, 'apiDeleteAssetCategory']);
     Route::post('/asset-maintenance/submit', [Apicontroller::class, 'apiSubmitAssetMaintenance']);
     Route::get('/return-assets-request', [Apicontroller::class, 'apiReturnAssetsRequest']);
     Route::get('/maintenance-assets-request', [Apicontroller::class, 'maintenance_assets_request']);
     Route::get('/final-disposals', [Apicontroller::class, 'apiGetFinalDisposals']);

     
     Route::post('/asset-types/{id}/edit', [Apicontroller::class, 'apiEditAssetType']);
     
     Route::get('/asset-types', [Apicontroller::class, 'getAssetTypes']);
     
     Route::post('/assign-asset/{id}', [Apicontroller::class, 'assign_asset']);
     
     Route::get('/assigned-assets/{id}', [Apicontroller::class, 'getAssignedAssets']);
     
     Route::get('/sidebar', [Apicontroller::class, 'sidebar']);
     
     Route::get('/employee-asset-requests', [Apicontroller::class, 'apiEmployeeRequests']);
     
     Route::get('/get-compensatory-leave-requests', [Apicontroller::class, 'getCompensatoryLeaveRequests']);
     Route::post('/update-compensatory-leave-status', [Apicontroller::class, 'updateCompensatoryLeaveStatus']);
     
      Route::post('/asset-request/edit/{id}', [Apicontroller::class, 'apiEditEmployeeAssetRequest']);
      Route::post('/asset-request/action/{id}', [Apicontroller::class, 'apiAcceptDeclineRequest']);

    
     Route::get('/assets-requests', [Apicontroller::class, 'getAssetRequests']);
    Route::post('/assets-requests', [Apicontroller::class, 'storeAssetRequests']);

    });


Route::middleware('api')->group(function () {
    Route::post('/loginemployee', [Apicontroller::class, 'loginEmployee']);
    Route::post('/attendence/in-out', [Apicontroller::class, 'attendence_in_and_out']);
});
