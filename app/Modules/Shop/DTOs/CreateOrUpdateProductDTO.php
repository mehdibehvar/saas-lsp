<?php

namespace App\Modules\Shop\DTOs;

use App\Modules\Survey\Enums\SurveyShowType;
use App\Modules\Survey\Enums\SurveyStatus;
use App\Modules\Survey\Enums\SurveyType;
use Illuminate\Support\Carbon;

class CreateOrUpdateProductDTO
{
    private string $title_fa;
    private string $title_en;
    private string $slug;
    private string $status;
    private ?int $brand_id;
    private int $category_id;
    private ?string $short_description;
    private ?string $long_description;
    private ?array $recommended_products;

    public static function fromRequest(array $data): self
    {
        $productDTO = new self();
        $productDTO->title_fa = $data['title_fa'];
        $productDTO->title_en = $data['title_en'];
        $productDTO->slug = $data['slug'];
        $productDTO->status = $data['status'] ?? null;
        $productDTO->category_id = $data['category']['id'] ?? null;
        $productDTO->brand_id = $data['brand']['id'] ?? null;
        $productDTO->short_description = $data['short_description'] ?? null;
        $productDTO->long_description = $data['long_description'] ?? null;
        $productDTO->recommended_products = self::filterRecommendedProducts($data['recommended_products']) ?? null;
        return $productDTO;
    }

    public function getCreationData(): array
    {
        return [
            'title_fa' => $this->getTitleFa(),
            'title_en' => $this->getTitleEN(),
            'slug' => $this->getSlug(),
            'status' => $this->getStatus(),
            'brand_id' => $this->getBrandId(),
            'category_id' => $this->getCategoryId(),
            'short_description' => $this->getShortDescription(),
            'long_description' => $this->getLongDescription(),
            'recommended_products' => $this->getRecommendedProducts(),
        ];
    }

    public function getUpdateData(): array
    {
        return [
            'title_fa' => $this->getTitleFa(),
            'title_en' => $this->getTitleEN(),
            'slug' => $this->getSlug(),
            'status' => $this->getStatus(),
            'brand_id' => $this->getBrandId(),
            'category_id' => $this->getCategoryId(),
            'short_description' => $this->getShortDescription(),
            'long_description' => $this->getLongDescription(),
            'recommended_products' => $this->getRecommendedProducts(),
        ];
    }

    /**
     * @return array|null
     */
    public function getRecommendedProducts(): ?array
    {
        return $this->recommended_products;
    }

    /**
     * @return string
     */
    public function getTitleFa(): string
    {
        return $this->title_fa;
    }

    /**
     * @return string
     */
    public function getTitleEn(): string
    {
        return $this->title_en;
    }

    /**
     * @return string
     */
    public function getSlug(): string
    {
        return $this->slug;
    }

    /**
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }

    /**
     * @return int|null
     */
    public function getBrandId(): ?int
    {
        return $this->brand_id;
    }

    /**
     * @return int
     */
    public function getCategoryId(): int
    {
        return $this->category_id;
    }

    /**
     * @return string|null
     */
    public function getShortDescription(): ?string
    {
        return $this->short_description;
    }

    /**
     * @return string|null
     */
    public function getLongDescription(): ?string
    {
        return $this->long_description;
    }

    public static function filterRecommendedProducts(mixed $recommended_products): ?array
    {
        return collect($recommended_products)->map(function ($product) {
            return $product['id'];
        })->toArray();
    }


}
