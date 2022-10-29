<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::prefix('cms')->group(function () {
    Route::get('/', 'CMSController@index');
    Route::get('create-term', function () {
        dd(config('cms.name_fa'));
        $count = request()->input('count') ?? 1;
        $result = \Modules\CMS\Entities\Term::factory()->count($count)->create();
        dump($result);
    });
});
