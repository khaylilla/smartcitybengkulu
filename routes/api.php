<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\ChatbotKnowledgeController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ChatApiController;
use App\Http\Controllers\ChatbotStatisticsController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::post('/chatbot/query', [ChatbotController::class, 'query']);

// Chatbot statistics for admin dashboard
Route::get('/chatbot-statistics', [ChatbotStatisticsController::class, 'index']);

// Simple chat log endpoints for testing (DB::table based)
Route::post('/chat/send', [ChatApiController::class, 'sendMessage']);
Route::get('/chat-logs', [ChatApiController::class, 'index']);

// Chatbot Knowledge CRUD (digunakan oleh Admin Manajemen Chatbot)
Route::get('/chatbot-knowledge', [ChatbotKnowledgeController::class, 'index']);
Route::post('/chatbot-knowledge', [ChatbotKnowledgeController::class, 'store']);
Route::put('/chatbot-knowledge/{id}', [ChatbotKnowledgeController::class, 'update']);
Route::delete('/chatbot-knowledge/{id}', [ChatbotKnowledgeController::class, 'destroy']);

use App\Http\Controllers\Api\UserActivityController;

Route::get('/user-activity', [UserActivityController::class, 'index']);
Route::post('/user-activity', [UserActivityController::class, 'store']);
