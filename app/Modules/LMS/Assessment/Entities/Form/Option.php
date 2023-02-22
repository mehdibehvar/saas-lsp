<?php

namespace App\Modules\LMS\Assessment\Entities\Form;

final class Option
{
    private $option;
    private $value;

    public function __construct(string $option, string $value)
    {
        $this->option = $option;
        $this->value = $value;
    }

    public function getOption(): string
    {
        return $this->option;
    }

    public function getValue(): string
    {
        return $this->value;
    }
}
