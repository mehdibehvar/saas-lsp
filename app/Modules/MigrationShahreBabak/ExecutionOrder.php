<?php

namespace App\Modules\MigrationShahreBabak;

use App\Modules\Migration\Jobs\AttachmentsJob;
use App\Modules\Migration\Jobs\ChapterEnrollmentsJob;
use App\Modules\Migration\Jobs\CommentsJob;
use App\Modules\Migration\Jobs\EnrollmentsJob;
use App\Modules\Migration\Jobs\FAQsJob;
use App\Modules\Migration\Jobs\PostsJob;
use App\Modules\Migration\Jobs\ProductItemCommentsJob;
use App\Modules\Migration\Jobs\ProductsJob;
use App\Modules\Migration\Jobs\TermsJob;
use App\Modules\Migration\Jobs\TopicsAndRepliesJob;
use App\Modules\Migration\Jobs\UserRequestsJob;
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
            TermsJob::class,
            PostsJob::class,
            CommentsJob::class,
            ProductsJob::class,
            ProductItemCommentsJob::class,
            AttachmentsJob::class,
            EnrollmentsJob::class,
            ChapterEnrollmentsJob::class,
            TopicsAndRepliesJob::class,
            UserRequestsJob::class,
            FAQsJob::class,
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
