<?php

namespace App\Modules\Migration\DataMigrator;

use App\Core\General\Utilities\PercentageCalculation;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Console\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class UpdateEnrollmentProgressPercent extends Command
{
    protected $signature = 'migrate:update-enrollment-progress-percent';

    protected $description = 'Update enrollment progress data';


    public function handle()
    {
        $this->info("Started updating enrollment progress data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $enrollmentsCount = Enrollment::query()->count();
        $progressBar->start($enrollmentsCount);
        $this->info("\n");

        $this->startMigration($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("Chapters progress data migrated successfully\n");
    }

    public function startMigration(&$progressBar)
    {
        Enrollment::query()
            ->orderBy('id')
            ->chunk(100, function ($enrollments) use ($progressBar) {
                foreach ($enrollments as $enrollment) {
                    $this->updateEnrollmentProgressPercent($enrollment);

                    $progressBar->advance();
                }
            });
    }

    private function updateEnrollmentProgressPercent($enrollment)
    {
        $enrollmentLogCount = EnrollmentLog::where('enrollment_id', $enrollment->id)->count();
        $productItemCount = $enrollment->entity->items()->whereNotIn('type', [
            ProductItemType::Heading,
            ProductItemType::Chapter,
        ])->count();

        $progressPercent = (int) PercentageCalculation::part($enrollmentLogCount)
            ->whole($productItemCount)
            ->calculate();

        Enrollment::query()
            ->where('id', $enrollment->id)
            ->update([
                'progress_percent' => $progressPercent,
            ]);
    }
}
