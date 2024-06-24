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

class AuthFieldConfig
{
    public string $placeholder;

    public string $label;

    public int $min;

    public int $max;

    public array $styles;

    public string $tooltip;

    public bool $require = false;

    public function __construct(string $placeholder, string $label)
    {
        $this->placeholder = $placeholder;
        $this->label       = $label;
    }
}
