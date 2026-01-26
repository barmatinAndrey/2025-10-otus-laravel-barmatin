<?php

use App\Controllers\ChatGroupController;
use App\Models\ChatGroup;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/chat-groups', function () {
    $chatGroups = ChatGroup::all();
    dump($chatGroups);
    return '';
});

Route::resource('/chat-groups', ChatGroupController::class);

Route::post('/chat-group', action:[ChatGroupController::class, 'createChatGroup'])->name('chat-group.create');
