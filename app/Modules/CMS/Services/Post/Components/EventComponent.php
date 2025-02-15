<?php

declare(strict_types=1);

namespace App\Modules\CMS\Services\Post\Components;

use App\Modules\CMS\DTOs\PostModifyDTO;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Events\Posts\PostCreated;
use App\Modules\CMS\Events\Posts\PostUpdated;
use App\Modules\CMS\Services\Post\Components\Contracts\PostOperationComponentInterface;
use Illuminate\Support\Facades\Event;

/**
 * Handles event dispatching for post operations.
 * 
 * This component is responsible for dispatching appropriate events
 * when posts are created or updated in the system.
 *
 * @package App\Modules\CMS\Services\Post\Components
 * @author Behnam Moradi
 */
class EventComponent implements PostOperationComponentInterface
{
    /**
     * Process post events based on the operation type.
     *
     * Dispatches PostCreated event for new posts and PostUpdated
     * event for existing posts that are being modified.
     *
     * @param PostModifyDTO $dto The data transfer object containing post data
     * @param Post|null $post The post entity to process
     * @return Post The processed post entity
     */
    public function process(PostModifyDTO $dto, ?Post $post = null): Post
    {
        if (!$post) {
            return $post;
        }

        // If the post has no id, it means it's a new post
        if (!$post->exists) {
            Event::dispatch(new PostCreated($post, $dto->getAuthorId(),$dto->getCreatorId()));
        } else {
            // For updates, we can include the original attributes
            Event::dispatch(new PostUpdated($post, $dto->getCreatorId(), $post->getOriginal()));
        }

        return $post;
    }
    
}
