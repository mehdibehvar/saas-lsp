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

namespace App\Core\Media\Utilities;

class MediaPropertyUtility
{
    private const DEFAULT_RATIO_WIDTH = 16;

    private const DEFAULT_RATIO_HEIGHT = 9;

    public function calculate(int $width, int $height): array
    {
        if ($this->hasInvalidDimensions($width, $height)) {
            return $this->getDefaultDimensions();
        }

        return $this->calculateDimensions($width, $height);
    }

    private function hasInvalidDimensions(int $width, int $height): bool
    {
        return 0 === $width || 0 === $height;
    }

    private function calculateDimensions(int $width, int $height): array
    {
        $ratioFactor = gmp_gcd($width, $height);
        $ratioWidth  = (int) ($width / $ratioFactor);
        $ratioHeight = (int) ($height / $ratioFactor);

        return [
            'width'       => $width,
            'height'      => $height,
            'ratioWidth'  => $ratioWidth,
            'ratioHeight' => $ratioHeight,
            'human'       => $this->getHumanReadable($width, $height, $ratioWidth, $ratioHeight),
        ];
    }

    private function getDefaultDimensions(): array
    {
        return [
            'width'       => 0,
            'height'      => 0,
            'ratioWidth'  => self::DEFAULT_RATIO_WIDTH,
            'ratioHeight' => self::DEFAULT_RATIO_HEIGHT,
            'human'       => $this->getHumanReadable(0, 0),
        ];
    }

    private function getHumanReadable(
        int $width,
        int $height,
        int $ratioWidth = self::DEFAULT_RATIO_WIDTH,
        int $ratioHeight = self::DEFAULT_RATIO_HEIGHT
    ): array {
        return [
            'default' => $this->formatDimensions($width, $height),
            'ratio'   => $this->formatRatio($ratioWidth, $ratioHeight),
        ];
    }

    private function formatDimensions(int $width, int $height): string
    {
        return $width && $height ? "{$width}x{$height}" : '0x0';
    }

    private function formatRatio(int $width, int $height): string
    {
        return "{$width}:{$height}";
    }

    public static function getTypeAndFormat(string $mime_type): array
    {
        if (!str_contains($mime_type, '/')) {
            return ['type' => '', 'format' => ''];
        }

        $parts = explode('/', $mime_type);
        return ['type' => $parts[0], 'format' => $parts[1]];
    }

    public static function getSizeDetails(int $size): array
    {
        return [
            'bytes' => $size,
            'human' => [
                'default' => file_size_human_readable($size),
            ]
        ];
    }
}
