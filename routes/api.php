<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    KosController,
    ReviewController,
    BookController,
    KosFacilityController,
    KosImageController,
    OwnerController
};

// 🔐 Auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::put('/owner/profile', [OwnerController::class, 'updateProfile']);
});

Route::middleware('auth:api')->group(function () {
    
    // 👤 User info & Owner Update
    Route::get('/me', [AuthController::class, 'me']);

    // 🏠 Kos
    Route::get('/kos', [KosController::class, 'index']);
    Route::get('/kos/{id}', [KosController::class, 'show']);
    Route::post('/kos', [KosController::class, 'store']);
    Route::put('/kos/{id}', [KosController::class, 'update']);
    Route::delete('/kos/{id}', [KosController::class, 'destroy']);
    Route::get('/kos/gender/{gender}', [KosController::class, 'getByGender']);

    // ⭐ Review
    Route::get('/kos/{kos_id}/reviews', [ReviewController::class, 'index']);
    Route::post('/reviews', [ReviewController::class, 'store']);
    Route::post('/reviews/{review_id}/reply', [ReviewController::class, 'reply']);

    // 📘 Booking
    Route::post('/books', [BookController::class, 'store']);
    Route::put('/books/{id}/status', [BookController::class, 'updateStatus']);
    Route::get('/books/history', [BookController::class, 'getOwnerBookings']);
    Route::get('/books/{id}/nota', [BookController::class, 'cetakNota']);

    // 🧩 Kos Facilities
    Route::prefix('/kos/{kos_id}')->group(function () {
    Route::get('/facilities', [KosFacilityController::class, 'index']);
    Route::post('/facilities', [KosFacilityController::class, 'store']);
    Route::put('/facilities/{id}', [KosFacilityController::class, 'update']);
    Route::delete('/facilities/{id}', [KosFacilityController::class, 'destroy']);
    });

     // 📷 API Kos Images
     Route::prefix('/kos/{kos_id}')->group(function () {
    Route::get('/images', [KosImageController::class, 'index']);
    Route::post('/images', [KosImageController::class, 'store']);
    Route::delete('/images/{id}', [KosImageController::class, 'destroy']);
     });
});

/*
|--------------------------------------------------------------------------
| Default Sanctum API (bawaan Laravel)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
