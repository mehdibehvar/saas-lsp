<?php

namespace App\Modules\Gamification\Gift\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Modules\Gamification\Gift\Repositories\GiftUnlockConditionRepository;
use App\Modules\Gamification\Gift\Http\Transformers\V3\Client\GiftUnlockConditionTransformer;
use App\Modules\Gamification\Gift\Http\Requests\V3\Client\GiftUnlockConditionStoreRequest;
use App\Modules\Gamification\Gift\Http\Requests\V3\Client\GiftUnlockConditionUpdateRequest;

class GiftUnlockConditionController extends BaseClientAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(GiftUnlockConditionRepository::class), resolve(GiftUnlockConditionTransformer::class));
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

    /* // in base controller we have store method
       // If you want to overwrite store method un-comment it:
    public function store(FormRequest $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::store(resolve(GiftUnlockConditionStoreRequest::class));
    }
    */

    /* // in base controller we have update method
       // If you want to overwrite update method un-comment it:
    public function update(int $id, FormRequest $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::update($id, resolve(GiftUnlockConditionUpdateRequest::class));
    }
    */

    /* // in base controller we have delete method
       // If you want to overwrite delete method un-comment it:
    public function delete(int $id): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::delete($id);
    }
    */

    /* // in base controller we have signal method
       // If you want to overwrite signal method un-comment it:
    public function signal(int $id, string $type): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::signal($id, $type);
    }
    */
}
