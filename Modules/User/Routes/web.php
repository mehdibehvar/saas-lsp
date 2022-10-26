<?php

use Illuminate\Support\Facades\Route;
use Modules\User\Http\Controllers\Web\UserRequestsController;
use Modules\User\Http\Controllers\Web\UsersController;

Route::get('user/user', function (){
    dd('Amir Salehi');
});
Route::get('app/users',[UsersController::class,'list']);
//Route::get('cart/login', [LoginController::class, 'showForm'])->addMiddleware(new Guest());
Route::get('app/requests', [UserRequestsController::class, 'list']);
Route::post('app/request/add-and-verify', [UserRequestsController::class, 'addAndVerify']);
Route::post('app/create-new-user',[UsersController::class,'createNewUser']);
Route::get('mobile-fixer', [UsersController::class, 'fixMobile']);
