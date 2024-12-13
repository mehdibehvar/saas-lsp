<?php

namespace App\Modules\SalesFlow\Receivable\DTOs;

use App\Core\User\Entities\User;
use Carbon\Carbon;

class ProformaDTO
{
    public function __construct(
        public readonly User $creator,
        public readonly User $user,
        public readonly array $items,
        public readonly bool $isInstallment,
        public readonly Carbon $expiresAt,
        public readonly int $totalPrice,
        public readonly int $finalPrice,
        public readonly string $userIp,
        public readonly array $installments = [],
        public readonly ?int $discountPercentage = null,
    ) {
    }
}
