<?php

namespace App\Modules\LMS\Product\Commands;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Events\UpdateChapterAttachmentDurationSum;
use App\Modules\LMS\Product\Events\UpdateProductAttachmentDurationSum;
use App\Modules\LMS\Product\Events\UpdateProductItemAttachmentDurationSum;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class GatherAllProductItemTimeDuration extends Command
{
    protected $signature = 'product:items-duration';

    protected $description = 'Gathers all the items duration and persists it in their payload';

    public function handle()
    {
        $this->info("Started process\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $productCount = DB::table('lms_products')->count();
        $progressBar->start($productCount);
        $this->info("\n");

        $this->start($progressBar);

        $progressBar->finish();
        $this->info("\n");
        $this->info("Finished\n");
    }

    public function start(&$progressBar): void
    {
        DB::table('lms_products')->orderBy('id')->chunk(100, function ($products) use ($progressBar) {

            foreach ($products as $product) {
                $this->calculateTimeDuration($product);

                $progressBar->advance();
            }

        });
    }

    private function calculateTimeDuration($product): void
    {
        ProductItem::query()
            ->where('product_id', $product->id)
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->whereNotNull('published_at')
            ->orderBy('order')
            ->chunk(100, function ($items) {
                foreach ($items as $item) {
                    UpdateProductItemAttachmentDurationSum::dispatch($item);
                }
            });

        $chapters = ProductItem::query()
            ->where('product_id', $product->id)
            ->where('type', ProductItemType::Chapter)
            ->whereNotNull('published_at')
            ->orderBy('order')
            ->get();

        foreach ($chapters as $chapter) {
            UpdateChapterAttachmentDurationSum::dispatch($chapter);
        }


        UpdateProductAttachmentDurationSum::dispatch(Product::find($product->id));
    }
}
