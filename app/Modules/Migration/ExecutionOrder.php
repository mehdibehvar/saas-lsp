<?php

namespace App\Modules\Migration;

use App\Modules\Migration\DataMigrator\PostsDataMigrator;
use App\Modules\Migration\DataMigrator\TermsDataMigrator;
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
            TermsDataMigrator::class,
            PostsDataMigrator::class,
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
