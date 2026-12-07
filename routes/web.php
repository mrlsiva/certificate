<?php

use App\Http\Controllers\Frontend\Auth\CustomerAuthController;
use App\Http\Controllers\Frontend\CertificateController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\ExamController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\SearchController;
use App\Http\Controllers\Frontend\SitemapController;
use App\Http\Controllers\Frontend\TrainingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/guide', [PageController::class, 'guide'])->name('guide');

Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
Route::get('/certificates/{certificate:slug}', [CertificateController::class, 'show'])->name('certificates.show');

Route::get('/vouchers', [ExamController::class, 'index'])->name('exams.index');
Route::get('/exams/{exam:slug}', [ExamController::class, 'show'])->name('exams.show');
Route::get('/exams/{exam:slug}/dumps', [ExamController::class, 'dumps'])->name('exams.dumps');

// Indexable page per question; {slug} is cosmetic and redirects to the canonical one.
Route::get('/exams/{exam:slug}/dumps/{question}/{slug?}', [ExamController::class, 'question'])
    ->scopeBindings()
    ->whereNumber('question')
    ->name('exams.questions.show');

Route::get('/it-training', [TrainingController::class, 'index'])->name('trainings.index');
Route::post('/it-training/enquiry', [TrainingController::class, 'enquire'])->middleware('throttle:5,1')->name('trainings.enquire');
Route::get('/it-training/{training:slug}', [TrainingController::class, 'show'])->name('trainings.show');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::scopeBindings()->prefix('/exams/{exam:slug}/questions/{question}')->name('exams.questions.')->group(function () {
    Route::post('answer', [ExamController::class, 'answer'])->middleware('throttle:60,1')->name('answer');
    Route::get('solution', [ExamController::class, 'solution'])->name('solution');
    Route::get('comments', [ExamController::class, 'comments'])->name('comments');
    Route::post('comments', [ExamController::class, 'storeComment'])
        ->middleware(['auth:customer', 'throttle:10,1'])
        ->name('comments.store');
});

Route::middleware('guest:customer')->group(function () {
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'register'])->middleware('throttle:10,1')->name('register.submit');
});
Route::post('/logout', [CustomerAuthController::class, 'logout'])->middleware('auth:customer')->name('logout');

Route::get('/search', [SearchController::class, 'index'])->name('search.index');

Route::get('/checkout/{exam:slug}', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout/{exam:slug}', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/success/{orderNumber}', [CheckoutController::class, 'success'])->name('checkout.success');

require __DIR__.'/admin.php';
