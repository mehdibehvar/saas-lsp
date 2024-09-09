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
        $withs      = $this->withs();
        $withCounts = $this->withCounts();

        return $model->with($withs)->withCount($withCounts);
    }

    private function withs(): array
    {
        $defaultIncludes = $this->transformer->getDefaultIncludes();
        $withs           = $this->request->get(config('repository.criteria.params.with', 'with'), '');
        $withs           = explode(',', $withs);
        $includes        = explode(',', $this->request->get('includes', ''));
        $excludes        = explode(',', $this->request->get('excludes', ''));

        $includes = array_filter(array_unique(array_merge($defaultIncludes, $includes, $withs)));

        return collect(array_diff($includes, $excludes))->map(static function ($i) {
            return str($i)->camel()->value();
        })->filter()->values()->toArray();
    }

    private function withCounts(): array
    {
        $defaultWithsCount = $this->transformer->getDefaultWithCounts();
        $withsCount        = $this->request->get(config('repository.criteria.params.withCount', 'withCount'), '');

        return array_filter(array_unique(array_merge($defaultWithsCount, explode(',', $withsCount))));
    }
}
