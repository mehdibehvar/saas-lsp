<?php

namespace App\Core\General\Services\AIServices\Translator\Drivers;

use App\Core\General\Contracts\Translator;
use Exception;
use OpenAI\Laravel\Facades\OpenAI;

class OpenAITranslateDriver implements Translator
{
    protected string $toLanguage = 'english';

    public function setLanguage($to): static
    {
        $this->toLanguage = $to;

        return $this;
    }

    public function translate(string $text)
    {
        try {
            $response = OpenAI::chat()->create([
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => "Translate this text to $this->toLanguage: '$text'"
                    ],
                ],
            ]);
        } catch (Exception $e) {
            return null;
        }
        $result = $response->choices[0]->message->content ?? null;

        return trim($result, '"');
    }
}
