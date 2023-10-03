<?php

namespace App\Modules\LMS\Enrollment\DTOs;

use App\Core\General\Utilities\Ip;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Enums\EnrollmentLogType;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;

class EnrollmentLogDTO
{
    public function __construct(
        private readonly Product     $product,
        private readonly ProductItem $productItem,
        private readonly User        $user,
        private readonly string      $ip,
        private readonly EnrollmentLogType $enrollmentLogType
    )
    {
    }

    public function getProduct(): Product
    {
        return $this->product;
    }

    public function getProductItem(): ProductItem
    {
        return $this->productItem;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getIp(): string
    {
        return (new Ip($this->ip));
    }

    public function getEnrollmentLogType(): EnrollmentLogType
    {
        return $this->enrollmentLogType;
    }
}
