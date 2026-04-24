<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\SkillController;
use App\Http\Controllers\API\SesiBarterController;
use App\Http\Controllers\API\ChatController;
use App\Http\Controllers\API\RatingController;
use App\Http\Controllers\API\AuthController;

Route::apiResource('skills', SkillController::class);

// auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// logout pakai middleware
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

Route::post('/barter', [SesiBarterController::class, 'store']);
Route::put('/barter/{id}/approve', [SesiBarterController::class, 'approve']);
Route::put('/barter/{id}/schedule', [SesiBarterController::class, 'schedule']);
Route::put('/barter/{id}/finish', [SesiBarterController::class, 'finish']);

Route::post('/chat', [ChatController::class, 'store']);
Route::get('/chat/{sesi_id}', [ChatController::class, 'getBySesi']);

Route::post('/rating', [RatingController::class, 'store']);
Route::get('/rating', [RatingController::class, 'index']);
