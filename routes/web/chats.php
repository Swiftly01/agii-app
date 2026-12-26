<?php

use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

// Internal chat for admins, marketers and staff
Route::middleware('auth')
    ->prefix('chat')
    ->name('chat.')
    ->controller(ChatController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/start/{user}', 'startConversation')->name('start');
        Route::post('/group/create', 'createGroup')->name('group.create');
        Route::delete('/message/{message}', 'deleteMessage')->name('message.delete');
        Route::get('/{conversation}', 'conversation')->whereNumber('conversation')->name('conversation');
        Route::post('/{conversation}/message', 'sendMessage')->whereNumber('conversation')->name('message.send');
        Route::get('/{conversation}/new-messages', 'newMessages')->whereNumber('conversation')->name('messages.new');
    });
