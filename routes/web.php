<?php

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
