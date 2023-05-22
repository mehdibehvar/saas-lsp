<?php

use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('tiny', function (){
    dd(
        DB::connection('7learn')
            ->table('products')
            ->first()
    );
});

Route::view('uikit', 'uikit');

Route::post('uikit-response', function () {
    return JsonResponse::success('', ['html' => view('uikit-response')->render()]);
})->name('uikit.response');

Route::get('home', function () {
    return view('home');
})->name('landing.home');

