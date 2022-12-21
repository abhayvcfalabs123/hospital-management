<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ServiceController;


Route::get('/', function () {
    return view('Auth.login');
});
Route::post('custom_login', [AuthController::class, 'postLogin'])->name('login.custom');
Route::get('forget-password', [ForgotPasswordController::class, 'showForgetPasswordForm'])->name('forget.password.get');
Route::post('forget-password', [ForgotPasswordController::class, 'submitForgetPasswordForm'])->name('forget.password.post');
Route::get('reset-password/{token}', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('reset.password.get');
Route::post('reset-password', [ForgotPasswordController::class, 'submitResetPasswordForm'])->name('reset.password.post');

Route::group(["middleware" => ["authCheck"]], function(){
Route::group(['prefix' => 'admin'], function () {

    Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('logout', [AuthController::class, 'logout']);

    // Doctor Services
    Route::get('services', [ServiceController::class, 'services'])->name('services');

});
});
