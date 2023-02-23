<?php

namespace App\Modules\LMS\Assessment\Services;

use App\Modules\LMS\Assessment\Entities\Form\FormField;

class FormValidation
{
    private string $validationRoles;
    private $value;
    private FormField $formField;
    public function __construct(string $validationRoles, $value, $formField)
    {
        $this->validationRoles = $validationRoles;
        $this->value = $value;
        $this->formField = $formField;
    }

    public function validate()
    {
        $methods = get_class_methods($this);
        $validationRolesAsArray = explode('|', $this->validationRoles);

        unset($methods['validate'], $methods['__construct']);
        foreach ($methods as $method)
        {
            if (!strpos($this->validationRoles, $method) != false)
            {
                continue;
            }

            $input = preg_quote($method, '~');
            $foundRole = preg_grep('~' . $input . '~', $validationRolesAsArray);
            $isValid = $this->{$method}(array_values($foundRole));

        }
    }

    private function min($role)
    {
        $min = explode(':', $role[0]);
        if(strlen($this->value) < $min[1])
        {
            throw new \InvalidArgumentException('طول فیلد '. $this->formField->title .' باید حداقل '. $min[1] .' باشد.');
        }
    }

    private function max($role)
    {
        $max = explode(':', $role[0]);
        if(strlen($this->value) > $max[1])
        {
            throw new \InvalidArgumentException('طول فیلد '. $this->formField->title .' باید حداکثر '. $max[1] .' باشد');
        }
    }

    private function email($role)
    {
        if (!filter_var($this->value, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('مقدار '. $this->formField->title .' یک ایمیل معتبر نمی باشد.');
        }
    }

    private function required($role)
    {
        if(empty($this->value) or is_null($this->value))
        {
            throw new \InvalidArgumentException('فیلد '. $this->formField->title .' اجباری است');
        }
    }
}
