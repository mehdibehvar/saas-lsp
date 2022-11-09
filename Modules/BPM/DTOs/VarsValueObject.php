<?php

namespace Modules\BPM\DTOs;

class VarsValueObject
{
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

    public function __construct(private string $validation)
    {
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

    public function validated(): string
    {
        return $this->validation;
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
