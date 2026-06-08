<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\PhotoController;
use Illuminate\Support\Facades\Route;

// Welcome page
Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Protected routes (authenticated users only)
Route::middleware(['auth'])->group(function () {
    // Profile routes
    Route::get('/profile/update', [UserController::class, 'showUpdateForm'])->name('profile.update');
    Route::post('/profile/update', [UserController::class, 'updateProfile']);
    
    // Album routes (Full CRUD)
    Route::get('/albums', [AlbumController::class, 'index'])->name('albums.index');
    Route::get('/albums/create', [AlbumController::class, 'create'])->name('albums.create');
    Route::post('/albums', [AlbumController::class, 'store'])->name('albums.store');
    Route::get('/albums/{id}/edit', [AlbumController::class, 'edit'])->name('albums.edit');
    Route::put('/albums/{id}', [AlbumController::class, 'update'])->name('albums.update');
    Route::delete('/albums/{id}', [AlbumController::class, 'destroy'])->name('albums.destroy');
    
    // Photo routes (Full CRUD)
    Route::get('/photos/{albumId}', [PhotoController::class, 'index'])->name('photos.index');
    Route::get('/photos/{albumId}/create', [PhotoController::class, 'create'])->name('photos.create');
    Route::post('/photos/{albumId}', [PhotoController::class, 'store'])->name('photos.store');
    Route::get('/photos/{albumId}/{photoId}/edit', [PhotoController::class, 'edit'])->name('photos.edit');
    Route::put('/photos/{albumId}/{photoId}', [PhotoController::class, 'update'])->name('photos.update');
    Route::delete('/photos/{albumId}/{photoId}', [PhotoController::class, 'destroy'])->name('photos.destroy');
});

// Authentication routes
require __DIR__.'/auth.php';