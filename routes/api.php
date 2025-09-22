<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OpportunityController;
use App\Http\Controllers\DecisionMakerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ActivityReportController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

// Authentication Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes (need token)
Route::middleware('auth:sanctum')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Everyone authenticated can view
    Route::get('users', [UserController::class, 'index']);

    // Only admin can create/update/delete
    Route::post('users', [UserController::class, 'store'])->middleware('role:admin');
    Route::put('users/{user}', [UserController::class, 'update'])->middleware('role:admin');
    Route::patch('users/{user}', [UserController::class, 'update'])->middleware('role:admin');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->middleware('role:admin');

    // Customers
    Route::apiResource('customers', CustomerController::class);

    // Opportunities
    Route::apiResource('opportunities', OpportunityController::class);

    // Nested Resources
    Route::get('opportunities/{opportunity}/decision-makers', [DecisionMakerController::class, 'index']);
    Route::post('opportunities/{opportunity}/decision-makers', [DecisionMakerController::class, 'store']);

    Route::get('opportunities/{opportunity}/products', [ProductController::class, 'index']);
    Route::post('opportunities/{opportunity}/products', [ProductController::class, 'store']);

    Route::get('opportunities/{opportunity}/activities', [ActivityReportController::class, 'index']);
    Route::post('opportunities/{opportunity}/activities', [ActivityReportController::class, 'store']);

    Route::get('opportunities/{opportunity}/tasks', [TaskController::class, 'index']);
    Route::post('opportunities/{opportunity}/tasks', [TaskController::class, 'store']);
});