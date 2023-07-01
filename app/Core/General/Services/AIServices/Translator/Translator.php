<?php

namespace App\Core\General\Services\AIServices\Translator;

use App\Core\General\Services\AIServices\Translator\Drivers\OpenAITranslateDriver;
use Illuminate\Support\Facades\Facade;

/**
 * Class Translator.
 *
 * @method static setLanguages($to)
 * @method static translate(string $text)
 *
 * @see OpenAITranslateDriver
 */
class Translator extends Facade
{
    public static function getFacadeAccessor(): string
    {
        return OpenAITranslateDriver::class;
    }
}
