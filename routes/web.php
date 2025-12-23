<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\EnsureProfileIsComplete;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Auth Routes
Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.post');
Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register'])->name('register.post');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Guest Flow
Route::get('guest-bio', [AuthController::class, 'showGuestBio'])->name('guest.bio');
Route::post('guest-bio', [AuthController::class, 'storeGuestBio'])->name('guest.bio.store');

Route::middleware([EnsureProfileIsComplete::class])->group(function () {
    Route::resource('jobs', JobController::class);
    Route::post('jobs/{job}/comments', [CommentController::class, 'store'])->name('jobs.comments.store');
});

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('profile', [ProfileController::class, 'update'])->name('profile.update');
});
