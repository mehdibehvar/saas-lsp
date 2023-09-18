<?php

namespace App\Modules\Migration\DataMigrator;

use App\Core\General\Utilities\PercentageCalculation;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class ChaptersProgressDataMigrator extends Command
{
    protected $signature = 'migrate:chapters-progress';

    protected $description = 'Migrate all chapters progress data';

    private $products;
    private $chapterItemsCount;
    private $chapterItemsIds;

    public function handle()
    {
        $this->info("Started migrating chapters progress data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $enrollmentsCount = DB::connection('migration_source_db')->table('enrollments')->count();
        $progressBar->start($enrollmentsCount);
        $this->info("\n");

        $this->gatherAllProducts();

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
                    $this->insertChapterProgressPercentForEnrollment($enrollment);

                    $progressBar->advance();
                }
            });
    }

    private function gatherAllProducts()
    {
        Product::query()->orderBy('id')->chunk(100, function ($products) {
            foreach ($products as $product) {
                $this->products[$product->id] = ProductItem::query()
                    ->where('product_id', $product->id)
                    ->whereNotNull('published_at')
                    ->orderBy('order')
                    ->get();
            }
        });

    }

    private function insertChapterProgressPercentForEnrollment($enrollment)
    {
        $user = User::find($enrollment->user_id);

        if ($enrollment->entity_type != 'lms_products') {
            return;
        }

        $productItems = $this->products[$enrollment->entity_id];

        foreach ($productItems as $productItem) {
            $this->updateChapterProgress($productItem, $enrollment, $user);
        }
    }

    private function updateChapterProgress($productItem, $enrollment, $user)
    {
        if (!in_array($productItem->type, [ProductItemType::Chapter, ProductItemType::Heading])) {
            $chapterId = $productItem->parent_id;

            if (isset($this->chapterItemsCount[$chapterId])) {
                $itemsCount = $this->chapterItemsCount[$chapterId];
            } else {
                $this->chapterItemsCount[$chapterId] = ProductItem::query()
                    ->whereNotIn('type', [ProductItemType::Heading, ProductItemType::Chapter])
                    ->where('parent_id', $chapterId)
                    ->whereNotNull('published_at')
                    ->count();

                $itemsCount = $this->chapterItemsCount[$chapterId];
            }

            if (isset($this->chapterItemsIds[$chapterId])) {
                $itemsIds = $this->chapterItemsIds[$chapterId];
            } else {
                $this->chapterItemsIds[$chapterId] = ProductItem::query()
                    ->whereNotIn('type', [ProductItemType::Heading, ProductItemType::Chapter])
                    ->where('parent_id', $chapterId)
                    ->whereNotNull('published_at')
                    ->orderBy('order')
                    ->pluck('id')
                    ->toArray();

                $itemsIds = $this->chapterItemsIds[$chapterId];
            }

            $enrollmentLogsCount = EnrollmentLog::query()
                ->where('enrollment_id', $enrollment->id)
                ->where('user_id', $user->id)
                ->whereIn('product_item_id', $itemsIds)
                ->whereNotNull('completed_at')
                ->count();

            EnrollmentLog::query()
                ->where('enrollment_id', $enrollment->id)
                ->where('product_item_id', $chapterId)
                ->where('user_id', $user->id)
                ->updateOrInsert([
                    'enrollment_id' => $enrollment->id,
                    'product_item_id' => $chapterId,
                    'user_id' => $user->id,
                ], [
                    'progress_percent' => PercentageCalculation::twoNumber($enrollmentLogsCount, $itemsCount),
                ]);
        }
    }
}
