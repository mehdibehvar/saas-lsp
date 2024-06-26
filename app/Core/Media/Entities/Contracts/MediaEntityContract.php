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

namespace App\Core\Media\Entities\Contracts;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

interface MediaEntityContract
{
    public function getFullUrl(string $conversionName = ''): string;

    public function getAvailableFullUrl(array $conversionNames): string;

    public function getCustomProperty(string $propertyName, $default = null): mixed;

    public function getSmallThumbnailAttribute(): string;

    public function getMediumThumbnailAttribute(): string;

    public function getLargeThumbnailAttribute(): string;

    public function getFileExtensionAttribute(): array|string;

    public function user(): BelongsTo;

    public function getFullPathUrlAttribute(): string;

    public function getStreamEmbedScriptAttribute(): ?string;
}
