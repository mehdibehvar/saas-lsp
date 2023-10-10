<?php

namespace App\Modules\CMS\Http\Resources\API\V1;

use App\Core\Comment\Enums\CommentStatus;
use App\Core\RelatedEntity\Entities\RelatedEntity;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        return array_merge(
            $this->resource->toArray(),
            [
                'content' => is_null($this->content) ? '' : do_shortcode($this->content),
                'mainCategory' => $this->mainCategories()->first(),
                'readingTime' => $this->readingTime,
                'commentsCount' => $this->comments->where('status', CommentStatus::Approved->value)->count(),
                'comments' => $this->commentsWithChildren,
                'author' => UserService::find($this->author_id ?? 0),
                'is_featured' => $this->is_featured,
                'views' => $this->views,
                'likes' => $this->likes,
                'dislikes' => $this->dislikes,
                'rates' => $this->rates,
                'attachments' => $this->postAttachments,
                'related_posts' => $this->getRelatedEntities($this->id),
            ]
        );
    }

    private function getRelatedEntities($postId)
    {
        return RelatedEntity::query()
            ->where('entity_type', 'cms_posts')
            ->where('entity_id', $postId)
            ->first()
            ?->related_entities_objects['post'];
    }
}
