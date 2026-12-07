<?php

use App\Http\Controllers\Admin\Auth\ForgotPasswordController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\ResetPasswordController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\TrainingController;
use App\Http\Controllers\Admin\TrainingEnquiryController;
use App\Http\Controllers\Admin\TrainingImportController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
        Route::post('login', [LoginController::class, 'login'])->name('login.submit');
        Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
        Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
        Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
        Route::post('reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::post('logout', [LoginController::class, 'logout'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('certificates', CertificateController::class)->except(['show']);
        Route::post('certificates/{certificate}/toggle-status', [CertificateController::class, 'toggleStatus'])->name('certificates.toggle-status');

        Route::resource('exams', ExamController::class)->except(['show']);
        Route::post('exams/{exam}/toggle-status', [ExamController::class, 'toggleStatus'])->name('exams.toggle-status');
        Route::get('certificates/{certificate}/exams', [ExamController::class, 'byCertificate'])->name('certificates.exams');

        Route::resource('faqs', FaqController::class)->except(['show']);

        Route::resource('banners', BannerController::class)->except(['show']);
        Route::post('banners/{banner}/toggle-status', [BannerController::class, 'toggleStatus'])->name('banners.toggle-status');

        Route::get('trainings/import', [TrainingImportController::class, 'create'])->name('trainings.import');
        Route::get('trainings/import/template', [TrainingImportController::class, 'template'])->name('trainings.import.template');
        Route::post('trainings/import/preview', [TrainingImportController::class, 'preview'])->name('trainings.import.preview');
        Route::post('trainings/import', [TrainingImportController::class, 'store'])->name('trainings.import.store');
        Route::resource('trainings', TrainingController::class)->except(['show']);
        Route::post('trainings/{training}/toggle-status', [TrainingController::class, 'toggleStatus'])->name('trainings.toggle-status');

        Route::get('training-enquiries', [TrainingEnquiryController::class, 'index'])->name('training-enquiries.index');
        Route::put('training-enquiries/{enquiry}/status', [TrainingEnquiryController::class, 'updateStatus'])->name('training-enquiries.update-status');
        Route::delete('training-enquiries/{enquiry}', [TrainingEnquiryController::class, 'destroy'])->name('training-enquiries.destroy');

        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::put('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');

        Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');

        Route::get('settings', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');

        Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    });
});
