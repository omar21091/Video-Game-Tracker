<?php

use App\Http\Controllers\GameController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// Public Route for About Page
Route::get('/auth/about', [AuthController::class, 'about']);

// Game Routes (Authenticated)
Route::middleware('auth')->group(function () {
    Route::get('/games', [GameController::class, 'index']);  
    Route::get('/games/create', [GameController::class, 'create']);  
    Route::post('/games', [GameController::class, 'store']);  
    Route::get('/games/{id}', [GameController::class, 'show']);  
    Route::get('/games/{id}/edit', [GameController::class, 'edit']);  
    Route::patch('/games', [GameController::class, 'update']);

    Route::delete('/games/{id}', [GameController::class, 'delete']);  
    Route::get('/search', [GameController::class, 'search']);

    // Platform Routes
    Route::post('/games/{game}/store-platform', [GameController::class, 'storePlatform']);  // Using POST for platform assignment

    // Review Routes
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index'); 
    Route::get('/reviews/create', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store'); 
    Route::get('/reviews/{id}', [ReviewController::class, 'show'])->name('reviews.show'); 
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy'])->name('reviews.destroy'); 

    // Favorites Routes
    Route::post('/games/{game}/favorite', [GameController::class, 'addToFavorites'])->name('games.favorite');
    Route::post('/games/{game}/unfavorite', [GameController::class, 'removeFromFavorites'])->name('games.unfavorite');

    Route::get('/profile', [UserController::class, 'showProfile'])->name('profile');
});
