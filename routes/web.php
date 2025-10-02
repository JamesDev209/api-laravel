<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('none');
});

Route::get('/users', function () {
    return view('users');
});