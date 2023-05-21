<?php

namespace App\Modules\Migration;

use App\Modules\Migration\Jobs\ProductsJob;

class ExecutionOrder
{
    public function order(): array
    {
        return [
            ProductsJob::class,
        ];
    }
}
