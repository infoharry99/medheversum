<?php

use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\GalleryController;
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
Route::post('/gallery', [GalleryController::class, 'store'])->name('gallery.store');
Route::delete('/gallery/{photo}', [GalleryController::class, 'destroy'])->name('gallery.destroy');
Route::get('/blogs', [BlogController::class, 'index'])->name('blogs');
Route::get('/blogs/{slug}', [BlogController::class, 'show'])->name('blogs.show');
Route::post('/blogs', [BlogController::class, 'store'])->name('blogs.store');
Route::delete('/blogs/{post}', [BlogController::class, 'destroy'])->name('blogs.destroy');

Route::post('/assessments', [AssessmentController::class, 'store'])->name('assessments.store');
Route::post('/chat', [ChatController::class, 'respond'])->name('chat.respond');
