<?php

use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('tiny', function (){
    foreach(routes() as $menuTitle => $subMenus)
    {
        foreach($subMenus as $menu)
        {
            dd($subMenus);
        }
    }
});

Route::view('uikit', 'uikit');

Route::post('uikit-response', function () {
    return JsonResponse::success('', ['html' => view('uikit-response')->render()]);
})->name('uikit.response');

Route::get('home', function () {
    return view('home');
})->name('landing.home');

Route::get('platform/icon/list', function () {
    return view('modules.core.platform.icon.list');
})->name('platform.icon.list');

Route::get('hlms/course/screenb', function () {
    return view('modules.hlms.course.screenb');
})->name('hlms.course.screenb');
