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

namespace App\Modules\LMS\Product\Services;

use App\Core\Media\DTOs\CopyMediaToModelDTO;
use App\Core\Media\Entities\MediaLibrary;
use App\Core\Media\Services\Contracts\MediaService;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Repositories\ProductItemRepository;
use Illuminate\Support\Facades\Auth;

class ProductChapterImporter
{
    public function __construct(
        private ProductItemRepository $repository,
        private MediaService $mediaService
    ) {
    }

    public function handle(Product $product, array $chapterIds): array
    {
        $chapters = $this->repository
            ->whereIn('id', $chapterIds)
            ->with('items.media')
            ->get()
        ;

        $newChapterIds = [];
        $order         = $product->items->max('order');
        foreach ($chapters as $chapter) {
            $newChapterIds[] = $this->createNewChapter($chapter, $product->id, $order);
        }

        return $newChapterIds;
    }

    private function createNewChapter(ProductItem $chapter, int $productId, int $order): int
    {
        $data = $this->replicate(
            $chapter,
            $productId,
            ++$order
        );

        $newChapter = $this->repository->create($data->toArray());

        foreach ($chapter->items as $item) {
            $this->createNewItem($item, $productId, $newChapter->id, $order);
        }

        return $newChapter->id;
    }

    private function createNewItem(ProductItem $item, int $productId, int $chapterId, int &$order): void
    {
        $data = $this->replicate(
            $item,
            $productId,
            ++$order,
            $chapterId
        );

        $newItem = $this->repository->create($data->toArray());

        foreach ($item->media as $media) {
            $this->copyMedia($newItem, $media);
        }
    }

    private function copyMedia(ProductItem $item, MediaLibrary $media): void
    {
        $this->mediaService->copy(
            new CopyMediaToModelDTO($media->uuid, $item->getMorphClass(), $item->id)
        );
    }

    private function replicate(ProductItem $productItem, int $productId, int $order, ?int $parentId = null): ProductItem
    {
        return $productItem->replicate()->fill([
            'product_id'    => $productId,
            'parent_id'     => $parentId,
            'order'         => $order,
            'scheduled_for' => null,
            'is_demo'       => false,
            'creator_id'    => Auth::id(),
        ]);
    }
}
