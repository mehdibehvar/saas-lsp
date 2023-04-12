<?php

use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Support\Facades\Route;

Route::get('/tiny', function () {

    foreach (routes() as $menuTitle => $subMenus) {

        dd($subMenus[0]['module']);
        foreach ($subMenus as $menu) {
            dd(modules($menu['module'])->is_active);
        }
    }
    dd('amir');
});

Route::view('uikit', 'app.default.uikit');

Route::post('uikit-response', function () {
    return JsonResponse::success('', ['html' => view('app.default.uikit-response')->render()]);
})->name('uikit.response');
