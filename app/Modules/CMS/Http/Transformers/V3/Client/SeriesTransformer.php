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

namespace App\Modules\CMS\Http\Transformers\V3\Client;

use App\Core\Media\Http\Resources\MediaResource;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Modules\CMS\Entities\Series;
use App\Transformers\BaseTransformer;

class SeriesTransformer extends BaseTransformer
{
    protected array $availableIncludes = ['media', 'user'];

    public function includeMedia(Series $series): array
    {
        if (!$series->media) {
            return [];
        }

        return MediaResource::collection($series->media)->resolve();
    }

    public function includeUser(Series $series): array
    {
        $user = $series->user;

        return $this->item($user, new SafeUserTransformer($this->request), 'user');
    }
}
