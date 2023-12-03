<?php

namespace App\Criteria;
use App\Modules\CMS\Http\Transformers\V3\PostTransformer;
use App\Transformers\BaseTransformer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Prettus\Repository\Contracts\RepositoryInterface;
use Prettus\Repository\Contracts\CriteriaInterface;

class RequestCriteria extends \Prettus\Repository\Criteria\RequestCriteria
{

    public function __construct(public BaseTransformer $transformer,Request $request)
    {
        parent::__construct($request);
    }

    public function apply($model, RepositoryInterface $repository)
    {
        $model = parent::apply($model,$repository);
        $defaultIncludes = $this->transformer->getDefaultIncludes();
        $includes = explode(',',$this->request->get('includes',''));
        $excludes = explode(',',$this->request->get('excludes',''));
        $includes = array_unique(array_merge($defaultIncludes,$includes));

        $withItems = collect(array_diff($includes,$excludes))->map(function($i){
            return Str::camel($i);
        })->toArray();

        $model = $model->with($withItems);
        return $model;
    }
}
