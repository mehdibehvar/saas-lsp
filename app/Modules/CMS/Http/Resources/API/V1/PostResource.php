<?php

namespace App\Modules\CMS\Http\Resources\API\V1;

use App\Core\Comment\Enums\CommentStatus;
use App\Core\RelatedEntity\Entities\RelatedEntity;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Core\User\Utilities\AvatarUtility;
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
                'mainCategory' => $this->mainCategory,
                'readingTime' => $this->readingTime,
                'commentsCount' => $this->comments_count,
                'comments' => $this->comments,
                'author' => $this->author(),
                'is_featured' => $this->is_featured,
                'views' => $this->views,
                'likes' => $this->likes,
                'dislikes' => $this->dislikes,
                'rates' => $this->rates,
                'attachments' => $this->postAttachments,
                'related_posts' => $this->related_posts,
            ]
        );
    }

    private function author(): ?User
    {
        if($this->user){
            $this->user->avatar_url = AvatarUtility::user($this->user);
        }

        return $this->user;
    }
}
