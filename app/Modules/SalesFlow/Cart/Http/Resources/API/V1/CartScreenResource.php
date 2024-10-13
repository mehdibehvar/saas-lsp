<?php

namespace App\Modules\SalesFlow\Cart\Http\Resources\API\V1;

use App\Core\Media\DTOs\LoadMediaCollectionDTO;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Models\BaseModel;
use App\Core\Attribute\Http\Resources\Api\V1\AttributeResource;
use App\Core\Attribute\Http\Resources\Api\V1\AttributeValueResource;
use App\Core\GalleryImage\Http\Resources\Api\V1\GalleryImageResource;
use Illuminate\Http\Resources\Json\JsonResource;

class CartScreenResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'total_price' => $this->total_price,
            'final_price' => $this->final_price,
            'items_count' => $this->items_count,
            'status' => $this->status,
            'coupon' => $this->whenLoaded('coupon', fn () => [
                'id' => $this->coupon->id,
                'label' => $this->coupon->label,
            ], null),
            'items' => $this->getItems()
        ];
    }

    private function getItems()
    {
        $items = collect([]);
        if ($this->relationLoaded('shopProductItems')) {
            $items = $this->shopProductItems;
        } elseif ($this->relationLoaded('lmsProductItems')) {
            $items = $this->lmsProductItems;
        } elseif ($this->relationLoaded('hlmsCourseItems')) {
            $items = $this->hlmsCourseItems;
        }
        return $items->map(function ($item) {
            return [
                'id' => $item->id,
                'price' => $item->price,
                'final_price' => $item->final_price,
                'total_price' => $item->final_price * $item->quantity,
                'quantity' => $item->quantity,
                'entity_type' => $item->entity_type,
                'entity_id' => $item->entity_id,
                'entity' => $this->getEntityData($item),
                'coupon' => $item->relationLoaded('coupon') && ! empty($item->coupon) ? [
                    'id' => $item->coupon->id,
                    'label' => $item->coupon->label,
                ] : null,
                'variant' => $this->getVariantData($item),
                'additive' => $item->relationLoaded('additive') ? $item->additive?->data : []
            ];
        });
    }

    private function getEntityData(BaseModel $item): ?array
    {
        /** @var MediaService $mediaService */
        $mediaService = resolve(MediaService::class);
        if (! $item->relationLoaded('entity') || empty($item->entity)) {
            return null;
        }
        return match ($item->entity_type) {
            'lms_products' => [
                'id' => $item->entity->id,
                'slug' => $item->entity->slug,
                'title' => $item->entity->title,
                'price' => $item->entity->price,
                'meta' => $item->entity->meta,
                'items_count' => $item->entity->items_count,
                'banner' => MediaTransformUtility::handle($item->entity, MediaCollectionEnum::BANNER, MediaTransformTypeEnum::IMAGE),
                'icon_single_color' => MediaTransformUtility::handle($item->entity, MediaCollectionEnum::ICON, MediaTransformTypeEnum::IMAGE),
                'icon_multi_color' => MediaTransformUtility::handle($item->entity, MediaCollectionEnum::ICON_MULTIPLE_COLOR, MediaTransformTypeEnum::IMAGE),
            ],
            'shop_products' => [
                'id' => $item->entity->id,
                'category_id' => $item->entity->category_id,
                'brand_id' => $item->entity->brand_id,
                'title_fa' => $item->entity->title_fa,
                'title_en' => $item->entity->title_en,
                'status' => $item->entity->status,
                'short_description' => $item->entity->short_description,
                'long_description' => $item->entity->long_description,
                'main_image' => $item->entity?->main_image ?? [],
                'images' => $item->entity->relationLoaded('media') && ! empty($item->entity->media) ?
                    $mediaService->loadMediaCollection(new LoadMediaCollectionDTO(
                        entityType: $item->entity->getMorphClass(),
                        entityId: $item->entity->id,
                        collectionName: MediaCollectionEnum::IMAGES->value
                    ))->toArray() : []
//                'images' => $item->entity->relationLoaded('images') && ! empty($item->entity->images) ?
//                    GalleryImageResource::collection($item->entity->images) : []
            ],
            //TODO refactor this section and pass custom data.
            'hlms_courses' => $item->toArray()
        };
    }

    private function getVariantData(BaseModel $item): ?array
    {
        if (! $item->relationLoaded('variant') || empty($item->variant)) {
            return null;
        }
        return [
            'id' => $item->variant->id,
            'product_id' => $item->variant->product_id,
            'attribute_id' => $item->variant->attribute_id,
            'attribute_value_id' => $item->variant->attribute_value_id,
            'price' => $item->variant->price,
            'price_percent' => $item->variant->price_percent,
            'inventory' => $item->variant->inventory,
            'min_buy'=> $item->variant->min_buy,
            'max_buy'=> $item->variant->max_buy,
            'attribute' => $item->variant->relationLoaded('attribute') && ! empty($item->variant->attribute) ?
                new AttributeResource($item->variant->attribute) : null,
            'value' => $item->variant->relationLoaded('value') && ! empty($item->variant->value) ?
                new AttributeValueResource($item->variant->value) : null
        ];
    }

    public function with($request)
    {
        return [
            'success' => true
        ];
    }
}
