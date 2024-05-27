<?php

namespace App\Core\BPMS\Criteria;

use Illuminate\Database\Eloquent\Builder;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class RelatedTaskCriteria implements CriteriaInterface
{
    public function __construct(
        private readonly ?int $userId,
        private readonly ?string $mobile,
        private readonly ?string $email,
    ) {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        return $model
            ->where(function (Builder $query): void {
                $query
                    ->when($this->userId, function (Builder $query): void {
                        $query->orWhere('user_id', '=', $this->userId);
                    })
                    ->when($this->mobile, function (Builder $query): void {
                        $query->orWhere('mobile', '=', $this->mobile);
                    })
                    ->when($this->email, function (Builder $query): void {
                        $query->orWhere('email', '=', $this->email);
                    })
                ;
            })
        ;
    }
}
