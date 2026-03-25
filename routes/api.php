<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\VoiceController;
use Illuminate\Support\Facades\Route;

Route::prefix('chat')->group(function () {

    Route::post('/send', [ChatController::class, 'send']);
    Route::get('/history/{conversationId}', [ChatController::class, 'history']);
    Route::get('/list', [ChatController::class, 'list']);
    Route::delete('/clear/{conversationId}', [ChatController::class, 'clear']);

});
Route::post('/text-to-speech', [VoiceController::class, 'textToSpeech']);
