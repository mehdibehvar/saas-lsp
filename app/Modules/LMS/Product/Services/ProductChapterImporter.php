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

        $newChapters = [];
        $order       = $product->items->max('order');
        foreach ($chapters as $sourceChapter) {
            $data = $this->replicate(
                $sourceChapter,
                $product->id,
                ++$order
            );

            $newChapter = $this->repository->create($data->toArray());

            foreach ($sourceChapter->items as $sourceItem) {
                $data = $this->replicate(
                    $sourceItem,
                    $product->id,
                    ++$order,
                    $newChapter->id
                );
                $newItem = $this->repository->create($data->toArray());

                foreach ($sourceItem->media as $media) {
                    $this->mediaService->copy(
                        new CopyMediaToModelDTO($media->uuid, $newItem->getMorphClass(), $newItem->id)
                    );
                }
            }
            $newChapters[] = $sourceChapter->load([
                'items' => static fn ($query) => $query->withCount('media'),
            ]);
        }

        return $newChapters;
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
