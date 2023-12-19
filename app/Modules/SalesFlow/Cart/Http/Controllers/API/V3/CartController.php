<?php

namespace App\Modules\SalesFlow\Cart\Http\Controllers\API\V3;

use App\Http\Controllers\APIBaseController;
use App\Modules\SalesFlow\Cart\Http\Repositories\CartRepository;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\CartTransformer;
use App\Modules\SalesFlow\Cart\Http\Requests\V3\CartStoreRequest;
use App\Modules\SalesFlow\Cart\Http\Requests\V3\CartUpdateRequest;

class CartController extends APIBaseController
{
    public function __construct()
    {
        parent::__construct(resolve(CartRepository::class), resolve(CartTransformer::class));
    }

    /** in base controller we have index method
     *   If want owerwrite index method un-comment it:
     * public function index(Request $request): JsonResponse
     * {
     *    // You can get response and work on it by un-comment:
     *    // $response = parent::index($request);
     * }
     **********************************************************/

    /** in base controller we have keyValList method
     *   If want owerwrite keyValList method un-comment it:
     * public function keyValList(string $field, Request $request): JsonResponse
     * {
     *    // You can get response and work on it by un-comment:
     *    // $response = parent::keyValList($field, $request);
     * }
     **********************************************************/

    /** in base controller we have show method
     *   If want owerwrite show method un-comment it:
     * public function show(int $id, Request $request): JsonResponse
     * {
     *    // You can get response and work on it by un-comment:
     *    // $response = parent::show($id, $request);
     * }
     **********************************************************/

    /** in base controller we have store method
     *   If want owerwrite store method un-comment it:
     * public function store(CartStoreRequest $request): JsonResponse
     * {
     *    // You can get response and work on it by un-comment:
     *    // $response = parent::store($request);
     * }
     **********************************************************/

    /** in base controller we have update method
     *   If want owerwrite update method un-comment it:
     * public function update(int $id, CartUpdateRequest $request): JsonResponse
     * {
     *    // You can get response and work on it by un-comment:
     *    // $response = parent::update($id, $request);
     * }
     **********************************************************/

    /** in base controller we have delete method
     *   If want owerwrite delete method un-comment it:
     * public function delete(int $id): JsonResponse
     * {
     *    // You can get response and work on it by un-comment:
     *    // $response = parent::delete($id);
     * }
     **********************************************************/

    /** in base controller we have signal method
     *   If want owerwrite signal method un-comment it:
     * public function signal(int $id, string $type): JsonResponse
     * {
     *    // You can get response and work on it by un-comment:
     *    // $response = parent::signal($id, $type);
     * }
     **********************************************************/
}
