<?php

namespace App\Modules\LMS\Product\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Modules\LMS\Product\Repositories\ProductRepository;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductTransformer;
use App\Modules\LMS\Product\Http\Requests\V3\Client\ProductStoreRequest;
use App\Modules\LMS\Product\Http\Requests\V3\Client\ProductUpdateRequest;

class ProductController extends BaseClientAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(ProductRepository::class), resolve(ProductTransformer::class));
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
       // $response = parent::store(resolve(ProductStoreRequest::class));
    }
    */

    /* // in base controller we have update method
       // If you want to overwrite update method un-comment it:
    public function update(int $id, FormRequest $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::update($id, resolve(ProductUpdateRequest::class));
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
