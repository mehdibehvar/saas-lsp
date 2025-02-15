<?php

declare(strict_types=1);

namespace App\Modules\CMS\Criteria;

use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class RelatedHooksCriteria implements CriteriaInterface
{
    public function __construct(
        private array $terms
    ) {}

    public function apply($model, RepositoryInterface $repository)
    {
        dd(request()->all());
        return $model
            ->where('cms_hooks.deleted_at', null)
            ->join('termmables', 'cms_hooks.id', '=', 'termmables.entity_id')
            ->whereIn('termmables.term_id', $this->terms)
            ->where('termmables.entity_type', 'cms_hooks')
            ->groupBy('cms_hooks.id')
            ->orderBy('created_at', 'DESC')
        ;
    }
}
