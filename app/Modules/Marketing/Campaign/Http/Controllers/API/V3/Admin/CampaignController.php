<?php

namespace App\Modules\Marketing\Campaign\Http\Controllers\API\V3\Admin;

use App\Core\ShortLink\Http\Transformers\V3\Admin\ShortLinkTransformer;
use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\Marketing\Campaign\Repositories\CampaignRepository;
use App\Modules\Marketing\Campaign\Http\Transformers\V3\Admin\CampaignTransformer;
use App\Modules\Marketing\Campaign\Http\Requests\V3\Admin\CampaignStoreRequest;
use App\Modules\Marketing\Campaign\Http\Requests\V3\Admin\CampaignUpdateRequest;
use Illuminate\Http\JsonResponse;

class CampaignController extends BaseAdminAPIController
{
    public function __construct(
        protected readonly ShortLinkTransformer $shortLinkTransformer
    )
    {
        parent::__construct(
            resolve(CampaignRepository::class),
            resolve(CampaignTransformer::class)
        );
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

    public function store(CampaignStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create($request->validated());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $id, CampaignUpdateRequest $request): JsonResponse
    {
        $model = $this->repository->update($request->validated(), $id);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function delete(int $id): JsonResponse
    {
        $this->repository->delete($id);

        return $this->response->success();
    }

    public function shortLinks(int $campaignId): JsonResponse
    {
        $test = 0/0;
        $shortLinks = $this->repository->getShortLinks($campaignId);

        return $this->response->success($this->shortLinkTransformer->transformMany($shortLinks)->toArray());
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
