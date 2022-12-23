<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SpecializationController;
use App\Http\Controllers\Admin\DoctorController;


Route::get('/', function () {
    if(Session::get('email')){
        return view('admin.dashboard');
    }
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

    // ................. Specialization  module ..........................//
    Route::resource('specialist', SpecializationController::class);
    Route::post('specialist_edit', [SpecializationController::class, 'edit'])->name('specialist_edit');
    Route::post('specialist_update', [SpecializationController::class, 'update'])->name('specialist_update');
    Route::get('specialist_delete/{id}', [SpecializationController::class, 'delete'])->name('specialist_delete');

    // Doctor
    Route::get('doctor', [DoctorController::class, 'doctor'])->name('doctor');
    Route::get('doctor_search', [DoctorController::class, 'doctorSearch'])->name('doctor-search');

    Route::post('doctor_store', [DoctorController::class, 'store'])->name('add-doctor');
    Route::post('doctor_edit', [DoctorController::class, 'edit'])->name('edit-doctor');
    // Route::get('doctor_delete/{id}', [DoctorController::class, 'delete'])->name('delete-doctor');
    Route::post('doctor_delete', [DoctorController::class, 'delete'])->name('delete-doctor');




    // Services
    Route::get('services', [ServiceController::class, 'services'])->name('services');

});
});
