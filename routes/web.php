<?php

use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Support\Facades\Route;

Route::get('/tiny', function () {

    \Illuminate\Support\Facades\Cache::delete('current_user');
//    current_user();

    /*foreach (routes() as $menuTitle => $subMenus) {
        if (isset($subMenus[0]['module'])) {
            if (
                has_access($subMenus[0]['module'] . '_*', $subMenus[0]['module']) and
                !is_null(modules($subMenus[0]['module'])) and
                modules($subMenus[0]['module'])->is_active
            ) {
                foreach ($subMenus as $menu) {
                    if (!isset($menu['url'])) {
                        continue;
                    }

                    if (isset($menu['sub_module'])) {
                        if (!modules($menu['sub_module'])->is_active) {
                            continue;
                        }
                    }

                    if (isset($menu['min_access'])) {
                        if (!has_min_access($menu['min_access'], $menu['sub_module'] ?? $subMenus[0]['module'])) {
                            continue;
                        }
                    }
                }
            }
        }
    }*/

});

Route::view('uikit', 'app.default.uikit');

Route::post('uikit-response', function () {
    return JsonResponse::success('', ['html' => view('app.default.uikit-response')->render()]);
})->name('uikit.response');
