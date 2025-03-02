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

namespace App\Core\General\Contracts;

use App\Core\General\Utilities\StringUtility;
use App\Exceptions\ValidateException;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

abstract class EntityValidator
{
    protected array $requestData = [];

    protected array $errors = [];

    protected int $statusCode = HttpResponse::HTTP_UNPROCESSABLE_ENTITY;

    protected Validator $validator;

    public function __construct()
    {
        $this->validator = new Validator();
    }

    /**
     * @param mixed $data
     *
     * @throws ValidateException
     */
    public static function validateOrFail($data): static
    {
        $validator              = new static();
        $validator->requestData = $data;
        $validator->prepareForValidation();

        $validation = $validator->validator::make(
            $validator->requestData,
            $validator->rules(),
            $validator->messages(),
            $validator->attributes(),
        );
        $validator->errors += $validation->errors()->messages();

        if ($validation->fails() || $validator->hasCustomError()) {
            $validator->failValidation();
        }

        return $validator;
    }

    public static function fromRequest($data): static
    {
        $validator              = new static();
        $validator->requestData = $data;

        return $validator;
    }

    public function hasErrors(): bool
    {
        $this->prepareForValidation();

        $validation = $this->validator::make(
            $this->requestData,
            $this->rules(),
            $this->messages(),
            $this->attributes(),
        );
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
        $validation = $this->validator::make(
            $this->requestData,
            $this->rules(),
            $this->messages(),
            $this->attributes(),
        );
        if ($validation->fails() || $this->hasCustomError()) {
            return null;
        }

        return $validation->validated();
    }

    public function hasCustomError(): bool
    {
        return false;
    }

    public function setStatusCode(int $code): self
    {
        $this->statusCode = $code;

        return $this;
    }

    public function setError(string $errorMessage): self
    {
        $this->errors[] = $errorMessage;

        return $this;
    }

    public function all(): array
    {
        return $this->requestData;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $result = $this->requestData[$key] ?? $default;

        if (StringUtility::checkValidNumeric($result)) {
            return (int) $result;
        }

        return \is_string($result) ? html_anti_xss($result) : $result;
    }

    public function only(array $keys): array
    {
        $data = [];

        foreach ($this->requestData as $key => $value) {
            if (\in_array($key, $keys, true)) {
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
            $errors[] = \is_array($error) ? $error[0] : $error;
        }

        return $errors;
    }

    protected function rules(): array
    {
        return [];
    }

    protected function messages(): array
    {
        return [];
    }

    protected function attributes(): array
    {
        return [];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
    }

    /**
     * @throws ValidateException
     */
    protected function failValidation(): void
    {
        $exception = new ValidateException($this->errors());
        $exception->setStatusCode($this->statusCode);

        throw $exception;
    }
}
