<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Persona\Traits;

use App\Core\Persona\Entities\Persona;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait HasPersonas
{
    /**
     * Get all personas for this model.
     */
    public function personas(): MorphToMany
    {
        return $this->morphToMany(
            Persona::class,
            'entity',
            'core_personables'
        );
    }

    /**
     * Attach personas to the model.
     *
     * @param array|int $personaIds
     */
    public function attachPersonas($personaIds): void
    {
        $this->personas()->attach($personaIds);
    }

    /**
     * Detach personas from the model.
     *
     * @param null|array|int $personaIds
     */
    public function detachPersonas($personaIds = null): void
    {
        $this->personas()->detach($personaIds);
    }

    /**
     * Sync personas for the model.
     */
    public function syncPersonas(array $personaIds): void
    {
        $this->personas()->sync($personaIds);
    }
}
