<?php

namespace App\Modules\Messenger\Report\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Modules\Messenger\Report\Repositories\ReportRepository;
use App\Modules\Messenger\Report\Http\Transformers\V3\Client\ReportTransformer;
use App\Modules\Messenger\Report\Http\Requests\V3\Client\ReportStoreRequest;
use App\Modules\Messenger\Report\Http\Requests\V3\Client\ReportUpdateRequest;

class ReportController extends BaseClientAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(ReportRepository::class), resolve(ReportTransformer::class));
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
       // $response = parent::store(resolve(ReportStoreRequest::class));
    }
    */

    /* // in base controller we have update method
       // If you want to overwrite update method un-comment it:
    public function update(int $id, FormRequest $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::update($id, resolve(ReportUpdateRequest::class));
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
