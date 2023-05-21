<?php

namespace App\Modules\Migration;

class ExecutionOrder
{
    public function order(): array
    {
        return [
            ProductDataMigrator::class,
        ];
    }
}
