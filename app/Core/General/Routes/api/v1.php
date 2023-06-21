<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('storage-jwt-token', function (Request $request) {
    return \App\Core\General\Services\ResponseFactory\JsonResponse::success('', [
        'jwt-token' => generateStorageJWTToken($request->user()->id),
    ]);
})->middleware('auth:sanctum');
