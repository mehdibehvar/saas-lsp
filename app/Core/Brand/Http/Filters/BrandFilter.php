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

namespace App\Core\Brand\Http\Filters;

use App\Core\Brand\Entities\Brand;
use App\Core\General\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;

class BrandFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Brand::query();
    }

    public function search(?string $searchKey = null): static
    {
        $this->query->where(static function (Builder $query) use ($searchKey): void {
            $query->where('name_fa', 'LIKE', "%{$searchKey}%")
                ->orWhere('name_en', 'LIKE', "%{$searchKey}%")
            ;
        });

        return $this;
    }
}
