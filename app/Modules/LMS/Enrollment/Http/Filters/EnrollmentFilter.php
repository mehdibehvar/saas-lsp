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

namespace App\Modules\LMS\Enrollment\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use Illuminate\Database\Eloquent\Builder;

class EnrollmentFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Enrollment::query()->has('entity');
    }

    public function initEnrollmentQuery(?int $minProgress = null): self
    {
        if (null === $minProgress) {
            return $this;
        }

        $this->query = Enrollment::with(['user', 'entity']);

        return $this;
    }

    public function search(?string $keyword = null): self
    {
        if (empty($keyword) || null === $keyword) {
            return $this;
        }

        $this->query->whereIn(
            'user_id',
            User::query()
                ->select('id')
                ->where(function (Builder $query) use ($keyword) {
                    $query->where('display_name', 'LIKE', "%{$keyword}%")
                        ->orWhere('id', "{$keyword}")
                        ->orWhere('email', 'LIKE', "%{$keyword}%")
                        ->orWhere('mobile', 'LIKE', "%{$keyword}%")
                        ->orWhere('real_name', 'LIKE', "%{$keyword}%")
                    ;
                })
                ->get()
                ?->pluck('id')
                ->toArray()
        );

        return $this;
    }

    public function product(?string $product = null): self
    {
        $this->query->when($product, static function ($query) use ($product): void {
            [$productType, $productId] = explode(',', $product);
            $query
                ->where('entity_type', $productType)
                ->where('entity_id', $productId)
            ;
        });

        return $this;
    }

    public function type(int $type = null): self
    {
        $this->query->when($type, static function ($query) use ($type): void {
            $query->where('type', EnrollmentType::from($type));
        });

        return $this;
    }

    public function progressPercent(int $percent = 0, string $operator = '>='): self
    {
        $this->query->when($percent, static function ($query) use ($percent, $operator): void {
            $query->where('progress_percent', $operator, $percent);
        });

        return $this;
    }
}
