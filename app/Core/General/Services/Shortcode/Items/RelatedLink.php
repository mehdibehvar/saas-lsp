<?php

namespace App\Core\General\Services\Shortcode\Items;

use App\Core\General\Contracts\BaseShortcode;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\CMS\Entities\Post;
use Illuminate\Support\Facades\Log;

class RelatedLink extends BaseShortcode
{
    public string $name = 'rlink';

    public function toHml()
    {
        $postId = $this->attributes()['pid'] ?? null;
        if (empty($postId)) {
            return '';
        }

        $post = Post::query()
            ->select('id', 'title', 'slug')
            ->find($postId);
        if (is_null($post)) {
            return '';
        }
        Log::info($postId);

        return WebResponse::viewRender(
            'modules.core.shortcode.related-link',
            compact('post')
        );
    }
}
