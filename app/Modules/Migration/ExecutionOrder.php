<?php

namespace App\Modules\Migration;

use App\Modules\Migration\Jobs\ProductsJob;
use Illuminate\Support\Facades\Artisan;

class ExecutionOrder
{
    public function preOrderExecution(): void
    {
        Artisan::call('migrate:users');
    }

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
