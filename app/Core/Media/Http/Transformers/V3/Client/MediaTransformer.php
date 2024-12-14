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

namespace App\Core\Media\Http\Transformers\V3\Client;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Utilities\MediaObjectGenerator;
use App\Core\Media\ValueObjects\MediaLibrary\MediaLibraryValueObject;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;

class MediaTransformer extends BaseTransformer
{
    protected $data = [];

    protected array $valueObjectExcludes = [
        'user',
        'key_name'
    ];

    public function transform($model): array|Collection|null
    {
        $data = MediaObjectGenerator::handleMedia($model)->toArray();

        $this->data = $this->unsetExcludes($data);

        return $this->data;
    }

    public function unsetExcludes(array $data): array
    {
        foreach ($this->valueObjectExcludes as $valueObjectExclude) {
            unset($data[$valueObjectExclude]);
        }

        if (!in_array($data['collection_name'], MediaCollectionEnum::getStreamableCollections()))
        {
            unset($data['stream_id']);
            unset($data['stream_service']);
        }

        return $data;
    }
}
