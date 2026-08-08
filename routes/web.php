<?php

use App\Http\Controllers\Frontend\CertificateController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\ExamController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\SearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/guide', [PageController::class, 'guide'])->name('guide');

Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
Route::get('/certificates/{certificate:slug}', [CertificateController::class, 'show'])->name('certificates.show');

Route::get('/exams/{exam:slug}', [ExamController::class, 'show'])->name('exams.show');
Route::get('/exams/{exam:slug}/dumps', [ExamController::class, 'dumps'])->name('exams.dumps');

Route::get('/search', [SearchController::class, 'index'])->name('search.index');

Route::get('/checkout/{exam:slug}', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout/{exam:slug}', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/success/{orderNumber}', [CheckoutController::class, 'success'])->name('checkout.success');

require __DIR__.'/admin.php';
