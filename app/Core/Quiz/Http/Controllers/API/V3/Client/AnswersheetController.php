<?php

namespace App\Core\Quiz\Http\Controllers\API\V3\Client;

use App\Core\Quiz\Services\AnswersheetService;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\BaseClientAPIController;
use App\Core\Quiz\Repositories\AnswersheetRepository;
use App\Core\Quiz\Http\Transformers\V3\Client\AnswersheetTransformer;
use App\Core\Quiz\Http\Requests\V3\Client\AnswersheetStoreRequest;
use Illuminate\Http\JsonResponse;

class AnswersheetController extends BaseClientAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(AnswersheetRepository::class), resolve(AnswersheetTransformer::class));
    }

    public function store(AnswersheetStoreRequest $request): JsonResponse
    {
        $model = resolve(AnswersheetService::class)->updateOrCreate(UserService::user(), $request->quiz_id, now());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }
}
