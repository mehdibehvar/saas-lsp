<?php

namespace App\Http\Requests;

use App\Helpers\ResponseBuilder;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Symfony\Component\HttpFoundation\Response;

class BaseSignalRequest extends FormRequest
{
    public function rules()
    {
        $reactionTypes = array_keys($this->route()->getController()->getRepository()->getModel()::reactionOptions());

        return [
            'type' => ['required', 'in:'.implode(',', $reactionTypes)],
            'value' => ['sometimes', 'integer']
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = [];
        foreach ($validator->errors()->toArray() as $field => $message) {
            $errors[] = ['field' => $field, 'message' => reset($message)];
        }

        $response = resolve(ResponseBuilder::class)
            ->setErrors($errors)
            ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->build();

        throw new HttpResponseException($response);
    }
}
