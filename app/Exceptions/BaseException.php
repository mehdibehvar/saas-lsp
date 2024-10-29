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

use App\Helpers\ResponseBuilder;
use Illuminate\Http\JsonResponse;

class BaseException extends \Exception
{
    public function __construct(
        string $message = '',
        private int $statusCode = 400,
        private array $errors = []
    ) {
        parent::__construct($message);
    }

    public function render($request): JsonResponse
    {
        return (new ResponseBuilder($request))
            ->setErrors($this->errors)
            ->setMessage($this->message)
            ->setStatusCode($this->statusCode)
            ->build()
        ;
    }
}
