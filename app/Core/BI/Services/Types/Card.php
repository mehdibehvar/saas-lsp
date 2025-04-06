<?php

namespace App\Core\BI\Services\Types;

use App\Core\BI\Services\Enums\CardTypeEnum;
use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Enums\IconSizeEnum;

class Card extends BaseType
{
    public function addCard(
        string $title,
        array $subtitles = [],
        ColorEnum $color = ColorEnum::Primary,
        string $iconName = 'si-info',
        CardTypeEnum $type = CardTypeEnum::Text,
        IconSizeEnum $iconSize = IconSizeEnum::Medium,
        array $sizes = ['small' => 3, 'large' => 6],
        ?string $overlay = null,
    ): self {
        $this->validateSubtitles($subtitles, $type);

        $normalizedSubtitles = $this->normalizeSubtitles($subtitles, $type);

        $this->options[] = [
            'type' => $type,
            'title' => $title,
            'subtitles' => $normalizedSubtitles,
            'color' => $color->toVarName(),
            'icon' => ['name' => $iconName, 'size' => $iconSize->value],
            'size' => $sizes,
            'overlay' => $overlay,
        ];

        return $this;
    }

    private function validateSubtitles(array $subtitles, CardTypeEnum $type): void
    {
        if (empty($subtitles)) return;

        match ($type) {
            CardTypeEnum::Score => $this->validateSubtitlesAsKeyValue($subtitles, 'string', 'scalar'),
            CardTypeEnum::Text => $this->validateSubtitlesAsList($subtitles, 'scalar'),
            CardTypeEnum::Rate => $this->validateRateSubtitles($subtitles),
            default => throw new \InvalidArgumentException("Unsupported card type: {$type->value}"),
        };
    }

    private function validateSubtitlesAsKeyValue(array $subtitles, string $keyType, string $valueType): void
    {
        if (array_is_list($subtitles)) {
            throw new \InvalidArgumentException("Subtitles must be key-value pairs, not a list.");
        }
        foreach ($subtitles as $key => $value) {
            if (!call_user_func("is_$keyType", $key)) {
                throw new \InvalidArgumentException("Keys must be $keyType. Invalid key: " . json_encode($key));
            }
            if (!call_user_func("is_$valueType", $value)) {
                throw new \InvalidArgumentException("Values must be $valueType. Invalid value for key '$key': " . json_encode($value));
            }
        }
    }

    private function validateSubtitlesAsList(array $subtitles, string $valueType): void
    {
        if (!array_is_list($subtitles)) {
            throw new \InvalidArgumentException("Subtitles must be a numeric list.");
        }
        foreach ($subtitles as $index => $value) {
            if (!call_user_func("is_$valueType", $value)) {
                throw new \InvalidArgumentException("Values must be $valueType. Invalid value at index $index: " . json_encode($value));
            }
        }
    }

    private function validateRateSubtitles(array $subtitles): void
    {
        $this->validateSubtitlesAsList($subtitles, 'numeric');
        foreach ($subtitles as $index => $value) {
            if ($value > 5) {
                throw new \InvalidArgumentException("For Rate type, values must not exceed 5. Invalid value at index $index: $value");
            }
        }
    }

    private function normalizeSubtitles(array $subtitles, CardTypeEnum $type): array
    {
        $normalized = [];

        if (empty($subtitles)) {
            return $normalized;
        }

        foreach ($subtitles as $key => $value) {
            if ($type === CardTypeEnum::Score) {
                $normalized[] = [
                    'title' => (string)$key,
                    'value' => $value,
                ];
            } else {
                $normalized[] = ['value' => $value];
            }
        }

        return $normalized;
    }
}