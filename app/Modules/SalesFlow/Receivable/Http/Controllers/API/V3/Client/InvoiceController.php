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

namespace App\Modules\SalesFlow\Receivable\Http\Controllers\API\V3\Client;

use App\Criteria\RequestCriteria;
use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\SalesFlow\Cart\Enums\CartType;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client\CartTransformer;
use App\Modules\SalesFlow\Cart\Repositories\CartRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InvoiceController extends BaseAdminAPIController
{
    public function __construct(
        private readonly CartRepository $cartRepository,
        private readonly CartTransformer $cartTransformer
    ) {
        parent::__construct($this->cartRepository, $this->cartTransformer);
    }

    public function show(
        int|string $identifier,
        Request $request,
        ?string $field = 'id'
    ): JsonResponse {
        $model = $this->repository
            ->whereUnique($field, $identifier)
            ->whereIn('type', [CartType::INVOICE, CartType::PROFORMA])
            ->withCount(['items', 'payments'])
            ->pushCriteria(
                (new RequestCriteria($this->transformer, $request))->offCondition()
            )
            ->firstOrFail()
        ;

        return $this->response->success(
            $this->transformer
                ->transformOne($model)
                ->toArray()
        );
    }
}
