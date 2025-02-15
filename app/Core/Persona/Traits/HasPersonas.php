<?php

declare(strict_types=1);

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
     * @param array|int|null $personaIds
     */
    public function detachPersonas($personaIds = null): void
    {
        $this->personas()->detach($personaIds);
    }

    /**
     * Sync personas for the model.
     *
     * @param array $personaIds
     */
    public function syncPersonas(array $personaIds): void
    {
        $this->personas()->sync($personaIds);
    }
}
