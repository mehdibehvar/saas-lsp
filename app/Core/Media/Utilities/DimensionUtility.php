<?php

namespace App\Core\Media\Utilities;

class DimensionUtility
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
        return $width === 0 || $height === 0;
    }

    private function calculateDimensions(int $width, int $height): array
    {
        $ratioFactor = gmp_gcd($width, $height);
        $ratioWidth = (int) ($width / $ratioFactor);
        $ratioHeight = (int) ($height / $ratioFactor);

        return [
            'width' => $width,
            'height' => $height,
            'ratioWidth' => $ratioWidth,
            'ratioHeight' => $ratioHeight,
            'human' => $this->getHumanReadable($width, $height, $ratioWidth, $ratioHeight)
        ];
    }

    private function getDefaultDimensions(): array
    {
        return [
                'width' => 0,
                'height' => 0,
                'ratioWidth' => self::DEFAULT_RATIO_WIDTH,
                'ratioHeight' => self::DEFAULT_RATIO_HEIGHT,
                'human' => $this->getHumanReadable(0, 0)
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
            'ratio' => $this->formatRatio($ratioWidth, $ratioHeight)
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
}
