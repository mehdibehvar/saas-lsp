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

use App\Modules\HR\Shared\Entities\Position;
use App\Modules\Shop\Entities\Order;
use App\Modules\Shop\Entities\OrderLog;
use App\Modules\Shop\Enums\OrderLogType;
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $orders = Order::all();
        if (empty($orders)) {
            return;
        }

        $platformOwnerPosition = Position::query()
            ->where('name_en', '=', 'platform_owner')
            ->with('employees')
            ->first()
        ;
        $user = $platformOwnerPosition?->employees()->first()?->user;
        if (null === $user) {
            return;
        }

        if ($user) {
            foreach ($orders as $order) {
                $statusLogs  = $order->status_logs;
                $previousLog = null;
                if (is_array($statusLogs)) {
                    foreach ($statusLogs as $log) {
                        OrderLog::query()
                        ->create([
                            'creator_id'         => $user->id,
                            'order_id'           => $order->id,
                            'type'               => OrderLogType::StatusChange->value,
                            'previous_status_id' => null !== $previousLog ? $previousLog['id'] : null,
                            'current_status_id'  => $log['id'],
                            'comment'            => $log['comment'],])
                        ;
                        $previousLog = $log;
                    }
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
