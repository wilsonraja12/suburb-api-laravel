<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\ReactController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'registerUser']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    Route::post('/add-feed', [FeedController::class, 'store']);

    Route::post('/feed/{id}/add-like', [ReactController::class, 'store']);

    Route::post('/feed/{id}/add-comment', [CommentController::class, 'store']);

    Route::post('/add-ticket', [CommentController::class, 'store']);
});