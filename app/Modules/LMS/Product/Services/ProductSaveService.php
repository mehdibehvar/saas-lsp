<?php

namespace App\Modules\LMS\Product\Services;

use App\Core\General\Services\VideoStream\VideoStream;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\DTOs\ProductDTO;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductSlug;
use App\Modules\LMS\Product\Enums\ProductStatus;
use App\Modules\LMS\Product\Enums\ProductStreamService;
use App\Modules\LMS\Product\Enums\ProductType;
use App\Modules\LMS\Product\Events\ProductCreated;
use App\Modules\LMS\Product\Events\ProductUpdated;
use Illuminate\Support\Facades\Log;
use Mockery\Exception;

class ProductSaveService
{
    private ?VideoStream $videoStream;
    private ?string $videoStreamServiceProviderSetting;

    public function __construct(private ProductDTO $productDTO, private User $creator)
    {
        $this->videoStreamServiceProviderSetting = (
            !config('services.video_streaming.api_key')
            || !config('services.video_streaming.provider')
        ) ? null : config('services.video_streaming.provider');

        try {
            if($this->videoStreamServiceProviderSetting){
                $this->videoStream = new VideoStream();
            }else{
                $this->videoStream = null;
            }
        } catch (Exception $exception) {
            Log::warning($exception->getMessage());
        }
    }

    public function save(): Product
    {
        if (!is_null($this->productDTO->getProductId()) && $this->productAlreadyExists()) {
            return $this->updateProduct();
        }

        return $this->createProduct();
    }

    private function createProduct(): Product
    {
        $data = $this->prepareData();

        if ($this->videoStream && $data['use_streaming']) {
            $createdChannel = $this->videoStream->createChannel($this->productDTO->getTitle());
            $data['stream_id'] = $createdChannel['data']['id'] ?? null;

            $data['stream_service'] = match(config('services.video_streaming.provider')){
                'kavimo' => ProductStreamService::Kavimo->value,
                'arvan' => ProductStreamService::Arvan->value,
            };
        }

        $createdProduct = Product::query()->create($data);

        event(new ProductCreated($createdProduct, $this->creator));

        return $createdProduct;
    }

    private function updateProduct(): Product
    {
        $data = $this->prepareData();

        $product = Product::query()->find($this->productDTO->getProductId());
        $data['stream_service'] = $product->stream_service;
        $data['stream_id'] = $product->stream_id;

        if($this->videoStream && $product->use_streaming && !$product->stream_id && $data['use_streaming']){
            $createdChannel = $this->videoStream->createChannel($data['title']);
            $data['stream_service'] = ProductStreamService::nameToValue($this->videoStreamServiceProviderSetting);
            $data['stream_id'] = $createdChannel['data']['id'] ?? null;
        }

        if($this->videoStream && !$product->use_streaming && !$product->stream_id && $data['use_streaming']){
            $createdChannel = $this->videoStream->createChannel($data['title']);
            $data['stream_service'] = ProductStreamService::nameToValue($this->videoStreamServiceProviderSetting);
            $data['stream_id'] = $createdChannel['data']['id'] ?? null;
        }

        $product->update($data);

        $updatedProduct = Product::query()->find($this->productDTO->getProductId());

        event(new ProductUpdated($updatedProduct, $this->creator));

        return $updatedProduct;
    }

    private function productAlreadyExists(): bool
    {
        return Product::query()
            ->where('slug', ProductSlug::fromString($this->productDTO->getSlug()))
            ->exists();
    }

    private function prepareData(): array
    {
        return [
            'type' => ProductType::from($this->productDTO->getProductType()),
            'title' => $this->productDTO->getTitle(),
            'slug' => ProductSlug::fromString($this->productDTO->getSlug()),
            'age_range' => $this->productDTO->getAgeRange(),
            'support_type' => $this->productDTO->getSupportType(),
            'supertype' => $this->productDTO->getSupertype(),
            'starts_at' => $this->productDTO->getStartsAt(),
            'category_id' => $this->productDTO->getCategoryId(),
            'pre_reqs' => $this->productDTO->getPreReqs(),
            'tags' => $this->productDTO->getTags(),
            'gift_products' => $this->productDTO->getGiftProducts(),
            'estimated_time' => $this->productDTO->getEstimatedTime(),
            'price' => $this->productDTO->getPrice(),
            'status' => ProductStatus::from($this->productDTO->getStatus()),
            'creator_id' => $this->creator->id,
            'is_on_sale' => $this->productDTO->getIsOnSale(),
            'interviewer_ids' => $this->productDTO->getInterviewerIds(),
            'teachers' => $this->productDTO->getTeachers(),
            'free_access' => $this->productDTO->getFreeAccess(),
            'required_interview' => $this->productDTO->getIsRequiredInterview(),
            'sale_days' => $this->productDTO->getSaleDays(),
            'cycle_days' => $this->productDTO->getCycleDays(),
            'persona_ids' => $this->productDTO->getPersonaIds(),
            'community_id' => $this->productDTO->getCommunityId(),
            'use_streaming' => $this->productDTO->getUseStreaming(),
        ];
    }
}
