<?php

namespace App\Modules\LMS\Product\Http\Resources\API\V1;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Http\Transformers\V3\Admin\VideoTransformer;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property-read Product $resource
 */
class ProductSearchResource extends JsonResource
{
    public function toArray($request)
    {
        $meta = $this->resource->meta;

        unset($meta['media_id']);

        return [
            'slug' => $this->resource->slug,
            'title' => $this->resource->title,
            'price' => $this->resource->price,
            'total_duration' => $this->resource->total_attachments_durations,
            // json column TODO: cast to array
            'meta' => $meta,
            'icon_single_color' => $this->resource->icon_single_color,
            'icon_multi_color' => $this->resource->icon_multi_color,
            'banner' => $this->resource->banner,
            'catalogue' => $this->resource->catalogue,
            'intro_video' => $this->transformIntroVideo(),
            // with count relation
            'items_count' => $this->resource->published_items_count_without_chapters_and_headings,
            'main_teacher' => $this->resource->mainTeacherFaculty->first(),
        ];
    }

    public function with($request)
    {
        return [
            'success' => true
        ];
    }

    private function transformIntroVideo(): array
    {
        $introVideo = $this->getFirstMedia(MediaCollectionEnum::VIDEO->value);
        if (!$introVideo) {
            return [];
        }

        $videoTransformer = resolve(VideoTransformer::class);
        return $videoTransformer->transform($introVideo);
    }
}
