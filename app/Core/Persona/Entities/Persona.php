<?php

namespace App\Core\Persona\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Persona\Database\Factories\PersonaFactory;
use App\Core\Persona\Entities\Casts\PersonaAnswers;
use Illuminate\Database\Eloquent\Factories\HasFactory;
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
    use HasAttachment, HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'persona_answers' => PersonaAnswers::class,
    ];

    protected static function newFactory()
    {
        return PersonaFactory::new();
    }

    public function getRouteKeyName(): string
    {
        return 'id';
    }
}
