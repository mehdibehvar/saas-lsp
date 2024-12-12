<?php

namespace App\Modules\SalesFlow\Receivable\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client\CartTransformer;
use App\Modules\SalesFlow\Cart\Repositories\CartRepository;

class InvoiceController extends BaseAdminAPIController
{
    public function __construct(
        private readonly CartRepository $cartRepository,
        private readonly CartTransformer $cartTransformer
    ) {
        parent::__construct($this->cartRepository, $this->cartTransformer);
    }
}
