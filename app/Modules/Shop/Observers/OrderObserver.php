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

namespace App\Modules\Shop\Observers;

use App\Modules\Shop\Entities\Order;
use App\Modules\Shop\Utility\OrderUtility;

class OrderObserver
{
    public function created(Order $order): void
    {
        $order->code = OrderUtility::generateRandomCode();
        $order->saveQuietly();
    }

    public function updated(Order $order): void
    {
        if ($order->isDirty('current_status_id')) {
            $status = $order->status;

            $statusLogs   = $order->status_logs ?? [];
            $statusLogs[] = [
                'id'    => $status->id,
                'value' => $status->name_fa,
            ];
            $order->updateQuietly([
                'status_logs' => collect($statusLogs)->unique('id')->toArray(),
            ]);
        }
    }
}
