<?php

use App\Core\General\Enums\EntityType;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

Route::post('app/general/fetchEntities', function (Request $request) {
    $type = EntityType::find($request->get('entity_type'));
    if (! $type) {
        return JsonResponse::json('', Response::HTTP_OK, ['html' => '']);
    }

    return JsonResponse::json('', Response::HTTP_OK, [
        'html' => WebResponse::viewRender(
            'AppComponent::dynamic-inputs',
            ['inputs' => $type->getInputs($request->get('name'))]
        ),
    ]);
})->name('general.fetchEntities');
