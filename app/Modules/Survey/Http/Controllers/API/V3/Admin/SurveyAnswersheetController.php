<?php

namespace App\Modules\Survey\Http\Controllers\API\V3\Admin;

use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\Survey\Repositories\SurveyAnswersheetRepository;
use App\Modules\Survey\Http\Transformers\V3\Admin\SurveyAnswersheetTransformer;
use App\Modules\Survey\Http\Requests\V3\Admin\SurveyAnswersheetStoreRequest;
use App\Modules\Survey\Http\Requests\V3\Admin\SurveyAnswersheetUpdateRequest;
use Illuminate\Http\JsonResponse;

class SurveyAnswersheetController extends BaseAdminAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(SurveyAnswersheetRepository::class), resolve(SurveyAnswersheetTransformer::class));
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

    public function store(SurveyAnswersheetStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create($request->validated());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $id, SurveyAnswersheetUpdateRequest $request): JsonResponse
    {
        $model = $this->repository->update($request->validated(), $id);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function delete(int $id): JsonResponse
    {
        $this->repository->delete($id);

        return $this->response->success();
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
