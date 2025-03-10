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

namespace App\Criteria\Components;

use App\Transformers\BaseTransformer;
use Illuminate\Http\Request;

class CriteriaComponentFactory
{
    public static function createConditionComponent(Request $request): CriteriaComponentInterface
    {
        $search       = $request->get(config('repository.criteria.params.search', 'search'));
        $searchFields = $request->get(config('repository.criteria.params.searchFields', 'searchFields'));
        $searchJoin   = $request->get(config('repository.criteria.params.searchJoin', 'searchJoin'));

        return new ConditionComponent($search, $searchFields, $searchJoin);
    }

    public static function createWithComponent(
        BaseTransformer $transformer,
        Request $request
    ): CriteriaComponentInterface {
        return new WithComponent($transformer, $request);
    }

    public static function createOrderComponent(Request $request): CriteriaComponentInterface {
        $orderBy  = $request->get(config('repository.criteria.params.orderBy', 'orderBy')) ?? '';
        $sortedBy = $request->get(config('repository.criteria.params.sortedBy', 'sortedBy')) ?? 'asc';

        return new OrderComponent($orderBy, $sortedBy);
    }

    public static function createFilterComponent(Request $request): CriteriaComponentInterface {
        return new FilterComponent($request);
    }
}
