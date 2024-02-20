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

use App\Transformers\BaseTransformer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Prettus\Repository\Contracts\RepositoryInterface;

class RequestCriteria extends \Prettus\Repository\Criteria\RequestCriteria
{
    public function __construct(
        public BaseTransformer $transformer,
        Request $request
    ) {
        parent::__construct($request);
    }

    public function apply($model, RepositoryInterface $repository)
    {
        $defaultIncludes = $this->transformer->getDefaultIncludes();
        $includes        = explode(',', $this->request->get('includes', ''));
        $excludes        = explode(',', $this->request->get('excludes', ''));
        $includes        = array_unique(array_merge($defaultIncludes, $includes));

        $withItems = collect(array_diff($includes, $excludes))->map(static function ($i) {
            return Str::camel($i);
        })->filter()->values()->toArray();

        $defaultWithsCount = $this->transformer->getDefaultWithCounts();
        $withsCount        = explode(',', $this->request->get('withCount', ''));
        $withsCount        = array_filter(array_unique(array_merge($defaultWithsCount, $withsCount)));
        $this->request->query->set('withCount', '');

        $model = $repository->withCount($withsCount)->with($withItems)->getModel();

        return parent::apply($model, $repository);
    }
}
