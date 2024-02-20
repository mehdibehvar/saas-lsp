<?php

declare(strict_types=1);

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

namespace App\Core\General\Services\CustomSelect\Contracts;

abstract class BaseSelector implements Selector
{
    protected string $prefix;
    protected string $keySeparator;
    protected string $valueSeparator;

    public function __construct()
    {
    }

    public function setPrefix(string $prefix): self
    {
        $this->prefix = $prefix;
        return $this;
    }

    public function setKeySeparator(string $keySeparator): self
    {
        $this->keySeparator = $keySeparator;
        return $this;
    }
    public function setValueSeparator(string $valueSeparator): self
    {
        $this->valueSeparator = $valueSeparator;
        return $this;
    }
}
