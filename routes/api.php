<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PointageController;
use App\Http\Controllers\Api\SiteController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\EntrepriseController;

// Public routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Pointage routes
    Route::prefix('pointages')->group(function () {
        Route::post('/', [PointageController::class, 'store']);
        Route::get('/', [PointageController::class, 'index']);
        Route::get('/today', [PointageController::class, 'today']);
    });

    // Site routes
    Route::prefix('sites')->group(function () {
        Route::get('/', [SiteController::class, 'index']);
        Route::get('/{id}', [SiteController::class, 'show']);
        Route::post('/', [SiteController::class, 'store']);
        Route::put('/{id}', [SiteController::class, 'update']);
        Route::delete('/{id}', [SiteController::class, 'destroy']);
    });

    // Entreprise routes
    Route::prefix('entreprise')->group(function () {
        Route::get('/', [EntrepriseController::class, 'show']);
        Route::put('/', [EntrepriseController::class, 'update']);
        Route::get('/employees', [EntrepriseController::class, 'employees']);
        Route::post('/employees', [EntrepriseController::class, 'addEmployee']);
        Route::put('/employees/{id}', [EntrepriseController::class, 'updateEmployee']);
        Route::delete('/employees/{id}', [EntrepriseController::class, 'deleteEmployee']);
    });

    // Dashboard routes (admin/manager only)
    Route::prefix('dashboard')->group(function () {
        Route::get('/', [DashboardController::class, 'index']);
        Route::get('/daily-report', [DashboardController::class, 'dailyReport']);
    });
});

