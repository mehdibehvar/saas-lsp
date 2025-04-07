<?php

namespace App\Modules\Marketing\BannerPosition\Http\Transformers\V3\Admin;

use App\Core\Media\Http\Transformers\V3\Admin\MediaTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Marketing\BannerPosition\Entities\BannerPositionSlides;

class BannerPositionSlidesTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'banner_position',
        'media',
    ];

    protected array $additionalFields = [
        'image',
        'banner_show_time'
    ];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
        'id',
        'promotion_position_id',
        'is_active',
    ];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
        'id',
        'promotion_position_id',
        'is_active',
    ];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
        'id',
        'promotion_position_id',
        'is_active',
    ];*/

    public function includeBanenrPosition(BannerPositionSlides $bannerContent): Item
    {
        $position = $bannerContent->bannerPosition;

        return $this->item($position, new BannerPositionTransformer($this->request), 'position');
    }

    public function addImage(BannerPositionSlides $bannerPositionSlides): array
    {
        return $bannerPositionSlides->image;
    }

    public function includeMedia(BannerPositionSlides $bannerPositionSlides): Collection
    {
        $media = $bannerPositionSlides->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }

    public function addBannerShowTime(BannerPositionSlides $bannerPositionSlides): string
    {
        $startsAt = verta($bannerPositionSlides->starts_at);

        if ($bannerPositionSlides->ends_at === null) {
            return "شروع از {$startsAt->format('j %B Y')}";
        }

        $endsAt = verta($bannerPositionSlides->ends_at)->format('j %B');
        return "{$startsAt->format('j %B')} تا {$endsAt}";
    }
}
