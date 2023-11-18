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
            'product' => $this->product(),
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
            'page_title' => $this->product->id ? 'ویرایش محصول' : 'افزودن محصول'
        ];
    }

    private function streamingServiceConfig(): array
    {
        return [
            'new_product' => (
                !$this->product->id
                && !$this->product->stream_service
                && !$this->product->use_streaming
                && config('services.video_streaming.api_key')
                && config('services.video_streaming.provider')
            ),
            'streaming_created' => (
                $this->product->use_streaming
                && $this->product->stream_id
            ),
            'null_stream_id' => (
                $this->product->use_streaming
                && !$this->product->stream_id
            ),
            'null_stream_service' => (
                $this->product->id
                && !$this->product->use_streaming
                && !$this->product->stream_id
                && !$this->product->stream_service
                && config('services.video_streaming.api_key')
                && config('services.video_streaming.provider')
            ),
            'true_stream_service_false_use_streaming' => (
                $this->product->id
                && !$this->product->use_streaming
                && $this->product->stream_id
                && $this->product->stream_service
            ),
            'true_stream_service' => (
                $this->product?->use_streaming
                || config('services.video_streaming.provider')
            ),
            'false_stream_service' => (
                !$this->product?->stream_service
                && !$this->product?->use_streaming
                && !config('services.video_streaming.provider')
            )
        ];
    }

    private function product(): array
    {
        return [
            'id' => $this->product->id,
            'type' => $this->product->type,
            'type_in_persian' => $this->product->type?->toPersian(),
            'supertype' => $this->product->supertype,
            'age_range' => $this->product->age_range,
            'support_type' => $this->product->support_type,
            'slug' => $this->product->slug ?? '',
            'title' => $this->product->title ?? '',
            'description' => do_shortcode($this->product->description),
            'stream_service' => $this->product->stream_service,
            'stream_id' => $this->product->stream_id,
            'starts_at' => $this->product->starts_at,
            'starts_at_in_format' => $this->product->starts_at?->format('Y-m-d') ?? '',
            'category_id' => $this->product->category_id,
            'pre_reqs' => $this->product->pre_reqs,
            'tags' => $this->product->tags,
            'gift_products' => $this->product->gift_products,
            'gift_products_ids' => !is_null($this->product->gift_products) ? implode(', ', $this->product->gift_products_ids) : null,
            'mentors' => $this->product->mentors,
            'estimated_time' => $this->product->estimated_time,
            'faculty' => $this->product->faculty,
            'price' => $this->product->price ?? '',
            'max_discount_percent' => $this->product->max_discount_percent,
            'status' => $this->product->status,
            'is_on_sale' => $this->product->is_on_sale,
            'interviewer_ids' => $this->product->interviewer_ids,
            'persona_ids' => $this->product->persona_ids ?? [],
            'free_access' => $this->product->free_access ?? [],
            'required_interview' => $this->product->required_interview,
            'use_streaming' => $this->product->use_streaming,
            'sale_days' => $this->product->sale_days ?? 14,
            'cycle_days' => $this->product->cycle_days,
            'community_id' => $this->product->community_id,
            'creator_id' => $this->product->creator_id,
            'teachers' => [
                'main_teacher' => [
                    'id' => ($this->product->teachers_id[0] ?? ''),
                    'share' => ($this->product->teachers_share[0] ?? '')
                ],
                'second_teacher' => [
                    'id' => ($this->product->teachers_id[1] ?? ''),
                    'share' => ($this->product->teachers_share[1] ?? ''),
                ],
                'third_teacher' => [
                    'id' => ($this->product->teachers_id[2] ?? ''),
                    'share' => ($this->product->teachers_share[2] ?? ''),
                ],
            ],
            'created_at' => $this->product->created_at,
            'updated_at' => $this->product->updated_at,
        ];
    }
}
