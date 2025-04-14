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
    private Collection $productSuperTypeSetting;
    private Collection $categories;
    private Collection $tags;
    private Collection $careerPositions;
    private Collection $personas;
    private array $productCategories;
    private array $productTags;
    private Collection $interviewers;
    private Collection $teachers;
    private Collection $communities;
    private Collection $products;
    private array $landingTypes;

    public function __construct(
        protected Request $request,
        private Product   $product,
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
            'streaming_config' => $this->streamingServiceConfig(),
            'page_title' => $this->product->id ? 'ویرایش محصول' : 'افزودن محصول',
            'products' => $this->products,
            'landingTypes' => $this->landingTypes,
        ];
    }

    public function setProductSuperTypeSetting(Collection $productSuperTypeSetting): void
    {
        $this->productSuperTypeSetting = $productSuperTypeSetting;
    }

    public function setCategories(Collection $categories): void
    {
        $this->categories = $categories;
    }

    public function setTags(Collection $tags): void
    {
        $this->tags = $tags;
    }

    public function setCareerPositions(Collection $careerPositions): void
    {
        $this->careerPositions = $careerPositions;
    }

    public function setPersonas(Collection $personas): void
    {
        $this->personas = $personas;
    }

    public function setProductCategories(array $productCategories): void
    {
        $this->productCategories = $productCategories;
    }

    public function setProductTags(array $productTags): void
    {
        $this->productTags = $productTags;
    }

    public function setInterviewers(Collection $interviewers): void
    {
        $this->interviewers = $interviewers;
    }

    public function setTeachers(Collection $teachers): void
    {
        $this->teachers = $teachers;
    }

    public function setCommunities(Collection $communities): void
    {
        $this->communities = $communities;
    }

    public function setProducts(Collection $products): void
    {
        $this->products = $products;
    }

    public function setLandingTypes(array $landingTypes): void
    {
        $this->landingTypes = $landingTypes;
    }

    private function streamingServiceConfig(): array
    {
        $streamingService = [
            'product' => [
                'new' => false,
                'exists' => false,
            ],
            'stream_id' => false,
            'stream_service' => [
                'null' => false,
                'false_use_streaming' => false,
                'real_info' => false,
                'default_info' => false,
            ],
        ];

        $streamingService['product']['new'] = (
            !$this->product->id
            && !$this->product->stream_service
            && !$this->product->use_streaming
            && config('services.video_streaming.api_key')
            && config('services.video_streaming.provider')
        );

        $streamingService['product']['exists'] = (
            $this->product->use_streaming
            && $this->product->stream_id
        );

        $streamingService['stream_id'] = (
            $this->product->use_streaming
            && !$this->product->stream_id
        );

        $streamingService['stream_service']['null'] = (
            $this->product->id
            && !$this->product->use_streaming
            && !$this->product->stream_id
            && !$this->product->stream_service
            && config('services.video_streaming.api_key')
            && config('services.video_streaming.provider')
        );

        $streamingService['stream_service']['false_use_streaming'] = (
            $this->product->id
            && !$this->product->use_streaming
            && $this->product->stream_id
            && $this->product->stream_service
        );

        $streamingService['stream_service']['real_info'] = (
            $this->product?->use_streaming
            || config('services.video_streaming.provider')
        );

        $streamingService['stream_service']['default_info'] = (
            !$this->product?->stream_service
            && !$this->product?->use_streaming
            && !config('services.video_streaming.provider')
        );


        return $streamingService;
    }

    private function product(): array
    {
        $faculty = [];
        foreach ($this->product->userFaculty as $userFaculty) {
            $faculty[] = [
                'id' => $userFaculty->id,
                'name' => $userFaculty->full_name,
                'type' => $userFaculty->pivot->type,
                'level' => $userFaculty->pivot->level,
                'share' => $userFaculty->pivot->share,
                'is_main' => $userFaculty->pivot->is_main
            ];
        }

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
            'starts_at_in_format' => $this->product->starts_at?->format('Y-m-d H:i:s') ?? '',
            'category_id' => $this->product->category_id,
            'pre_reqs' => $this->product->pre_reqs,
            'tags' => $this->product->tags,
            'gift_products' => $this->product->gift_products,
            'gift_products_ids' => !is_null($this->product->gift_products) ? implode(', ', $this->product->gift_products_ids) : null,
            'estimated_time' => $this->product->estimated_time,
            'duration_hours' => $this->product->duration_hours,
            'price' => $this->product->price ?? '',
            'max_discount_percent' => $this->product->max_discount_percent,
            'status' => $this->product->status,
            'is_on_sale' => $this->product->is_on_sale,
            'dont_list' => $this->product->dont_list,
            'interviewer_ids' => $this->product->interviewer_ids,
            'persona_ids' => $this->product->persona_ids ?? [],
            'free_access' => $this->product->free_access ?? [],
            'required_interview' => $this->product->required_interview,
            'required_adviser' => $this->product->required_adviser,
            'use_streaming' => $this->product->use_streaming,
            'sale_days' => $this->product->sale_days ?? config('product.default_product_sale_days'),
            'cycle_days' => $this->product->cycle_days,
            'community_id' => $this->product->community_id,
            'creator_id' => $this->product->creator_id,
            'faculty' => $faculty,
            'custom_landing' => $this->product->custom_landing,
            'landing_type' => $this->product->landing_type,
            'external_screen_url' => $this->product->external_screen_url,
            'created_at' => $this->product->created_at,
            'updated_at' => $this->product->updated_at,
        ];
    }
}
