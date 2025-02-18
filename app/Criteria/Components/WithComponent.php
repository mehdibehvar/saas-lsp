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
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Prettus\Repository\Contracts\RepositoryInterface;

class WithComponent implements CriteriaComponentInterface
{
    public function __construct(
        private BaseTransformer $transformer,
        private Request $request
    ) {
    }

    public function execute(Builder|Model $model, RepositoryInterface $repository): Builder|Model
    {
        $model = $this->withCounts($model);

        return $this->withs($model);
    }

    private function withs($model)
    {
        $defaultIncludes = $this->transformer->getDefaultIncludes();
        $withs           = $this->request->get(config('repository.criteria.params.with', 'with'), '');
        $withs           = explode(',', $withs);
        $includes        = explode(',', $this->request->get('includes', ''));
        $excludes        = explode(',', $this->request->get('excludes', ''));

        $includes = array_filter(array_unique(array_merge($defaultIncludes, $includes, $withs)));

        $withs = collect(array_diff($includes, $excludes))->map(static function ($i) {
            return str($i)->camel()->value();
        })->filter()->values()->toArray();

        return $model->withNotOverwritten($withs);
    }

    private function withCounts($model)
    {
        $defaultWithsCount = $this->transformer->getDefaultWithCounts();
        $withsCount        = $this->request->get(config('repository.criteria.params.withCount', 'withCount'), '');

        $withsCount = array_filter(array_unique(array_merge($defaultWithsCount, explode(',', $withsCount))));
        foreach ($withsCount as $item) {
            $model = $this->applyWithCount($model, $item);
        }

        return $model;
    }

    private function applyWithCount($model, $item)
    {
        if (str($item)->contains('.')) {
            $relationWith      = str($item)->beforeLast('.')->value();
            $relationWithCount = str($item)->replace($relationWith . '.', '')->value();

            $model = $model->withNotOverwritten([
                $relationWith => static fn ($query) => $query->withCount("{$relationWithCount}"),
            ]);
        } else {
            $model = $model->withCount($item);
        }

        return $model;
    }
}
