<?php

namespace App\Modules\LMS\Enrollment\Commands;

use App\Core\General\Utilities\PercentageCalculation;
use App\Modules\LMS\Enrollment\Entities\ChapterEnrollment;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Services\EnrollmentLogService;
use App\Modules\LMS\Enrollment\Utilities\EnrollmentHashGenerator;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class MigrateChapterEnrollmentsToEnrollmentsTable extends Command
{
    protected $signature = 'migrate:chapter-enrollments-to-enrollments';

    protected $description = 'Migrate all chapter enrollments data to enrollments table';

    private EnrollmentLogService $enrollmentLogService;

    public function __construct()
    {
        parent::__construct();
        $this->enrollmentLogService = new EnrollmentLogService();
    }

    public function handle()
    {
        $this->info("Started migrating chapter enrollments data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $chapterEnrollmentsCount = ChapterEnrollment::count();
        $progressBar->start($chapterEnrollmentsCount);
        $this->info("\n");

        $this->startMigration($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("Chapter enrollments data migrated successfully\n");
    }

    public function startMigration(&$progressBar)
    {
        ChapterEnrollment::query()->orderBy('id')->chunk(100, function ($chapterEnrollments) use ($progressBar) {
            foreach ($chapterEnrollments as $chapterEnrollment) {
                $itemsOfChapter = $this->getItemsOfChapter($chapterEnrollment);

                $chapterEnrollmentConvertedData = $this->mapChapterEnrollmentDataToEnrollment($chapterEnrollment, $itemsOfChapter);

                $enrollment = $this->insertToEnrollmentTable($chapterEnrollmentConvertedData);

                $this->updateChapterEnrollmentLog($chapterEnrollment, $enrollment, $itemsOfChapter);

                $progressBar->advance();
            }
        });
    }

    private function mapChapterEnrollmentDataToEnrollment(ChapterEnrollment $chapterEnrollment, $itemsOfChapter): array
    {
        return [
            'hash' => EnrollmentHashGenerator::generate(),
            'type' => EnrollmentType::Chapter,
            'user_id' => $chapterEnrollment->user_id,
            'created_by' => null,
            'entity_type' => (new ProductItem())->getMorphClass(),
            'entity_id' => $chapterEnrollment->chapter_id,
            'organization_id' => null,
            'description' => null,
            'pay_amount' => null,
            'cart_id' => null,
            'access_percent' => 100,
            'progress_percent' => $this->calculateProgressPercentOfChapter($chapterEnrollment, $itemsOfChapter),
            'is_active' => 1,
            'last_log_date' => null,
            'expiration_date' => null,
            'support_expiration_date' => null,
            'refunded_at' => null,
            'created_at' => $chapterEnrollment->created_at,
            'updated_at' => $chapterEnrollment->updated_at,
        ];
    }

    private function insertToEnrollmentTable(array $data): Enrollment
    {
        try {
            $userId = $data['user_id'];
            $entityType = $data['entity_type'];
            $entityId = $data['entity_id'];
            unset($data['user_id'], $data['entity_type'], $data['entity_id']);

            return Enrollment::query()->firstOrCreate([
                'user_id' => $userId,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
            ], $data);
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }

    private function updateChapterEnrollmentLog(ChapterEnrollment $chapterEnrollment, Enrollment $enrollment, Collection $itemsOfChapter): void
    {
        foreach ($itemsOfChapter as $item) {
            EnrollmentLog::query()
                ->where('user_id', $chapterEnrollment->user_id)
                ->where('product_item_id', $item->id)
                ->where(function ($query) {
                    return $query->where('enrollment_id', 0)->orWhereNull('enrollment_id');
                })
                ->update([
                    'enrollment_id' => $enrollment->id,
                ]);

            $this->enrollmentLogService->logChapterProgress($enrollment, $item);
        }
    }

    private function calculateProgressPercentOfChapter(ChapterEnrollment $chapterEnrollment, Collection $itemsOfChapter): int
    {
        $productItemsOfChapterIds = $itemsOfChapter->pluck('id')->toArray();

        $chapterEnrollmentLogsCount = EnrollmentLog::query()
            ->where('user_id', $chapterEnrollment->user_id)
            ->whereIn('product_item_id', $productItemsOfChapterIds)
            ->where(function (Builder $query) {
                $query
                    ->where('enrollment_id', '=', 0)
                    ->orWhereNull('enrollment_id');
            })
            ->count();

        return PercentageCalculation::part($chapterEnrollmentLogsCount)->whole(count($productItemsOfChapterIds))->calculate();
    }

    private function getItemsOfChapter(ChapterEnrollment $chapterEnrollment): Collection
    {
        return ProductItem::query()
            ->where('parent_id', $chapterEnrollment->chapter_id)
            ->whereNotNull('published_at')
            ->orderBy('order')
            ->get();
    }
}
