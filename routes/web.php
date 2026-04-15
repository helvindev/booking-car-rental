<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Modules\Cars\Controllers\CarsController;
use App\Modules\Bookings\Controllers\BookingsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::prefix('cars')->name('cars.')->group(function () {
    Route::get('/', [CarsController::class, 'index'])->name('index');
});

Route::middleware(['userlogin'])->group(function () {
    Route::prefix('bookings')->name('bookings.')->group(function () {
        Route::get('/{id}/booking-detail', [BookingsController::class, 'detail'])->name('detail');
        Route::get('/{id}', [BookingsController::class, 'confirmation'])->name('confirmation');
        Route::post('/{id}/store', [BookingsController::class, 'store'])->name('store');
    });
});