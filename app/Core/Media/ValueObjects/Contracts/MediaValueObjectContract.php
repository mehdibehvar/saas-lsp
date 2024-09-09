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

namespace App\Core\Media\ValueObjects\Contracts;

use App\Core\Media\Enums\MediaStatusEnum;
use Illuminate\Support\Collection;

interface MediaValueObjectContract
{
    public function getId(): string;

    //    public function getFilename(): string;

    public function getCollectionName(): string;

    public function getUrl(): string;

    public function getTitle(): ?string;

    public function getStreamId(): ?string;

    public function getStreamService(): ?string;

    public function getKeyName(): ?string;

    public function getUser(): array;

    public function getStatus(): MediaStatusEnum;

    public function getOriginalName(): ?string;

    public function getMimeType(): string;

    public function getExtension(): string;

    public function getSize(): int|string;

    public function getHumanReadableSize(): string;

    public function getMetaData(): MediaMetaDataValueObjectContract;

    public function toArray(): array;

    public function toCollection(): Collection;
}
