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

namespace App\Core\Notify\Services\InstantNotify;

use App\Core\Notify\Services\InstantNotify\Batches\HookBatch;
use App\Core\Notify\Services\InstantNotify\Batches\LmsProductBatch;
use App\Core\Notify\Services\InstantNotify\Batches\PositionBatch;
use App\Core\Notify\Services\InstantNotify\Batches\RoleBatch;
use App\Core\Notify\Services\InstantNotify\Batches\ShopProductBatch;
use App\Core\Notify\Services\InstantNotify\Batches\UserOfTheLastSevenDays;
use App\Core\Notify\Services\InstantNotify\Batches\UserOfTheLastThirtyDays;
use App\Core\Notify\Services\InstantNotify\Contracts\Batch;
use http\Exception\InvalidArgumentException;

class BatchHandler
{
    private array $map = [
        'lms_products'                  => LmsProductBatch::class,
        'shop_products'                 => ShopProductBatch::class,
        'user_roles'                    => RoleBatch::class,
        'hr_positions'                  => PositionBatch::class,
        'cms_hooks'                     => HookBatch::class,
        'users_of_the_last_seven_days'  => UserOfTheLastSevenDays::class,
        'users_of_the_last_thirty_days' => UserOfTheLastThirtyDays::class,
    ];

    public function __construct(
        private readonly array $batches
    ) {
    }

    public function handle()
    {
        $userIds = [];
        foreach ($this->normalizeBatches() as $table => $ids) {
            if (!\array_key_exists($table, $this->map)) {
                throw new InvalidArgumentException("Param {$table} is not valid!");
            }

            /** @var Batch $batch */
            $batch   = new $this->map[$table]();
            $userIds = array_merge($userIds, $batch->findUserIds($ids));
        }

        return $userIds;
    }

    public function normalizeBatches(): array
    {
        $data = [];
        foreach ($this->batches as $batch) {
            if (!str_contains($batch, ',')) {
                $data[$batch][] = 0;

                continue;
            }
            list($table, $valueId) = explode(',', $batch);
            $data[$table][]        = $valueId;
        }

        return $data;
    }
}
