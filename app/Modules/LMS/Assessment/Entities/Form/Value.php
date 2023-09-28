<?php

namespace App\Modules\LMS\Assessment\Entities\Form;

final class Value
{
    private array $values;
    public function __construct(array $values)
    {
        $this->values = $values;
    }

}
