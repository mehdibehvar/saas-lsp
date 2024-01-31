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

namespace App\Core\Bank\Entities;

use App\Core\Location\Entities\Country;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @method static Builder search(?string $searchKey, bool $inClient = false)
 */
class BankAccount extends BaseModel
{
    use HasFactory;

    protected $table = 'bank_accounts';

    protected $perPage = 20;

    protected $guarded = [];

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeSearch(Builder $query, ?string $searchKey = null)
    {
        if (empty($searchKey)) {
            return $query;
        }

        return $query
            ->where(static function (Builder $query) use ($searchKey): void {
                $query
                    ->orWhere('card_number', 'LIKE', "%{$searchKey}%")
                    ->orWhere('sheba_number', 'LIKE', "%{$searchKey}%")
                    ->orWhere('account_number', 'LIKE', "%{$searchKey}%")
                ;
            })
        ;
    }
}
