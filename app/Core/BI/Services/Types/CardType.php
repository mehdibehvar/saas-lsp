<?php

namespace App\Core\BI\Services\Types;

use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Enums\IconSizeEnum;

class CardType extends BaseType
{
    public function __construct()
    {
        $this->options = [];
    }

    public function addCard(
        string $title,
        array $subtitles,
        ColorEnum $color,
        string $iconName,
        IconSizeEnum $iconSize = IconSizeEnum::Medium,
        int $smallSize = 3,
        int $largeSize = 6,
        ?string $overlay = null,
    ) {
        $this->options[] = [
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