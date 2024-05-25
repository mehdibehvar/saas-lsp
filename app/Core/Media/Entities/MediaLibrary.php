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

namespace App\Core\Media\Entities;

use App\Core\Media\Entities\Contracts\MediaEntityContract;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaConversionEnum;
use App\Core\User\Entities\User;
use App\Models\Contracts\BaseModelContract;
use App\Models\Relations\CustomHasMany;
use App\Models\Relations\CustomHasOne;
use App\Models\Traits\CustomRelations;
use Closure;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaLibrary extends Media implements MediaEntityContract, BaseModelContract
{
    use CustomRelations;

    public function getSmallThumbnailAttribute(): string
    {
        return $this->getAvailableFullUrl([
            MediaConversionEnum::SMALL_THUMBNAIL->value,
            MediaCollectionEnum::from($this->collection_name)->value,
        ]);
    }

    public function getMediumThumbnailAttribute(): string
    {
        return $this->getAvailableFullUrl([
            MediaConversionEnum::MEDIUM_THUMBNAIL->value,
            MediaCollectionEnum::from($this->collection_name)->value,
        ]);
    }

    public function getLargeThumbnailAttribute(): string
    {
        return $this->getAvailableFullUrl([
            MediaConversionEnum::LARGE_THUMBNAIL->value,
            MediaCollectionEnum::from($this->collection_name)->value,
        ]);
    }

    public function getFileExtensionAttribute(): array|string
    {
        return pathinfo($this->getPath(), PATHINFO_EXTENSION);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function customHasOne($related, Closure $baseConstraints, string $localKey = null, string $foreignKey = null): CustomHasOne
    {
        // TODO: Implement customHasOne() method.
    }

    public function customHasMany($related, Closure $baseConstraints, string $localKey = null, string $foreignKey = null): CustomHasMany
    {
        // TODO: Implement customHasMany() method.
    }
}
