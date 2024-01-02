<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\LMS\Product\Commands;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Jobs\UpdateChapterDurationJob;
use App\Modules\LMS\Product\Jobs\UpdateProductDurationJob;
use App\Modules\LMS\Product\Jobs\UpdateVideoDurationJob;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class GatherAllProductItemTimeDuration extends Command
{
    protected $signature = 'product:items-duration';

    protected $description = 'Gathers all the items duration and persists it in their payload';

    private ProgressBar $progressBar;

    public function __construct()
    {
        parent::__construct();

        $this->progressBar = new ProgressBar(new ConsoleOutput());
    }

    public function handle(): void
    {
        $this->info("Started process\n");
        $productCount = DB::table('lms_products')->count();
        $this->progressBar->start($productCount);

        $this->start();

        $this->progressBar->finish();
        $this->info("\n");
        $this->info("Finished\n");
    }

    public function start(): void
    {
        Product::query()
            ->chunkById(100, function ($products): void {
                foreach ($products as $product) {
                    $this->calculateTimeDuration($product);
                    $this->progressBar->advance();
                }
            })
        ;
    }

    private function calculateTimeDuration(Product $product): void
    {
        ProductItem::query()
            ->where('product_id', $product->id)
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->whereNotNull('published_at')
            ->chunkById(100, static function ($items): void {
                foreach ($items as $item) {
                    UpdateVideoDurationJob::dispatch($item);
                }
            })
        ;

        $chapters = ProductItem::query()
            ->where('product_id', $product->id)
            ->where('type', ProductItemType::Chapter)
            ->whereNotNull('published_at')
            ->orderBy('order')
            ->get()
        ;

        foreach ($chapters as $chapter) {
            UpdateChapterDurationJob::dispatch($chapter);
        }

        UpdateProductDurationJob::dispatch($product);
    }
}
