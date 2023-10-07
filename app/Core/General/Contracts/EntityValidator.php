<?php

namespace App\Core\General\Contracts;

use App\Core\General\Contracts\Exceptions\ValidateException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

abstract class EntityValidator
{
    protected array $requestData = [];

    protected array $errors = [];

    protected Validator $validator;

    public function __construct()
    {
        $this->validator = new Validator;
    }

    public function rules(): array
    {
        return [];
    }

    public static function validateOrFail($data): static
    {
        $validator = new static;
        $validator->requestData = $data;

        $validation = $validator->validator::make($validator->requestData, $validator->rules(), $validator->messages(), $validator->attributes());
        $validator->errors += $validation->errors()->messages();

        if ($validation->fails() || $validator->hasCustomError()) {
            $validator->failValidation();
        }
        return $validator;
    }

    public static function fromRequest($data): static
    {
        $validator = new static;
        $validator->requestData = $data;

        return $validator;
    }

    public function hasErrors(): bool
    {
        $validation = $this->validator::make($this->requestData, $this->rules(), $this->messages(), $this->attributes());
        $this->errors += $validation->errors()->messages();

        if ($validation->fails() || $this->hasCustomError()) {
            return true;
        }

        return false;
    }

    /**
     * @throws ValidationException
     */
    public function validated(): ?array
    {
        $validation = $this->validator::make($this->requestData, $this->rules(), $this->messages(), $this->attributes());
        if ($validation->fails() || $this->hasCustomError()) {
            return null;
        }
        return $validation->validated();
    }

    public function hasCustomError(): bool
    {
        return false;
    }

    public function messages(): array
    {
        return [];
    }

    public function attributes(): array
    {
        return [];
    }

    public function setError($errorMessage)
    {
        $this->errors[] = $errorMessage;
    }

    public function all(): array
    {
        return $this->requestData;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->requestData[$key] ?? $default;
    }

    public function only(array $keys): array
    {
        $data = [];

        foreach ($this->requestData as $key => $value) {
            if (in_array($key, $keys)) {
                $data[$key] = $value;
            }
        }

        return $data;
    }

    public function except(array $keys): array
    {
        foreach ($keys as $key) {
            if (isset($this->requestData[$key])) {
                unset($this->requestData[$key]);
            }
        }

        return $this->requestData;
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function errorsForApi(): array
    {
        $errors = [];
        foreach ($this->errors as $key => $error) {
            if(is_array($error)){
                $errors [] = $error[0];
            }else{
                $errors [] = $error;
            }
        }

        return $errors;
    }

    public function failValidation(): void
    {
        throw new ValidateException($this->errors());
    }
}
