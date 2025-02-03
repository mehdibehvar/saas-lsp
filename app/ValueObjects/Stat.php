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

namespace App\ValueObjects;

use App\Core\Media\Entities\Contracts\MediaEntityContract;
use App\Core\Media\Enums\MediaDefaultsEnum;
use App\Core\Media\Utilities\MediaDefaultReplacement;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Exceptions\StatsException;

class Stat
{
    private const ALLOWED_TYPES = ['string', 'integer', 'bool', 'array'];

    private const DISALLOWED_TYPES = ['object'];

    private string $key;

    private mixed $value;
    private array $iconData;

    /**
     * @throws StatsException
     */
    public function __construct(
        string $key,
        mixed $value,
        ?MediaEntityContract $icon = null
    ){
        $this->validateValueType($value);
        $this->key   = $key;
        $this->value = $value;

        $this->iconData = $this->initializeIcon($icon);
    }

    /**
     * @return string
     */
    public function getKey(): string
    {
        return $this->key;
    }

    /**
     * @return mixed
     */
    public function getValue(): mixed
    {
        return $this->value;
    }

    /**
     * @return array
     */
    public function getIcon(): array
    {
        return $this->iconData;
    }

    /**
     * @return string
     */
    public function getId(): string
    {
        return md5($this->key);
    }

    /**
     * @param mixed $value
     * @throws StatsException
     */
    private function validateValueType(mixed $value): void
    {
        $type = \gettype($value);

        if (\in_array($type, self::DISALLOWED_TYPES, true)) {
            throw StatsException::invalidStatType($type);
        }

        if (!\in_array($type, self::ALLOWED_TYPES, true)) {
            throw StatsException::invalidStatType($type);
        }
    }

    /**
     * @param MediaEntityContract|null $icon
     * @return array
     */
    private function initializeIcon(MediaEntityContract $icon = null): array
    {
        return $icon
            ? MediaTransformUtility::transformSingleMedia($icon)
            : MediaDefaultReplacement::handleDefaultMedia(
                self::getDefaultIcon()
            )->toArray();
    }

    /**
     * @return string
     */
    public static function getDefaultIcon(): string
    {
        return MediaDefaultsEnum::IMAGE1280x720->value;
    }
}
