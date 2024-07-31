<?php

namespace App\Http\Requests;

use App\Helpers\ResponseBuilder;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Symfony\Component\HttpFoundation\Response;

class BaseRequest extends FormRequest
{
    protected function failedValidation(Validator $validator)
    {
        $errors = [];
        foreach ($validator->errors()->toArray() as $field => $messages) {
            foreach ($messages as $message) {
                $errors[] = ['field' => $field, 'message' => trans($message)];
            }
        }

        $this->throwExceptionResponse($errors);
    }

    protected function throwExceptionResponse(array $errors)
    {
        $response = resolve(ResponseBuilder::class)
            ->setErrors($errors)
            ->setMessage('اطلاعات وارد شده نامعتبر است')
            ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->build();

        throw new HttpResponseException($response);
    }
}
