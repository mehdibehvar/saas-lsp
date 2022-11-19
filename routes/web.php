<?php

use Illuminate\Support\Facades\Route;

Route::get('/tiny', function () {
    dd(\Modules\User\Entities\User::query());
    return view('welcome');
});
