<?php

namespace App\Core\Persona\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Persona\Entities\Casts\PersonaAnswers;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $name
 * @property string $image
 * @property string $description
 * @property json $persona_answers
 * @property int $is_active
 */
class Persona extends Model
{
    use HasAttachment;

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'persona_answers' => PersonaAnswers::class,
    ];

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    public function isInactive(): bool
    {
        return ! $this->is_active;
    }

    public function getRouteKeyName(): string
    {
        return 'id';
    }
}
