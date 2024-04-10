<?php

namespace App\Modules\LMS\QC\Http\Controllers\API\V3\Client;

use App\Core\User\Facades\UserService;
use App\Http\Controllers\BaseClientAPIController;
use App\Modules\LMS\QC\Enums\ReviewType;
use App\Modules\LMS\QC\Repositories\ReviewRepository;
use App\Modules\LMS\QC\Http\Transformers\V3\Client\ReviewTransformer;
use App\Modules\LMS\QC\Http\Requests\V3\Client\ReviewStoreRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends BaseClientAPIController
{
    public function __construct(ReviewRepository $repository, ReviewTransformer $transformer)
    {
        parent::__construct($repository, $transformer);
    }

    public function index(Request $request): JsonResponse
    {
        if ($request->filled('product_id')) {
            $this->repository->whereHas('entity', fn ($query) => $query->where('product_id', $request->product_id));
        }

        $this->repository->where('status' , true);

        return parent::index($request);
    }

    public function store(ReviewStoreRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = UserService::userId();
        $data['type'] = ReviewType::ItemReview;

        $model = $this->repository->create($data + ['status' => true]);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }
}
