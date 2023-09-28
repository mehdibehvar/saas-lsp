<?php

namespace App\Core\General\Contracts;

interface Translator
{
    public function setLanguage(string $to): static;

    public function translate(string $text);
}
