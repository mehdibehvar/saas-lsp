<?php

namespace App\Core\General\Services\AIServices\Translator\LiberTranslate;

use App\Core\General\Contracts\Translator;
use Exception;
use Illuminate\Support\Facades\Http;

class LiberTranslateDriver implements Translator
{
    protected string $fromLanguage = 'fa';
    protected string $toLanguage = 'en';

    public function setLanguages($from, $to): static
    {
        $this->fromLanguage = $from;
        $this->toLanguage = $to;

        return $this;
    }

    public function translate(string $text): string
    {
        try {
            $response = Http::withHeaders(['Content-Type' => 'application/json'])
                ->post('https://libretranslate.com/translate', [
                    'q' => $text,
                    'source' => $this->fromLanguage,
                    'target' => $this->toLanguage,
                    'format' => 'text',
                    'api_key' => '',
                ]);

        } catch (Exception $e) {
        }

        return '';
    }
}
