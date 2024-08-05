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

namespace App\Criteria;

use App\Criteria\Components\CriteriaComponentFactory;
use App\Criteria\Components\CriteriaComponentInterface;
use App\Transformers\BaseTransformer;
use Illuminate\Http\Request;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class RequestCriteria implements CriteriaInterface
{
    private CriteriaComponentInterface $conditionComponent;

    private CriteriaComponentInterface $withComponent;

    private CriteriaComponentInterface $orderComponent;

    private CriteriaComponentInterface $filterComponent;

    public function __construct(
        private BaseTransformer $transformer,
        private Request $request
    ) {
        $this->conditionComponent = CriteriaComponentFactory::createConditionComponent($request);
        $this->withComponent      = CriteriaComponentFactory::createWithComponent($transformer, $request);
        $this->orderComponent     = CriteriaComponentFactory::createOrderComponent($transformer, $request);
        $this->filterComponent    = CriteriaComponentFactory::createFilterComponent($transformer, $request);
    }

    public function apply($model, RepositoryInterface $repository)
    {
        $model = $this->conditionComponent->execute($model, $repository);
        $model = $this->orderComponent->execute($model, $repository);
        $model = $this->filterComponent->execute($model, $repository);

        return $this->withComponent->execute($model, $repository);
    }
}
