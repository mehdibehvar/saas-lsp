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

namespace App\Modules\LMS\Product\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\LMS\Product\Entities\ProductOpus;
use Illuminate\Database\Eloquent\Builder;

class ProductOpusFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = ProductOpus::query();
    }

    public function search(?string $searchKey = null): static
    {
        $this->query->where(static function (Builder $query) use ($searchKey): void {
            $query->where('title', 'LIKE', "%{$searchKey}%")
                ->orWhere('description', 'LIKE', "%{$searchKey}%")
            ;
        });

        return $this;
    }

    public function byProductId(?string $productId): static
    {
        if (!empty($productId)) {
            $this->query->where('lms_product_id', $productId);
        }

        return $this;
    }
}
