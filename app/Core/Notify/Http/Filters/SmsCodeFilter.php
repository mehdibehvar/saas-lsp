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

namespace App\Core\Notify\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\Notify\Entities\SmsCode;
use Illuminate\Database\Eloquent\Builder;

class SmsCodeFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = SmsCode::query();
    }

    public function search(?string $searchKey = null): static
    {
        $this->query->when($searchKey, static function (Builder $query) use ($searchKey): void {
            $query->where('id', '=', $searchKey)
                ->orWhere('code', 'LIKE', "%{$searchKey}%")
                ->orWhere('description', 'LIKE', "%{$searchKey}%")
            ;
        });

        return $this;
    }
}
