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

namespace App\Validators;

use App\Core\General\Contracts\EntityValidator;

class BaseSortOrderValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'id'       => ['required', 'integer'],
            'newIndex' => ['required', 'integer', 'min:1'],
            'oldIndex' => ['required', 'integer', 'min:1'],
        ];
    }
}
