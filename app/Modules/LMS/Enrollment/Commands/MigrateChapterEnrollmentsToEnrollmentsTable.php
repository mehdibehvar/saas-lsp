<?php

namespace App\Modules\LMS\Enrollment\Commands;

use App\Modules\LMS\Enrollment\Entities\ChapterEnrollment;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Services\EnrollmentLogService;
use App\Modules\LMS\Enrollment\Utilities\EnrollmentHashGenerator;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Console\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class MigrateChapterEnrollmentsToEnrollmentsTable extends Command
{
    private ProgressBar $progressBar;

    protected $signature = 'migrate:chapter-enrollments-to-enrollments';

    protected $description = 'Migrate all chapter enrollments data to enrollments table';

    private $chapterItems;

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
        $this->progressBar = new ProgressBar($output);
        $chapterEnrollmentsCount = ChapterEnrollment::count();
        $this->progressBar->start($chapterEnrollmentsCount);
        $this->info("\n");

        $this->chapterItems = $this->getAllChapterItems();

        $this->startMigration();

        $this->removeAllExtraEnrollmentLogs();

        $this->progressBar->finish();

        $this->info("\n");
        $this->info("Chapter enrollments data migrated successfully\n");
    }

    public function startMigration()
    {
        ChapterEnrollment::query()->orderBy('id')->chunk(100, function ($chapterEnrollments) {
            foreach ($chapterEnrollments as $chapterEnrollment) {
                $chapterEnrollmentConvertedData = $this->mapChapterEnrollmentDataToEnrollment($chapterEnrollment);

                $enrollment = $this->insertToEnrollmentTable($chapterEnrollmentConvertedData);

                $this->updateChapterEnrollmentLog($chapterEnrollment, $enrollment);

                $this->progressBar->advance();
            }
        });
    }

    public function removeAllExtraEnrollmentLogs(): void
    {
        EnrollmentLog::query()
            ->where(function ($query) {
                return $query->where('enrollment_id', 0)->orWhereNull('enrollment_id');
            })
            ->delete();
    }

    private function mapChapterEnrollmentDataToEnrollment(ChapterEnrollment $chapterEnrollment): array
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
            'progress_percent' => null,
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
        $userId = $data['user_id'];
        $entityType = $data['entity_type'];
        $entityId = $data['entity_id'];
        unset($data['user_id'], $data['entity_type'], $data['entity_id']);

        return Enrollment::query()->firstOrCreate([
            'user_id' => $userId,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
        ], $data);
    }

    private function updateChapterEnrollmentLog(ChapterEnrollment $chapterEnrollment, Enrollment $enrollment): void
    {
        $itemsOfChapter = $this->chapterItems[$chapterEnrollment->chapter_id];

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

    private function getAllChapterItems(): array
    {
        $chapterItems = [];

        ChapterEnrollment::query()
            ->select(['chapter_id'])
            ->groupBy('chapter_id')
            ->pluck('chapter_id')
            ->each(function ($chapterId) use (&$chapterItems) {
                $chapterItems[$chapterId] = ProductItem::query()
                    ->where('parent_id', $chapterId)
                    ->whereNotNull('published_at')
                    ->orderBy('order')
                    ->get();
            });

        return $chapterItems;
    }
}
