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

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Schema;

class ColumnExistsInTable implements Rule
{
    /**
     * Create a new rule instance.
     */
    private array $blackList = [
        'password',
    ];

    public function __construct(
        private readonly string $tableName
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
        if (!Schema::hasTable($this->tableName)) {
            return false;
        }
        if (!$value) {
            return false;
        }

        $fields       = \is_string($value) ? explode(',', $value) : $value;
        $tableColumns = Schema::getColumnListing($this->tableName);

        if(empty(array_diff($this->blackList, $fields))){
            return false;
        }

        return empty(array_diff($fields, $tableColumns));
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return sprintf('ستون های وارد شده برای جدول %s معتبر نیست', $this->tableName);
    }
}
