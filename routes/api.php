<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\CleanerController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\CleaningRequestController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\ReportController;

Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
});

// Public Auth Routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected API Routes
Route::middleware(['auth:sanctum', 'subscription'])->group(function () {
    // Auth
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/user', [AuthController::class, 'user']);

    // Owner Routes
    Route::prefix('owners/{owner_id}')->group(function () {
        Route::get('/units', [UnitController::class, 'index']);
        Route::post('/units', [UnitController::class, 'store']);
        Route::get('/requests', [CleaningRequestController::class, 'ownerRequests']);
        Route::post('/requests', [CleaningRequestController::class, 'store']);
        Route::get('/totals', [ReportController::class, 'ownerTotals']);
    });

    // Unit Routes
    Route::prefix('units/{unit_id}')->group(function () {
        Route::put('/', [UnitController::class, 'update']);
        Route::delete('/', [UnitController::class, 'destroy']);
    });

    // Cleaning Request Routes
    Route::prefix('requests')->group(function () {
        Route::get('/open', [CleaningRequestController::class, 'open']);
        Route::post('/{request_id}/accept', [CleaningRequestController::class, 'accept']);
        Route::post('/{request_id}/decline', [CleaningRequestController::class, 'decline']);
        Route::post('/{request_id}/complete', [CleaningRequestController::class, 'complete']);
        Route::post('/{request_id}/verify', [CleaningRequestController::class, 'verify']);
        Route::get('/{request_id}', [CleaningRequestController::class, 'show']);
    });

    // Cleaner Routes
    Route::prefix('cleaners/{cleaner_id}')->group(function () {
        Route::get('/totals', [ReportController::class, 'cleanerTotals']);
    });

    // Messaging Routes
    Route::prefix('threads')->group(function () {
        Route::post('/', [MessageController::class, 'createThread']);
        Route::get('/{thread_id}/messages', [MessageController::class, 'getMessages']);
        Route::post('/{thread_id}/messages', [MessageController::class, 'sendMessage']);
    });

    // Subscription Routes
    Route::get('/plans', [SubscriptionController::class, 'index']);
    Route::post('/users/{user_id}/subscribe', [SubscriptionController::class, 'subscribe']);
});
