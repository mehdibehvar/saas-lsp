<?php

namespace Core\Persona\Validators;

use Core\Contracts\RequestValidator;
use Core\Persona\Enums\UserQuestionCategory;
use Illuminate\Support\Facades\Validator;

class UserQuestionValidator extends RequestValidator
{
    public function hasErrors(): bool
    {
        $validation = Validator::make($this->requestData, [
            'category' => 'required|in:'.UserQuestionCategory::PERSONA.','.UserQuestionCategory::MBTI,
            'question' => 'required|string|max:4096',
            // [OptionsShape(['int' => "string", '1' => "option text"])]
            'options' => 'required|array',
            'point' => 'required|numeric|in:1,2,3,4,5,6,7,8,9,10',
            'is_descriptive' => 'nullable|in:0,1',
        ]);

        if ($validation->fails()) {
            $this->errors += $validation->errors()->all();

            return $validation->fails();
        }

        return false;
    }
}
