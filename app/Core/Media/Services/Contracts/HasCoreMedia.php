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

namespace App\Core\Media\Services\Contracts;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Services\MediaLibrary\MediaCustomRule;
use App\Models\Contracts\HasOwnerKey;
use Spatie\MediaLibrary\HasMedia;

/**
 *  📘 Usage documentation:
 *  See `docs/Infrastructure/media-entity.md`
 *
 * @author Mohammadrasoul Asghari
 */
interface HasCoreMedia extends HasMedia, HasOwnerKey
{
    public function getModuleName(): string;

    public function getMediaDefaultReplacements(): array;

    public function getMediaCustomRule(MediaCollectionEnum $collectionEnum): ?MediaCustomRule;
}
