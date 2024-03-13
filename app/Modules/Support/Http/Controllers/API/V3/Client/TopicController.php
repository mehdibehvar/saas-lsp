<?php

namespace App\Modules\Support\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Modules\Support\Repositories\TopicRepository;
use App\Modules\Support\Http\Transformers\V3\Client\TopicTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TopicController extends BaseClientAPIController
{
    public function __construct(TopicRepository $repository,TopicTransformer $transformer)
    {
        parent::__construct($repository, $transformer);
    }

    public function index(Request $request): JsonResponse
    {
        if ($request->filled('product_id')) {
            $this->repository->whereHas('entity', fn ($query) => $query->where('product_id', $request->product_id));
        }

        return parent::index($request);
    }
}
