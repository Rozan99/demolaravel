<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\VehicleController;
use App\Http\Controllers\Api\TripController;
use App\Http\Controllers\API\MaintenanceController;

Route::prefix('auth')->group(function () {
    Route::post('signup', [AuthController::class, 'signup']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
});

Route::prefix('vehicle')->group(function () {
    Route::get('/', [VehicleController::class, 'index']);          
    Route::get('{number_plate}', [VehicleController::class, 'show']);   
     Route::get('search/status', [VehicleController::class, 'searchByStatus']);     

    // Admin-only
     Route::middleware(['auth:sanctum', 'admin'])->group(function () {
        Route::post('/', [VehicleController::class, 'store']);
        Route::put('{number_plate}', [VehicleController::class, 'update']);
        Route::delete('{number_plate}', [VehicleController::class, 'destroy']);
});
});

Route::prefix('trip')->group(function () {
    Route::get('/', [TripController::class, 'index']);            
    Route::get('{trip_id}', [TripController::class, 'show']);          

    // Admin-only
    Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::post('/', [TripController::class, 'store'])->middleware(['auth:sanctum', 'admin']);
    Route::put('{trip_id}', [TripController::class, 'update'])->middleware(['auth:sanctum', 'admin']);
    Route::delete('{trip_id}', [TripController::class, 'destroy'])->middleware(['auth:sanctum', 'admin']);
});
});

// For maintenance
Route::prefix('maintenance')->group(function () {
    // All authenticated users can view maintenance records
    Route::middleware(['auth:sanctum'])->group(function () {
        Route::get('/', [MaintenanceController::class, 'index']);
    });

    // Admin-only actions
    Route::middleware(['auth:sanctum', 'admin'])->group(function () {
        Route::post('/', [MaintenanceController::class, 'store']);
        Route::put('{id}', [MaintenanceController::class, 'update']);
        Route::delete('{id}', [MaintenanceController::class, 'destroy']);
    });
});

//test
Route::get('/test', function () {
    return response()->json(['message' => 'CORS working successfully!']);
});
