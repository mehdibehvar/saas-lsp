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

namespace App\Core\User\Services\Onboarding;

class OnboardingServiceResponse
{
    public function __construct(
        public bool $success,
        public array $data,
        public string $message,
        public int $status,
    ) {
    }

    public static function success(array $data, string $message = '', int $status = 200): self
    {
        return new self(true, $data, $message, $status);
    }

    public static function failure(string $message, int $status = 400): self
    {
        return new self(false, null, $message, $status);
    }
}
