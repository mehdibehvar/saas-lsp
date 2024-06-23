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

namespace App\Core\User\Services\Auth\Types;

class InputFieldConfig
{
    public string $label;

    public string $placeholder;

    public ?string $tooltip;

    public function __construct(string $label, string $placeholder, ?string $tooltip = null)
    {
        $this->label       = $label;
        $this->placeholder = $placeholder;
        $this->tooltip     = $tooltip;
    }
}
