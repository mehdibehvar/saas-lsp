<?php

namespace App\Modules\CMS\Http\Transformers\V3\Admin;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\CMS\Entities\Hook;
use App\Core\Term\Http\Transformers\V3\Admin\TermTransformer;
use App\Core\Attachment\Http\Transformers\V3\Admin\AttachmentTransformer;

class HookTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'terms',
        'attachments',
    ];

    protected array $hiddenFieldsInTransformMany = [
//        'id',
//        'slug',
//        'title_fa',
//        'title_en',
//        'description',
		'file',
		'banner',
//        'persona_ids',
//        'status',
    ];

    protected array $hiddenFieldsInTransformOne = [
//        'id',
//        'slug',
//        'title_fa',
//        'title_en',
//        'description',
		'file',
		'banner',
//        'persona_ids',
//        'status',
    ];

    /** You can un-comment fields that want never present:
     * protected array $blackListFields = [
     * 'id',
     * 'slug',
     * 'title_fa',
     * 'title_en',
     * 'description',
     * 'file',
     * 'banner',
     * 'persona_ids',
     * 'status',
     * ];*/

    public function includeTerms(Hook $hook): Collection
    {
        $terms = $hook->terms;

        return $this->collection($terms, new TermTransformer($this->request), 'terms');
    }

    public function includeAttachments(Hook $hook): Collection
    {
        $attachments = $hook->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

}
