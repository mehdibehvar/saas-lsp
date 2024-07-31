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

namespace App\Core\Media\Services\Security\Validators;

use App\Core\Media\DTOs\FileSecurityDTO;
use App\Core\Media\Exceptions\MediaSecurityExceptions;
use App\Core\Media\Services\Contracts\Security\Validators\DoubleExtensionValidatorService;
use Symfony\Component\HttpFoundation\Response;

class DoubleExtensionValidator implements DoubleExtensionValidatorService
{
    /**
     * Check any file has double extension.
     *
     * @throws \Exception
     */
    public function handle(FileSecurityDTO $fileSecurityDTO): bool
    {
        $parts = explode('.', $fileSecurityDTO->getFile()->getClientOriginalName());

        // Check if there are more than two parts (indicating double extension)
        if (\count($parts) > 2) {
            throw new MediaSecurityExceptions('لطفا در نام فایل ارسال شده تنها برای پسوند فایل از نقطه استفاده نمایید.', Response::HTTP_BAD_REQUEST);
        }

        return true;
    }
}
