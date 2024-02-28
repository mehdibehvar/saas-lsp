<?php

declare(strict_types=1);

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
use App\Modules\LMS\Product\Services\ProductItemSortService;
use Illuminate\Console\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class ProductItemSortCommand extends Command
{
    protected $signature = 'product:items-sort
    {product_id? : Id of the product model.}';

    protected $description = 'Sort order items of product';

    private ProgressBar $progressBar;

    public function __construct()
    {
        parent::__construct();

        $this->progressBar = new ProgressBar(new ConsoleOutput());
    }

    public function handle(): void
    {
        $service = resolve(ProductItemSortService::class);

        $productId = $this->argument('product_id');
        $query = Product::query();
        if ($productId) {
            $query->where('id', $productId);
        }
        $this->info("Started process\n");
        $productCount = $query->count();
        $this->progressBar->start($productCount);

        $query->chunkById(100, function ($products) use ($service) {
            foreach ($products as $product) {
                $service->sort($product);
                $this->progressBar->advance();
            }
        });

        $this->progressBar->finish();
        $this->info("\n");
        $this->info("Finished\n");
    }
}
