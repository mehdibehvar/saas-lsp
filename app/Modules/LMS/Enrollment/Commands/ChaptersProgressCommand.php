<?php

namespace App\Modules\LMS\Enrollment\Commands;

use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Services\EnrollmentLogService;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputArgument;

class ChaptersProgressCommand extends Command
{
    protected $signature = 'product:persist-chapter-progress';

    protected $description = 'Persist all chapters progress data';

    private EnrollmentLogService $enrollmentLogService;

    public function __construct()
    {
        parent::__construct();

        $this->enrollmentLogService = new EnrollmentLogService();
    }

    public function configure()
    {
        parent::configure();

        $this->addArgument('productId', InputArgument::OPTIONAL, 'Pass the product id to calculate chapter progress of all related enrollments');
    }

    public function handle()
    {
        $this->info("Started persisting chapters progress data\n");

        $productId = $this->argument('productId');

        $query = Enrollment::query()
            ->whereHas('enrollmentLogs',
                fn ($query) => $query->whereHas('productItem',
                    fn ($query) => $query->where('type', ProductItemType::Chapter)
                )
            );

        if ($productId) {
            $query->where('entity_type', 'lms_products')->where('entity_id', $productId);
        }

        $progressbar = $this->output->createProgressBar($query->count());

        $progressbar->start();

        foreach ($query->cursor() as $enrollment) {
            $this->enrollmentLogService->logChapterProgress($enrollment);
            $progressbar->advance();
        }

        $progressbar->finish();
        $this->info("\n");
        $this->info("Chapters progress data persisted successfully\n");
    }
}
