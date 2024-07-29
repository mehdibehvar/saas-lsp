<?php

namespace App\Modules\Marketing\PageEditor\Http\Transformers\V3\Client;

use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Marketing\PageEditor\Entities\PageMeta;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;

class PageMetaTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'creator',
		'updater',
		'attachments',
        'media'
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'route_name',
		'meta_key',
		'meta_type',
		'meta_value',
		'created_by',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'route_name',
		'meta_key',
		'meta_type',
		'meta_value',
		'created_by',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'route_name',
		'meta_key',
		'meta_type',
		'meta_value',
		'created_by',
	];*/

    public function includeCreator(PageMeta $pageMeta): Item
    {
        $creator = $pageMeta->creator;

        return $this->item($creator, new SafeUserTransformer($this->request), 'creator');
    }

    public function includeUpdater(PageMeta $pageMeta): Item
    {
        $updater = $pageMeta->updater;

        return $this->item($updater, new SafeUserTransformer($this->request), 'updater');
    }

    public function includeAttachments(PageMeta $pageMeta): Collection
    {
        $attachments = $pageMeta->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

    public function includeMedia(PageMeta $pageMeta): Collection
    {
        $media = $pageMeta->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }

}
