<?php

namespace App\Core\General\Contracts;

interface Translator
{
    public function setLanguages($from, $to): static;

    public function translate(string $text): string;
}
