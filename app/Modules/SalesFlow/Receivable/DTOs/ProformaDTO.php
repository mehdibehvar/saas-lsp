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

namespace App\Modules\SalesFlow\Receivable\DTOs;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Receivable\Exceptions\ProformaException;
use Carbon\Carbon;

class ProformaDTO
{
    public function __construct(
        public readonly User      $creator,
        public readonly string $mobile,
        //TODO: change to custom collection or stronger data type
        public readonly array     $items,
        public readonly bool      $isInstallment,
        public readonly int       $totalPrice,
        public readonly int       $finalPrice,
        //TODO: change to custom collection or stronger data type
        public readonly array     $installments,
        public readonly int       $discountAmount,
        public readonly Carbon    $dueDate,
        public readonly ?Carbon    $expiresAt,
        public readonly ?string   $userIp = null,
    ) {
        if ($this->creator->mobile === $mobile) {
            throw ProformaException::selfInvoicing();
        }
    }
}
