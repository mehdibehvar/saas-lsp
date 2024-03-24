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

namespace App\Modules\Shop\Entities;

use App\Core\CustomStatus\Entities\CustomStatus;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Modules\Shop\Enums\OrderLogType;

class OrderLog extends BaseModel
{
    protected $table = 'shop_order_logs';

    protected $guarded = ['id'];

    protected $perPage = 20;

    protected $casts = [
        'type' => OrderLogType::class,
    ];

    public function creator()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function previousStatus()
    {
        return $this->belongsTo(CustomStatus::class, 'previous_status_id');
    }

    public function currentStatus()
    {
        return $this->belongsTo(CustomStatus::class, 'current_status_id');
    }
}
