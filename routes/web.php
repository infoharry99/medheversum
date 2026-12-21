<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\GalleryController;
use App\Http\Middleware\EnsureAdminAuthenticated;
use Illuminate\Support\Facades\Route;

Route::get('/', [GalleryController::class, 'home'])->name('home');
Route::view('/programs', 'programs')->name('programs');
Route::view('/classes', 'classes')->name('classes');
Route::view('/plans', 'plans')->name('plans');
Route::view('/about', 'about')->name('about');
Route::view('/faqs', 'faqs')->name('faqs');
Route::view('/contact', 'contact')->name('contact');
Route::view('/policies', 'policies')->name('policies');
Route::view('/protocols', 'protocols')->name('protocols');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::get('/blogs', [BlogController::class, 'index'])->name('blogs');
Route::get('/blogs/{slug}', [BlogController::class, 'show'])->name('blogs.show');

Route::post('/assessments', [AssessmentController::class, 'store'])->name('assessments.store');
Route::post('/chat', [ChatController::class, 'respond'])->name('chat.respond');

// Admin Authentication & Dashboard
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

Route::prefix('admin')->middleware(EnsureAdminAuthenticated::class)->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::delete('/enquiries/{enquiry}', [AdminController::class, 'destroyEnquiry'])->name('admin.enquiries.destroy');
    Route::post('/blogs', [AdminController::class, 'storeBlog'])->name('admin.blogs.store');
    Route::delete('/blogs/{post}', [AdminController::class, 'destroyBlog'])->name('admin.blogs.destroy');
    Route::post('/gallery', [AdminController::class, 'storeGallery'])->name('admin.gallery.store');
    Route::delete('/gallery/{photo}', [AdminController::class, 'destroyGallery'])->name('admin.gallery.destroy');
});
