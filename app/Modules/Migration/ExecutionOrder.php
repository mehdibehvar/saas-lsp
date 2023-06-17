<?php

namespace App\Modules\Migration;

use App\Modules\Migration\DataMigrator\CommentDataMigrator;
use App\Modules\Migration\DataMigrator\PostsDataMigrator;
use App\Modules\Migration\DataMigrator\ProductItemCommentDataMigrator;
use App\Modules\Migration\DataMigrator\ProductsDataMigrator;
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
            CommentDataMigrator::class,
            ProductsDataMigrator::class,
            ProductItemCommentDataMigrator::class,
        ];
    }

    public function run()
    {
        $this->preOrderExecution();

        $jobsInOrder = $this->jobsInOrder();

        foreach ($jobsInOrder as $job) {
            $job::dispatch();
        }
    }
}
