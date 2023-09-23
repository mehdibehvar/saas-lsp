<?php

namespace App\Modules\LMS\Enrollment\Commands;

use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Services\EnrollmentLogService;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Output\ConsoleOutput;

class ChaptersProgressCommand extends Command
{
    protected $signature = 'product:persist-chapter-progress';

    protected $description = 'Persist all chapters progress data';

    private EnrollmentLogService $enrollmentLogService;
    private $products;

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
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);

        $productId = $this->argument('productId');
        $progressBar->start($this->getCountOfAffectableEnrollments($productId));
        $this->info("\n");

        $this->gatherProducts($productId);

        $this->startCalculation($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("Chapters progress data persisted successfully\n");
    }

    private function gatherProducts(int $productId = null): void
    {
        if (is_null($productId)) {
            Product::query()->orderBy('id')->chunk(100, function ($products) {
                foreach ($products as $product) {
                    $this->products[$product->id] = ProductItem::query()
                        ->where('product_id', $product->id)
                        ->whereNotNull('published_at')
                        ->orderBy('order')
                        ->get();
                }
            });

            return;
        }

        $product = Product::find($productId);

        if (!$product) {
            $this->error('Product does not exists');
        }

        $this->products[$product->id] = ProductItem::query()
            ->where('product_id', $product->id)
            ->whereNotNull('published_at')
            ->orderBy('order')
            ->get();
    }

    public function startCalculation(&$progressBar): void
    {
        foreach ($this->products as $productId => $productItems) {
            Enrollment::query()
                ->with(['user', 'entity'])
                ->where('entity_type', 'lms_products')
                ->where('entity_id', $productId)
                ->whereNull('refunded_at')
                ->chunk(100, function ($enrollments) use ($productItems, $progressBar) {
                    foreach ($enrollments as $enrollment) {
                        foreach ($productItems as $productItem) {
                            $this->enrollmentLogService->logChapterProgress($enrollment->entity, $productItem, $enrollment->user, $enrollment);
                        }

                        $progressBar->advance();
                    }
                });
        }
    }

    private function getCountOfAffectableEnrollments(int $productId = null): int
    {
        if (!$productId) {
            return Enrollment::query()
                ->where('entity_type', 'lms_products')
                ->whereNull('refunded_at')
                ->count();
        }

        return Enrollment::query()
            ->where('entity_type', 'lms_products')
            ->where('entity_id', $productId)
            ->whereNull('refunded_at')
            ->count();
    }
}
