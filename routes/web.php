<?php
use App\Http\Controllers\{PortalController, AuthController, AdminController};
use App\Http\Middleware\SuperAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortalController::class, 'home']);
Route::get('/kalender-akademik', [PortalController::class, 'calendar']);
Route::get('/login', [AuthController::class, 'form'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

Route::prefix('admin')->middleware(['auth', SuperAdmin::class])->group(function () {
    Route::get('{type}', [AdminController::class, 'index']);
    Route::get('{type}/create', [AdminController::class, 'form']);
    Route::post('{type}', [AdminController::class, 'save']);
    Route::get('{type}/{id}/edit', [AdminController::class, 'form'])->whereNumber('id');
    Route::put('{type}/{id}', [AdminController::class, 'save'])->whereNumber('id');
    Route::delete('{type}/{id}', [AdminController::class, 'destroy'])->whereNumber('id');
});
