<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/test-route', function () {
    return Str::slug("Sudam Shrestha");
    return view('welcome');
});
