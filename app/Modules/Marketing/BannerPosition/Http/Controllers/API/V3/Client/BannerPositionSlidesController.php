<?php

namespace App\Modules\Marketing\BannerPosition\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Modules\Marketing\BannerPosition\Criterias\CurrentlyDisplayableBannerCriteria;
use App\Modules\Marketing\BannerPosition\Repositories\BannerPositionSlidesRepository;
use App\Modules\Marketing\BannerPosition\Http\Transformers\V3\Client\BannerPositionSlidesTransformer;
use App\Modules\Marketing\BannerPosition\Http\Requests\V3\Client\BannerPositionSlidesStoreRequest;
use App\Modules\Marketing\BannerPosition\Http\Requests\V3\Client\BannerPositionSlidesUpdateRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Prettus\Repository\Exceptions\RepositoryException;

class BannerPositionSlidesController extends BaseClientAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(BannerPositionSlidesRepository::class), resolve(BannerPositionSlidesTransformer::class));
    }

    /**
     * @throws RepositoryException
     */
    public function index(Request $request): JsonResponse
    {
        $this->repository
            ->pushCriteria(
                criteria: resolve(CurrentlyDisplayableBannerCriteria::class)
            );

        if (!$request->has('orderBy')) {
            $this->repository->orderBy(column: 'sort_order');
            info('executed');
        }

        return parent::index($request);
    }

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

    public function store(BannerPositionSlidesStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create($request->validated());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $id, BannerPositionSlidesUpdateRequest $request): JsonResponse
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
