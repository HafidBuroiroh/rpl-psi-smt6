<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AssetTypeController;
use App\Http\Controllers\AssetController;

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
        Route::post('/admin/assets-type/{id}/archive',[AssetTypeController::class, 'archive'])->name('assets-type.archive');
        Route::post('/admin/assets/{id}/archive',[AssetController::class, 'archive'])->name('assets.archive');


    });

    Route::middleware('role:pic')->name('pic.')->group(function () {

        Route::get('/pic/dashboard', [DashboardController::class, 'picdashboard'])->name('dashboard');
        Route::resource('/pic/assets-type', AssetTypeController::class);
        Route::resource('/pic/assets', AssetController::class);
        Route::post('/pic/assets-type/{id}/archive',[AssetTypeController::class, 'archive'])->name('assets-type.archive');
        Route::post('/pic/assets/{id}/archive',[AssetController::class, 'archive'])->name('assets.archive');

    });

    Route::middleware('role:staff')->group(function () {

        Route::get('/staff/dashboard', [DashboardController::class, 'staffdashboard'])->name('staff.dashboard');

    });

});