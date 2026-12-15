<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CommissionController;
use App\Http\Controllers\PasswordResetController;

/*
|--------------------------------------------------------------------------
| AMAU - Web Routes (direkonstruksi dari laporan PKL)
|--------------------------------------------------------------------------
| Nama route & URL disesuaikan dengan pemakaian di file Blade:
| login, register, logout, profile.show/edit/update/tos/tos.update,
| post.show, posts.store, serta URL literal /commission/..., /post/..., dll.
*/

// ---------- Guest ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Forgot / reset password
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:10,1')->name('password.update');
});

// ---------- Authenticated ----------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Homepage feed
    Route::get('/', [PostController::class, 'index'])->name('home');

    // Posts
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/post/{id}', [PostController::class, 'show'])->name('post.show');
    Route::put('/post/{id}', [PostController::class, 'update'])->name('post.update');
    Route::delete('/post/{id}', [PostController::class, 'destroy'])->name('post.destroy');

    // Like & comment (dipanggil via fetch() dari JavaScript)
    Route::post('/posts/{post}/like', [LikeController::class, 'toggle'])->name('posts.like');
    Route::post('/posts/{post}/comment', [CommentController::class, 'store'])->name('posts.comment');

    // Profile
    Route::get('/profile', fn () => redirect()->route('profile.show', auth()->id()));
    Route::get('/profile/{id}', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/{id}/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/{id}', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/{id}/tos', [ProfileController::class, 'tos'])->name('profile.tos');
    Route::put('/profile/{id}/tos', [ProfileController::class, 'updateTos'])->name('profile.tos.update');
    Route::delete('/profile/{id}', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Commission (layanan milik kreator)
    Route::get('/commission/inbox', [CommissionController::class, 'inbox'])->name('commission.inbox');
    Route::put('/commission/inbox/mark-all-read', [CommissionController::class, 'markAllAsRead'])->name('commission.inbox.read-all');
    Route::post('/commission', [CommissionController::class, 'store'])->name('commission.store');
    Route::put('/commission/{id}', [CommissionController::class, 'update'])->name('commission.update');
    Route::delete('/commission/{id}', [CommissionController::class, 'destroy'])->name('commission.destroy');

    // Commission request (pemesanan)
    Route::get('/commission/{commission}/request', [CommissionController::class, 'requestForm'])->name('commission.request');
    Route::post('/commission/{commission}/request', [CommissionController::class, 'submitRequest'])->name('commission.request.submit');

    Route::get('/commission-request/{commissionRequest}', [CommissionController::class, 'showRequest'])->name('commission.request.show');
    Route::get('/commission-request/{commissionRequest}/reject', [CommissionController::class, 'rejectForm'])->name('commission.request.reject');
    Route::put('/commission-request/{commissionRequest}/accept', [CommissionController::class, 'acceptRequest'])->name('commission.request.accept');
    Route::put('/commission-request/{commissionRequest}/refuse', [CommissionController::class, 'refuseRequest'])->name('commission.request.refuse');
    Route::put('/commission-request/{commissionRequest}/mark-as-read', [CommissionController::class, 'markAsRead'])->name('commission.request.read');
});
