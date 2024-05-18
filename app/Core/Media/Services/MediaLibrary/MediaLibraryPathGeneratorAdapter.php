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

namespace App\Core\Media\Services\MediaLibrary;

use App\Services\HashId\Contracts\HashIdService;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\Support\PathGenerator\DefaultPathGenerator;

class MediaLibraryPathGeneratorAdapter extends DefaultPathGenerator
{
    public function __construct(
        private readonly HashIdService $hashIdService
    ) {
    }

    // Get a unique base path for the given media.
    protected function getBasePath(Media $media): string
    {
        $prefix   = config('media-library.prefix', '');
//        dd($media->getKey());
        $mediaKey = $this->hashIdService->encode($media->getKey());

        if ('' !== $prefix) {
            return $prefix . '/' . $mediaKey;
        }

        return $mediaKey;
    }
}
