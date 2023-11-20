<?php

namespace App\Core\BI\Services\Types;

use App\Core\BI\Services\Enums\CardTypeEnum;
use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Enums\IconSizeEnum;

class Card extends BaseType
{
    public function addCard(
        string $title,
        array $subtitles,
        ColorEnum $color,
        string $iconName,
        CardTypeEnum $type = CardTypeEnum::Text,
        IconSizeEnum $iconSize = IconSizeEnum::Medium,
        int $smallSize = 3,
        int $largeSize = 6,
        ?string $overlay = null,
    ) {
        $this->options[] = [
            'type' => $type,
            'title' => $title,
            'subtitles' => $subtitles,
            'color' => $color->toCssName(),
            'icon' => [
                'name' => $iconName,
                'size' => $iconSize->value
            ],
            'size' => [
                'small' => $smallSize,
                'large' => $largeSize,
            ],
            'overlay' => $overlay,
        ];

        return $this;
    }
}