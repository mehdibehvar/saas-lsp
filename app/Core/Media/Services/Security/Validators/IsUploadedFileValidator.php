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
use App\Core\Media\Services\Contracts\Security\Validators\IsUploadedFileValidatorService;
use Symfony\Component\HttpFoundation\Response;

class IsUploadedFileValidator implements IsUploadedFileValidatorService
{
    /**
     * Check if file is uploaded, if not throw exception.
     *
     * @throws \Exception
     */
    public function handle(FileSecurityDTO $fileSecurityDTO): bool
    {
        if (is_uploaded_file($fileSecurityDTO->getFilePath())) {
            return true;
        }

        throw new MediaSecurityExceptions('فایل بر روی سرور آپلود نشده است. لطفا مجددا تلاش نمایید و یا با پشتیبانی تماس حاصل فرمایید.', Response::HTTP_BAD_REQUEST);
    }
}
