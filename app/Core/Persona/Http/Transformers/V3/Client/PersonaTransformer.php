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

namespace App\Core\Persona\Http\Transformers\V3\Client;

use App\Core\Persona\Entities\Persona;
use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Core\Persona\Entities\Persona;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;

class PersonaTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'media',
    ];

    protected array $defaultIncludes = [
        'media',
    ];

    /** You can un-comment fields that want never present:
     * 'is_active',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'is_active',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'is_active',
     * ];*/
    public function includeMedia(Persona $persona): Collection
    {
        $media = $persona->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }
}
