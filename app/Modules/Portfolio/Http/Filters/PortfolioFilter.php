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

namespace App\Modules\Portfolio\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\Portfolio\Entities\Portfolio;
use Illuminate\Database\Eloquent\Builder;

class PortfolioFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Portfolio::query();
    }

    public function search(?string $keyword = null): self
    {
        $this->query->when($keyword, static function ($query) use ($keyword): void {
            $query->where('name', 'LIKE', "%{$keyword}%");
        });

        return $this;
    }

    public function byCategory(int $category = null): static
    {
        if (!empty($category) && null !== $category) {
            $this->query->whereHas('terms', static function (Builder $query) use ($category): void {
                $query->where('term_id', $category);
            });
        }

        return $this;
    }
}
