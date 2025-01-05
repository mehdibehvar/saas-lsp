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

namespace App\Exceptions;

use Illuminate\Http\Response as HttpResponse;

class ValidateException extends BusinessException
{
    protected array $errors;

    // TODO deprecated
    protected int $statusCode = HttpResponse::HTTP_UNPROCESSABLE_ENTITY;

    public function __construct(array $errors)
    {
        $this->errors = $errors;
        parent::__construct($this->firstError(), $errors);
    }

    protected function statusCode(): HttpStatusCodeEnum
    {
        return  HttpStatusCodeEnum::HTTP_UNPROCESSABLE_ENTITY;
    }

    // TODO deprecated
    public function setStatusCode(int $code): self
    {
        $this->statusCode = $code;

        return $this;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function firstError(): string
    {
        return (string) collect(array_values($this->errors)[0])->first();
    }
}
