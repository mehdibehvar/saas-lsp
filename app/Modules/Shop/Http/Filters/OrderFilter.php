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

namespace App\Modules\Shop\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\Shop\Entities\Order;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class OrderFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Order::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->where(static function (Builder $query) use ($searchKey): void {
            $query->where('id', 'LIKE', "%{$searchKey}%")
                ->orWhere('code', 'LIKE', "%{$searchKey}%")
                ->orWhereHas('user', static function (Builder $query) use ($searchKey): void {
                    $query->where('mobile', 'like', "%{$searchKey}%")
                        ->orWhere('email', 'like', "%{$searchKey}%")
                        ->orWhere('display_name', 'like', "%{$searchKey}%")
                        ->orWhere('real_name', 'like', "%{$searchKey}%")
                        ->orWhere('slug', 'like', "%{$searchKey}%")
                    ;
                })
            ;
        });

        return $this;
    }

    public function byPaymentStatus(Request $request): static
    {
        if ($request->filled('payment_status')) {
            $this->query->where('payment_status', $request->get('payment_status'));
        }

        return $this;
    }

    public function byCustomStatus(Request $request): static
    {
        if ($request->filled('csi')) {
            $this->query->whereHas('status', static function ($q) use ($request) {
                $customStatusId = $request->get('csi');
                if (\is_array($customStatusId)) {
                    return $q->whereIn('position', $customStatusId);
                }

                return $q->where('position', $customStatusId);
            });
        }

        return $this;
    }

    public function byProductIds(Request $request): static
    {
        if ($request->filled('pids')) {
            $this->query->whereHas('cart.items', static function ($q) use ($request) {
                $productIds = $request->get('pids');
                if (\is_array($productIds)) {
                    return $q->whereIn('entity_id', $productIds);
                }

                return $q->where('entity_id', $productIds);
            });
        }

        return $this;
    }
}
