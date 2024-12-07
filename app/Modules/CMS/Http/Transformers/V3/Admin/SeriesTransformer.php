<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\CMS\Http\Transformers\V3\Admin;

use App\Core\Media\Http\Transformers\V3\Admin\MediaTransformer;
use App\Core\User\Http\Transformers\V3\Admin\UserTransformer;
use App\Modules\CMS\Entities\Series;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class SeriesTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'posts',
        'user',
        'media',
    ];

    public function includePosts(Series $series): Collection
    {
        $posts = $series->posts;

        return $this->collection($posts, new PostTransformer($this->request), 'posts');
    }

    public function includeUser(Series $series): Item
    {
        $user = $series->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }

    public function includeMedia(Series $series): Collection
    {
        $media = $series->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }
}
