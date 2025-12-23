<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\ReactController;
use App\Http\Controllers\TicketController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'registerUser']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    Route::post('/add-feed', [FeedController::class, 'store']);
    Route::get('/feeds', [FeedController::class, 'index']);
    Route::get('/feed/{code}', [FeedController::class, 'detail']);

    Route::post('/feed/{id}/add-like', [ReactController::class, 'store']);
    Route::get('/feed/{id}/likes', [ReactController::class, 'index']);
    Route::post('/feed/{id}/delete-like', [ReactController::class, 'destroy']);

    Route::post('/feed/{id}/add-comment', [CommentController::class, 'store']);
    Route::get('/feed/{feedId}/comments/count', [CommentController::class, 'countComments']);
    Route::get('/feed/{id}/comment', [CommentController::class, 'index']);

    Route::post('/feed/{id}/add-ticket', [TicketController::class, 'store']);
    Route::get('/tickets', [TicketController::class, 'index']);
    Route::get('/ticket/{code}', [TicketController::class, 'show']);
    Route::post('/ticket-reply/{code}', [TicketController::class, 'storeReply']);

    Route::post('/review-feed/{code}', [FeedController::class, 'review']);
    Route::post('/review-comment/{id}', [CommentController::class, 'review']);
});