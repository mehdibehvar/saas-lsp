<?php

namespace App\Core\Brand\Http\Controllers\API\V3\Client;

use App\Core\Brand\Enums\ContactInfoType;
use App\Http\Controllers\BaseClientAPIController;
use App\Core\Brand\Repositories\BrandContactInfoRepository;
use App\Core\Brand\Http\Transformers\V3\Client\BrandContactInfoTransformer;
use App\Core\Brand\Http\Requests\V3\Client\BrandContactInfoStoreRequest;
use App\Core\Brand\Http\Requests\V3\Client\BrandContactInfoUpdateRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BrandContactInfoController extends BaseClientAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(BrandContactInfoRepository::class), resolve(BrandContactInfoTransformer::class));
    }

    /* // in base controller we have index method
       // If you want to overwrite index method un-comment it:
    public function index(Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::index($request);
    }
    */

    /* // in base controller we have keyValList method
       // If you want to overwrite keyValList method un-comment it:
    public function keyValList(string $field, Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::keyValList($field, $request);
    }
    */

    /* // in base controller we have show method
       // If you want to overwrite show method un-comment it:
    public function show(int $id, Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::show($id, $request);
    }
    */

    public function store(BrandContactInfoStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create($request->validated());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $contactInfoId, BrandContactInfoUpdateRequest $request): JsonResponse
    {
        $model = $this->repository->update($request->validated(), $contactInfoId);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function delete(int $contactInfoId): JsonResponse
    {
        $this->repository->delete($contactInfoId);

        return $this->response->success();
    }

    public function types(Request $request)
    {
        return $this->response->success(ContactInfoType::casesWithName());
    }

    /* // in base controller we have signal method
       // If you want to overwrite signal method un-comment it:
    public function signal(int $id, string $type): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::signal($id, $type);
    }
    */
}
