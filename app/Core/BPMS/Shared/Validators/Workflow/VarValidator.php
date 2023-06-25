<?php

namespace App\Core\BPMS\Shared\Validators\Workflow;

use Illuminate\Support\Facades\Validator;
use App\Core\General\Contracts\EntityValidator;

class VarValidator extends EntityValidator
{
    private string $validation = '';
    private array $validValidationItems = [
        'required',
        'in',
        'email',
        'numeric',
        'mobile',
        'fullname',
        'string',
        'datetime',
    ];

    public static function fromWorkflowVars(array $vars): self
    {
        $varsValueObject = new self();
        $varsValueObject->requestData = $vars;
        $varsValueObject->validation = $vars['validation'];

        return $varsValueObject;
    }

    public function rules(): array
    {
        $this->validation = $this->requestData['validation'] ?? null;

        return [
            'name_fa' => 'required|min:3',
            'name_en' => 'required|min:3',
            'type' => 'required',
            'validation' => 'required',
            'description' => 'required',
        ];
    }

    public function hasCustomError(): bool
    {
        $validations = explode('|', $this->validation);
        if (empty($validations)) {
            $this->setError('اعتبار سازی خالی می باشد');
            return true;
        }

        foreach ($validations as $validation) {
            if (!$this->isValidValidationItem($validation)) {
                $this->setError("$validation اشتباه است");
                return true;
            }
        }

        return false;
    }

    public function validation(): string
    {
        return $this->validation;
    }

    public function matchesValidation(string $rule, mixed $value): bool
    {
        if (!array_key_exists($rule, $this->requestData)) {
            $this->errors += ['متغیر وجود ندارد'];
            return false;
        }

        return Validator::make([$rule => $value], [
            $rule => $this->requestData[$rule]['validation'],
        ])->fails();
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
