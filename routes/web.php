<?php

use Illuminate\Support\Facades\Route;

Route::get('/tiny', function () {
    dd(\App\Core\User\Facades\UserService::user());
});

Route::view('uikit', 'app.default.uikit');
