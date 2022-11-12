<?php

namespace Modules\BPM\Validations;

use Illuminate\Support\Facades\Validator;

class VarsValidation
{
    private string $validation = '';
    private array $vars = [];
    private array $errors = [];
    private array $validValidationItems = [
        'required',
        'in',
        'email',
        'numeric',
        'mobile',
        'fullname',
        'mobile',
        'string',
        'datetime',
    ];

    public static function fromWorkflowVars(array $vars): self
    {
        $varsValueObject = new self();
        $varsValueObject->vars = $vars;
        $varsValueObject->validation = $vars['validation'];

        return $varsValueObject;
    }

    public static function fromRequest(array $vars): self
    {
        $varsValueObject = new self();
        $varsValueObject->vars = $vars;
        return $varsValueObject;
    }

    public function hasErrors(): bool
    {
        $validations = explode('|', $this->validation);
        if (empty($validations)) {
            $this->errors += ['اعتبار سازی خالی می باشد'];
            return true;
        }

        foreach ($validations as $validation) {
            if (!$this->isValidValidationItem($validation)) {
                $this->errors += ["$validation اشتباه است"];
                return true;
            }
        }

        return false;
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function validation(): string
    {
        return $this->validation;
    }

    public function matchesValidation(string $rule, mixed $value): bool
    {
        if (!array_key_exists($rule, $this->vars)) {
            $this->errors += ['متغیر وجود ندارد'];
            return false;
        }

        return Validator::make([$rule => $value], [
            $rule => $this->vars[$rule]['validation'],
        ])->fails();
    }

    public function getTypeForHtml(): string
    {
        return match ($this->vars['type']) {
            'string' => 'text',
            'int' => 'numeric',
            'boolean' => 'radio',
            'datetime', 'float' => 'string',
        };
    }

    private function isValidValidationItem(string $item): bool
    {
        $itemSeparatedInKeyAndValue = explode(':', $item);

        if (!in_array($itemSeparatedInKeyAndValue[0], $this->validValidationItems)) {
            return false;
        }


        if (isset($itemSeparatedInKeyAndValue[1]) and $itemSeparatedInKeyAndValue[0] == 'in') {
            $separatedRangeNumber = explode(',', $itemSeparatedInKeyAndValue[1]);
            foreach ($separatedRangeNumber as $value) {
                if (!is_numeric($value)) {
                    $this->errors += ["در رنج انتخابی $value باید عدد باشد"];
                    return false;
                }
            }
        }

        return true;
    }
}
