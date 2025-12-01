<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/auth', 'layout.auth')->name('auth');;

Route::view('/registration', 'layout.registration')->name('registration');

Route::view('/main', 'layout.main')->name('main');

Route::view('/personal-account', 'layout.personal-account')->name('personal-account');
