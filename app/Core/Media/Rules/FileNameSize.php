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

namespace App\Core\Media\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Str;

class FileNameSize implements Rule
{
    public function __construct(
        private int $maxSize = 50
    ) {}

    /**
     * Determine if the validation rule passes.
     *
     * @param string $attribute
     * @param mixed  $value
     *
     * @return bool
     */
    public function passes($attribute, $value)
    {
        return Str::length($value->getClientOriginalName()) <= $this->maxSize;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return sprintf('نام فایل نباید بیشتر از %s حرف باشد.', $this->maxSize);
    }
}
