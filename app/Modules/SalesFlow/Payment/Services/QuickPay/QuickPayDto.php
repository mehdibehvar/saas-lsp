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

namespace App\Modules\SalesFlow\Payment\Services\QuickPay;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use Illuminate\Database\Eloquent\Model;

class QuickPayDto
{
    public int $quantity = 1;

    public ?string $coupon = null;

    public function __construct(
        public readonly Model $entity,
        public readonly Gateway $gateway,
        public readonly User $user,
        public readonly string $backUrl,
        public readonly string $requestIp,
    ) {
    }
}
