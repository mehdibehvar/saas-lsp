<?php

namespace App\Core\Persona\Entities;

use Illuminate\Database\Eloquent\Model;
use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Persona\Entities\Casts\PersonaAnswers;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\Persona\Database\Factories\PersonaFactory;

/**
 * @property string $name
 * @property string $public_name
 * @property string $image
 * @property string $description
 * @property json $persona_answers
 * @property int $is_active
 */
class Persona extends Model
{
    use HasAttachment, HasFactory;

    protected $table = 'core_personas';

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
