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

namespace App\Modules\LMS\Product\Services\CertificationAction\Strategies\Validations;

abstract class AbstractValidation
{
    protected bool $isStore = false;

    public function __construct()
    {
    }

    public abstract function rules(): array;

    public abstract function messages(): array;

    public abstract function attributes(): array;

    public function isStore(): self
    {
        $this->isStore = true;

        return $this;
    }
}
