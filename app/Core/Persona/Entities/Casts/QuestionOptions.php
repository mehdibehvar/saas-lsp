<?php

namespace App\Core\Persona\Entities\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class QuestionOptions implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes)
    {
        return json_decode($value, true);
    }

    public function set($model, string $key, $value, array $attributes)
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }
}
