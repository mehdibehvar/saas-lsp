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

namespace App\Modules\LMS\Product\Jobs;

use App\Core\Media\Entities\MediaLibrary;
use App\Core\User\Repositories\UserRepository;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Repositories\ProductItemRepository;
use App\Modules\LMS\Product\Services\ProductItemSortService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Prettus\Repository\Exceptions\RepositoryException;
use Prettus\Validator\Exceptions\ValidatorException;

class ProcessDemoVideosToProductItemsJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    private int $creatorId;

    public function __construct(
        private readonly Product $product
    ) {
        $this->creatorId = $this->getCreatorId();
    }

    /**
     * @throws \Throwable
     */
    public function handle(
        ProductItemSortService $sortService,
    ): void {
        try {
            DB::beginTransaction();

            $introChapter = $this->findOrCreateChapterForProduct();
            $this->createDemoItems($introChapter);
            $sortService->sort($this->product);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();

            throw $e;
        }
    }

    /**
     *  Create demo items for chapter.
     *
     * @param ProductItem $chapter
     * @throws RepositoryException
     * @throws ValidatorException
     */
    private function createDemoItems(ProductItem $chapter): void
    {
        foreach ($this->product->demoItems as $demoItem) {
            $item = resolve(ProductItemRepository::class)
            ->create([
                'product_id'   => $this->product->id,
                'parent_id'    => $chapter->id,
                'type'         => ProductItemType::Video,
                'title'        => "نمونه تدریس دوره {$this->product->title}",
                'description'  => "برای آشنایی با دوره‌ی {$this->product->title} می‌توانید بدون ثبت نام در دوره و به صورت رایگان این جلسه را مشاهده کنید.",
                'is_demo'      => true,
                'creator_id'   => $this->creatorId,
                'published_at' => now(),
            ]);

            $this->assignMediaToProductItem($demoItem, $item);
            $this->applyProductItemSorting($item);
        }
    }

    /**
     * Update media item association.
     */
    private function assignMediaToProductItem(MediaLibrary $mediaItem, ProductItem $productItem): void
    {
        $mediaItem->update([
            'model_type' => (new ProductItem())->getTable(),
            'model_id'   => $productItem->id,
        ]);
    }

    /**
     * Get default creator ID.
     */
    private function getCreatorId(): int
    {
        $user = resolve(UserRepository::class)
            ->where(column: 'email', operator: 'god@loghman.solutions')
            ->firstOrFail()
        ;

        return $user->id;
    }

    /**
     * apply Sort product item after creation.
     */
    private function applyProductItemSorting(ProductItem $productItem): void
    {
        resolve(ProductItemSortService::class)->sort($productItem->product);
    }

    /**
     * Find or create a demo chapter for a product.
     */
    private function findOrCreateChapterForProduct(): ProductItem
    {
        return resolve(ProductItemRepository::class)->createIfNotExist(
            [
                'product_id' => $this->product->id,
                'type'       => ProductItemType::Chapter,
                'title'      => 'معرفی دوره',
            ],
            [
                'description'  => 'معرفی و آشنایی با محتوای دوره',
                'creator_id'   => $this->creatorId,
                'published_at' => now(),
            ]
        );
    }
}
