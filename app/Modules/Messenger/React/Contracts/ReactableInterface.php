<?php

namespace App\Modules\Messenger\React\Contracts;

interface ReactableInterface
{
    /**
     * Collection of reactions.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function reactions();
}
