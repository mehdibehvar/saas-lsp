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

namespace App\Core\Media\Services\MediaLibrary;

use App\Services\Crypto\Contracts\CryptoService;
use Spatie\MediaLibrary\Conversions\Conversion;
use Spatie\MediaLibrary\Support\FileNamer\DefaultFileNamer;

class MediaLibraryFileNamerAdapter extends DefaultFileNamer
{
    public function originalFileName(string $fileName): string
    {
        $pathInfo = pathinfo($fileName);
        $originalFileName = $pathInfo['filename'];

        $cryptoService = resolve(CryptoService::class);
        $encryptedName = $cryptoService->encrypt($originalFileName);

        return urlencode($encryptedName);
    }

    public function conversionFileName(string $fileName, Conversion $conversion): string
    {
        $pathInfo = pathinfo($fileName);
        $originalFileName = $pathInfo['filename'];

        $cryptoService = resolve(CryptoService::class);
        $encryptedName = $cryptoService->encrypt($originalFileName);

        return urlencode($encryptedName) . "-{$conversion->getName()}";
    }

    public function responsiveFileName(string $fileName): string
    {
        //        $cryptoService = resolve(CryptoService::class);
        //
        //        return $cryptoService->encrypt($fileName);
        return $this->originalFileName($fileName);
    }
}
