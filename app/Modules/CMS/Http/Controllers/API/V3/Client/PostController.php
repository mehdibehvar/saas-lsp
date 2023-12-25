<?php

namespace App\Modules\CMS\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Http\Requests\BaseSignalRequest;
use App\Modules\CMS\Repositories\PostRepository;
use App\Modules\CMS\Http\Transformers\V3\Client\PostTransformer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;

class PostController extends BaseClientAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(PostRepository::class), resolve(PostTransformer::class));
    }

    public function signal(int|Model $model, BaseSignalRequest $request): JsonResponse
    {
        $model = $this->repository->find($model);

        $model->signal(str($request->get('type'))->plural()->value(), $request->get('value', 1))->save();

        return parent::signal($model, $request);
    }
}
