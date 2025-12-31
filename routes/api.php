<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CorporationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ReactController;
use App\Http\Controllers\TicketController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'registerUser']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/dashboard/statistics', [DashboardController::class, 'getStatistics']);
    Route::get('/dashboard/institutionStatistics', [DashboardController::class, 'getInstitutionStatistics']);

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/latest-user', [AuthController::class, 'getLatestUser']);
    
    Route::post('/add-feed', [FeedController::class, 'store']);
    Route::get('/feeds', [FeedController::class, 'index']);
    Route::get('/bit-feeds', [FeedController::class, 'indexBit']);
    Route::get('/get-feed-user', [FeedController::class, 'getFeedUser']);
    Route::get('/feed/{code}', [FeedController::class, 'detail']);
    Route::post('/edit-feed/{code}', [FeedController::class, 'update']);
    Route::post('/delete-feed/{code}', [FeedController::class, 'detail']);

    Route::post('/feed/{id}/toggle-like', [ReactController::class, 'toggleLike']);
    Route::get('/feed/{id}/like-status', [ReactController::class, 'getByUser']);
    Route::get('/feed/{id}/likes/count', [ReactController::class, 'index']);

    Route::post('/feed/{id}/add-comment', [CommentController::class, 'store']);
    Route::get('/feed/{feedId}/comments/count', [CommentController::class, 'countComments']);
    Route::get('/feed/{id}/comment', [CommentController::class, 'index']);
    Route::get('/comment/{id}', [CommentController::class, 'detail']);
    
    // ADMIN GETS ALL
    Route::get('/get-all-comments', [CommentController::class, 'comments']);
    Route::get('/get-all-feeds', [FeedController::class, 'feeds']);
    Route::get('/get-institution-feeds', [FeedController::class, 'feedsInstitution']);
    
    // EDIT STATUS FEED
    Route::post('approve-feed/{code}', [FeedController::class, 'approveFeed']);
    Route::post('reject-feed/{code}', [FeedController::class, 'rejectFeed']);

    // EDIT STATUS COMMENT
    Route::post('approve-comment/{id}', [CommentController::class, 'approveComment']);
    Route::post('reject-comment/{id}', [CommentController::class, 'rejectComment']);

    Route::post('/add-ticket', [TicketController::class, 'store']);
    Route::get('/tickets', [TicketController::class, 'index']);
    Route::get('/instutionDepartmentTickets', [TicketController::class, 'indexDepartment']);
    Route::get('/ticket/{code}', [TicketController::class, 'show']);
    Route::post('/ticket-reply/{code}', [TicketController::class, 'storeReply']);
    Route::get('/debug', [TicketController::class, 'authorize']);

    Route::post('/review-feed/{code}', [FeedController::class, 'review']);
    Route::post('/review-comment/{id}', [CommentController::class, 'review']);

    // SUPER ADMIN ONLY
    Route::post('/register-admin', [AuthController::class, 'registerAdmin']);

    // INSTITUTION
    Route::get('/get-institutions', [InstitutionController::class, 'index']);
    Route::get('/detail-institution/{code}', [InstitutionController::class, 'detail']);
    Route::post('/add-institution', [InstitutionController::class, 'add']);
    Route::post('/update-institution/{code}', [InstitutionController::class, 'update']);
    Route::post('/delete-institution/{code}', [InstitutionController::class, 'delete']);

    // DEPARTMENT
    Route::get('/get-departments', [DepartmentController::class, 'index']);
    Route::get('/detail-department/{id}', [DepartmentController::class, 'detail']);
    Route::post('/add-department', [DepartmentController::class, 'add']);
    Route::post('/update-department/{id}', [DepartmentController::class, 'update']);
    Route::post('/delete-department/{id}', [DepartmentController::class, 'delete']);

    // POSITION
    Route::get('/get-positions', [PositionController::class, 'index']);
    Route::get('/detail-position/{id}', [PositionController::class, 'detail']);
    Route::post('/add-position', [PositionController::class, 'add']);
    Route::post('/update-position/{id}', [PositionController::class, 'update']);
    Route::post('/delete-position/{id}', [PositionController::class, 'delete']);

});