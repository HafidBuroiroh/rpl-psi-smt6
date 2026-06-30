<?php

use App\Http\Controllers\AdjustmentController;
use App\Http\Controllers\AssetAssignmentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AssetTypeController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetDisposeController;
use App\Http\Controllers\AssetIncomingController;
use App\Http\Controllers\AssetServiceController;
use App\Http\Controllers\ReceiptAssetController;
use App\Http\Controllers\AssetTagController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WorkplaceController;
use App\Models\AssetAssignment;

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

// Route::get('/', function () {
//     return view('admin.index');
// });

Route::get('/', function () {return view('login');})->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {

    Route::middleware('role:admin')->name('admin.')->group(function () {

        Route::get('/admin/dashboard', [DashboardController::class, 'admindashboard'])->name('dashboard');
        Route::resource('/admin/assets-type', AssetTypeController::class);
        Route::resource('/admin/assets', AssetController::class);
        Route::resource('/admin/asset-tags', AssetTagController::class);
        Route::resource('/admin/incoming', AssetIncomingController::class);
        Route::resource('/admin/assignment', AssetAssignmentController::class);
        Route::resource('/admin/receipt', ReceiptAssetController::class);
        Route::resource('/admin/service', AssetServiceController::class);
        Route::resource('/admin/dispose', AssetDisposeController::class);
        Route::resource('/admin/workplace', WorkplaceController::class);
        Route::resource('/admin/adjustment', AdjustmentController::class);
        Route::resource('/admin/users', UserController::class);
        Route::post('/admin/assets/{asset}/generate-incoming',[AssetController::class, 'generateIncoming'])->name('assets.generate-incoming');
        Route::post('/admin/assets-type/{id}/archive',[AssetTypeController::class, 'archive'])->name('assets-type.archive');
        Route::post('/admin/incoming/{id}/archive',[AssetIncomingController::class, 'archive'])->name('incoming.archive');
        Route::post('/admin/workplace/{id}/archive',[WorkplaceController::class, 'archive'])->name('workplace.archive');
        Route::post('/admin/incoming/{id}/cancel', [AssetIncomingController::class, 'cancel'])->name('incoming.cancel');
        Route::post('/admin/receipt/{id}/cancel', [ReceiptAssetController::class, 'cancel'])->name('receipt.cancel');
        Route::post('/admin/incoming/{id}/confirm',[AssetIncomingController::class, 'confirm'])->name('incoming.confirm');
        Route::post('/admin/receipt/{id}/confirm',[ReceiptAssetController::class, 'confirm'])->name('receipt.confirm');
        Route::post('/admin/assets/{id}/archive',[AssetController::class, 'archive'])->name('assets.archive');
        Route::post('/admin/asset-tag/{id}/service', [AssetTagController::class, 'service'])->name('asset-tags.service');
        Route::post('/admin/asset-tag/{id}/dispose', [AssetTagController::class, 'dispose'])->name('asset-tags.dispose');
        Route::post('/admin/assignment/{assignment}/add-line',[AssetAssignmentController::class, 'addLine'])->name('assignment.add-line');
        Route::delete('/admin/assignment/{assignment}/remove-line/{tag}',[AssetAssignmentController::class, 'removeLine'])->name('assignment.remove-line');
        Route::post('/admin/service/{service}/cancel',[AssetServiceController::class, 'cancel'])->name('service.cancel');
        Route::post('/admin/service/{service}/done',[AssetServiceController::class, 'done'])->name('service.done');
        Route::post('/admin/dispose/{dispose}/cancel',[AssetDisposeController::class, 'cancel'])->name('dispose.cancel');
        Route::post('/admin/dispose/{dispose}/done',[AssetDisposeController::class, 'done'])->name('dispose.done');
        Route::post('/admin/service/{id}/confirm',[AssetServiceController::class, 'confirm'])->name('service.confirm');
        Route::post('/admin/adjustment/{id}/confirm', [AdjustmentController::class, 'confirm'])->name('adjustment.confirm');
        Route::post('/admin/adjustment/{id}/cancel', [AdjustmentController::class, 'cancel'])->name('adjustment.cancel');
        Route::post('/admin/users/{id}/change-password', [UserController::class, 'changePassword'])->name('user.changePassword');
        Route::post('/admin/users/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('user.toggleStatus');

    });

    Route::middleware('role:pic')->name('pic.')->group(function () {
        Route::get('/pic/dashboard', [DashboardController::class, 'picdashboard'])->name('dashboard');
        Route::resource('/pic/assets-type', AssetTypeController::class);
        Route::resource('/pic/assets', AssetController::class);
        Route::resource('/pic/asset-tags', AssetTagController::class);
        Route::resource('/pic/incoming', AssetIncomingController::class);
        Route::resource('/pic/assignment', AssetAssignmentController::class);
        Route::resource('/pic/receipt', ReceiptAssetController::class);
        Route::resource('/pic/service', AssetServiceController::class);
        Route::resource('/pic/dispose', AssetDisposeController::class);
        Route::resource('/pic/workplace', WorkplaceController::class);
        Route::resource('/pic/adjustment', AdjustmentController::class);
        Route::post('/pic/assets/{asset}/generate-incoming',[AssetController::class, 'generateIncoming'])->name('assets.generate-incoming');
        Route::post('/pic/assets-type/{id}/archive',[AssetTypeController::class, 'archive'])->name('assets-type.archive');
        Route::post('/pic/incoming/{id}/archive',[AssetIncomingController::class, 'archive'])->name('incoming.archive');
        Route::post('/pic/workplace/{id}/archive',[WorkplaceController::class, 'archive'])->name('workplace.archive');
        Route::post('/pic/incoming/{id}/cancel', [AssetIncomingController::class, 'cancel'])->name('incoming.cancel');
        Route::post('/pic/receipt/{id}/cancel', [ReceiptAssetController::class, 'cancel'])->name('receipt.cancel');
        Route::post('/pic/incoming/{id}/confirm',[AssetIncomingController::class, 'confirm'])->name('incoming.confirm');
        Route::post('/pic/receipt/{id}/confirm',[ReceiptAssetController::class, 'confirm'])->name('receipt.confirm');
        Route::post('/pic/assets/{id}/archive',[AssetController::class, 'archive'])->name('assets.archive');
        Route::post('/pic/asset-tag/{id}/service', [AssetTagController::class, 'service'])->name('asset-tags.service');
        Route::post('/pic/asset-tag/{id}/dispose', [AssetTagController::class, 'dispose'])->name('asset-tags.dispose');
        Route::post('/pic/assignment/{assignment}/add-line',[AssetAssignmentController::class, 'addLine'])->name('assignment.add-line');
        Route::delete('/pic/assignment/{assignment}/remove-line/{tag}',[AssetAssignmentController::class, 'removeLine'])->name('assignment.remove-line');
        Route::post('/pic/service/{service}/cancel',[AssetServiceController::class, 'cancel'])->name('service.cancel');
        Route::post('/pic/service/{service}/done',[AssetServiceController::class, 'done'])->name('service.done');
        Route::post('/pic/dispose/{dispose}/cancel',[AssetDisposeController::class, 'cancel'])->name('dispose.cancel');
        Route::post('/pic/dispose/{dispose}/done',[AssetDisposeController::class, 'done'])->name('dispose.done');
        Route::post('/pic/service/{service}/confirm',[AssetServiceController::class, 'confirm'])->name('service.confirm');
        Route::post('/pic/adjustment/{id}/confirm', [AdjustmentController::class, 'confirm'])->name('adjustment.confirm');
        Route::post('/pic/adjustment/{id}/cancel', [AdjustmentController::class, 'cancel'])->name('adjustment.cancel');

    });

    Route::middleware('role:staff')->group(function () {

        Route::get('/staff/dashboard', [DashboardController::class, 'staffdashboard'])->name('staff.dashboard');

    });

});