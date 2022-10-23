<?php

use Illuminate\Support\Facades\Route;

Route::get('/tiny', function () {
    dd('Hello');
    return view('welcome');
});
