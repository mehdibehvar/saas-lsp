<?php

namespace App\Modules\Accounting\DTOs;

use App\Core\User\Entities\User;
use App\Modules\Accounting\Enums\DocumentType;
use App\Modules\SalesFlow\Cart\Entities\CartItem;

class DocumentDto
{
    public ?string $description1 = null;
    public ?string $description2 = null;

    public function __construct(
        public CartItem $item,
        public User $user,
        public DocumentType $type,
        public float $amount
    ) {
    }
}
