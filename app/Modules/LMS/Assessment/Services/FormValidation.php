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

namespace App\Modules\LMS\Assessment\Services;

use App\Core\General\Utilities\CustomValidator;
use App\Exceptions\LSPInvalidData;
use App\Modules\LMS\Assessment\Entities\Form\FormField;

class FormValidation
{
    private string $validationRoles;

    private $value;

    private FormField $formField;

    public function __construct(string $validationRoles, $value, $formField)
    {
        $this->validationRoles = $validationRoles;
        $this->value           = $value;
        $this->formField       = $formField;
    }

    public function validate(): void
    {
        $methods                = get_class_methods($this);
        $validationRolesAsArray = explode('|', $this->validationRoles);

        unset($methods['validate'], $methods['__construct']);
        foreach ($methods as $method) {
            if (!str_contains($this->validationRoles, $method)) {
                continue;
            }

            $input     = preg_quote($method, '~');
            $foundRole = preg_grep('~' . $input . '~', $validationRolesAsArray);
            $isValid   = $this->{$method}(array_values($foundRole));
        }
    }

    private function min($role): void
    {
        $min = explode(':', $role[0]);
        if (\strlen($this->value) < $min[1]) {
            throw new LSPInvalidData('طول فیلد ' . $this->formField->title . ' باید حداقل ' . $min[1] . ' باشد.');
        }
    }

    private function max($role): void
    {
        $max = explode(':', $role[0]);
        if (\strlen($this->value) > $max[1]) {
            throw new LSPInvalidData('طول فیلد ' . $this->formField->title . ' باید حداکثر ' . $max[1] . ' باشد');
        }
    }

    private function email($role): void
    {
        if (!CustomValidator::isEmailValid($this->value)) {
            throw new LSPInvalidData('مقدار ' . $this->formField->title . ' یک ایمیل معتبر نمی باشد.');
        }
    }

    private function required($role): void
    {
        if (empty($this->value)) {
            throw new LSPInvalidData('فیلد ' . $this->formField->title . ' اجباری است');
        }
    }
}
