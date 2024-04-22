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

namespace App\Core\ShortLink\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\ShortLink\Entities\ShortLink;
use Illuminate\Database\Eloquent\Builder;

class ShortLinkFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = ShortLink::query();
    }

    public function search(?string $searchKey = null): static
    {
        if (!$searchKey) {
            return $this;
        }

        $this->query->where(static function (Builder $query) use ($searchKey): void {
            $query->where('id', '=', $searchKey)
                ->orWhere('slug', 'LIKE', "%{$searchKey}%")
                ->orWhere('url', 'LIKE', "%{$searchKey}%")
                ->orWhere('short_url', 'LIKE', "%{$searchKey}%")
            ;
        });

        return $this;
    }

    public function filterTab(): static
    {
        $tab = request()->get('tab');
        if (isset($tab)) {
            $this->query->where(static function (Builder $query) use ($tab): void {
                switch ($tab) {
                    case 'manually':
                        $query->whereNull(['entity_type', 'entity_id']);
                        break;
                    case 'automatic':
                        $query->whereNotNull(['entity_type', 'entity_id']);
                        break;
                }
            });
        }
        return $this;
    }
}
