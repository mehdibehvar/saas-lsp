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

class AuthField
{
    public string $name;

    public array $validation;

    public AuthFieldConfig $configs;

    public function __construct(string $name, array $validation, AuthFieldConfig $configs)
    {
        $this->name       = $name;
        $this->validation = $validation;
        $this->configs    = $configs;
    }
}
