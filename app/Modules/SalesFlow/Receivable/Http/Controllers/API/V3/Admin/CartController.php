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

use App\Core\Comment\DTOs\CommentDTO;
use App\Core\Comment\Enums\CommentStatus;
use App\Core\Comment\Services\CommentService;
use App\Criteria\RequestCriteria;
use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Admin\CartTransformer;
use App\Modules\SalesFlow\Cart\Repositories\CartRepository;
use App\Modules\SalesFlow\Cart\Services\CartService;
use App\Modules\SalesFlow\Receivable\Criteria\InvoiceAllCriteria;
use App\Modules\SalesFlow\Receivable\Criteria\InvoiceDelayedCriteria;
use App\Modules\SalesFlow\Receivable\Criteria\InvoiceNewCriteria;
use App\Modules\SalesFlow\Receivable\Criteria\InvoiceTodayCriteria;
use App\Modules\SalesFlow\Receivable\Criteria\InvoiceWaitingCriteria;
use App\Modules\SalesFlow\Receivable\Http\Requests\V3\Admin\CartStoreRequest;
use App\Modules\SalesFlow\Receivable\Http\Requests\V3\Admin\CartUpdateRequest;
use App\Modules\SalesFlow\Receivable\Http\Requests\V3\Admin\SuggestedItemsRequest;
use App\Modules\SalesFlow\Receivable\Services\Proforma\SuggestedItems;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
        $mobile = $request->input('mobile');
        if (is_valid_mobile($mobile)) {
            $this->repository
                ->whereHas('user', fn ($query) => $query->where('mobile', '=', $mobile))
                ->where('final_price', '>', 0)
            ;
        }

        $collection = $this->repository->paginate($request->get('per_page'));

        $waiting = $this->repository->newQuery()
            ->pushCriteria(new InvoiceWaitingCriteria())
            ->count();
        $today = $this->repository->newQuery()
            ->pushCriteria(new InvoiceTodayCriteria())
            ->count();
        $delayed = $this->repository->newQuery()
            ->pushCriteria(new InvoiceDelayedCriteria())
            ->count();
        $new = $this->repository->newQuery()
            ->pushCriteria(new InvoiceNewCriteria())
            ->count();
        $all = $this->repository->newQuery()
            ->pushCriteria(new InvoiceAllCriteria())
            ->count();

        return $this->response
            ->pushExtraData([
                'waiting' => $waiting,
                'today' => $today,
                'delayed' => $delayed,
                'new' => $new,
                'all' => $all,
            ])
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

    public function store(CartStoreRequest $request): JsonResponse
    {
        $cartService = new CartService();

        $cart = $cartService->create(Auth::user(), $request->validated());

        return $this->response->success(
            $this->transformer->transformOne($cart)->toArray()
        );
    }

    public function update(int $id, CartUpdateRequest $request): JsonResponse
    {
        $checker = Auth::user();
        try {
            DB::beginTransaction();
            $cart = $this->repository->findOrFail($id);

            $cartService = new CartService();

            $cart = $cartService->update($checker, $cart, CartStatus::tryFrom($request->status));

            if ($request->comment) {
                $dto = new CommentDTO(
                    $checker->email ?? 'manual.approved@lsp.com',
                    $checker->full_name,
                    $cart,
                    $request->comment,
                    CommentStatus::Approved,
                );
                $dto->authorId = $checker->id;
                $dto->ip = $request->ip();

                $commentService = resolve(CommentService::class);
                $comment = $commentService->create($dto);
            }
            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();
            throw $exception;
        }

        return $this->response->success([], 'با موفقیت ذخیره شد.');
    }
}
