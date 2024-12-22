<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\SalesFlow\Receivable\Http\Controllers\API\V3\Admin;

use App\Criteria\RequestCriteria;
use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\SalesFlow\Cart\Enums\CartType;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Admin\CartTransformer;
use App\Modules\SalesFlow\Cart\Repositories\CartRepository;
use App\Modules\SalesFlow\Receivable\Exceptions\ProformaException;
use App\Modules\SalesFlow\Receivable\Http\Requests\V3\Admin\SuggestedItemsRequest;
use App\Modules\SalesFlow\Receivable\Http\Requests\V3\Admin\CartStoreRequest;
use App\Modules\SalesFlow\Receivable\Services\CartService;
use App\Modules\SalesFlow\Receivable\Services\Proforma\SuggestedItems;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CartController extends BaseAdminAPIController
{
    public function __construct(
        private readonly CartRepository $cartRepository,
        private readonly CartTransformer $cartTransformer
    ) {
        parent::__construct($this->cartRepository, $this->cartTransformer);
    }

    public function index(Request $request): JsonResponse
    {
        $this->repository->pushCriteria(new RequestCriteria($this->transformer, $request));

        $collection = $this->repository->paginate($request->get('per_page'));

        $all = $this->repository->newQuery()
            ->whereIn('type', [CartType::PROFORMA, CartType::INVOICE])
            ->count();
        $today = $this->repository->newQuery()
            ->whereIn('type', [CartType::PROFORMA, CartType::INVOICE])
            ->whereHas('payments', function ($query) {
                $query->where('due_date', '<', now()->endOfDay());
            })
            ->count();
        $behind = $this->repository->newQuery()
            ->whereIn('type', [CartType::PROFORMA, CartType::INVOICE])
            ->whereHas('payments', function ($query) {
                $query->where('due_date', '<', now()->startOfDay());
            })
            ->count();
        $new = $this->repository->newQuery()
            ->whereIn('type', [CartType::PROFORMA, CartType::INVOICE])
            ->where('created_at', '>', now()->subDay())
            ->count();

        return $this->response
            ->pushExtraData(compact('all', 'today', 'behind', 'new'))
            ->success($this->transformer->transformMany($collection)->toArray());
    }

    public function suggestedItems(
        SuggestedItemsRequest $request,
        SuggestedItems $suggestedItems
    ): JsonResponse {
        $response = $suggestedItems->prepareData(
            $request->route('mobile')
        );

        return $this->response->success(
            $response->toArray()
        );
    }

    public function store(CartStoreRequest $request): JsonResponse {
        $creator = Auth::user();
        DB::beginTransaction();
        try {
            $cartService = CartService::strategy(CartType::tryFrom($request->type));

            $mapper = CartService::mapper(CartType::tryFrom($request->type));

            $cart = $cartService->execute($mapper::requestMap($request, $creator));

            DB::commit();
        } catch (ProformaException $exception) {
            DB::rollBack();

            return $this->response->failed($exception->getMessage());
        } catch (\Throwable $exception) {
            DB::rollBack();
            Log::error($exception->getMessage(), compact('exception'));

            return $this->response->failed('اطلاعات پیش فاکتور شما صحیح نمی باشد.');
        }

        return $this->response->success(
            $this->transformer->transformOne($cart)->toArray()
        );
    }
}
