<?php

use App\Http\Controllers\ChatGroupController;
use App\Http\Controllers\ChatGroupCreateController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware('auth')->group(function () {
    Route::resource('/chat-groups', ChatGroupController::class);
    Route::resource('/chat-group-create', ChatGroupCreateController::class);;
    Route::post('/chat-group-create', action:[ChatGroupCreateController::class, 'createChatGroup'])->name('chat-group.create');
});



require __DIR__.'/auth.php';
