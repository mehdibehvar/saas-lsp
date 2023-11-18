<?php

namespace App\Modules\LMS\Product\Http\Resources;

use App\Http\Resources\BaseResourceTransformer;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Enums\ProductAccessType;
use App\Modules\LMS\Product\Enums\ProductAgeRange;
use App\Modules\LMS\Product\Enums\ProductCycleDays;
use App\Modules\LMS\Product\Enums\ProductEstimatedTime;
use App\Modules\LMS\Product\Enums\ProductStatus;
use App\Modules\LMS\Product\Enums\ProductStreamService;
use App\Modules\LMS\Product\Enums\ProductSupportType;
use App\Modules\LMS\Product\Enums\ProductType;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class AddAndEditProductFormResourceTransformer extends BaseResourceTransformer
{
    public function __construct(
        protected Request   $request,
        private Product     $product,
        private ?Collection $productSuperTypeSetting,
        private ?Collection $categories,
        private ?Collection $tags,
        private ?Collection $careerPositions,
        private ?Collection $personas,
        private ?array      $productCategories,
        private ?array      $productTags,
        private ?Collection $interviewers,
        private ?Collection $teachers,
        private ?Collection $communities
    )
    {
        parent::__construct($request, $product);
    }

    public function transform(): array
    {
        return [
            'product' => $this->product,
            'productSuperTypeSetting' => $this->productSuperTypeSetting,
            'productTypes' => ProductType::persianList(),
            'accessTypes' => ProductAccessType::persianList(),
            'productStatuses' => ProductStatus::persianList(),
            'ageRange' => ProductAgeRange::persianList(),
            'supportType' => ProductSupportType::persianList(),
            'categories' => $this->categories,
            'tags' => $this->tags,
            'careerPositions' => $this->careerPositions,
            'productStreamService' => ProductStreamService::persianList(),
            'productCycleDays' => ProductCycleDays::persianList(),
            'estimatedTime' => ProductEstimatedTime::persianList(),
            'isEdit' => str_contains($this->request->getUri(), 'edit'),
            'personas' => $this->personas,
            'settingStreamService' => config('services.video_streaming.provider'),
            'productCategories' => $this->productCategories,
            'productTags' => $this->productTags,
            'interviewers' => $this->interviewers,
            'teachers' => $this->teachers,
            'communities' => $this->communities,
            'streaming_service_config' => $this->streamingServiceConfig(),
        ];
    }

    private function streamingServiceConfig(): array
    {
        return [
            'show_if_user_wants_to_create_new_product' => (
                !$this->product->id
                && !$this->product->stream_service
                && !$this->product->use_streaming
                && config('services.video_streaming.api_key')
                && config('services.video_streaming.provider')
            ),
            'show_if_product_has_already_streaming_service_and_id' => (
                $this->product->use_streaming
                && $this->product->stream_id
            ),
            'show_if_use_streaming_is_true_but_stream_id_is_not_created' => (
                $this->product->use_streaming
                && !$this->product->stream_id
            ),
            'show_if_streaming_service_is_set_but_product_does_not_have_any_streaming' => (
                $this->product->id
                && !$this->product->use_streaming
                && !$this->product->stream_id
                && !$this->product->stream_service
                && config('services.video_streaming.api_key')
                && config('services.video_streaming.provider')
            ),
            'show_if_product_has_streaming_service_but_use_streaming_is_false' => (
                $this->product->id
                && !$this->product->use_streaming
                && $this->product->stream_id
                && $this->product->stream_service
            ),
            'check_if_use_streaming_and_streaming_service_is_set' => (
                $this->product?->use_streaming
                || config('services.video_streaming.provider')
            ),
            'check_if_use_streaming_and_service_streaming_is_not_set' => (
                !$this->product?->stream_service
                && !$this->product?->use_streaming
                && !config('services.video_streaming.provider')
            )
        ];
    }
}
