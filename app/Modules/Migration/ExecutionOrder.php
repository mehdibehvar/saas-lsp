<?php

namespace App\Modules\Migration;

use App\Modules\Migration\Jobs\ProductsJob;

class ExecutionOrder
{
    public function jobsInOrder(): array
    {
        return [
            ProductsJob::class,
        ];
    }

    public function run()
    {
        $jobsInOrder = $this->jobsInOrder();

        foreach ($jobsInOrder as $job) {
            $job::dispatch();
        }
    }
}
