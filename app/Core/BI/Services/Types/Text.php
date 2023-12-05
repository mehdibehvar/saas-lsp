<?php

namespace App\Core\BI\Services\Types;

use App\Core\BI\Services\Enums\ColorEnum;

class Text extends BaseType
{
    public function add(string $icon, ColorEnum $color, string $title): self
    {
        $color = $color->toVarName();

        $this->options = compact('icon', 'color', 'title');

        return $this;
    }
}