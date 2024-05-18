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

namespace App\Modules\Shop\DTOs;

class CreateOrUpdateProductDTO
{
    private string $titleFa;

    private string $titleEn;

    private string $slug;

    private string $status;

    private ?int $brandId;

    private int $categoryId;

    private ?string $shortDescription;

    private ?array $longDescription;

    private ?array $recommendedProducts;

    private ?string $uniqueId;

    public static function fromRequest(array $data): self
    {
        $productDTO          = new self();
        $productDTO->titleFa = $data['title_fa'];
        $productDTO->titleEn = $data['title_en'];
        $productDTO->slug    = $data['slug'];
        $productDTO->status  =
            $data['status'] ?? null;
        $productDTO->categoryId =
            $data['category']['id'] ?? null;
        $productDTO->brandId =
            $data['brand']['id']                                                                              ?? null;
        $productDTO->shortDescription    = $data['short_description']                                         ?? null;
        $productDTO->longDescription     = $data['long_description']                                          ?? null;
        $productDTO->uniqueId = $data['unique_id'] ?? null;
        // $productDTO->recommendedProducts =
        // self::filterRecommendedProducts($data['recommended_products'])     ?? null;

        return $productDTO;
    }

    public function getCreationData(): array
    {
        return [
            'title_fa'             => $this->getTitleFa(),
            'title_en'             => $this->getTitleEN(),
            'slug'                 => $this->getSlug(),
            'status'               => $this->getStatus(),
            'brand_id'             => $this->getBrandId(),
            'category_id'          => $this->getCategoryId(),
            'short_description'    => $this->getShortDescription(),
            'long_description'     => $this->getLongDescription(),
            // 'recommended_products' => $this->getRecommendedProducts(),
        ];
    }

    public function getUpdateData(): array
    {
        return [
            'title_fa'             => $this->getTitleFa(),
            'title_en'             => $this->getTitleEN(),
            'slug'                 => $this->getSlug(),
            'status'               => $this->getStatus(),
            'brand_id'             => $this->getBrandId(),
            'category_id'          => $this->getCategoryId(),
            'short_description'    => $this->getShortDescription(),
            'long_description'     => $this->getLongDescription(),
            //  'recommended_products' => $this->getRecommendedProducts(),
        ];
    }

    public function getRecommendedProducts(): ?array
    {
        return $this->recommendedProducts;
    }

    public function getTitleFa(): string
    {
        return $this->titleFa;
    }

    public function getTitleEn(): string
    {
        return $this->titleEn;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getBrandId(): ?int
    {
        return $this->brandId;
    }

    public function getCategoryId(): int
    {
        return $this->categoryId;
    }

    public function getShortDescription(): ?string
    {
        return $this->shortDescription;
    }

    public function getLongDescription(): ?string
    {
        return $this->longDescription['full'];
    }

    public function getUniqueId(): ?string
    {
        return $this->uniqueId;
    }

    public static function filterRecommendedProducts(mixed $recommendedProducts): ?array
    {
        return collect($recommendedProducts)->map(static function ($product) {
            return $product['id'];
        })->toArray();
    }
}
