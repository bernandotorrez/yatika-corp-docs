<?php

use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\DocumentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| These routes are loaded by the application and assigned the "api"
| middleware group with a "/api" URL prefix.
|
*/

Route::middleware(['auth'])->group(function () {
    // Document processing retry
    Route::post('/documents/{id}/retry-processing', [DocumentController::class, 'retryProcessing'])
        ->name('api.documents.retry-processing');

    // Chatbot routes
    Route::post('/chat', [ChatbotController::class, 'sendMessage'])
        ->name('api.chat.send');
    Route::get('/chat/history/{sessionId}', [ChatbotController::class, 'history'])
        ->name('api.chat.history');
});
