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
use App\Core\Media\Services\Contracts\Security\Validators\NullByteInFileNameValidatorService;
use Symfony\Component\HttpFoundation\Response;

class NullByteInFileNameValidator implements NullByteInFileNameValidatorService
{
    /**
     * Null bytes, e.g. .php%00.jpg, where .jpg gets truncated and .php becomes the new extension.
     *
     * @throws \Exception
     */
    public function handle(FileSecurityDTO $fileSecurityDTO): void
    {
        $nullBytes = collect(["\0", '%00', '\\u0000', "\x00"]);
        $fileName  = $fileSecurityDTO->getFile()->getClientOriginalName();

        $nullBytes->each(static function ($nullByte) use ($fileName): void {
            if (str_contains($fileName, $nullByte)) {
                throw new MediaSecurityExceptions('File is not safe', Response::HTTP_FORBIDDEN);
            }
        });
    }
}
