<?php

namespace App\Core\Attachment\Http\Transformers\V3\Admin;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Attachment\Entities\Attachment;
use App\Core\User\Http\Transformers\V3\Admin\UserTransformer;
use App\Core\Attachment\Http\Transformers\V3\Admin\HasAttachmentTransformer;

class AttachmentTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'creator',
        'entities',
    ];


    protected array $additionalFields = [
        'full_url'
    ];


    /** You can un-comment fields that want never present:
     * protected array $hiddenFieldsInTransformMany = [
     * 'id',
     * 'size',
     * 'type',
     * 'created_by',
     * ];*/

    /** You can un-comment fields that want never present:
     * protected array $hiddenFieldsInTransformOne = [
     * 'id',
     * 'size',
     * 'type',
     * 'created_by',
     * ];*/

    /** You can un-comment fields that want never present:
     * protected array $blackListFields = [
     * 'id',
     * 'size',
     * 'type',
     * 'created_by',
     * ];*/

    public function addFullUrl(Attachment $attachment)
    {
        return $attachment->full_url;
    }

    public function includeCreator(Attachment $attachment): Item
    {
        $creator = $attachment->creator;

        return $this->item($creator, new UserTransformer($this->request), 'creator');
    }

    public function includeEntities(Attachment $attachment): Collection
    {
        $entities = $attachment->entities;

        return $this->collection($entities, new HasAttachmentTransformer($this->request), 'entities');
    }

}
