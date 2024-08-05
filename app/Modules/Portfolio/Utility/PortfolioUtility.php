<?php

namespace App\Modules\Portfolio\Utility;

use App\Modules\Portfolio\Exceptions\Business\PortfolioApplicationException;

class PortfolioUtility
{
    public static function validateFile(array $file): bool
    {
        $extension = $file['extension'];

        if (
            !in_array($extension, config('portfolio.image-allowed-extensions'), true)
            && !in_array($extension, config('portfolio.video-allowed-extensions'), true)) {
            throw PortfolioApplicationException::galleryItemExtensionIsNotValid();
        }

        return true;
    }
}
