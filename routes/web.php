<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (GUEST)
|--------------------------------------------------------------------------
*/

// Landing Page
Route::get('/', function () {
    return view('landing');
})->name('home');

// ================= AUTH (GUEST ONLY) =================
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
});

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (AUTH)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // ================= USER =================
    Route::resource('users', UserController::class);

    // ================= ALBUM =================
    Route::resource('albums', AlbumController::class);

    Route::get('/albums/{album}/photos', [PhotoController::class, 'photosByAlbum'])
        ->name('albums.photos');

    // ================= PHOTO =================
    Route::resource('photos', PhotoController::class);

    // ================= COMMENT =================
    Route::post('/photos/{photo}/comments', [CommentController::class, 'store'])
        ->name('comments.store');

    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
        ->name('comments.destroy');

    // ================= LIKE =================
    Route::post('/photos/{photo}/like', [LikeController::class, 'like'])
        ->name('photos.like');

    Route::delete('/photos/{photo}/unlike', [LikeController::class, 'unlike'])
        ->name('photos.unlike');
});
