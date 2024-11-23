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

use App\Core\General\Services\VideoStream\VideoStream;
use App\Core\Media\Database\Factories\MediaFactory;
use App\Core\Media\Entities\Contracts\MediaEntityContract;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaConversionEnum;
use App\Core\User\Entities\User;
use App\Models\Contracts\BaseModelContract;
use App\Models\Relations\CustomHasMany;
use App\Models\Relations\CustomHasOne;
use App\Models\Traits\CustomRelations;
use Closure;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaLibrary extends Media implements MediaEntityContract, BaseModelContract
{
    use CustomRelations;
    use SoftDeletes;
    use HasFactory;

    protected $appends = ['full_path_url'];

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

    public function getFullPathUrlAttribute(): string
    {
        $baseURL = config('filesystems.disks.s3.url');
        $bucket = config('filesystems.disks.s3.bucket');
        return "$baseURL/$bucket/{$this->path}";
    }

    public function getNameWithExtensionAttribute(): string
    {
        return $this->name. '.' . $this->file_extension;
    }

    protected function streamEmbedScript(): Attribute
    {
        return Attribute::make(
            get: fn($value) => (new VideoStream())->getVideoPlayerScript($this->attributes['stream_id'])
        );
    }

    protected static function newFactory(): MediaFactory
    {
        return MediaFactory::new();
    }

}
