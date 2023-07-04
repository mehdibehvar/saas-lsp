<?php

namespace App\Modules\CMS\Http\Resources;

use App\Core\User\Facades\UserService;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return array_merge(
            $this->resource->toArray(),
            [
                'content' => do_shortcode($this->content),
                'mainCategory' => $this->mainCategory,
                'readingTime' => $this->readingTime,
                'commentsCount' => $this->comments->count(),
                'comments' => $this->commentsWithChildren,
                'author' => UserService::find($this->author_id ?? 0),
                'is_featured' => $this->is_featured,
                'views' => $this->views,
                'likes' => $this->likes,
                'dislikes' => $this->dislikes,
                'rates' => $this->rates,
                'attachments' => $this->postAttachments,
            ]
        );
    }
}
