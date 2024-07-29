<?php

namespace App\Modules\Marketing\PromotionPosition\Http\Transformers\V3\Client;

use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Marketing\PromotionPosition\Entities\BannerContent;
use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;

class BannerContentTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'position',
		'desktopImage',
		'mobileImage',
		'attachments',
        'media'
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

    public function includePosition(BannerContent $bannerContent): Item
    {
        $position = $bannerContent->position;

        return $this->item($position, new PromotionPositionTransformer($this->request), 'position');
    }

    public function includeDesktopImage(BannerContent $bannerContent): Item
    {
        $desktopImage = $bannerContent->desktopImage;

        return $this->item($desktopImage, new AttachmentTransformer($this->request), 'desktopImage');
    }

    public function includeMobileImage(BannerContent $bannerContent): Item
    {
        $mobileImage = $bannerContent->mobileImage;

        return $this->item($mobileImage, new AttachmentTransformer($this->request), 'mobileImage');
    }

    public function includeAttachments(BannerContent $bannerContent): Collection
    {
        $attachments = $bannerContent->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

    public function includeMedia(BannerContent $bannerContent): Collection
    {
        $media = $bannerContent->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }

}
