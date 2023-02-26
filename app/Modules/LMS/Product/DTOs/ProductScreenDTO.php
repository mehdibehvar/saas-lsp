<?php

namespace App\Modules\LMS\Product\DTOs;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Subscription;
use App\Modules\LMS\Entities\UserItem\UserItem;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;

class ProductScreenDTO
{
    private User $user;
    private Product $product;
    private ProductItem $productItem;
    private Subscription $enrollment;
    private UserItem $userItem;
    private array $chapters;
    private array $stats;
    private string $userToken;
    private bool $isIndexProduct;

    public static function fromController(array $data): self
    {
        $productScreenDTO = new self();

        $productScreenDTO->user = $data['user'];
        $productScreenDTO->product = $data['product'];
        $productScreenDTO->productItem = $data['productItem'];
        $productScreenDTO->enrollment = $data['enrollment'];
        $productScreenDTO->userItem = $data['userItem'];
        $productScreenDTO->chapters = $data['chapters'];
        $productScreenDTO->stats = $data['stats'];
        $productScreenDTO->userToken = $data['userToken'];
        $productScreenDTO->isIndexProduct = $data['isIndexProduct'];

        return $productScreenDTO;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getProduct(): Product
    {
        return $this->product;
    }

    public function getProductItem(): ProductItem
    {
        return $this->productItem;
    }

    public function getEnrollment(): Subscription
    {
        return $this->enrollment;
    }

    public function getUserItem(): UserItem
    {
        return $this->userItem;
    }

    public function getChapters(): array
    {
        return $this->chapters;
    }

    public function getStats(): array
    {
        return $this->stats;
    }

    public function getUserToken(): string
    {
        return $this->userToken;
    }

    public function isIndexProduct(): bool
    {
        return $this->isIndexProduct;
    }
}
