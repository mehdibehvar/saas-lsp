<?php

declare(strict_types=1);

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
use App\Transformers\BaseTransformer;
use Illuminate\Http\Request;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class RequestCriteria implements CriteriaInterface
{
    private bool $offCondition = false;

    private array $components = [];

    public function __construct(
        private BaseTransformer $transformer,
        private Request $request
    ) {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        if ($this->request->has('customFilters')) {
            $model = $this->applyCustomFilters($repository, $model);
        }

        if (! $this->offCondition) {
            $this->components[] = CriteriaComponentFactory::createConditionComponent($this->request);
        }

        $this->components[] = CriteriaComponentFactory::createWithComponent($this->transformer, $this->request);
        $this->components[] = CriteriaComponentFactory::createOrderComponent($this->request);
        $this->components[] = CriteriaComponentFactory::createFilterComponent($this->request);

        foreach ($this->components as $component) {
            $model = $component->execute($model, $repository);
        }

        return $model;
    }

    public function offCondition(): self
    {
        $this->offCondition = true;

        return $this;
    }

    private function applyCustomFilters(RepositoryInterface $repository, mixed $model): mixed
    {
        $customFilters = $this->request->get('customFilters');
        $customFilters = is_array($customFilters) ? $customFilters : explode(',', $customFilters);

        if (empty($customFilters)) {
            return $model;
        }

        foreach ($customFilters as $customFilter) {
            $criteriaFilter = $repository->getCustomFilters()[$customFilter] ?? null;
            if (null !== $criteriaFilter && is_subclass_of($criteriaFilter, CriteriaInterface::class)) {
                $model = (new $criteriaFilter($this->request))->apply($model, $repository);
            }
        }

        return $model;
    }
}
