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
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Jobs\UpdateVideoDurationJob;
use App\Modules\LMS\Product\Services\ProductItemSortService;
use Illuminate\Console\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class ProductItemUpdateDurationCommand extends Command
{
    protected $signature = 'product:update-duration';

    protected $description = 'Update video duration items of product';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle(): void
    {
        $productItems = ProductItem::all();

        $this->withProgressBar($productItems, function ($product) {
            $this->updateProductDuration($product);
        });
    }

    private function updateProductDuration(ProductItem $product): void
    {
        UpdateVideoDurationJob::dispatch($product);
    }
}
