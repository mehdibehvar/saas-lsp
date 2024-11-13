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

namespace App\Core\BPMS\Services\ManualBulkAction\Strategies\Validations;

use App\Core\User\Entities\User;

class ChangeOwnerTaskValidation extends ValidationInterface
{
    public function rules(): array
    {
        $userTable = (new User())->getTable();

        $rules = [
            'new_owners_id' => ['required', 'array'],
            'new_owners_id.*' => ['required', 'string', "exists:{$userTable},id"],
        ];

        if($this->isStoreRequest) {
            $rules['sure'] = ['required', 'in:true'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'sure' => 'برای انجام این کار لازم است گزینه اطمینان از انجام کار را انتخاب کنید.',
        ];
    }

    public function attributes(): array
    {
        return [
            'new_owners_id' => 'پیگیری کننده جدید',
            'new_owners_id.*' => 'پیگیری کننده جدید',
        ];
    }
}
