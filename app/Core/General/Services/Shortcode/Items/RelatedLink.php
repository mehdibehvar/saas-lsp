<?php

namespace App\Core\General\Services\Shortcode\Items;

use App\Core\General\Contracts\BaseShortcode;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\General\Utilities\UrlParser;
use App\Modules\CMS\Entities\Post;

class RelatedLink extends BaseShortcode
{
    public string $name = 'rlink';

    public function toHml()
    {
        $postId = $this->attributes()['pid'] ?? null;
        if (empty($postId)) {
            return '';
        }

        /** @var null|Post $post */
        $post = Post::query()
            ->select('id', 'title', 'slug', 'wp_slug')
            ->find($postId);
        if (is_null($post)) {
            return '';
        }
        $title = $post->title;
        $url = UrlParser::parse($post, setting('post_url_variabled'));

        return WebResponse::viewRender(
            'modules.core.shortcode.related-link',
            compact('title', 'url')
        );
    }


}
